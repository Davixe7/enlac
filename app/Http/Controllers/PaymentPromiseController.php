<?php

namespace App\Http\Controllers;

use App\Mail\DeductibleReceiptRequested;
use App\Models\PaymentPromise;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class PaymentPromiseController extends Controller
{
    private function normalizeDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $value)) {
            return Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
        }

        return Carbon::parse($value)->format('Y-m-d');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'procuration_activity_id' => ['required', 'integer', 'exists:procuration_activities,id'],
            'donor_id'                => ['required', 'integer', 'exists:donors,id'],
            'payment_type'            => ['nullable', 'string', 'max:255'],
            'amount'                  => ['required_if:payment_type,Efectivo', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'currency'                => ['nullable', 'string', 'in:MXN,USD'],
            'exchange_rate'           => ['required_if:currency,USD', 'nullable', 'numeric', 'min:0.0001'],
            'equivalent_amount_mxn'   => ['required_if:currency,USD', 'nullable', 'numeric', 'min:0'],
            'species_description'     => ['required_if:payment_type,Especie', 'nullable', 'string', 'max:1000'],
            'date'                    => ['nullable', 'string'],
            'radiomarathon_key_id'    => ['nullable', 'integer', 'exists:radiomarathon_keys,id'],
            'anonymous'               => ['sometimes', 'boolean'],
            'deductible_receipt'      => ['sometimes', 'boolean'],
        ]);

        $data['date'] = $this->normalizeDate($data['date'] ?? null);
        $data['currency'] = $data['currency'] ?? 'MXN';

        if ($data['currency'] === 'USD') {
            $data['equivalent_amount_mxn'] = round(((float) ($data['amount'] ?? 0)) * ((float) ($data['exchange_rate'] ?? 0)), 2);
        } else {
            $data['equivalent_amount_mxn'] = round((float) ($data['amount'] ?? 0), 2);
        }

        $paymentPromise = PaymentPromise::create($data);

        if (!empty($paymentPromise->deductible_receipt)) {
            $treasuryUsers = User::role('tesoreria')->whereNotNull('email')->get();

            if ($treasuryUsers->isNotEmpty()) {
                Mail::to($treasuryUsers)->send(new DeductibleReceiptRequested($paymentPromise));
            }
        }

        return response()->json([
            'data' => $paymentPromise
        ]);
    }

    public function update(Request $request, PaymentPromise $payment_promise)
    {
        $validated = $request->validate([
            'payment_type'          => ['sometimes', 'nullable', 'string', 'max:255'],
            'amount'                => ['required_if:payment_type,Efectivo', 'sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'currency'              => ['sometimes', 'nullable', 'string', 'in:MXN,USD'],
            'exchange_rate'         => ['required_if:currency,USD', 'sometimes', 'nullable', 'numeric', 'min:0.0001'],
            'equivalent_amount_mxn' => ['required_if:currency,USD', 'sometimes', 'nullable', 'numeric', 'min:0'],
            'species_description'   => ['required_if:payment_type,Especie', 'sometimes', 'nullable', 'string', 'max:1000'],
            'date'                  => ['sometimes', 'nullable', 'string'],
            'radiomarathon_key_id'  => ['sometimes', 'nullable', 'integer', 'exists:radiomarathon_keys,id'],
            'anonymous'             => ['sometimes', 'boolean'],
            'deductible_receipt'    => ['sometimes', 'boolean'],
            'published_at'          => ['sometimes'],
        ]);

        if (array_key_exists('date', $validated)) {
            $validated['date'] = $this->normalizeDate($validated['date']);
        }

        if (array_key_exists('currency', $validated) || array_key_exists('amount', $validated) || array_key_exists('exchange_rate', $validated)) {
            $currency = $validated['currency'] ?? $payment_promise->currency ?? 'MXN';
            $amount = array_key_exists('amount', $validated) ? (float) ($validated['amount'] ?? 0) : (float) ($payment_promise->amount ?? 0);
            $rate = array_key_exists('exchange_rate', $validated) ? (float) ($validated['exchange_rate'] ?? 0) : (float) ($payment_promise->exchange_rate ?? 0);

            $validated['equivalent_amount_mxn'] = $currency === 'USD'
                ? round($amount * $rate, 2)
                : round($amount, 2);
        }

        $isPublishing = false;
        if (array_key_exists('published_at', $validated)) {
            $isPublishing = !empty($validated['published_at']);
            $validated['published_at'] = $isPublishing ? now() : null;
        }

        $payment_promise->update($validated);

        if ($isPublishing) {
            $payment_promise->load('donor');

            $donorName = 'Anónimo';
            $companyName = null;

            if (!$payment_promise->anonymous && $payment_promise->donor) {
                $donorName = trim("{$payment_promise->donor->first_name} {$payment_promise->donor->last_name}");
                $companyName = $payment_promise->donor->company_name;
            }

            $streamAmount = $payment_promise->currency === 'USD'
                ? (float) ($payment_promise->equivalent_amount_mxn ?? 0)
                : (float) ($payment_promise->amount ?? 0);

            $payload = [
                'donor_name'   => $donorName ?: 'Anónimo',
                'company_name' => $companyName,
                'amount'       => $streamAmount,
                'timestamp'    => microtime(true)
            ];

            Cache::put("radiomarathon_{$payment_promise->procuration_activity_id}_latest_stream", $payload, 3600);
        }

        $data = $payment_promise;

        return response()->json(compact('data'));
    }
}
