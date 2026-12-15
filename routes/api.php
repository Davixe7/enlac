<?php

use App\Http\Controllers\ActivityCategoryController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BrainFunctionController;
use App\Http\Controllers\BrainFunctionRankController;
use App\Http\Controllers\BrainLevelController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateKardexController;
use App\Http\Controllers\CandidateLocationController;
use App\Http\Controllers\CandidateStatusController;
use App\Http\Controllers\CandidateStatusUpdateController;
use App\Http\Controllers\DashboardSlideController;
use App\Http\Controllers\EquineRidesController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\InterviewQuestionController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MedicationLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PersonalProgramController;
use App\Http\Controllers\PlanCategoryController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\WorkAreaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\UserController;
use App\Http\Resources\UserResource;
use App\Http\Resources\EvaluationFields;
use App\Http\Resources\EvaluatorResource;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\ActivityDailyScoreController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BoteoPublishedAmountController;
use App\Http\Controllers\DailyAttendanceController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\PlanTypeController;
use App\Http\Controllers\ScoreReportController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonorFiscalRecordController;
use App\Http\Controllers\RadiomarathonKeyController;

use App\Http\Controllers\reports\AttendanceReportController;
use App\Http\Controllers\reports\BeneficiaryAttendanceReportController;
use App\Http\Controllers\reports\BeneficiaryIndividualReportController;
use App\Http\Controllers\reports\BeneficiaryScoreReportController;
use App\Http\Controllers\reports\ExcecutiveReportController;
use App\Http\Controllers\reports\GeneralReportController;
use App\Http\Controllers\reports\RideReportController;
use App\Http\Controllers\reports\DonationReportController;
use App\Http\Controllers\reports\VisitReportController;

use App\Http\Controllers\SocioeconomicProfileController;
use App\Models\Candidate;
use App\Models\CandidateStatusLog;
use App\Models\Contact;
use App\Models\SocioeconomicProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProcurationActivityController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CapacitationController;
use App\Http\Controllers\DonorGratitudeController;
use App\Http\Controllers\DonorShipmentController;
use App\Http\Controllers\DonorVisitController;

use App\Http\Controllers\EventsCalendarController;
use App\Http\Controllers\MedicalRecordsController;
use App\Http\Controllers\ParentQuotaUpdateController;
use App\Http\Controllers\PaymentPromiseController;
use App\Http\Controllers\ProgramPriceController;
use App\Http\Controllers\RaffleController;
use App\Http\Controllers\RaffleSellerController;
use App\Http\Controllers\RaffleTicketController;
use App\Http\Controllers\RadiomarathonCallController;
use App\Http\Controllers\SemaforoController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Resources\DonorResource;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\ProcurationActivity;
use App\Http\Controllers\DonationExportController;
use App\Http\Controllers\RadiomarathonController;
use App\Models\BoteoPublishedAmount;
use App\Models\PaymentPromise;
use Illuminate\Support\Facades\Cache;

Route::get('semaforo', [SemaforoController::class, 'index']);

Route::get('sponsorships/list/trashed',     [SponsorshipController::class, 'trashed']);
Route::get('sponsorships/list/all-history', [SponsorshipController::class, 'allHistory']);
Route::get('sponsorships/has-history',      [SponsorshipController::class, 'hasHistory']);
Route::get('sponsorships/{id}/history-logs',[SponsorshipController::class, 'getHistoryLogs']);
Route::patch('sponsorships/{id}/restore',   [SponsorshipController::class, 'restore']);

Route::get('financial', [FinancialController::class, 'index']);
Route::get('financial/semaforo', [FinancialController::class, 'semaforo']);
Route::get('issues/export', [IssueController::class, 'export']);
Route::get('sponsors/export', [SponsorController::class, 'export']);

