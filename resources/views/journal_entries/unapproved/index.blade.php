@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4>{{ $title }}</h4>
            <div>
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
                    @can('journal_entries.update')
                        <button type="button" id="bulk-approve" class="btn btn-success">
                            <i class="bx bx-check-double me-1"></i> Bulk Approve
                        </button>
                    @endcan
                </div>
            </div>
        </div>

    </div>
    <div class="card">
        <div class="card-body">


            <table id="unapproved-journal-entries-table" class="table table-bordered dt-responsive" width="100%">
                <thead>
                    <tr class="table-dark">
                        <th width="40">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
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

    @push('scripts')
        <script>
            let table = '';

            $(document).ready(function() {
                table = $('#unapproved-journal-entries-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('journal-entries.unapproved.index') }}",
                        data: function(data) {
                            data.start_date = $('#start_date').val();
                            data.end_date = $('#end_date').val();
                            data.created_by = $('#created_by').val();
                            data.updated_by = $('#updated_by').val();
                        }
                    },
                    columns: [{
                            data: 'checkbox',
                            name: 'checkbox',
                            orderable: false,
                            searchable: false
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
                            data: 'party',
                            name: 'party.full_name'
                        },
                        {
                            data: 'narration',
                            name: 'narration'
                        },
                        {
                            data: 'credit',
                            name: 'credit',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'debit',
                            name: 'debit',
                            orderable: false,
                            searchable: false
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
                            searchable: false
                        }
                    ],
                    order: [
                        [1, 'desc']
                    ]
                });

                $('.filter-input, .filter-select').on('change', function() {
                    table.ajax.reload();
                });

                $('#reset-filters').on('click', function() {
                    $('#start_date').val("{{ $default_start_date }}");
                    $('#end_date').val("{{ $default_end_date }}");
                    $('#created_by').val('');
                    $('#updated_by').val('');
                    table.ajax.reload();
                });

                $('#select-all').on('change', function() {
                    $('.entry-checkbox').prop('checked', $(this).is(':checked'));
                });

                $('#unapproved-journal-entries-table').on('draw.dt', function() {
                    $('#select-all').prop('checked', false);
                });

                $(document).on('click', '.approve-entry', function() {
                    approveEntries($(this).data('url'));
                });

                $('#bulk-approve').on('click', function() {
                    let ids = $('.entry-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();

                    if (!ids.length) {
                        toastr.error('Please select at least one journal entry.');
                        return;
                    }

                    approveEntries("{{ route('journal-entries.bulk-approve') }}", ids);
                });
            });

            function approveEntries(url, ids = null) {
                $('button').prop('disabled', true);

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    data: ids ? {
                        ids: ids
                    } : {},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // toastr.success(response.message);
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        let message = xhr.responseJSON?.message || 'Something went wrong.';
                        toastr.error(message);
                    },
                    complete: function() {
                        $('button').prop('disabled', false);
                    }
                });
            }
        </script>
    @endpush
@endsection
