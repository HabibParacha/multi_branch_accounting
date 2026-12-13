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
        <div class="card">
            <div class="card-body">
                <form action="{{ route('accounting-reports.party-ledger.index') }}" method="GET">
                    <div class="mb-3">
                        <div class="row g-3 align-items-end">

                            <div class="col-md-3">
                                <label for="party_id" class="form-label">Party List</label>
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
                                <x-report-date-filter :startDate="$startDate" :endDate="$endDate" />
                            </div>

                            <div class="col-md-3 d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-magnify"></i>
                                    Search
                                </button>

                                @if (request('party_id'))
                                    <a href="{{ route('accounting-reports.party-ledger.pdf', [
                                        'party_id' => request('party_id'),
                                        'start_date' => $startDate,
                                        'end_date' => $endDate,
                                    ]) }}"
                                        class="btn btn-success">
                                        <i class="mdi mdi-download"></i>
                                        Download
                                    </a>
                                @endif
                            </div>



                        </div>
                    </div>
                </form>

            </div>
        </div>

        @include('accounting_reports.party_ledgers._ledger_entries')

    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Force Select2 to display the correct party after GET form submission
            @if(request('party_id'))
                $('#party_id').val('{{ request("party_id") }}').trigger('change');
            @endif
        });
    </script>
@endpush
