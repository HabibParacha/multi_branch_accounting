@extends('layouts.iframe')

@section('content')
    <div class="container-fluid pt-3">
        @include('accounting_reports.party_ledgers._ledger_entries')
    </div>
@endsection
