@extends('layouts.app')

@section('title', 'Purchase Invoice')

@section('content')
    <div class="container-fluid">

        {{-- Purchase Summary --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-2">
                        <small class="text-muted d-block">Marka</small>
                        <div class="fw-semibold">{{ $purchase->marka?->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-2">
                        <small class="text-muted d-block">Purchase Date</small>
                        <div class="fw-semibold">{{ $purchase->purchase_date ?? '-' }}</div>
                    </div>
                    <div class="col-md-2">
                        <small class="text-muted d-block">Warehouse</small>
                        <div class="fw-semibold">{{ $purchase->warehouse ?? '-' }}</div>
                    </div>
                    <div class="col-md-2 d-none">
                        <small class="text-muted d-block">Status</small>
                        <div class="fw-semibold">{{ $purchase->status->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Remarks</small>
                        <div class="fw-semibold">{{ $purchase->remarks ?? '-' }}</div>
                    </div>
                    {{-- <div class="col-md-4">
                        <small class="text-muted d-block">Purchase Qty</small>
                        <div class="fw-semibold">{{ $purchase->total_purchased_qty ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Sold Qty</small>
                        <div class="fw-semibold">{{ $purchase->total_sold_qty ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Balance Qty</small>
                        <div class="fw-semibold">{{ $purchase->total_balance_qty ?? '-' }}</div>
                    </div> --}}
                </div>
            </div>
        </div>

        {{-- Entry Form + Table (same visual structure) --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoice Details</h5>
                <button type="button" id="reset-details-btn" class="btn btn-outline-secondary btn-sm">
                    Clear Form
                </button>
            </div>

            <div class="card-body p-0">

                {{-- Form row that matches table columns --}}
                <form id="purchase-invoice-detail-form" class="border-bottom bg-light p-4">
                    @csrf
                    <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                    <input type="hidden" name="detail_id" id="detail_id">

                    <div class="row g-3">
                        <!-- General Details -->
                        <div class="col-md-4">
                            <label for="company" class="form-label fw-semibold">Company</label>
                            <input type="text" name="company" id="company" class="form-control"
                                placeholder="Enter Company">
                        </div>
                        <div class="col-md-4">
                            <label for="lot_no" class="form-label fw-semibold">Lot No</label>
                            <input type="text" name="lot_no" id="lot_no" class="form-control"
                                placeholder="Enter Lot No">
                        </div>
                        <div class="col-md-4">
                            <label for="garden_name" class="form-label fw-semibold">Garden Name</label>
                            <input type="text" name="garden_name" id="garden_name" class="form-control"
                                placeholder="Enter Garden Name">
                        </div>

                        <!-- Quantity & Weights -->
                        <div class="col-md-3">
                            <label for="purchased_qty" class="form-label fw-semibold">Qty</label>
                            <input type="number" step="0.01" min="0" name="purchased_qty" id="purchased_qty"
                                class="form-control" placeholder="0.00">
                        </div>
                        <div class="col-md-3">
                            <label for="wgt_per_unit" class="form-label fw-semibold">Per Unit Wgt</label>
                            <input type="number" step="0.01" min="0" name="wgt_per_unit" id="wgt_per_unit"
                                class="form-control" placeholder="0.00">
                        </div>
                        <div class="col-md-3">
                            <label for="expected_wgt" class="form-label fw-semibold text-muted">Expected Wgt</label>
                            <input type="number" step="0.01" min="0" id="expected_wgt"
                                class="form-control bg-white" disabled placeholder="0.00">
                        </div>
                        <div class="col-md-3">
                            <label for="shortage_wgt" class="form-label fw-semibold text-danger">Shortage Wgt</label>
                            <input type="number" step="0.01" min="0" name="shortage_wgt" id="shortage_wgt"
                                class="form-control" placeholder="0.00">
                        </div>

                        <!-- Financials -->
                        <div class="col-md-3">
                            <label for="received_wgt" class="form-label fw-semibold text-success">Received Wgt</label>
                            <input type="number" step="0.01" min="0" id="received_wgt"
                                class="form-control bg-white" disabled placeholder="0.00">
                        </div>
                        <div class="col-md-3">
                            <label for="rate" class="form-label fw-semibold">Rate</label>
                            <input type="number" step="0.01" min="0" name="rate" id="rate"
                                class="form-control" placeholder="0.00">
                        </div>
                        <div class="col-md-3">
                            <label for="amount" class="form-label fw-semibold text-primary">Total Amount</label>
                            <input type="number" step="0.01" min="0" id="amount"
                                class="form-control bg-white" disabled placeholder="0.00">
                        </div>

                        <!-- Action Button -->
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" id="submit-details-btn" class="btn btn-primary w-100 fw-bold">
                                <i class="fas fa-plus me-1"></i> Add Detail
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Actual Data Table --}}
                <div class="table-responsive">
                    <table id="purchase-details-table" class="table table-bordered table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Company</th>
                                <th>Lot No</th>
                                <th>Garden Name</th>
                                <th>Purchased Qty</th>
                                <th>Wgt Per Unit</th>
                                <th>Expected Wgt</th>
                                <th>Shortage Wgt</th>
                                <th>Received Wgt</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        let table = '';
        let purchase_id = @json($purchase->id);

        $(document).ready(function() {
            table = $('#purchase-details-table').DataTable({
                processing: true,
                serverSide: true,
                paging: false,
                searching: false,
                info: false,
                ajax: {
                    url: "{{ route('purchase-details.index') }}",
                    data: function(d) {
                        d.purchase_id = purchase_id;
                    }
                },
                columns: [{
                        data: 'company',
                        name: 'company'
                    },
                    {
                        data: 'lot_no',
                        name: 'lot_no'
                    },
                    {
                        data: 'garden_name',
                        name: 'garden_name'
                    },
                    {
                        data: 'purchased_qty',
                        name: 'purchased_qty'
                    },
                    {
                        data: 'wgt_per_unit',
                        name: 'wgt_per_unit'
                    },
                    {
                        data: 'expected_wgt',
                        name: 'expected_wgt'
                    },
                    {
                        data: 'shortage_wgt',
                        name: 'shortage_wgt'
                    },
                    {
                        data: 'received_wgt',
                        name: 'received_wgt'
                    },
                    {
                        data: 'rate',
                        name: 'rate'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        function resetDetailForm() {
            $('#purchase-invoice-detail-form')[0].reset();
            $('#detail_id').val('');
            $('[name="purchase_id"]').val(purchase_id);
            $('#submit-details-btn').html('<i class="fas fa-plus me-1"></i> Add');
        }

        $('#purchase-invoice-detail-form').on('submit', function(event) {
            event.preventDefault();

            let detailId = $('#detail_id').val();
            let formData = new FormData(this);
            let url = '{{ route('purchase-details.store') }}';

            if (detailId) {
                url = @json(route('purchase-details.update', ['purchase_detail' => ':id'])).replace(':id', detailId);
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    resetDetailForm();
                    table.ajax.reload();
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            toastr.error(value[0]);
                        });
                        return;
                    }
                    toastr.error(xhr.responseJSON?.message ?? 'Something went wrong.');
                }
            });
        });

        $('#reset-details-btn').on('click', resetDetailForm);

        $(document).on('click', '.edit-detail', function() {
            $.get(
                "{{ route('purchase-details.edit', ['purchase_detail' => ':id']) }}".replace(':id', $(this)
                    .data('id')),
                function(response) {
                    let detail = response.data;

                    $('#detail_id').val(detail.id);
                    $('#company').val(detail.company);
                    $('#lot_no').val(detail.lot_no);
                    $('#garden_name').val(detail.garden_name);
                    $('#purchased_qty').val(detail.purchased_qty);
                    $('#wgt_per_unit').val(detail.wgt_per_unit);
                    $('#expected_wgt').val(detail.expected_wgt);
                    $('#shortage_wgt').val(detail.shortage_wgt);
                    $('#received_wgt').val(detail.received_wgt);
                    $('#rate').val(detail.rate);
                    $('#amount').val(detail.amount);

                    $('#submit-details-btn').html('<i class="fas fa-save me-1"></i> Update');
                }
            ).fail(function(xhr) {
                toastr.error(xhr.responseJSON?.message ?? 'Failed to fetch detail.');
            });
        });

        $(document).on('click', '.delete-detail', function() {
            if (!confirm('Are you sure you want to delete this detail?')) {
                return;
            }

            $.ajax({
                url: "{{ route('purchase-details.destroy', ['purchase_detail' => ':id']) }}".replace(':id',
                    $(this).data('id')),
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    resetDetailForm();
                    table.ajax.reload();
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message ?? 'Failed to delete detail.');
                }
            });
        });

        function calculatePurchaseDetails() {
            const purchasedQty = parseFloat($('#purchased_qty').val()) || 0;
            const wgtPerUnit = parseFloat($('#wgt_per_unit').val()) || 0;
            const shortageWgt = parseFloat($('#shortage_wgt').val()) || 0;
            const rate = parseFloat($('#rate').val()) || 0;

            const expectedWgt = purchasedQty * wgtPerUnit;
            const receivedWgt = Math.max(expectedWgt - shortageWgt, 0);
            const amount = receivedWgt * rate;

            $('#expected_wgt').val(expectedWgt.toFixed(2));
            $('#received_wgt').val(receivedWgt.toFixed(2));
            $('#amount').val(amount.toFixed(2));
        }

        $(document).on(
            'input',
            '#purchased_qty, #wgt_per_unit, #rate, #shortage_wgt',
            calculatePurchaseDetails
        );
    </script>
@endpush
