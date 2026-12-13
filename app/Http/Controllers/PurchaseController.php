<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Marka;
use App\Models\Purchase;
use App\Models\Status;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PurchaseController extends Controller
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
            if ($request->ajax()) {
                $data = Purchase::with(['marka', 'status'])
                ->when($request->start_date, fn ($query) =>
                    $query->whereDate('purchase_date', '>=', $request->start_date)
                )
                ->when($request->end_date, fn ($query) =>
                    $query->whereDate('purchase_date', '<=', $request->end_date)
                )
                ->when($request->availability, function ($query, $availability) {
                    match ($availability) {
                        'available' => $query->where('total_balance_qty', '>', 0),
                        'sold_out'  => $query->where('total_balance_qty', '=', 0),
                        'both'      => $query,
                        default     => $query,
                    };
                })
                ->latest()
                ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('marka.name', function($row){
                        return $row->marka->name ?? '-';
                    })
                    ->addColumn('status.name', function($row){
                        return $row->status->name ?? '-';
                    })
                    ->addColumn('action', function ($row) {
                        return view('purchases._actions', [
                            'id' => $row->id
                        ])->render();
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            return view('purchases.index', [
                'title' => 'Purchase Invoices'
            ]);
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
        $markas = Marka::active()->get();
        $purchase = new Purchase;
        $statuses = Status::typePurchase()->get();

        return view('purchases.create', compact('markas', 'purchase', 'statuses'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PurchaseRequest $request)
    {
        $data = $request->validated();

        $data['total_purchased_qty'] = 0;
        $data['total_sold_qty'] = 0;
        $data['total_balance_qty'] = 0;

        $purchase = Purchase::create($data);

        // Save attachments using Spatie Media Library
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $purchase
                    ->addMedia($file)
                    ->preservingOriginal()
                    ->toMediaCollection('purchase');
            }
        }

        return redirect()->route('purchase-details.index', ['purchase_id' => $purchase->id])
            ->with('success', 'Purchase created successfully. You can now add details to the purchase.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['marka', 'details']);
        $timelines = $purchase->timelines()->with('createdBy')->orderByDesc('date')->orderByDesc('id')->get();
        $attachments = $purchase->getMedia('purchase');

        return view('purchases.show', compact('purchase', 'timelines', 'attachments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        $purchase->load('marka', 'status');
        $markas = Marka::active()->get();
        $statuses = Status::typePurchase()->get();
        $attachments = $purchase->getMedia('purchase');

        return view('purchases.edit', compact('purchase', 'markas', 'statuses', 'attachments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PurchaseRequest $request, Purchase $purchase)
    {
        $data = $request->validated();
        $purchase->update($data);

        // Save attachments using Spatie Media Library
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $purchase
                    ->addMedia($file)
                    ->preservingOriginal()
                    ->toMediaCollection('purchase');
            }
        }


        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        if($purchase->total_sold_qty > 0){
            return $this->errorResponse('Purchase cannot be deleted as it has been sold.', 400);
        }
        $purchase->details()->delete();
        $purchase->delete();
        return $this->successResponse('Purchase deleted successfully');
    }
}
