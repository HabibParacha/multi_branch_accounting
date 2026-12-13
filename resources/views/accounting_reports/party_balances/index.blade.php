@extends('layouts.app')

@section('content')
    <div class="container-fluid">


        <form action="{{ route('accounting-reports.party-balances.index') }}" method="GET">

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="row g-3 align-items-end">

                        <!-- Zero Balance Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                Balance Filter
                            </label>

                            <div class="form-check form-switch form-switch-lg">
                                <input class="form-check-input" type="checkbox" role="switch" id="showZeroBalance"
                                    value="1" name="showZeroBalance" @checked($showZeroBalance)>

                                <label class="form-check-label" for="showZeroBalance">
                                    Show Zero Balance
                                </label>
                            </div>
                        </div>


                        <!-- City Filter -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                City
                            </label>

                            <x-city-select :value="$city_id" />
                        </div>

                        {{-- <div class="col-md-2">
                            <x-sort-by name="city_sort" label="Sort By City" :value="request('city_sort')" />
                        </div>
                        <div class="col-md-2">
                            <x-sort-by name="party_name_sort" label="Sort By Party Name" :value="request('party_name_sort')" />
                        </div> --}}

                        {{-- Sort by City & Name --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sort_by" id="sort_default"
                                        value="" @checked(!request('sort_by'))>
                                    <label class="form-check-label" for="sort_default">Default</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sort_by" id="sort_city_name"
                                        value="city_name" @checked(request('sort_by') === 'city_name')>
                                    <label class="form-check-label" for="sort_city_name">
                                        City &rarr; Name
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class=" col-md-3 d-flex justify-content-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="mdi mdi-filter-variant"></i>
                                    Filter
                                </button>
                                @if ($data->isNotEmpty())
                                    <a href="{{ route('accounting-reports.party-balances.pdf', request()->query()) }}"
                                        class="btn btn-success px-4" id="download-pdf-btn">
                                        <i class="mdi mdi-download"></i>
                                        Download
                                    </a>
                                @else
                                    <a href="{{ route('accounting-reports.party-balances.index') }}"
                                        class="btn btn-warning px-4">
                                        <i class="mdi mdi-refresh"></i>
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="card-header bg-skote">
                <h5 class="mb-0 text-white">{{ $title }} Report</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="party-balances-table" class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Code</th>
                                {{-- <th class="">Sensitivity</th> --}}
                                <th>Name</th>
                                <th>City</th>
                                <th class="">phone/Whatsapp</th>
                                <th class="text-end ">Credit (CR)</th>
                                <th class="text-end ">Debit (DR)</th>
                                <th class="text-end">Balance (CR - DR )</th>
                                <th class="text-center no-export">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $row)
                                <tr>
                                    <td>{{ $row->code }}</td>
                                    {{-- <td class="">{{ $row->sensitivity }}</td> --}}
                                    <td>{{ $row->full_name }}</td>
                                    <td>{{ $row->city->name ?? '' }}</td>
                                    <td class="">{{ $row->whatsapp }}</td>
                                    <td class="text-end ">{{ number_format($row->total_credit, 2) }}</td>
                                    <td class="text-end ">{{ number_format($row->total_debit, 2) }}</td>
                                    <td class="text-end">
                                        {{ number_format($row->balance, 2) }}
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            data-url="{{ route('accounting-reports.party-ledger.index', ['party_id' => $row->id, 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'iframe' => 'true']) }}"
                                            class="btn btn-sm btn-primary view-ledger-btn" title="View Ledger">
                                            <i class="mdi mdi-book-open-page-variant"></i> Ledger
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

        <!-- Ledger Modal -->
        <div class="modal fade" id="ledgerModal" tabindex="-1" aria-labelledby="ledgerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content" style="height: 90vh;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ledgerModalLabel">Party Ledger</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <iframe id="ledgerIframe" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.view-ledger-btn').on('click', function(e) {
                    e.preventDefault();
                    var url = $(this).data('url');
                    $('#ledgerIframe').attr('src', url);
                    $('#ledgerModal').modal('show');
                });

                // Clear iframe src when modal is closed
                $('#ledgerModal').on('hidden.bs.modal', function() {
                    $('#ledgerIframe').attr('src', '');
                });

                var table = $('#party-balances-table').DataTable({
                    lengthChange: false,
                    paging: false,
                    info: false,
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
                    order: [], // Disable initial sort to keep server-side sorting
                    columnDefs: [{
                        targets: [], // Debit and Credit columns
                        orderable: true
                    }]
                });

                // Intercept the PDF download to append DataTables sorting parameters
                $('#download-pdf-btn').on('click', function(e) {
                    e.preventDefault();
                    var href = $(this).attr('href');
                    var order = table.order();

                    if (order && order.length > 0) {
                        var colIndex = order[0][0];
                        var dir = order[0][1];

                        var url = new URL(href, window.location.origin);
                        url.searchParams.set('dt_sort_col', colIndex);
                        url.searchParams.set('dt_sort_dir', dir);

                        window.location.href = url.toString();
                    } else {
                        window.location.href = href;
                    }
                });
            });
        </script>
    @endpush
@endsection
