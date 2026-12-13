<?php

namespace App\Http\Controllers\AccountingReports;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Party;
use App\Services\JournalEntryService;
use Illuminate\Http\Request;

class PartyBalanceController extends Controller
{
    public function __construct(
        protected JournalEntryService $journalEntryService
    )
    {
        $this->middleware('permission:accounting_reports.party_balance')->only(['index', 'pdf']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $showZeroBalance = $request->has('showZeroBalance');
        $data = $this->getFilteredPartyBalances($request, $showZeroBalance);

        return view('accounting_reports.party_balances.index', [
            'title' => 'Party Balance Report',
            'data' => $data,
            'showZeroBalance' => $showZeroBalance,
            'city_id' => $request->input('city_id', null),
            'sort_by' => $request->input('sort_by', ''),
        ]);
    }

    public function pdf(Request $request)
    {

        $showZeroBalance = $request->has('showZeroBalance');
        $data = $this->getFilteredPartyBalances($request, $showZeroBalance);
        $city = $request->city_id != null ? City::find($request->city_id) : 'All Cities';


        return view('accounting_reports.party_balances.pdf', [
            'title' => 'Party Balance Report',
            'data' => $data,
            'showZeroBalance' => $showZeroBalance,
            'city' => $city,
        ]);
    }

    private function getFilteredPartyBalances(Request $request, bool $showZeroBalance)
    {
        $data = Party::with('city:id,name')
            ->visibleTo(auth()->user())
            ->when($request->filled('city_id'), function ($query) use ($request) {
                $query->where('city_id', $request->city_id);
            })
            ->withSum('ledgers as total_debit', 'debit')
            ->withSum('ledgers as total_credit', 'credit')
            ->get();

        $data->each(function ($party) use ($request) {
            $totalDebit = $party->total_debit ?? 0;
            $totalCredit = $party->total_credit ?? 0;
            
            $party->balance = $totalCredit - $totalDebit;

            $party->city_name = $party->city->name ?? '';
        });

        if (! $showZeroBalance) {
            $data = $data->filter(function ($row) {
                return $row->balance != 0;
            })->values();
        }

        // Sort by City → Name (radio button filter)
        if ($request->input('sort_by') === 'city_name') {
            $data = $data->sortBy([
                ['city_name', 'asc'],
                ['full_name', 'asc'],
            ])->values();
        }

        // Apply DataTables client-side sorting if present
        if ($request->filled('dt_sort_col') && $request->filled('dt_sort_dir')) {
            $colIndex = $request->dt_sort_col;
            $dir = $request->dt_sort_dir;

            // Whitelist of columns based on DataTables index
            // (add 1 to every index after 'code' when the Sensitivity column is shown again)
            $columnsMap = [
                0 => 'code',
                1 => 'full_name',
                2 => 'city_name',
                4 => 'total_credit',
                5 => 'total_debit',
                6 => 'balance',
            ];

            if (array_key_exists($colIndex, $columnsMap)) {
                $sortField = $columnsMap[$colIndex];
                
                // $data is a collection here, so we sort it
                if ($dir === 'desc') {
                    $data = $data->sortByDesc($sortField)->values();
                } else {
                    $data = $data->sortBy($sortField)->values();
                }
            }
        }

        return $data;
    }
    

}
