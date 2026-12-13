@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4>{{ $title }} List</h4>

            @can('purchases.create')
                <a href="{{ route('purchases.create') }}" class="btn btn-primary mb-2">
                    <span class="icon-base bx bx-list-plus me-1"></span> Add
                </a>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            {{-- Filters --}}
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label for="filter_start_date" class="form-label fw-semibold mb-1"
                                style="font-size:.85rem">Start Date</label>
                            <input type="date" id="filter_start_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_end_date" class="form-label fw-semibold mb-1" style="font-size:.85rem">End
                                Date</label>
                            <input type="date" id="filter_end_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_availability" class="form-label fw-semibold mb-1"
                                style="font-size:.85rem">Availability</label>
                            <select id="filter_availability" class="form-select">
                                <option value="available" selected>Available</option>
                                <option value="sold_out">Sold Out</option>
                                <option value="both">Both</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button id="apply-filters-btn" class="btn btn-primary w-100">
                                <i class="bx bx-filter me-1"></i> Apply
                            </button>
                            <button id="reset-filters-btn" class="btn btn-outline-warning w-100">
                                <i class="bx bx-reset me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table id="purchases-table" class="table table-bordered dt-responsive" width="100%">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Marka</th>
                                <th>Warehouse</th>
                                <th>Remarks</th>
                                <th>Sold</th>
                                <th>Balance</th>
                                <th>Total Amount</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let purchasesTable;

            $(document).ready(function() {

                purchasesTable = $('#purchases-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('purchases.index') }}",
                        data: function(d) {
                            d.start_date = $('#filter_start_date').val();
                            d.end_date = $('#filter_end_date').val();
                            d.availability = $('#filter_availability').val();
                        }
                    },

                    columns: [{
                            data: "DT_RowIndex",
                            name: "DT_RowIndex"
                        },
                        {
                            data: 'purchase_date',
                            name: 'purchase_date'
                        },
                        // relation: marka.name
                        {
                            data: 'marka.name',
                            name: 'marka.name',
                        },

                        {
                            data: 'warehouse',
                            name: 'warehouse',
                            orderable: false,
                        },

                        {
                            data: 'remarks',
                            name: 'remarks',
                            orderable: false,
                        },

                        {
                            data: 'total_sold_qty',
                            name: 'total_sold_qty'
                        },

                        {
                            data: 'total_balance_qty',
                            name: 'total_balance_qty'
                        },
                        {
                            data: 'total_amount',
                            name: 'total_amount'
                        },

                        {
                            data: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                // Apply filters
                $('#apply-filters-btn').on('click', function() {
                    purchasesTable.ajax.reload();
                });

                // Reset filters
                $('#reset-filters-btn').on('click', function() {
                    $('#filter_start_date').val('');
                    $('#filter_end_date').val('');
                    $('#filter_availability').val('available');
                    purchasesTable.ajax.reload();
                });

                // Reload on Enter in date fields
                $('#filter_start_date, #filter_end_date').on('keydown', function(e) {
                    if (e.key === 'Enter') purchasesTable.ajax.reload();
                });

            });
        </script>
    @endpush

@endsection
