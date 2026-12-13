<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Balance Report</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #222;
            background: #fff;
        }

        .container {
            width: 80%;
            padding: 15px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 15px;
            color: #555;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .header-table td {
            padding: 5px;
            font-size: 13px;
        }

        .header-table .right {
            text-align: right;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }

        .report-table th {
            background: #efefef;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .total {
            font-weight: bold;
            background: #f4f4f4;
        }

        .summary {
            width: 35%;
            margin-top: 25px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .summary th,
        .summary td {
            border: 1px solid #000;
            padding: 7px;
        }

        .summary th {
            background: #efefef;
            text-align: left;
        }

        .floating-actions {
            position: fixed;
            bottom: 25px;
            right: 25px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 9999;
        }

        .fab {
            min-width: 58px;
            height: 58px;
            border: none;
            border-radius: 50%;
            color: #fff;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            transition: all .3s ease;
        }

        .fab:hover {
            transform: translateY(-3px) scale(1.08);
        }

        .print-btn {
            background: #2980b9;
        }

        .pdf-btn {
            background: #27ae60;
        }

        .back-btn {
            background: #e67e22;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            body {
                margin: 0;
            }

            .container {
                width: 95%;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    @php
        $totalDebit = $data->sum('total_debit');
        $totalCredit = $data->sum('total_credit');
        $totalBalance = $data->sum('balance');
    @endphp

    <div class="container">
        <h2>Supplier Balance Report</h2>
        <div class="subtitle">Supplier Balance Statement</div>
        <div class="subtitle">Branch: {{ auth()->user()->currentBranchName() }}</div>

        <table class="header-table">
            <tr>
                <td>
                    <strong>Report Date:</strong> {{ date('d-m-Y') }}
                </td>
                <td class="right">
                    <strong>City:</strong> {{ $city }}
                </td>
            </tr>
            <tr>
                <td>
                    <strong>Balance Filter:</strong>
                    {{ $showZeroBalance ? 'Including zero balances' : 'Excluding zero balances' }}
                </td>
                <td class="right">
                    <strong>Total Parties:</strong> {{ $data->count() }}
                </td>
            </tr>
        </table>

        <table class="report-table">
            <thead>
                <tr>
                    <th width="4%">#</th>
                    <th width="8%">Code</th>
                    {{-- <th width="10%">Sensitivity</th> --}}
                    <th width="9%">Type</th>
                    <th>Name</th>
                    <th width="12%">City</th>
                    <th width="14%">Phone/Whatsapp</th>
                    <th width="10%">Credit (CR)</th>
                    <th width="10%">Debit (DR)</th>
                    <th width="11%">Balance (DR - CR)</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $row->code }}</td>
                        {{-- <td>{{ $row->sensitivity }}</td> --}}
                        <td>{{ $row->type }}</td>
                        <td>{{ $row->full_name }}</td>
                        <td>{{ $row->city->name ?? '' }}</td>
                        <td>{{ trim(($row->phone ?? '') . ' ' . ($row->whatsapp ?? '')) }}</td>
                        <td class="amount">{{ number_format($row->total_credit ?? 0, 2) }}</td>
                        <td class="amount">{{ number_format($row->total_debit ?? 0, 2) }}</td>
                        <td class="amount">{{ number_format($row->balance ?? 0, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No customer balances found.</td>
                    </tr>
                @endforelse

                <tr class="total">
                    <td colspan="6">Total</td>
                    <td class="amount">{{ number_format($totalDebit, 2) }}</td>
                    <td class="amount">{{ number_format($totalCredit, 2) }}</td>
                    <td class="amount">{{ number_format($totalBalance, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <table class="summary">
            <tr>
                <th colspan="2">Summary</th>
            </tr>
            <tr>
                <td>Total Debit</td>
                <td class="amount">{{ number_format($totalDebit, 2) }}</td>
            </tr>
            <tr>
                <td>Total Credit</td>
                <td class="amount">{{ number_format($totalCredit, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Total Balance</strong></td>
                <td class="amount"><strong>{{ number_format($totalBalance, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="floating-actions no-print">
        <button class="fab back-btn" onclick="history.back()" title="Back">
            Back
        </button>

        <button class="fab pdf-btn" onclick="window.print()" title="Save as PDF">
            PDF
        </button>

        <button class="fab print-btn" onclick="window.print()" title="Print">
            Print
        </button>
    </div>
</body>

</html>
