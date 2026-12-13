@extends('layouts.app')


@section('content')

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        {{-- Filter Form --}}
        <form action="{{ route('accounting-reports.supplier-ledger.index') }}" method="GET">
            <div class="mb-3">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label for="party_id" class="form-label">Supplier List</label>
                        <select name="party_id" id="party_id" class="form-select select2">
                            <option value="">Choose...</option>
                            @foreach ($parties as $party)
                                <option value="{{ $party->id }}"
                                    {{ request('party_id') == $party->id ? 'selected' : '' }}>
                                    {{ $party->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-6">
                        <x-report-date-filter />
                    </div>

                    <div class="col-md-3 d-flex gap-2 align-items-center">
                        <button type="submit" class="btn btn-submit w-100">
                            Submit
                        </button>

                        @if(request('party_id'))
                            <a href="{{ route('accounting-reports.supplier-ledger.pdf', [
                                'party_id' => request('party_id'), 
                                'start_date' => request('start_date'), 
                                'end_date' => request('end_date')
                            ]) }}" class="btn btn-download w-100" >
                                Download
                            </a>
                        @endif
                    </div>

                   

                </div>
            </div>
        </form>

        @if ($data)
            {{-- Table Card --}}
            <div class="card shadow-sm">
                <div class="card-header bg-skote">
                    <h5 class="mb-0 text-white">Supplier Ledger Report</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="supplier-ledger-table" class="table table-bordered align-middle table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Narration</th>
                                    <th class="text-end">Credit</th>
                                    <th class="text-end">Debit</th>
                                    <th class="text-end">Balance</th>
                                </tr>
                            </thead>

                            <tbody>

                                {{-- Opening Balance --}}
                                <tr class="table-info fw-bold">
                                    <td></td>
                                    <td></td>
                                    <td>Opening Balance</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end">
                                        {{ number_format($openingBalance, 2) }}
                                    </td>
                                </tr>

                                @php
                                    $balance = $openingBalance;
                                @endphp

                                @foreach ($data as $row)
                                    @php
                                        $balance +=  $row->credit - $row->debit;
                                    @endphp

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ date('d-m-Y', strtotime($row->date)) }}</td>
                                        <td>{{ $row->narration }}</td>
                                        <td class="text-end text-danger">
                                            {{ number_format($row->credit, 2) }}
                                        </td>
                                        <td class="text-end text-success">
                                            {{ number_format($row->debit, 2) }}
                                        </td>
                                        
                                        <td class="text-end fw-semibold">
                                            {{ number_format($balance, 2) }}
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Closing Balance --}}
                                <tr class="table-success fw-bold">
                                    <td></td>
                                    <td></td>
                                    <td>Closing Balance</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end">
                                        {{ number_format($balance, 2) }}
                                    </td>
                                </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>

@endsection
