<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\PurchaseDetail;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\InvoiceRequest;

class InvoiceService
{
    /**
     * Create or update an invoice.
     *
     * @param InvoiceRequest $request
     * @param int|null $id
     * @return Invoice
     */
    public function createOrUpdateInvoice(InvoiceRequest $request, $id = null)
    {
        return DB::transaction(function () use ($request, $id) {
            
            $data = [
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'due_days' => $request->due_days,
                'party_id' => $request->party_id,
                'broker_name' => $request->broker_name,
                'delivery_point' => $request->delivery_point,
                'brokerage' => $request->brokerage ?? 0,
                'cartage' => $request->cartage ?? 0,
                'weighing_charges' => $request->weighing_charges ?? 0,
                'plus_description' => $request->plus_description,
                'plus_amount' => $request->plus_amount ?? 0,
                'minus_description' => $request->minus_description,
                'minus_amount' => $request->minus_amount ?? 0,
                'remarks' => $request->remarks,
            ];
            
            if ($id) {
                $invoice = Invoice::findOrFail($id);
                $invoice->update($data);
            } else {
                $invoice = Invoice::create($data);
            }

            return $invoice;
        });
    }

   
    /**
     * Prepare data for an InvoiceDetail record.
     */
    public function createInvoiceDetails(Invoice $invoice, $request)
    {
        return DB::transaction(function () use ($invoice, $request) { 
            $data = [];
            foreach ($request->details as $detail) {

                $wgt_per_unit = $detail['wgt_per_unit'] ?? 0;
                $sold_qty     = $detail['sold_qty'] ?? 0;
                $shortage_wgt = $detail['shortage_wgt'] ?? 0;
                $rate         = $detail['rate'] ?? 0;


                $expected_wgt = $wgt_per_unit * $sold_qty;
                $sold_wgt = $expected_wgt - $shortage_wgt;
                $amount = $sold_wgt * $rate;

                $data[] = [

                    'invoice_id' => $invoice->id,
                    'purchase_detail_id' => $detail['purchase_detail_id'],
                    'sold_wgt' => $sold_wgt,
                    'wgt_per_unit' => $wgt_per_unit,
                    'expected_wgt' => $expected_wgt,
                    'shortage_wgt' => $shortage_wgt,
                    'sold_qty' => $sold_qty,
                    'rate_basis' => 'per_wgt',
                    'rate' => $rate,
                    'amount' => $amount,
                ];
            }
            InvoiceDetail::insert($data);
        });
    }

    public function deductInventory($request)
    {
        foreach ($request->details as $detail) {

            $qty = $detail['sold_qty'];

            $purchaseDetail = PurchaseDetail::where('id',$detail['purchase_detail_id'])->lockForUpdate()->firstOrFail();

            if ($purchaseDetail->balance_qty < $qty) {
                throw new \Exception(
                    "Insufficient stock for lot: {$purchaseDetail->lot_no}"
                );
            }

            $purchaseDetail->update([
                'sold_qty' => $purchaseDetail->sold_qty + $qty,
                'balance_qty' => $purchaseDetail->balance_qty - $qty,
            ]);
        }
    }


    /**
     * Refund the inventory quantities for an existing invoice before updating.
     */
    public function restoreInventory(Invoice $invoice)
    {
        foreach ($invoice->details as $detail) {

            $qty = $detail->sold_qty;

            $purchaseDetail = PurchaseDetail::where('id',$detail->purchase_detail_id)->lockForUpdate()->firstOrFail();

            if ($purchaseDetail->sold_qty < $qty) {
                throw new \Exception(
                    "Cannot restore inventory for lot {$purchaseDetail->lot_no}: " .
                    "restored quantity is greater than sold quantity."
                );
            }

            $purchaseDetail->update([
                'sold_qty' => $purchaseDetail->sold_qty - $qty,
                'balance_qty' => $purchaseDetail->balance_qty + $qty,
            ]);
        }
    }


    public function syncPurchaseTotals($invoice_id)
    {
        $purchaseDetailsIds = InvoiceDetail::where('invoice_id', $invoice_id)
            ->pluck('purchase_detail_id')
            ->unique();

        $purchaseIds = PurchaseDetail::whereIn('id', $purchaseDetailsIds)
            ->pluck('purchase_id')
            ->unique();

        Purchase::whereIn('id', $purchaseIds)
            ->get()
            ->each
            ->syncTotal();
    }

}
