<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Marka;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LotInventoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            $data = PurchaseDetail::with('purchase.marka')
                ->when($request->marka_id, fn($q) =>
                    $q->whereHas('purchase', fn($q2) =>
                        $q2->where('marka_id', $request->marka_id)
                    )
                )
                ->when(
                    ($request->input('availability', 'available')) === 'available',
                    fn($q) => $q->where('balance_qty', '>', 0)
                )
                ->when(
                    ($request->input('availability', 'available')) === 'sold_out',
                    fn($q) => $q->where('balance_qty', '=', 0)
                )
                ->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('marka_name', fn($row) => $row->purchase->marka->name ?? '-')
                ->addColumn('purchase_date', fn($row) => $row->purchase->purchase_date ?? '-')
                ->addColumn('balance_status', function ($row) {
                    if ($row->balance_qty <= 0) {
                        return '<span class="mdi mdi-close-circle text-danger"></span>';
                    }
                    return '<span class="mdi mdi-check-circle text-success"></span>';
                })
                ->rawColumns(['balance_status'])
                ->make(true);
        }

        $markas = Marka::active()->orderBy('name')->get();

        return view('reports.lot-inventory', compact('markas'));
    }
}

