<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Party;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use App\Http\Requests\InvoiceRequest;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $invoiceService)
    {
        $this->middleware('permission:invoices.view')->only(['index', 'show']);
        $this->middleware('permission:invoices.create')->only(['create', 'store']);
        $this->middleware('permission:invoices.update')->only(['edit', 'update']);
        $this->middleware('permission:invoices.delete')->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $invoices = Invoice::with('party')
                ->visibleTo(auth()->user())
                ->when($request->start_date, fn($q) =>
                    $q->whereDate('invoice_date', '>=', $request->start_date)
                )
                ->when($request->end_date, fn($q) =>
                    $q->whereDate('invoice_date', '<=', $request->end_date)
                )
                ->when($request->party_id, fn($q) =>
                    $q->where('party_id', $request->party_id)
                )
                ->latest()
                ->get();

                

            return DataTables::of($invoices)
                ->addIndexColumn()
                ->addColumn('party_name', function ($row) {
                    return $row->party->full_name ?? 'N/A';
                })
                ->addColumn('action', function ($row) {
                    return view('invoices._actions', ['id' => $row->id])->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $parties = Party::visibleTo(auth()->user())->active()->orderBy('full_name')->get();

        return view('invoices.index', compact('parties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parties = Party::visibleTo(auth()->user())->active()->get();
        $purchaseDetails = PurchaseDetail::with('purchase.marka')
        ->where('balance_qty','>', 0)
        ->get()
        ->map(function($detail){
            return [
                'id' => $detail->id,
                'lot_no' => $detail->lot_no,
                'garden_name' => $detail->garden_name,
                'wgt_per_unit' => $detail->wgt_per_unit,
                'makra_name' => $detail->purchase->marka->name ?? '-', 
                'name' => $detail->lot_no .' - '.$detail->garden_name.' - '.$detail->purchase->marka->name ?? '-',
                'balance_qty' => $detail->balance_qty
            ];
        });

        $invoice = new Invoice();
        $invoice->invoice_date = date('Y-m-d');
        $invoice->due_days = 15;
        $invoice->due_date = date('Y-m-d', strtotime('+15 days'));

        return view('invoices.create', compact('invoice', 'parties','purchaseDetails'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request)
    {
        try {
            DB::beginTransaction();

            $invoice = $this->invoiceService->createOrUpdateInvoice($request);

            $this->invoiceService->createInvoiceDetails($invoice, $request);
            $this->invoiceService->deductInventory($request);
            $this->invoiceService->syncPurchaseTotals($invoice->id);

            $invoice->syncTotals();

            DB::commit();

            return $this->successResponse($invoice, 'Invoice created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['party', 'details.purchaseDetail.purchase.marka']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $invoice->load('details');

        $parties = Party::visibleTo(auth()->user())->active()->get();

        // Map of qty already sold in THIS invoice per purchase_detail_id
        // so we can add it back to balance_qty for display.
        // Example: lot has balance=10, this invoice sold 10 → user should see 20
        $soldInThisInvoice = $invoice->details->pluck('sold_qty', 'purchase_detail_id');

        $purchaseDetails = PurchaseDetail::with('purchase.marka')
            ->where(function ($q) use ($soldInThisInvoice) {
                $q->where('balance_qty', '>', 0)
                  ->orWhereIn('id', $soldInThisInvoice->keys());
            })
            ->get()
            ->map(function ($detail) use ($soldInThisInvoice) {
                $alreadySold    = (float) ($soldInThisInvoice->get($detail->id) ?? 0);
                $displayBalance = $detail->balance_qty + $alreadySold;

                return [
                    'id'          => $detail->id,
                    'lot_no'      => $detail->lot_no,
                    'garden_name' => $detail->garden_name,
                    'wgt_per_unit'=> $detail->wgt_per_unit,
                    'makra_name'  => $detail->purchase->marka->name ?? '-',
                    'name'        => $detail->lot_no . ' - ' . $detail->garden_name . ' - ' . ($detail->purchase->marka->name ?? '-'),
                    'balance_qty' => $displayBalance,
                ];
            });

        return view('invoices.edit', compact('invoice', 'parties', 'purchaseDetails'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        try {
            DB::beginTransaction();

            $invoice = $this->invoiceService->createOrUpdateInvoice($request, $invoice->id);
            
            // Refund old inventory quantities
            $this->invoiceService->restoreInventory($invoice);

            // Delete old details
            $invoice->details()->delete();

            // Insert new details
            $this->invoiceService->createInvoiceDetails($invoice, $request);

            // Deduct new inventory quantities
            $this->invoiceService->deductInventory($request);
            $this->invoiceService->syncPurchaseTotals($invoice->id);

            $invoice->syncTotals();

            DB::commit();

            return $this->successResponse($invoice, 'Invoice updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        try {
            DB::beginTransaction();
                $this->invoiceService->restoreInventory($invoice);
                $this->invoiceService->syncPurchaseTotals($invoice->id);
                $invoice->details()->delete();
                $invoice->delete();
            DB::commit();
            return $this->successResponse('Invoice deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