Route::get('events', [EventsCalendarController::class, 'index']);
Route::get('beneficiaries/{candidate_id}/by-id', [BeneficiaryController::class, 'showById']);
Route::get('beneficiaries/{idAppoiment}/medical-records', [BeneficiaryController::class, 'medicalRecords']);
Route::get('beneficiaries/{candidate_id}/medicaments', [BeneficiaryController::class, 'internMedicaments']);
Route::put('medications/{medicament}/update', [MedicationController::class, 'update']);
Route::delete('medications/{medicament}/destroy', [MedicationController::class, 'destroy']);

// Medical Records
Route::put('medical-records/{id_medical_record}/update', [MedicalRecordsController::class, 'update']);
Route::post('medical-records', [MedicalRecordsController::class, 'store']);
Route::get('events', [EventsCalendarController::class, 'index']);

// Media upload for medical records
Route::get('medical-records/{medical_record_id}/showMedicalFiles', [MedicalRecordsController::class, 'showMedicalFiles']);
Route::put('medical-records/{medical_record_id}/medicalFiles', [MedicalRecordsController::class, 'uploadMedia']);
Route::delete('medical-records/{medical_record_id}/medicalFiles/{file_id}', [MedicalRecordsController::class, 'deleteMedia']);

// Media upload for SOAP
Route::get('soap/{soap_id}/showSoapFiles', [MedicalRecordsController::class, 'showSoapFiles']);
Route::put('soap/{soap_id}/soapFiles', [MedicalRecordsController::class, 'uploadSoapMedia']);
Route::delete('soap/{soap_id}/soapFiles/{file_id}', [MedicalRecordsController::class, 'deleteSoapMedia']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('admin/programs', [ProgramController::class, 'adminIndex']);
    Route::get('/user', fn () => new UserResource(auth()->user()))->name('user');
    Route::get('test', [FinancialController::class, 'semaforo']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);

    Route::get('candidates/dashboard', [CandidateController::class, 'dashboard']);
    Route::post('candidates/{candidate}/kardexes', [CandidateKardexController::class, 'store']);
    Route::get('candidates/{candidate}/kardexes', [CandidateKardexController::class, 'show']);
    Route::delete('candidates/{candidate}/kardexes', [CandidateKardexController::class, 'destroy']);

    Route::apiResources([
        'candidates'             => CandidateController::class,
        'candidate_locations'    => CandidateLocationController::class,
        'medications'            => MedicationController::class,
        'contacts'               => ContactController::class,
        'addresses'              => AddressController::class,
        'programs'               => ProgramController::class,
        'appointments'           => AppointmentController::class,
        'interviews'             => InterviewController::class,
        'brain_levels'           => BrainLevelController::class,
        'brain_functions'        => BrainFunctionController::class,
        'brain_function_ranks'   => BrainFunctionRankController::class,
        'interview_questions'    => InterviewQuestionController::class,
        'work_areas'             => WorkAreaController::class,
        'roles'                  => RoleController::class,
        'users'                  => UserController::class,
        'sponsors'               => SponsorController::class,
        'sponsorships'           => SponsorshipController::class,
        'kardexes'               => KardexController::class,
        'dashboard-slides'       => DashboardSlideController::class,
        'payments'               => PaymentController::class,
        'groups'                 => GroupController::class,
        'plans'                  => PlanController::class,
        'rides'                  => RideController::class,
        'equinetherapy_rides'    => EquineRidesController::class,
        'activities'             => ActivityController::class,
        'plan_categories'        => PlanCategoryController::class,
        'activity_categories'    => ActivityCategoryController::class,
        'plan_types'             => PlanTypeController::class,
        'candidate_statuses'     => CandidateStatusController::class,
        'issues'                 => IssueController::class,
        'family_members'         => FamilyMemberController::class,
        'socioeconomic_profiles' => SocioeconomicProfileController::class,
        'medical_records'        => MedicalRecordsController::class,
        'raffles'                => RaffleController::class,
        'raffle_sellers'         => RaffleSellerController::class,
        'raffle_tickets'         => RaffleTicketController::class,
    ]);

    Route::post('raffles/{raffle}/assignTickets', [RaffleController::class, 'assignTickets']);
    Route::get('raffles/{raffle}/startsAt', [RaffleController::class, 'startsAt']);
    Route::post('raffles/{raffle}/set-winner', [RaffleController::class, 'setWinner']);
    Route::get('raffles/{raffle}/export', [RaffleController::class, 'export']);
    Route::post('raffles/{raffle}/live-discard', [RaffleController::class, 'toggleTicketDiscard']);

    Route::get('groups/options', [GroupController::class, 'options']);

    Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::put('attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');

    Route::get('attendances/candidates', [AttendanceController::class, 'candidates'])->name('attendances.candidates');
    Route::get('payments/{candidate}/export', [PaymentController::class, 'export']);
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'printReceipt']);

    Route::put('candidatestatuses/{candidate}', [CandidateStatusUpdateController::class, 'update']);

    Route::get('personal', function(Request $request){
        $request->validate(['area'=>'required']);
        $users = User::whereWorkAreaId($request->area)->get();
        return response()->json(['data' => $users]);
    });

    Route::get('evaluators', fn () => EvaluatorResource::collection( User::role('evaluator')->orderBy('name')->get() ));

    Route::post('contacts/validate', [ContactController::class, 'validate']);

    Route::get('evaluation_fields', function(Request $request){
        $data = ['candidate_id' => $request->candidate_id, 'signed_at' => null];
        $evaluationA = Evaluation::firstOrCreate($data, $data);
        $evaluationB = Evaluation::whereCandidateId($request->candidate_id)->whereNotNull('signed_at')->latest()->first();
        return response()->json(['data' => [
            'a' => new EvaluationFields($evaluationA),
            'b' => $evaluationB ? new EvaluationFields($evaluationB) : null
        ]]);
    });

    Route::post('dashboard-slides/reorder', [DashboardSlideController::class, 'reorder']);

    Route::put('candidates/{candidate}/admission', [CandidateController::class, 'admission']);
    Route::put('candidates/{candidate}/review', [CandidateController::class, 'review']);
    Route::get('beneficiaries', [BeneficiaryController::class, 'index']);
    Route::get('beneficiaries/reports', [BeneficiaryController::class, 'reports']);
    Route::get('beneficiaries/{candidate}', [BeneficiaryController::class, 'show']);
    Route::put('beneficiaries/{candidate}/equinetherapy', [BeneficiaryController::class, 'updateEquineTherapyPermissions']);

    Route::get('medication_logs/{candidate}', [MedicationLogController::class, 'index']);
    Route::post('medication_logs/{medication}', [MedicationLogController::class, 'store']);

    Route::apiResource('personal_programs', PersonalProgramController::class, ['parameters' => ['personal_programs' => 'plan']]);
    Route::post('personal_programs/{plan}/copy', [PersonalProgramController::class, 'copy']);

    // Status history y reingreso
    Route::post('beneficiaries/{candidate}/status', [BeneficiaryController::class, 'changeStatus']);
    Route::post('beneficiaries/{candidate}/reingreso', [BeneficiaryController::class, 'reingreso']);
    Route::delete('media/{media}', [MediaController::class, 'destroy']);

    Route::apiResource('activity_daily_scores', ActivityDailyScoreController::class)->only('index', 'store');

    Route::get('beneficiaries/{candidate}/reports/daily', [BeneficiaryScoreReportController::class, 'daily']);
    Route::get('beneficiaries/{candidate}/reports/monthly', [BeneficiaryScoreReportController::class, 'monthly']);
    Route::get('beneficiaries/{candidate}/individual', [BeneficiaryIndividualReportController::class, 'index']);
    Route::get('beneficiaries/{candidate}/scores', [BeneficiaryIndividualReportController::class, 'scores']);

    Route::get('reports/attendances', [AttendanceReportController::class, 'index']);
    Route::get('reports/general', [GeneralReportController::class, 'index']);
    Route::get('reports/excecutive', [ExcecutiveReportController::class, 'index']);
    Route::get('reports/rides', [RideReportController::class, 'rubio']);

    // Export routes for reports
    Route::get('reports/general/export', [GeneralReportController::class, 'export']);
    Route::get('reports/attendances/export', [AttendanceReportController::class, 'export']);
    Route::get('reports/excecutive/export', [ExcecutiveReportController::class, 'export']);
    Route::get('reports/attendances/daily/export', [BeneficiaryAttendanceReportController::class, 'export']);
    Route::get('beneficiaries/{candidate}/individual/export', [BeneficiaryIndividualReportController::class, 'export']);
    Route::get('reports/rides/export', [RideReportController::class, 'export']);

    Route::get('reports/scores', [ScoreReportController::class, 'index']);
    Route::get('reports/attendances/daily', [BeneficiaryAttendanceReportController::class, 'daily']);

    Route::get('beneficiaries/{candidate}/reports/export', [BeneficiaryScoreReportController::class, 'export']);
    Route::get('beneficiaries/{candidate}/reports/exportMonthly', [BeneficiaryScoreReportController::class, 'exportMonthly']);

    Route::post('attendances/daily', [DailyAttendanceController::class, 'store']);

    Route::get('candidate_status_logs', function(Request $request){
        $start = $request->start_date;
        $end   = $request->end_date;
        $candidateId = $request->candidate_id;

        $data = CandidateStatusLog::with([
            'candidate' => fn($q)=>$q->fullName(),
        ])
        ->with('author')
        ->byBeneficiary($candidateId)
        ->whereBetween('created_at', [$start, $end])
        ->get();

        return response()->json(compact('data'));
    });

    Route::get('brain_function_specs', function(Request $request){
        $data = DB::table('brain_function_specs')
        ->where('brain_function_id', $request->brain_function_id)
        ->where('brain_level_id', $request->brain_level_id)
        ->first();

        return response()->json(compact('data'));
    });

    Route::post('beneficiaries/{candidate}/carta', function(Candidate $candidate, Request $request){
        $program_price = $candidate->program->price;
        $cuota_padrinos             = $candidate->getQuotaAmount('sponsor');
        $cuota_padres               = $candidate->getQuotaAmount('parent');
        $cuota_enlac                = $program_price - $cuota_padres - $cuota_padrinos;
        $cuota_padres_porcentaje    = number_format(($cuota_padres   / $program_price) * 100, 2);
        $cuota_enlac_porcentaje     = number_format(($cuota_enlac    / $program_price) * 100, 2);
        $cuota_padrinos_porcentaje  = number_format(($cuota_padrinos / $program_price) * 100, 2);
        $destinatario               = Contact::findOrFail($request->contact_id);
        $destinatario               = $destinatario->full_name;

        $data = [
            'fecha'                         => Carbon::now()->translatedFormat('d \d\e F \d\e Y'),
            'destinatario'                  => $destinatario ,
            'periodo'                       => $request->periodo ,
            'beneficiario'                  => $candidate->full_name,
            'programa'                      => $candidate->program->name,
            'costo_mensual'                 => $candidate->program->currentPrice,
            'cuota_enlac'                   => $cuota_enlac,
            'cuota_enlac_porcentaje'        => $cuota_enlac_porcentaje,
            'cuota_padres'                  => $cuota_padres,
            'cuota_padres_porcentaje'       => $cuota_padres_porcentaje,
            'cuota_padrinos'                => $cuota_padrinos,
            'cuota_padrinos_porcentaje'     => $cuota_padrinos_porcentaje
        ];

        $pdf = App::make('dompdf.wrapper');
        $pdf = $pdf->loadView('pdf.carta', $data);

        return $pdf->download('carta.pdf');
    });

    Route::get('/donors/search-all', [DonorController::class, 'searchDonorsAndSponsors']);
    Route::get('donors/export', [DonorController::class, 'export']);
    Route::post('/donors/{donor}/toggle-status', [DonorController::class, 'toggleStatus']);
    Route::apiResource('donors', DonorController::class);

    Route::apiResource('fiscal-records', DonorFiscalRecordController::class);
    Route::apiResource('radiomarathon-keys', RadiomarathonKeyController::class);

    Route::get('/procuration-activities/types', [ProcurationActivityController::class, 'types']);
    Route::get('/procuration-activities', [ProcurationActivityController::class, 'index']);
    Route::post('/procuration-activities', [ProcurationActivityController::class, 'store']);
    Route::put('/procuration-activities/{id}', [ProcurationActivityController::class, 'update']);
    Route::get('/procuration-activities/{procuration_activity}', [ProcurationActivityController::class, 'show']);

    Route::post('/donations', [DonationController::class, 'store']);
    Route::get('/donations', [DonationController::class, 'index']);
    Route::post('donations/print', [DonationController::class, 'storeAndPrint']);
    Route::post('donations/store-and-print', [DonationController::class, 'storeAndPrint']);
    Route::post('donations/store-and-print-radiomarathon', [DonationController::class, 'storeAndPrintRadiomarathon']);
    Route::post('radiomarathon-calls/print', [RadiomarathonCallController::class, 'storeAndPrint']);
    Route::put('donations/{donation}/update-radiomarathon', [DonationController::class, 'updateRadiomarathon']);
    Route::get('/reports/donations/export', [DonationReportController::class, 'export']);
    Route::get('donations/export', DonationExportController::class);
    Route::post('donations/{donation}/cancel', [DonationController::class, 'cancel']);
    Route::get('donations/donor/{donorId}', [DonationController::class, 'getLinesByDonor']);
    Route::get('/reports/donations', [DonationReportController::class, 'index']);

    Route::apiResource('capacitations', CapacitationController::class);
    Route::apiResource('donor-gratitudes', DonorGratitudeController::class);
    Route::apiResource('donor-visits', DonorVisitController::class);
    Route::apiResource('donor-shipments', DonorShipmentController::class);
    Route::get('/reports/visits', [VisitReportController::class, 'index']);

    Route::get('/reports/visits/export', [VisitReportController::class, 'export']);

    Route::apiResource('program_prices', ProgramPriceController::class)->only(['store', 'update', 'index']);
    Route::apiResource('parent-quota-updates', ParentQuotaUpdateController::class)->only(['store', 'index']);
    Route::apiResource('payment-promises', PaymentPromiseController::class);
    Route::apiResource('boteo-published-amounts', BoteoPublishedAmountController::class);

    Route::get('radiomarathon/{procuration_activity}/donors', function(Request $request, ProcurationActivity $procurationActivity){
        $data = Donor::whereJsonContains('prospect_for', 'Radiomaratón')
        ->with([
            'payment_promises' => function($query) use ($procurationActivity) {
                $query->where('procuration_activity_id', $procurationActivity->id);
            },
            'donations' => function($query) use ($procurationActivity) {
                $query->where('procuration_activity_id', $procurationActivity->id)
                    ->where('source', 'prospecto')
                    ->whereNull('cancelled_at')
                    ->latest();
            }
        ])
        ->withSum([
            'payment_promises' => fn ($query) => $query->where('procuration_activity_id', $procurationActivity->id)
        ], 'amount')
        ->withSum([
            'donations' => function ($query) use ($procurationActivity) {
                $query
                ->where('procuration_activity_id', $procurationActivity->id)
                ->where('source', 'prospecto')
                ->whereNull('cancelled_at');
            }
        ], 'amount')
        ->get();

        return DonorResource::collection($data);
    });

    Route::get('radiomarathon/{procuration_activity}/boteos', function(Request $request, ProcurationActivity $procurationActivity){
        $data = Donation::where('procuration_activity_id', $procurationActivity->id)
        ->where('source', 'boteo')
        ->with(['donor', 'radiomarathonKey'])
        ->latest()
        ->get();

        return response()->json(compact('data'));
    });

    Route::get('radiomarathon/{procuration_activity}/others', function(Request $request, ProcurationActivity $procurationActivity){
        $data = Donation::where('procuration_activity_id', $procurationActivity->id)
        ->whereNotIn('source', ['prospecto', 'boteo'])
        ->whereNull('cancelled_at')
        ->with('donor')
        ->latest()
        ->get();

        return response()->json(compact('data'));
    });

    Route::apiResource('radiomarathon-calls', RadiomarathonCallController::class);
    /* Route::get('radiomarathon/{procuration_activity}/all', function(Request $request, ProcurationActivity $procurationActivity){
        $procurationActivityId = $procurationActivity->id;

        $results = Donation::query()
            ->leftJoin('payment_promises', function ($join) use ($procurationActivityId) {
                $join->on('donations.donor_id', '=', 'payment_promises.donor_id')
                    ->where('payment_promises.procuration_activity_id', '=', $procurationActivityId);
            })
            ->leftJoin('donors', 'donors.id', '=', 'donations.donor_id')
            ->where('donations.procuration_activity_id', $procurationActivityId)
            ->select(
                'donors.company_name',
                'donations.source',
                'donations.donor_id',
                'payment_promises.amount as promised_amount',
                DB::raw("COALESCE(CONCAT_WS(' ', donors.first_name, donors.last_name, donors.second_last_name), donations.donor_name) as donor_name"),
                DB::raw('SUM(donations.amount) as total_donated'),
                DB::raw("CASE
                    WHEN SUM(donations.amount) >= payment_promises.amount THEN 'total'
                    ELSE 'parcial'
                END as status")
            )
            ->groupBy(
                'donations.source',
                'donations.donor_id',
                'donations.donor_name',
                'payment_promises.amount',
                'company_name'
            )
            ->get();

            return response()->json(['data'=>$results]);
    }); */

    Route::get('radiomarathon/{procuration_activity}/all', [RadiomarathonController::class, 'allDonations']);

    // Consultar métricas y último donativo para el Stream
    Route::get('radiomarathon/{procuration_activity}/stream', function(ProcurationActivity $procurationActivity) {
        $boteo = BoteoPublishedAmount::whereProcurationActivityId($procurationActivity->id)->sum('amount');

        // Prospectos publicados: MXN -> amount | USD -> equivalent_amount_mxn
        $promises = PaymentPromise::whereProcurationActivityId($procurationActivity->id)
            ->whereNotNull('published_at')
            ->sum(DB::raw("CASE WHEN currency = 'USD' THEN COALESCE(equivalent_amount_mxn, 0) ELSE COALESCE(amount, 0) END"));

        // Donativos Varios: MXN -> amount | USD -> equivalent_amount_mxn
        $others = Donation::whereProcurationActivityId($procurationActivity->id)
            ->whereNotIn('source', ['prospecto', 'boteo'])
            ->whereNull('cancelled_at')
            ->sum(DB::raw("CASE WHEN currency = 'USD' THEN COALESCE(equivalent_amount_mxn, 0) ELSE COALESCE(amount, 0) END"));

        $latest = Cache::get("radiomarathon_{$procurationActivity->id}_latest_stream");

        return response()->json([
            'data'   => (float) ($boteo + $promises + $others),
            'target' => (float) ($procurationActivity->goal_amount ?? 0),
            'latest' => $latest
        ]);
    });
    });

Route::get('public/raffles/{raffle}', function (\App\Models\Raffle $raffle) {
    $data = $raffle->load([
        'activity',
        'tickets' => function ($query) {
            $query->select('id', 'raffle_id', 'number', 'status')
                  ->orderBy('number', 'asc');
        }
    ]);
    return response()->json(compact('data'));
});

Route::get('public/raffles/{raffle}/stream-state', [RaffleController::class, 'getStreamState']);
