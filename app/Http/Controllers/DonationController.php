<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Donation;
use App\Models\RaffleTicket;
use App\Services\DonationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function __construct(
        protected DonationService $donationService
    ) {}

    public function index(Request $request)
    {
        $query = Donation::query();

        if ($request->has('raffle_ticket_id')) {
            $query->where('raffle_ticket_id', $request->raffle_ticket_id);
        }

        $data = $query->get();
        return response()->json(compact('data'));
    }

    private function createDonationWithFolio($data)
    {
        return DB::transaction(function () use ($data) {
            $yearIndicator = '26';
            $prefix = "P-{$yearIndicator}-";

            $lastDonation = Donation::where('folio_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->first();

            $nextNumber = $lastDonation ? (int) substr($lastDonation->folio_number, -5) + 1 : 1;
            $data['folio_number'] = $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            return Donation::create($data);
        });
    }

    public function store(StoreDonationRequest $request): JsonResponse
    {
        $donation = $this->donationService->createWithFolio($request->validated());

        return response()->json([
            'message' => 'Donativo aplicado con éxito',
            'data'    => $donation
        ], 201);
    }

    public function storeAndPrint(Request $request)
    {
        $data = $request->all();

        if (isset($data['fiscal_record_id']) && !is_numeric($data['fiscal_record_id'])) {
            $data['fiscal_record_id'] = null;
        }

        $donation = $this->donationService->createWithFolio($data);
        $donation->load(['donor', 'fiscalRecord', 'procurationActivity', 'sponsor']);

        if (!$donation->donor && !empty($donation->raffle_ticket_id)) {
            $ticket = RaffleTicket::with('buyer')->find($donation->raffle_ticket_id);
            if ($ticket && $ticket->buyer) {
                $donation->setRelation('donor', $ticket->buyer);
            }
        }

        $pdf = Pdf::loadView('pdf.donation_receipt', compact('donation'))
            ->setPaper([0, 0, 226.77, 368.5], 'portrait');

        return $pdf->download('recibo_' . $donation->folio_number . '.pdf');
    }

    public function storeAndPrintRadiomarathon(StoreDonationRequest $request)
    {
        $data = $request->validated();
        $data['activity_type'] = 'radiomarathon';

        $donation = $this->donationService->createWithFolio($data);

        $donation->load(['donor', 'sponsor', 'fiscalRecord', 'procurationActivity', 'radiomarathonKey']);

        // Stream: Donativos Varios en Efectivo >= $5,000.00 MXN
        if (!in_array($donation->source, ['prospecto', 'boteo']) && $donation->donation_type === 'Efectivo') {
            $amountMxn = $donation->currency === 'USD'
                ? (float) ($donation->equivalent_amount_mxn ?? 0)
                : (float) ($donation->amount ?? 0);

            if ($amountMxn >= 5000) {
                $donorName = $request->input('full_name') ?: ($donation->donor_name ?? 'Público General');
                $companyName = $request->input('company_name');

                if (!$companyName && preg_match('/^(.*?)\s*\((.*?)\)$/', $donorName, $matches)) {
                    $donorName = trim($matches[1]);
                    $companyName = trim($matches[2]);
                }

                $payload = [
                    'donation_id'  => $donation->id,
                    'donor_name'   => $donorName ?: 'Público General',
                    'company_name' => $companyName,
                    'amount'       => $amountMxn,
                    'timestamp'    => microtime(true),
                ];

                Cache::put("radiomarathon_{$donation->procuration_activity_id}_latest_stream", $payload, 3600);
            }
        }

        $pdf = Pdf::loadView('pdf.radiomarathon_receipt', compact('donation'))
            ->setPaper([0, 0, 226.77, 368.5], 'portrait');

        return $pdf->download('recibo_radiomarathon_' . $donation->folio_number . '.pdf');
    }

    public function updateRadiomarathon(StoreDonationRequest $request, Donation $donation): JsonResponse
    {
        $data = $request->validated();
        $data['activity_type'] = 'radiomarathon';

        $donation = $this->donationService->updateRadiomarathon($donation, $data);

        // Opción A: Si el donativo editado es el que está actualmente en el tarjetón del Stream, actualizarlo en silencio
        $cacheKey = "radiomarathon_{$donation->procuration_activity_id}_latest_stream";
        $latest = Cache::get($cacheKey);

        if ($latest && isset($latest['donation_id']) && (int) $latest['donation_id'] === (int) $donation->id) {
            $isGeneralCash = !in_array($donation->source, ['prospecto', 'boteo']) && $donation->donation_type === 'Efectivo';
            $amountMxn = $donation->currency === 'USD'
                ? (float) ($donation->equivalent_amount_mxn ?? 0)
                : (float) ($donation->amount ?? 0);

            if ($isGeneralCash && $amountMxn >= 5000) {
                $donorName = $request->input('full_name') ?: ($donation->donor_name ?? 'Público General');
                $companyName = $request->input('company_name');

                if (!$companyName && preg_match('/^(.*?)\s*\((.*?)\)$/', $donorName, $matches)) {
                    $donorName = trim($matches[1]);
                    $companyName = trim($matches[2]);
                }

                Cache::put($cacheKey, [
                    'donation_id'  => $donation->id,
                    'donor_name'   => $donorName ?: 'Público General',
                    'company_name' => $companyName,
                    'amount'       => $amountMxn,
                    'timestamp'    => $latest['timestamp'],
                ], 3600);
            } else {
                Cache::forget($cacheKey);
            }
        }

        return response()->json([
            'message' => 'Donativo actualizado exitosamente',
            'data'    => $donation
        ]);
    }

    public function getLinesByDonor($donorId): JsonResponse
    {
        $donations = Donation::where('donor_id', $donorId)
            ->orderBy('payment_date', 'desc')
            ->get();

        return response()->json(['data' => $donations], 200);
    }

    public function cancel(Donation $donation): JsonResponse
    {
        $donation->update([
            'cancelled_at' => now(),
            'cancelled_by_user_id' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Donativo cancelado correctamente.',
            'data'    => $donation
        ]);
    }
}
