@extends('layouts.print_pdf')

@section('title', 'Party Ledger - ' . $party->full_name)

@section('content')
    <!-- Header -->
    <table class="header-block">
        <tr>
            <td>
                <div class="doc-title" style="text-align: left">PARTY LEDGER REPORT</div>
            </td>
            <td class="doc-date">
                Generated: {{ date('d-m-Y') }}
            </td>
        </tr>
    </table>

    <!-- Party Information -->
    <table style="margin-bottom: 12px;">
        <tr>
            <td class="label-cell">Party Name</td>
            <td style="font-weight: 600;">{{ $party->full_name }}</td>
            <td class="label-cell" style="width: 90px;">Company</td>
            <td>{{ $party->company ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Phone</td>
            <td>{{ $party->phone ?? '—' }}</td>
            <td class="label-cell">Period</td>
            <td style="font-weight: 500;">{{ $fromDate }} &nbsp;→&nbsp; {{ $toDate }}</td>
        </tr>
    </table>

    <!-- Transactions -->
    <table>
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">#</th>
                <th style="width: 11%;">Date</th>
                <th style="width: 42%;">Narration</th>
                <th style="width: 14%;" class="text-right">Credit</th>
                <th style="width: 14%;" class="text-right">Debit</th>
                <th style="width: 15%;" class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @php
                $balance = $openingBalance ?? 0;
            @endphp

            <tr>
                <td class="text-center" style="color: #6b7280;">1</td>
                <td></td>
                <td>Previous Balance</td>
                <td></td>
                <td></td>
                <td class="{{ ($openingBalance ?? 0) >= 0 ? 'balance-positive' : 'balance-negative' }}">
                    {{ number_format($openingBalance ?? 0, 2) }}
                </td>
            </tr>

            @forelse ($data as $row)
                @php
                    $balance += ($row->credit ?? 0) - ($row->debit ?? 0);
                @endphp
                <tr>
                    <td class="text-center" style="color: #6b7280;">{{ $loop->iteration + 1 }}</td>
                    <td>{{ date('d-m-Y', strtotime($row->date)) }}</td>
                    <td>{{ $row->narration }}</td>
                    <td class="credit">{{ number_format($row->credit ?? 0, 2) }}</td>
                    <td class="debit">{{ number_format($row->debit ?? 0, 2) }}</td>
                    <td class="{{ $balance >= 0 ? 'balance-positive' : 'balance-negative' }}">
                        {{ number_format($balance, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; color: #9ca3af;">
                        No transactions found for the selected period.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="background-color: #f9fafb; text-align: right; font-weight: 600;">
                    Closing Balance
                </td>
                <td class="{{ $balance >= 0 ? 'balance-positive' : 'balance-negative' }}"
                    style="background-color: #f9fafb; font-size: 13px;">
                    {{ number_format($balance, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="floating-actions no-print">
        <button class="fab back-btn" onclick="history.back()" title="Back">←</button>
        <button class="fab pdf-btn" onclick="window.print()" title="Save as PDF">📄</button>
        <button class="fab print-btn" onclick="window.print()" title="Print">🖨️</button>
    </div>



@endsection
