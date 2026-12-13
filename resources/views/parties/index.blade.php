@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4>{{ $title }}</h4>
            <div>
                {{-- Hidden for super admin in "All Branches" mode: records need a branch --}}
                @if (auth()->user()->can('parties.create') && ! auth()->user()->isAllBranchesMode())
                    <a href="{{ route('parties.create') }}" type="button" class="btn btn-primary mb-2">
                        <span class="icon-base bx bx-list-plus me-1"></span> Add
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-3">
                <div class="d-flex flex-wrap gap-3 flex-grow-1">
                    <div style="min-width: 200px;">
                        <label for="city_id" class="form-label mb-1">City</label><br>
                        <select id="city_id" class="form-select filter-select select2">
                            <option value="">All Cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div style="min-width: 200px;">
                        <label for="sensitivity" class="form-label mb-1">Sensitivity</label>
                        <select id="sensitivity" class="form-select filter-select">
                            <option value="">All</option>
                            @foreach ($sensitivities as $sensitivity)
                                <option value="{{ $sensitivity->value }}">{{ ucfirst(strtolower($sensitivity->name)) }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div style="min-width: 200px;">
                        <label for="is_active" class="form-label mb-1">Status</label>
                        <select id="is_active" class="form-select filter-select">
                            <option value="">All</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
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
                    <div class="table-responsive">
                        <table id="party-table" class="table table-bordered dt-responsive" width="100%">
                            <thead>
                                <tr class="table-dark">
                                    <th>#</th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>City</th>
                                    <th>Company</th>
                                    <th>Whatshapp</th>
                                    {{-- <th>Sensitivity</th> --}}
                                    @if (auth()->user()->isAllBranchesMode())
                                        <th>Branch</th>
                                    @endif
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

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
                        {
                            extend: 'colvis',
                            text: 'Columns',
                            className: 'btn-secondary'
                        }
                    ],
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    columnDefs: [{
                            targets: [0, 1, 2, 3, 4],
                            orderable: true
                        },
                        {
                            targets: '_all',
                            orderable: false
                        }
                    ],

                    ajax: {
                        url: "{{ route('parties.index') }}",
                        data: function(d) {
                            d.city_id = $('#city_id').val();
                            // d.sensitivity = $('#sensitivity').val();
                            d.is_active = $('#is_active').val();
                        }
                    },
                    columns: [{
                            data: "DT_RowIndex",
                            name: "DT_RowIndex"
                        },
                        {
                            data: 'code',
                            name: 'code'
                        },
                        {
                            data: 'full_name',
                            name: 'full_name'
                        },
                        {
                            data: 'city.name',
                            name: 'city.name',
                        },
                        {
                            data: 'company_name',
                            name: 'company_name'
                        },
                        {
                            data: 'whatsapp',
                            name: 'whatsapp'
                        },
                        // {
                        //     data: 'sensitivity',
                        //     name: 'sensitivity'
                        // },
                        @if (auth()->user()->isAllBranchesMode())
                            {
                                data: 'branch_name',
                                name: 'branch_name',
                                orderable: false,
                                searchable: false
                            },
                        @endif

                        {
                            data: 'is_active',
                            name: 'is_active'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'no-export'
                        }
                    ],

                });
            });

            $('.filter-select').on('change', function() {
                table.ajax.reload();
            });

            $('#reset-filters').on('click', function() {
                $('.filter-select').val('');
                $('.select2').val('').trigger('change');
                table.ajax.reload();
            });
        </script>
    @endpush
@endsection
