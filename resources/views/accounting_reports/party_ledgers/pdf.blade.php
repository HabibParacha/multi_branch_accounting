<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $party->full_name }} Statement - Tijarat ERP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 80%;
            margin: 2% 10%;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f0f0f0;
            color: #333;
            line-height: 1.4;
            -webkit-font-smoothing: antialiased;
        }



        /* Status bar simulation */
        .status-bar {
            background: #fff;
            height: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 12px;
            font-size: 11px;
            color: #000;
            font-weight: 500;
        }

        .status-left {
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .status-right {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        /* App header */
        .app-header {
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-bottom: 1px solid #e8e8e8;
        }

        .app-header .left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-arrow {
            font-size: 22px;
            color: #333;
            cursor: pointer;
            line-height: 1;
        }

        .app-title {
            font-size: 16px;
            font-weight: 500;
            color: #222;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .app-header .right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .icon-btn {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-size: 18px;
            cursor: pointer;
        }

        /* Top banner - matches footer branding */
        .blue-banner {
            background: #111111;
            border-bottom: 2px solid #d4a017;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .blue-banner .name {
            font-size: 15px;
            font-weight: 600;
            color: #f0f0f0;
            letter-spacing: 0.02em;
        }

        .blue-banner .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #f0c14b;
            letter-spacing: 0.06em;
        }

        .logo-icon {
            width: 24px;
            height: 24px;
            background: #d4a017;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #111;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0;
        }

        /* Statement header */
        .statement-header {
            text-align: center;
            padding: 18px 16px 14px;
            background: #fff;
            border-left: 1px solid black;
            border-right: 1px solid black;
        }

        .statement-header h1 {
            font-size: 17px;
            font-weight: 600;
            color: #222;
            margin-bottom: 4px;
        }

        .statement-header .phone {
            font-size: 13px;
            color: #555;
            margin-bottom: 2px;
        }

        .statement-header .period {
            font-size: 12px;
            color: #777;
        }

        /* Summary boxes */
        .summary-row {
            display: flex;
            border: 1px solid black;
            background: #fff;

        }

        .summary-box {
            flex: 1;
            padding: 12px 8px;
            text-align: center;
            border-right: 1px solid black;
        }

        .summary-box:last-child {
            border-right: none;
        }

        .summary-box .label {
            font-size: 11px;
            color: #666;
            margin-bottom: 4px;
        }

        .summary-box .value {
            font-size: 13px;
            font-weight: 600;
            color: #222;
        }

        .summary-box .value.green {
            color: #2e7d32;
        }

        .summary-box .value.red {
            color: #d32f2f;
        }

        .summary-box .sub {
            font-size: 10px;
            color: #888;
            margin-top: 2px;
        }

        /* Entries header */
        .entries-info {
            padding: 10px 16px;
            font-size: 13px;
            color: #555;
            background: #fff;
            border-left: 1px solid black;
            border-right: 1px solid black;
        }

        /* Table */
        .table-wrap {
            background: #fff;
            overflow-x: auto;

        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;

        }

        thead th {
            background: #f5f5f5;
            padding: 8px 6px;
            text-align: left;
            font-weight: 600;
            color: #444;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
            border: 1px solid black;
        }

        thead th:nth-child(1) {
            width: 10%;
        }

        thead th:nth-child(2) {
            width: 45%;
        }

        thead th:nth-child(3) {
            width: 15%;
            text-align: right;
        }

        thead th:nth-child(4) {
            width: 15%;
            text-align: right;
        }

        thead th:nth-child(5) {
            width: 15%;
            text-align: right;
        }

        tbody td {
            padding: 7px 6px;
            vertical-align: middle;
            color: #333;
            border: 1px solid black;
        }

        tbody td:nth-child(3),
        tbody td:nth-child(4),
        tbody td:nth-child(5) {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        /* Date section headers */
        .date-header td {
            background: #fafafa;
            font-weight: 600;
            color: #222;
            padding: 8px 6px;
            border: 1px solid black;
        }

        .date-header td:first-child {
            padding-left: 8px;
        }

        /* Month totals */
        .month-total td {
            background: #f8f8f8;
            font-weight: 600;
            color: #333;
            border: 1px solid black;
        }

        /* Purchase / Payment cell backgrounds */
        .purchase-cell {
            background: #e8f5e9;
            border-right: 1px solid #cccbcbff;
        }

        .payment-cell {
            background: #fce4ec;
            border-left: 1px solid #cccbcbff;
        }

        .balance-cr {
            color: #2e7d32;
        }

        .balance-dr {
            color: #d32f2f;
        }

        .opening-row td {
            background: #f5f5f5;
            color: #666;
            font-size: 11px;
        }

        /* Bottom promo bar */
        .promo-bar {
            background: #1a3a6e;
            color: #fff;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
        }

        .promo-bar .install-btn {
            background: #fff;
            color: #1a3a6e;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .promo-bar .help {
            font-size: 11px;
            opacity: 0.9;
        }

        /* Floating edit button */
        .fab {
            position: absolute;
            bottom: 70px;
            right: 16px;
            width: 48px;
            height: 48px;
            background: #e8eaf6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            z-index: 10;
        }

        .fab svg {
            width: 22px;
            height: 22px;
            fill: #3949ab;
        }

        /* ── Branded footer ── */
        .doc-footer {
            background: #111111;
            border-top: 2px solid #d4a017;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0;
        }

        .doc-footer .footer-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .doc-footer .footer-brand {
            font-size: 13px;
            font-weight: 700;
            color: #f0c14b;
            letter-spacing: 0.06em;
        }

        .doc-footer .footer-sep {
            width: 1px;
            height: 18px;
            background: rgba(212, 160, 23, 0.35);
        }

        .doc-footer .footer-note {
            font-size: 10.5px;
            color: #888;
        }

        .doc-footer .footer-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }

        .doc-footer .footer-url {
            font-size: 11px;
            color: #d4a017;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        .doc-footer .footer-date {
            font-size: 10px;
            color: #666;
        }

        /* Android nav bar simulation */
        .nav-bar {
            height: 36px;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
        }

        .nav-bar span {
            color: #fff;
            font-size: 18px;
            opacity: 0.9;
        }

        /* Second partial view (bottom of screenshot) */
        .partial-view {
            margin-top: 8px;
            border-top: 4px solid #ddd;
            opacity: 0.95;
        }

        .partial-view .blue-banner {
            padding: 10px 16px;
        }

        /* Utility */
        .empty {
            color: transparent;
        }

        @media print {

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            body {
                width: 100%;
                margin: 0;
            }


        }
    </style>
</head>

<body>
    @php
        /*
        |--------------------------------------------------------------
        | Pre-compute summary totals & group rows by month
        |--------------------------------------------------------------
        */
        $totalCredit = $data->sum('credit'); // Purchase (what the party owes us)
        $totalDebit = $data->sum('debit'); // Payment (what the party has paid)
        $closingBal = ($openingBalance ?? 0) + $totalCredit - $totalDebit;

        // Group rows by "Month Year" (e.g. "August 2021")
        $grouped = $data->groupBy(fn($row) => \Carbon\Carbon::parse($row->date)->format('F Y'));

        $runningBalance = $openingBalance ?? 0;
    @endphp

    <div>

        <!-- Top brand banner -->
        <div class="blue-banner">
            <span class="name">PARTY LEDGER</span>
            <span class="logo">
                {{-- <span class="logo-icon">TE</span> --}}
                {{-- Tijarat ERP --}}
            </span>
        </div>

        <!-- Statement title -->
        <div class="statement-header">
            <h1>{{ $party->full_name }} Statement</h1>
            @if ($party->phone)
                <div class="phone">Phone Number: {{ $party->phone }}</div>
            @endif
            <div class="period">({{ $fromDate }} - {{ $toDate }})</div>
            <div class="period">Branch: {{ $party->branch?->name ?? "-" }}</div>
        </div>

        <!-- Summary boxes -->
        <div class="summary-row">
            <div class="summary-box">
                <div class="label">Opening Balance</div>
                <div class="value">Rs{{ number_format($openingBalance ?? 0, 2) }}</div>
                <div class="sub">(on {{ $fromDate }})</div>
            </div>
            <div class="summary-box">
                <div class="label">Total Credit</div>
                <div class="value">Rs{{ number_format($totalCredit, 2) }}</div>
            </div>
            <div class="summary-box">
                <div class="label">Total Debit</div>
                <div class="value">Rs{{ number_format($totalDebit, 2) }}</div>
            </div>
            <div class="summary-box">
                <div class="label">Net Balance</div>
                @if ($closingBal >= 0)
                    <div class="value green">Rs{{ number_format(abs($closingBal), 2) }} Cr</div>
                    <div class="sub">(Receivable)</div>
                @else
                    <div class="value red">Rs{{ number_format(abs($closingBal), 2) }} Dr</div>
                    <div class="sub">(Advance)</div>
                @endif
            </div>
        </div>

        <!-- Entries count -->
        <div class="entries-info">No. of Entries: {{ $data->count() }} (All)</div>

        <!-- Transaction table -->
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Details</th>
                        <th>Credit</th>
                        <th>Debit</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @php $firstMonth = true; @endphp

                    @forelse ($grouped as $monthLabel => $rows)
                        <!-- Month / date group header -->
                        <tr class="date-header">
                            <td colspan="5">{{ $monthLabel }}</td>
                        </tr>

                        @if ($firstMonth)
                            <!-- Opening balance row shown once at the top -->
                            <tr class="opening-row">
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align:right;color:#888">
                                    (Opening Balance: {{ number_format($openingBalance ?? 0, 2) }})
                                </td>
                            </tr>
                            @php $firstMonth = false; @endphp
                        @endif

                        @php
                            $monthCredit = 0;
                            $monthDebit = 0;
                        @endphp

                        @foreach ($rows as $row)
                            @php
                                $credit = $row->credit ?? 0;
                                $debit = $row->debit ?? 0;
                                $runningBalance += $credit - $debit;
                                $monthCredit += $credit;
                                $monthDebit += $debit;
                            @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row->date)->format('d M') }}</td>
                                <td>{{ $row->narration }}</td>
                                <td class="purchase-cell">{{ number_format($credit, 2) }}</td>
                                <td class="payment-cell">{{ number_format($debit, 2) }}</td>

                                <td class="{{ $runningBalance >= 0 ? 'balance-cr' : 'balance-dr' }}">
                                    {{ number_format(abs($runningBalance), 2) }}
                                    {{ $runningBalance >= 0 ? 'Cr' : 'Dr' }}
                                </td>
                            </tr>
                        @endforeach

                        <!-- Month total row -->
                        <tr class="month-total">
                            <td colspan="2">{{ \Carbon\Carbon::parse($rows->first()->date)->format('F') }} Total
                            </td>
                            <td style="text-align:right">{{ number_format($monthCredit, 2) }}</td>
                            <td style="text-align:right">{{ number_format($monthDebit, 2) }}</td>
                            <td></td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:20px; color:#999;">
                                No transactions found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="doc-footer">
            <div class="footer-left">
                <span class="footer-brand">Tijarat ERP</span>
                <div class="footer-sep"></div>
                <span class="footer-note">Computer-generated document &bull; No signature required</span>
            </div>
            <div class="footer-right">
                <span class="footer-url">www.tijaraterp.com</span>
                <span class="footer-date">Generated: {{ date('d M Y, h:i A') }}</span>
            </div>
        </div>


    </div>
</body>

</html>
