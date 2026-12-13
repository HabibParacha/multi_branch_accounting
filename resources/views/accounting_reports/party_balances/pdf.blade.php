@extends('layouts.print_pdf')

@section('title', 'Party Balance Report')

@section('content')
    @php
        $totalDebit = $data->sum('total_debit');
        $totalCredit = $data->sum('total_credit');
        $totalBalance = $data->sum('balance');
    @endphp

    <h2>Party Balance Report</h2>
    <div class="subtitle">Party Balance Statement</div>
    <div class="subtitle">Branch: {{ auth()->user()->currentBranchName() }}</div>

    <table class="header-block" style="margin-bottom: 15px;">
        <tr>
            <td><strong>Report Date:</strong> {{ date('d-m-Y') }}</td>
            <td class="text-right"><strong>City:</strong> {{ $city }}</td>
        </tr>
        <tr>
            <td>
                <strong>Balance Filter:</strong>
                {{ $showZeroBalance ? 'Including zero balances' : 'Excluding zero balances' }}
            </td>
            <td class="text-right"><strong>Total Parties:</strong> {{ $data->count() }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="5%">Code</th>
                {{-- <th width="8%" style="display: none;">Sensitivity</th> --}}
                <th width="18%">Name</th>
                <th width="12%">City</th>
                <th width="14%" style="display: none;">Phone / WhatsApp</th>
                <th width="14%" style="display: none;">Credit (CR)</th>
                <th width="14%" style="display: none;">Debit (DR)</th>
                <th width="15%">Balance (CR - DR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $row)
                <tr>
                    <td>{{ $row->code }}</td>
                    {{-- <td style="display: none;">{{ $row->sensitivity }}</td> --}}
                    <td>{{ $row->full_name }}</td>
                    <td>{{ $row->city->name ?? '' }}</td>
                    <td style="display: none;">{{ trim(($row->phone ?? '') . ' ' . ($row->whatsapp ?? '')) }}</td>
                    <td class="amount" style="display: none;">{{ number_format($row->total_credit ?? 0, 2) }}</td>
                    <td class="amount" style="display: none;">{{ number_format($row->total_debit ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($row->balance ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr>
                    {{-- <td colspan="8" class="text-center">No party balances found.</td> --}}
                    <td colspan="4" class="text-center">No party balances found.</td>
                </tr>
            @endforelse

            <tr class="total">
                {{-- <td colspan="5">Total</td> --}}
                <td colspan="3">Total</td>
                <td class="amount" style="display: none;">{{ number_format($totalCredit, 2) }}</td>
                <td class="amount" style="display: none;">{{ number_format($totalDebit, 2) }}</td>
                <td class="amount">{{ number_format($totalBalance, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <th colspan="2">Summary</th>
        </tr>
        <tr>
            <td>Total Credit</td>
            <td class="amount">{{ number_format($totalCredit, 2) }}</td>
        </tr>
        <tr>
            <td>Total Debit</td>
            <td class="amount">{{ number_format($totalDebit, 2) }}</td>
        </tr>

        <tr>
            <td><strong>Total Balance</strong></td>
            <td class="amount"><strong>{{ number_format($totalBalance, 2) }}</strong></td>
        </tr>
    </table>


    <div class="floating-actions no-print">
        <button class="fab back-btn" onclick="history.back()" title="Back">←</button>
        <button class="fab pdf-btn" onclick="window.print()" title="Save as PDF">📄</button>
        <button class="fab print-btn" onclick="window.print()" title="Print">🖨️</button>
    </div>

@endsection
