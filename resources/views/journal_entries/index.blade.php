@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4>{{ $title }} List</h4>
            <div>
                @can('unapproved_journal_entries.view')
                    <a href="{{ route('journal-entries.unapproved.index') }}" type="button"
                        class="btn btn-outline-success mb-2 me-1">
                        <span class="bx bx-check-square me-1"></span> Unapproved
                    </a>
                @endcan
                {{-- Hidden for super admin in "All Branches" mode: records need a branch --}}
                @if (auth()->user()->can('journal_entries.create') && ! auth()->user()->isAllBranchesMode())
                    <a href="{{ route('journal-entries.create') }}" type="button" class="btn btn-primary mb-2">
                        <span class="icon-base bx bx-list-plus me-1"></span> Add
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div class="d-flex flex-wrap gap-3 flex-grow-1">
                    <div style="min-width: 200px;">
                        <label for="start_date" class="form-label mb-1">Start Date</label>
                        <input type="date" id="start_date" class="form-control filter-input"
                            value="{{ $default_start_date }}">
                    </div>

                    <div style="min-width: 200px;">
                        <label for="end_date" class="form-label mb-1">End Date</label>
                        <input type="date" id="end_date" class="form-control filter-input"
                            value="{{ $default_end_date }}">
                    </div>

                    <div style="min-width: 200px;">
                        <label for="created_by" class="form-label mb-1">Created By</label>
                        <select id="created_by" class="form-select filter-select">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="min-width: 200px;">
                        <label for="updated_by" class="form-label mb-1">Updated By</label>
                        <select id="updated_by" class="form-select filter-select">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" id="reset-filters" class="btn btn-secondary">
                        <span class="icon-base bx bx-reset me-1"></span> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="party-table" class="table table-bordered dt-responsive" width="100%">
                        <thead>
                            <tr class="table-dark">
                                <th></th>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Party</th>
                                <th>Narration</th>
                                <th>Credit</th>
                                <th>Debit</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                @if (auth()->user()->isAllBranchesMode())
                                    <th>Branch</th>
                                @endif
                                <th>Actions</th>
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
            var table = '';
            $(document).ready(function() {
                table = $('#party-table').DataTable({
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
                            title: 'Parties',
                            className: 'btn-success',
                            exportOptions: {
                                columns: ':not(.no-export)'
                            }
                        },
                        {
                            extend: 'pdf',
                            text: 'PDF',
                            title: 'Parties',
                            className: 'btn-danger',
                            exportOptions: {
                                columns: ':not(.no-export)'
                            }
                        },
                        {
                            extend: 'print',
                            text: 'Print',
                            title: 'Parties',
                            className: 'btn-info',
                            exportOptions: {
                                columns: ':not(.no-export)'
                            }
                        },

                    ],
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    columnDefs: [{
                            targets: [0, 1, 2],
                            orderable: true
                        },
                        {
                            targets: '_all',
                            orderable: false
                        }
                    ],

                    ajax: {
                        url: "{{ route('journal-entries.index') }}",
                        data: function(d) {
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                            d.created_by = $('#created_by').val();
                            d.updated_by = $('#updated_by').val();
                        }
                    },
                    columns: [{
                            data: 'is_approved',
                            name: 'is_approved'
                        },
                        {
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'date',
                            name: 'date'
                        },
                        {
                            data: 'party.full_name',
                            name: 'party.full_name'
                        },
                        {
                            data: 'narration',
                            name: 'narration'
                        },
                        {
                            data: 'credit',
                            name: 'credit'
                        },
                        {
                            data: 'debit',
                            name: 'debit'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by'
                        },
                        {
                            data: 'updated_by',
                            name: 'updated_by'
                        },
                        @if (auth()->user()->isAllBranchesMode())
                            {
                                data: 'branch_name',
                                name: 'branch_name',
                                orderable: false,
                                searchable: false
                            },
                        @endif

                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'no-export'
                        }
                    ],
                });
                $('.filter-input, .filter-select').on('change', function() {
                    table.ajax.reload();
                });

                $('#reset-filters').on('click', function() {
                    $('#start_date').val("{{ $default_start_date }}");
                    $('#end_date').val("{{ $default_end_date }}");
                    $('#created_by').val('').trigger('change.select2'); // Support select2 if initialized
                    table.ajax.reload();
                });
            });
        </script>
    @endpush
@endsection
