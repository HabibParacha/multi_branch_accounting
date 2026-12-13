<?php

namespace App\Http\Controllers\AccountingReports;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Party;
use Illuminate\Http\Request;

class SupplierBalanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:accounting_reports.supplier_balance')->only(['index', 'pdf']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $showZeroBalance = $request->has('showZeroBalance');
        $data = $this->getFilteredPartyBalances($request, $showZeroBalance);

        return view('accounting_reports.supplier_balances.index', [
            'title' => 'Supplier Balance Report',
            'data' => $data,
            'showZeroBalance' => $showZeroBalance,
            'city_id' => $request->input('city_id', null),
        ]);
    }

    public function pdf(Request $request)
    {

        $showZeroBalance = $request->has('showZeroBalance');
        $data = $this->getFilteredPartyBalances($request, $showZeroBalance);
        $city = $request->city_id != null ? City::find($request->city_id) : 'All Cities';


        return view('accounting_reports.supplier_balances.pdf', [
            'title' => 'Supplier Balance Report',
            'data' => $data,
            'showZeroBalance' => $showZeroBalance,
            'city' => $city,
        ]);
    }

    private function getFilteredPartyBalances(Request $request, bool $showZeroBalance)
    {
        $data = Party::suppliers()
            ->with('city:id,name')
            ->when($request->filled('city_id'), function ($query) use ($request) {
                $query->where('city_id', $request->city_id);
            })
            
            ->withSum('ledgers as total_debit', 'debit')
            ->withSum('ledgers as total_credit', 'credit')
            ->orderBy('code')
            ->get();

        $data->each(function ($party) use ($request) {
            $totalDebit = $party->total_debit ?? 0;
            $totalCredit = $party->otal_credit ?? 0;
            
            $party->balance = $totalCredit - $totalDebit;

            $party->city_name = $party->city->name ?? '';
        });

        if (! $showZeroBalance) {
            $data = $data->filter(function ($row) {
                return $row->balance != 0;
            })->values();
        }

        if ($request->filled('city_sort')) {
            $data = $request->city_sort === 'desc'
                ? $data->sortByDesc('city_name')
                : $data->sortBy('city_name');
        }

        return $data;
    }
    
   
}
