<div class="table-responsive">
    <table class="table table-bordered table-sm mb-0 align-middle" id="invoice-details-table">
        <thead>
            <tr class="table-info">
                <th style="width: 22%; min-width: 160px;">Lot No</th>
                <th style="width: 7%;  min-width: 70px;">Wgt/Unit</th>
                <th style="width: 8%;  min-width: 80px;">Bal Qty</th>
                <th style="width: 8%;  min-width: 80px;">Sold Qty</th>
                <th style="width: 9%;  min-width: 90px;">Exp Wgt</th>
                <th style="width: 9%;  min-width: 90px;">Shortage</th>
                <th style="width: 9%;  min-width: 90px;">Sold Wgt</th>
                <th style="width: 8%;  min-width: 80px;">Rate</th>
                <th style="width: 12%; min-width: 100px;">Amount</th>
                <th style="width: 5%;  min-width: 50px;" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->details ?? [] as $index => $detail)
                <tr data-index="{{ $index }}">
                    <td>
                        <select name="details[{{ $index }}][purchase_detail_id]"
                            class="form-control select2 calc-trigger item-select" style="width:100%" required>
                            <option value="">Select Lot No</option>
                            @foreach ($purchaseDetails as $pd)
                                <option data-wgt-per-unit="{{ $pd['wgt_per_unit'] ?? 0 }}"
                                    data-balance-qty="{{ $pd['balance_qty'] ?? 0 }}" data-lot-no="{{ $pd['lot_no'] }}"
                                    data-garden-name="{{ $pd['garden_name'] }}"
                                    data-makra-name="{{ $pd['makra_name'] }}" value="{{ $pd['id'] }}"
                                    @selected($detail->purchase_detail_id == $pd['id'])>
                                    {{ $pd['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                            name="details[{{ $index }}][wgt_per_unit]"
                            class="form-control border-0 bg-light text-end calc-trigger wgt-per-unit"
                            value="{{ $detail->wgt_per_unit }}" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control border-0 bg-light text-end balance-qty" readonly
                            tabindex="-1"
                            value="{{ optional(collect($purchaseDetails)->firstWhere('id', $detail->purchase_detail_id))['balance_qty'] ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                            name="details[{{ $index }}][sold_qty]"
                            class="form-control text-end calc-trigger sold-qty" value="{{ $detail->sold_qty }}"
                            required>
                    </td>
                    <td>
                        <input type="number" step="0.01"
                            class="form-control border-0 bg-light text-end expected-wgt"
                            value="{{ $detail->expected_wgt }}" readonly tabindex="-1">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                            name="details[{{ $index }}][shortage_wgt]"
                            class="form-control text-end calc-trigger shortage-wgt"
                            value="{{ $detail->shortage_wgt }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control border-0 bg-light text-end sold-wgt"
                            value="{{ $detail->sold_wgt }}" readonly tabindex="-1">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="details[{{ $index }}][rate]"
                            class="form-control text-end calc-trigger rate" value="{{ $detail->rate }}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control border-0 bg-light text-end row-amount"
                            value="{{ $detail->amount }}" readonly tabindex="-1">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Remove">
                            <i class="bx bx-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" class="text-end fw-semibold">Total Amount:</td>
                <td id="grand-total-amount" class="fw-bold">0.00</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>



@push('scripts')
    <script>
        $(document).ready(function() {
            let rowIndex = {{ $invoice->details ? $invoice->details->count() : 0 }};

            function addDetailRow() {
                let row = `
                <tr data-index="${rowIndex}">
                    <td>
                        <select name="details[${rowIndex}][purchase_detail_id]" 
                                class="form-control select2 calc-trigger item-select" style="width:100%" required>
                            <option value="">Select Lot No</option>
                            @foreach ($purchaseDetails as $pd)
                                <option 
                                    data-wgt-per-unit="{{ $pd['wgt_per_unit'] ?? 0 }}"
                                    data-balance-qty="{{ $pd['balance_qty'] ?? 0 }}"
                                    data-lot-no="{{ $pd['lot_no'] }}"
                                    data-garden-name="{{ $pd['garden_name'] }}"
                                    data-makra-name="{{ $pd['makra_name'] }}"
                                    value="{{ $pd['id'] }}">
                                        {{ $pd['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" 
                               name="details[${rowIndex}][wgt_per_unit]" 
                               class="form-control border-0 bg-light text-end calc-trigger wgt-per-unit" 
                               readonly>
                    </td>
                    <td>
                        <input type="number" 
                               class="form-control border-0 bg-light text-end balance-qty" 
                               readonly tabindex="-1">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" 
                               name="details[${rowIndex}][sold_qty]" 
                               class="form-control text-end calc-trigger sold-qty" 
                               required>
                    </td>
                    <td>
                        <input type="number" step="0.01" 
                               class="form-control border-0 bg-light text-end expected-wgt" 
                               readonly tabindex="-1">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" 
                               name="details[${rowIndex}][shortage_wgt]" 
                               class="form-control text-end calc-trigger shortage-wgt" 
                               >
                    </td>
                    <td>
                        <input type="number" step="0.01" 
                               class="form-control border-0 bg-light text-end sold-wgt" 
                               readonly tabindex="-1">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" 
                               name="details[${rowIndex}][rate]" 
                               class="form-control text-end calc-trigger rate" 
                               required>
                    </td>
                    <td>
                        <input type="number" step="0.01" 
                               class="form-control border-0 bg-light text-end row-amount" 
                               readonly tabindex="-1">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Remove">
                            <i class="bx bx-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
                $('#invoice-details-table tbody').append(row);

                let newRow = $('#invoice-details-table tbody tr:last');

                $('#invoice-details-table tbody tr:last .item-select').select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: "Select Lot No"
                });


                rowIndex++;
            }

            function calculateTotals() {
                let grandTotal = 0;
                let totalBags = 0;

                $('#invoice-details-table tbody tr').each(function() {
                    let soldQtyInput = $(this).find('.sold-qty');
                    let qty = parseFloat(soldQtyInput.val()) || 0;
                    let balanceQty = parseFloat($(this).find('.balance-qty').val()) || 0;
                    let wgtPerUnit = parseFloat($(this).find('.wgt-per-unit').val()) || 0;
                    let shortageWgt = parseFloat($(this).find('.shortage-wgt').val()) || 0;
                    let rate = parseFloat($(this).find('.rate').val()) || 0;

                    // Validation logic
                    if (qty > balanceQty) {
                        $(this).addClass('table-danger');
                        soldQtyInput.val(0);
                        qty = 0;
                        soldQtyInput.focus();
                    } else {
                        $(this).removeClass('table-danger');
                    }

                    let expectedWgt = qty * wgtPerUnit;
                    let soldWgt = Math.max(expectedWgt - shortageWgt, 0);
                    let amount = soldWgt * rate;

                    $(this).find('.expected-wgt').val(expectedWgt.toFixed(2));
                    $(this).find('.sold-wgt').val(soldWgt.toFixed(2));
                    $(this).find('.row-amount').val(amount.toFixed(2));

                    grandTotal += amount;
                    totalBags += qty;
                });

                $('#grand-total-amount').text(grandTotal.toFixed(2));
                $('#summary-total-bags').val(totalBags.toFixed(2));
                $('#summary-total-amount-val').val(grandTotal.toFixed(2));

                // Summary calculations
                let brokerageRate = parseFloat($('#brokerage-rate').val()) || 0;
                let cartageRate = parseFloat($('#cartage-rate').val()) || 0;
                let weighingRate = parseFloat($('#weighing-rate').val()) || 0;

                let brokerageTotal = brokerageRate * totalBags;
                let cartageTotal = cartageRate * totalBags;
                let weighingTotal = weighingRate * totalBags;

                $('#brokerage-total').val(brokerageTotal.toFixed(2));
                $('#cartage-total').val(cartageTotal.toFixed(2));
                $('#weighing-total').val(weighingTotal.toFixed(2));

                let plusAmount = parseFloat($('#plus-amount').val()) || 0;
                let minusAmount = parseFloat($('#minus-amount').val()) || 0;

                let netAmount = (grandTotal + cartageTotal + weighingTotal + plusAmount) - (brokerageTotal +
                    minusAmount);

                $('#summary-net-amount').text(netAmount.toFixed(2));
            }

            // When lot is selected → fill wgt & balance
            $(document).on('change', '.item-select', function() {
                let option = $(this).find('option:selected');
                let row = $(this).closest('tr');

                row.find('.wgt-per-unit').val(option.data('wgt-per-unit') || '');
                row.find('.balance-qty').val(option.data('balance-qty') || '');

                calculateTotals();
            });

            // Add row
            $('#add-detail-row').on('click', function() {
                addDetailRow();
            });

            // Remove row
            $(document).on('click', '.btn-remove-row', function() {
                $(this).closest('tr').remove();
                calculateTotals();
            });

            // Recalculate on any change
            $(document).on('input', '.calc-trigger, .summary-calc', function() {
                calculateTotals();
            });

            // Press Enter on .row-amount → add new row & focus first input
            $(document).on('keydown', '.rate', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addDetailRow();
                    // Focus the select of the newly added last row
                    let $lastSelect = $('#invoice-details-table tbody tr:last .item-select');
                    if ($lastSelect.hasClass('select2-hidden-accessible')) {
                        $lastSelect.select2('open');
                    } else {
                        $lastSelect.focus();
                    }
                }
            });

            // Initial render
            if (rowIndex === 0) {
                addDetailRow();
            } else {
                calculateTotals();

            }
        });
    </script>
@endpush
