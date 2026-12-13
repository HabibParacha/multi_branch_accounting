<?php

namespace App\Http\Controllers\AccountingReports;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerLedgerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:accounting_reports.customer_ledger')->only(['index', 'pdf']);
    }

    public function index(Request $request)
    {
        $request->validate([
            'party_id' => [
                'nullable',
                Rule::exists('parties', 'id')->when(
                    auth()->user()?->currentBranchId(),
                    fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
                ),
            ],

            'start_date' => [
                'required_with:party_id',
                'date',
                'before_or_equal:end_date',
            ],

            'end_date' => [
                'required_with:party_id',
                'date',
                'after_or_equal:start_date',
            ],
        ]);


        $parties = Party::customers()->get();
        $data = [];
        $openingBalance = 0;
        $party = collect();

        if($request->filled('party_id')) {

            $party = Party::customers()->find($request->party_id);
            $openingBalance = $this->getOpeningBalance($request->party_id, $request->start_date);
            $data = $this->getPartyLedger($request->party_id, $request->start_date, $request->end_date);
        }



        return view('accounting_reports.customer_ledgers.index', [
            'title' => 'Customer Ledger',
            'parties' => $parties,
            'party' => $party,
            'openingBalance' => $openingBalance,
            'data' => $data
        ]);
    }

    public function pdf(Request $request)
    {    
        $request->validate([
            'party_id' => [
                'nullable',
                Rule::exists('parties', 'id')->when(
                    auth()->user()?->currentBranchId(),
                    fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
                ),
            ],

            'start_date' => [
                'required_with:party_id',
                'date',
                'before_or_equal:end_date',
            ],

            'end_date' => [
                'required_with:party_id',
                'date',
                'after_or_equal:start_date',
            ],
        ]);
    
        $party_id = $request->party_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $party = Party::find($request->party_id);
        $openingBalance = $this->getOpeningBalance($request->party_id, $request->start_date);
        $data = $this->getPartyLedger($request->party_id, $request->start_date, $request->end_date);


        return view('accounting_reports.customer_ledgers.pdf', [
            'title' => 'Party Ledger',
            'party' => $party,
            'openingBalance' => $openingBalance,
            'data' => $data,
            'fromDate' => date('d-m-Y', strtotime($request->start_date)),
            'toDate' => date('d-m-Y', strtotime($request->end_date)),
        ]);



    }






    private function getOpeningBalance($party_id,$startDate)
    {
        return JournalEntry::query()
        ->where('party_id', $party_id)
        ->where('date','<',$startDate)
        ->selectRaw('COALESCE(SUM(debit),0) - COALESCE(SUM(credit),0) as opening_balance') 
        ->value('opening_balance');
    }

    private function getPartyLedger($party_id, $startDate, $endDate)
    {

        return JournalEntry::query()
            ->when($party_id, fn ($q) => $q->where('party_id', $party_id))
            ->when($startDate, fn ($q) => $q->whereDate('date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('date', '<=', $endDate))
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

}
