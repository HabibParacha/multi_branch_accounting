@extends('layouts.app')

@section('content')
    <div class="container-fluid">


        <form action="{{ route('accounting-reports.customer-balances.index') }}" method="GET">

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

                         <div class="col-md-3">
                            <x-sort-by 
                                name="city_sort"
                                label="Sort By City"
                                :value="request('city_sort')"
                            />
                        </div>


                        <!-- Actions -->
                        <div class="col-md-3">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="mdi mdi-filter-variant"></i>
                                    Filter
                                </button>
                                @if ($data->isNotEmpty())
                                    <a href="{{ route('accounting-reports.customer-balances.pdf', request()->query()) }}"
                                        class="btn btn-success px-4">
                                        <i class="mdi mdi-download"></i>
                                        Download
                                    </a>
                                @else
                                    <a href="{{ route('accounting-reports.customer-balances.index') }}"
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
                    <table id="customer-balances-table" class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Code</th>
                                {{-- <th>Sensitivity</th> --}}
                                <th>Type</th>
                                <th>Name</th>
                                <th>City</th>
                                <th>phone/Whatsapp</th>
                                <th class="text-end">Debit (DR)</th>
                                <th class="text-end">Credit (CR)</th>
                                <th class="text-end">Balance (DR - CR )</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->code }}</td>
                                    <td>{{ $row->type }}</td>
                                    {{-- <td>{{ $row->sensitivity }}</td> --}}
                                    <td>{{ $row->full_name }}</td>
                                    <td>{{ $row->city->name ?? '' }}</td>
                                    <td>{{ $row->phone . ' ' . $row->whatsapp }}</td>
                                    <td class="text-end">{{ number_format($row->total_debit, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_credit, 2) }}</td>
                                    <td class="text-end">
                                        {{ number_format($row->balance, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#customer-balances-table').DataTable({
                    lengthChange: false,
                    paging: false,
                    info: false,
                    columnDefs: [{
                            targets: [4,8], // City and Balance columns ([5,9] with the Sensitivity column)
                            orderable: true
                        },
                        {
                            targets: '_all',
                            orderable: false
                        }
                    ]
                });
            });
        </script>
    @endpush
@endsection
