@extends('layouts.app')
@section('title', 'Lot Inventory Report')

@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col">
            <h4 class="mb-0">Lot Inventory Report</h4>
            <small class="text-muted">All purchase lot details with current inventory balances</small>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="filter_marka" class="form-label fw-semibold mb-1">Marka</label>
                    <select id="filter_marka" class="form-select filter-select select2">
                        <option value="">— All Markas —</option>
                        @foreach ($markas as $marka)
                            <option value="{{ $marka->id }}">{{ $marka->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_availability" class="form-label fw-semibold mb-1">Availability</label>
                    <select id="filter_availability" class="form-select filter-select">
                        <option value="available" selected>Available</option>
                        <option value="sold_out">Sold Out</option>
                        <option value="both">Both</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button id="reset-filters" class="btn btn-outline-warning w-100">
                        <i class="bx bx-reset me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="lot-inventory-table" class="table table-bordered dt-responsive" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Marka</th>
                            <th>Lot No</th>
                            <th>Garden</th>
                            <th>Balance Qty</th>
                            <th>Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        let lotTable;

        $(document).ready(function() {
            lotTable = $('#lot-inventory-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"table-toolbar d-flex align-items-center justify-content-between mb-3"' +
                    '<"dt-length"l>' +
                    '<"dt-buttons-center"B>' +
                    '<"dt-search"f>' +
                    '>' +
                    'rt' +
                    '<"d-flex justify-content-between align-items-center mt-3"ip>',
                buttons: [{
                        extend: 'copy',
                        text: 'Copy',
                        className: 'btn-dark',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        title: 'Lot Inventory Report',
                        className: 'btn-success',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        title: 'Lot Inventory Report',
                        className: 'btn-danger',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'Lot Inventory Report',
                        className: 'btn-info',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'colvis',
                        text: 'Columns',
                        className: 'btn-secondary'
                    }
                ],
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'All']
                ],
                ajax: {
                    url: "{{ route('reports.lot-inventory') }}",
                    data: function(d) {
                        d.marka_id = $('#filter_marka').val();
                        d.availability = $('#filter_availability').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'marka_name',
                        name: 'marka_name',
                        orderable: false,
                        searchable: false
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
                        data: 'balance_qty',
                        name: 'balance_qty'
                    },
                    {
                        data: 'rate',
                        name: 'rate'
                    },
                    {
                        data: 'balance_status',
                        name: 'balance_status',
                        orderable: false,
                        searchable: false,
                        className: 'text-center no-export'
                    }
                ],

            });

            // Reload when any filter changes
            $('.filter-select').on('change', function() {
                lotTable.ajax.reload();
            });

            // Reset
            $('#reset-filters').on('click', function() {
                $('#filter_marka').val('').trigger('change');
                $('#filter_availability').val('available');
                lotTable.ajax.reload();
            });
        });
    </script>
@endpush
