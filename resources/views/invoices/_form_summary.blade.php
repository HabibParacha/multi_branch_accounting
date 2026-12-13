<div class="table-responsive">
    <table class="table table-bordered table-sm align-middle mb-0" id="summary-table">
        <tbody>
            <tr>
                <td class="fw-semibold bg-light" width="45%">Total Bags (Qty)</td>
                <td width="25%"></td>
                <td width="30%" class="text-end">
                    <input type="text" class="form-control form-control-sm text-end border-0 bg-transparent fw-bold" id="summary-total-bags" readonly tabindex="-1" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="fw-semibold bg-light">Total Amount</td>
                <td></td>
                <td class="text-end">
                    <input type="text" class="form-control form-control-sm text-end border-0 bg-transparent fw-bold" id="summary-total-amount-val" readonly tabindex="-1" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="fw-semibold bg-light text-danger">Brokerage (-) <small class="text-muted">(per bag)</small></td>
                <td class="p-0"><input type="number" step="0.01" class="form-control form-control-sm border-0 summary-calc text-danger" name="brokerage" id="brokerage-rate" placeholder="Rate" value="{{ $invoice->brokerage }}"></td>
                <td class="text-end">
                    <input type="text" class="form-control form-control-sm text-end border-0 bg-transparent text-danger" id="brokerage-total" readonly tabindex="-1" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="fw-semibold bg-light text-success">Cartage (+) <small class="text-muted">(per bag)</small></td>
                <td class="p-0"><input type="number" step="0.01" class="form-control form-control-sm border-0 summary-calc text-success" name="cartage" id="cartage-rate" placeholder="Rate" value="{{ $invoice->cartage }}"></td>
                <td class="text-end">
                    <input type="text" class="form-control form-control-sm text-end border-0 bg-transparent text-success" id="cartage-total" readonly tabindex="-1" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="fw-semibold bg-light text-success">Weighing (+) <small class="text-muted">(per bag)</small></td>
                <td class="p-0"><input type="number" step="0.01" class="form-control form-control-sm border-0 summary-calc text-success" name="weighing_charges" id="weighing-rate" placeholder="Rate" value="{{ $invoice->weighing_charges }}"></td>
                <td class="text-end">
                    <input type="text" class="form-control form-control-sm text-end border-0 bg-transparent text-success" id="weighing-total" readonly tabindex="-1" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="p-0">
                    <input type="text" class="form-control form-control-sm border-0 text-success" name="plus_description" placeholder="Plus Description (+)" value="{{ $invoice->plus_description }}">
                </td>
                <td></td>
                <td class="p-0">
                    <input type="number" step="0.01" class="form-control form-control-sm text-end border-0 summary-calc text-success" name="plus_amount" id="plus-amount" value="{{ $invoice->plus_amount }}">
                </td>
            </tr>
            <tr>
                <td class="p-0">
                    <input type="text" class="form-control form-control-sm border-0 text-danger" name="minus_description" placeholder="Minus Description (-)" value="{{ $invoice->minus_description }}">
                </td>
                <td></td>
                <td class="p-0">
                    <input type="number" step="0.01" class="form-control form-control-sm text-end border-0 summary-calc text-danger" name="minus_amount" id="minus-amount" value="{{ $invoice->minus_amount }}">
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="table-info">
                <td colspan="2" class="fw-bold text-end">Net Amount:</td>
                <td class="fw-bold text-end text-primary" style="font-size: 1.1rem;" id="summary-net-amount">0.00</td>
            </tr>
        </tfoot>
    </table>
</div>
