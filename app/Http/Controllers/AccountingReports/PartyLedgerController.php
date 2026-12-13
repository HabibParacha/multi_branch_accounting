<?php

namespace App\Http\Controllers\AccountingReports;

use App\Http\Controllers\Controller;
use App\Models\Party;
use App\Services\JournalEntryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PartyLedgerController extends Controller
{

    public function __construct(
        protected JournalEntryService $journalEntryService
    )
    {
        $this->middleware('permission:accounting_reports.party_ledger')->only(['index', 'pdf']);
    }


    public function index(Request $request)
    {
        $validated = $request->validate($this->rules());

        $partyId = $request->party_id;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $parties = Party::visibleTo(auth()->user())->orderBy('full_name')->get();
        $data = [];
        $openingBalance = 0;
        $party1 = collect();
        $qrCode = '';
        $fileName = 'Party Ledger';

        if($partyId) {
            $party1 = Party::findOrFail($partyId);
            $fileName = $party1->full_name.' Ledger';
            $openingBalance = $this->journalEntryService->calculatePartyOpeningBalance($partyId, $startDate);
            $data = $this->journalEntryService->getPartyLedger($partyId, $startDate, $endDate);
            [$qrCode, $url] = $this->generateQrCode($partyId,$startDate, $endDate);

            $startDate = $data->first()?->date;
            $endDate = $data->last()?->date;
        }

        $viewName = $request->has('iframe') 
            ? 'accounting_reports.party_ledgers.iframe_index' 
            : 'accounting_reports.party_ledgers.index';

        return view($viewName, [
            'title' => 'Party Ledger',
            'parties' => $parties,
            'party1' => $party1,
            'fileName' => $fileName,
            'openingBalance' => $openingBalance,
            'data' => $data,
            'qrCode' => $qrCode,
            'url' => $url ?? null,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

   

    public function pdf(Request $request)
    {    
       $validated = $request->validate($this->rules());
    
        $partyId = $validated['party_id'] ?? null;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $party = Party::findOrFail($partyId);
        $openingBalance = $this->journalEntryService->calculatePartyOpeningBalance($partyId, $startDate);
        $data = $this->journalEntryService->getPartyLedger($partyId, $startDate, $endDate);
        

        return view('accounting_reports.party_ledgers.pdf', [
            'title' => 'Party Ledger',   
            'party' => $party,
            'openingBalance' => $openingBalance,
            'data' => $data,
            'fromDate' => date('d-m-Y', strtotime($startDate)),
            'toDate' => date('d-m-Y', strtotime($endDate)),
        ]);
    }

    

    public function downloadVialink(Request $request)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired link.');
        }

        $data = json_decode(
            Crypt::decryptString($request->data),
            true
        );

        $validated = Validator::make($data, $this->rules())->validate();

        $partyId = $validated['party_id'] ?? null;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $party2 = Party::find($partyId);
        $openingBalance = $this->journalEntryService->calculatePartyOpeningBalance($partyId,$startDate);
        $data = $this->journalEntryService->getPartyLedger($partyId,$startDate, $endDate);


        $pdf = Pdf::loadView('accounting_reports.party_ledgers.dom_pdf', [
            'title' => 'Party Ledger',
            'party2' => $party2,
            'openingBalance' => $openingBalance,
            'data' => $data,
            'fromDate' => \Carbon\Carbon::parse($validated['start_date'])->format('d-m-Y'),
            'toDate' => \Carbon\Carbon::parse($validated['end_date'])->format('d-m-Y'),
        ]);

        $filename = 'Party-Ledger-' . $party2->full_name . '-' . now()->format('d-m-Y') . '.pdf';
        return $pdf->download($filename);

    }


    private function generateQrCode($partyId, $startDate, $endDate)
    {
        $payload = Crypt::encryptString(json_encode([
            'party_id'   => $partyId,
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]));

        $url = URL::temporarySignedRoute(
            'party-ledger.download-via-link',
            now()->addMinutes(10),
            [
                'data' => $payload,
            ]
        );

        return [
                QrCode::size(100)->generate($url), 
                $url
            ];
    }

    private function rules(): array
    {
        return [
            'party_id' => [
                'nullable',
                Rule::exists('parties', 'id')->when(
                    auth()->user()?->currentBranchId(),
                    fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
                ),
            ],

            'start_date' => [
                'nullable',
                'date',
                'before_or_equal:end_date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ];
    }


}