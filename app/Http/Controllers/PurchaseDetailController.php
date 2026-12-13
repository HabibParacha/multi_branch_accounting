<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseDetailRequest;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PurchaseDetailController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchases.view')->only(['index', 'show']);
        $this->middleware('permission:purchases.create')->only(['create', 'store']);
        $this->middleware('permission:purchases.update')->only(['edit', 'update']);
        $this->middleware('permission:purchases.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       
        
        
        try {

            $request->validate([
                'purchase_id' => 'required|exists:purchases,id',
            ]);

            $purchase = Purchase::with('marka')->findOrFail($request->purchase_id);

            if ($request->ajax()) {
                $purchase_id = $request->purchase_id;

                $data = PurchaseDetail::query()
                    ->where('purchase_id', $purchase_id);

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        return '
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary edit-detail" data-id="' . $row->id . '">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-detail" data-id="' . $row->id . '">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            return view('purchases.details.index', compact('purchase'));
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'An error occurred while fetching data: ' . $e->getMessage()
            ], 500);
        }
        
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PurchaseDetailRequest $request)
    {
        $data = $request->validated();
        
        $data['expected_wgt']   = $data['purchased_qty'] * $data['wgt_per_unit'];
        $data['received_wgt']   = $data['expected_wgt'] - $data['shortage_wgt'];
        $data['sold_qty']       = 0;
        $data['balance_qty']  = $data['purchased_qty'] - $data['sold_qty'];
        $data['rate_basis']     = 'per_wgt';
        $data['amount']         = $data['rate'] * $data['received_wgt']; 

       
        $detail = PurchaseDetail::create($data);

        //recalculate all totals of purchase table
        $detail->purchase->syncTotal();

        return response()->json([
            'message' => 'Purchase detail saved successfully.',
            'data' => $detail,
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(PurchaseDetail $purchaseDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseDetail $purchaseDetail)
    {
        return response()->json([
            'data' => $purchaseDetail,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PurchaseDetailRequest $request, PurchaseDetail $purchaseDetail)
    {
        $data = $request->validated();
        
        $data['expected_wgt']   = $data['purchased_qty'] * $data['wgt_per_unit'];
        $data['received_wgt']   = $data['expected_wgt'] - $data['shortage_wgt'];
        $data['sold_qty']       = $purchaseDetail->sold_qty;
        $data['balance_qty']  = $data['purchased_qty'] - $data['sold_qty'];
        $data['rate_basis']     = 'per_wgt';
        $data['amount']         = $data['rate'] * $data['received_wgt']; 
        
        $purchaseDetail->update($data);
        
        //recalculate all totals of purchase table
        $purchaseDetail->purchase->syncTotal();

        return response()->json([
            'message' => 'Purchase detail updated successfully.',
            'data' => $purchaseDetail,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseDetail $purchaseDetail)
    {
        if($purchaseDetail->sold_qty > 0 ){
            return response()->json([
                'status' => 'error',
                'message' => 'Purchase detail already sold.',
            ], 400);
        }

        $purchaseDetail->delete();
        //recalculate all totals of purchase table
        $purchaseDetail->purchase->syncTotal();

        return response()->json([
            'message' => 'Purchase detail deleted successfully.',
        ]);
    }
}
