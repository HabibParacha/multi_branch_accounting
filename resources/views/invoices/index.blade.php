@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">Invoices List</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                <span class="icon-base bx bx-plus me-1"></span> Create Invoice
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            {{-- Filters --}}
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label for="filter_start_date" class="form-label fw-semibold mb-1">Start Date</label>
                            <input type="date" id="filter_start_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_end_date" class="form-label fw-semibold mb-1">End
                                Date</label>
                            <input type="date" id="filter_end_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_party" class="form-label fw-semibold mb-1">Party</label>
                            <select id="filter_party" class="form-select select2">
                                <option value="">— All Parties —</option>
                                @foreach ($parties as $party)
                                    <option value="{{ $party->id }}">{{ $party->full_name }}</option>
                                @endforeach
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

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dt-responsive" width="100%" id="invoices-table">
                            <thead class="table-dark">
                                <tr>
                                    <th width="60px">#</th>
                                    <th width="120px">Date</th>
                                    <th>Customer / Party Name</th>
                                    <th>Broker Name</th>
                                    <th>Delivery Point</th>
                                    <th>Total QTY</th>
                                    <th>Total Amount</th>
                                    <th width="80px" class="text-center">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let invoicesTable;

        $(document).ready(function() {
            invoicesTable = $('#invoices-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('invoices.index') }}",
                    data: function(d) {
                        d.start_date = $('#filter_start_date').val();
                        d.end_date = $('#filter_end_date').val();
                        d.party_id = $('#filter_party').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'invoice_date',
                        name: 'invoice_date'
                    },
                    {
                        data: 'party_name',
                        name: 'party.full_name'
                    },
                    {
                        data: 'broker_name',
                        name: 'broker_name'
                    },
                    {
                        data: 'delivery_point',
                        name: 'delivery_point'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                language: {
                    searchPlaceholder: "Search records..."
                }
            });

            // Apply filters
            $('#apply-filters-btn').on('click', function() {
                invoicesTable.ajax.reload();
            });

            // Reset filters
            $('#reset-filters-btn').on('click', function() {
                $('#filter_start_date').val('');
                $('#filter_end_date').val('');
                $('#filter_party').val('');
                invoicesTable.ajax.reload();
            });

            // Reload on Enter in date fields
            $('#filter_start_date, #filter_end_date').on('keydown', function(e) {
                if (e.key === 'Enter') invoicesTable.ajax.reload();
            });
        });
    </script>
@endpush
