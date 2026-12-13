<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Ledger Report</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #333;
            line-height: 1.4;
        }

        .report-container {
            max-width: 1000px;
            margin: 15px auto;
            background: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
        }

        /* ====================== PRINT OPTIMIZATION ====================== */
        @page {
            size: A4 landscape;
            margin: 12mm 10mm;
        }

        @media print {
            body {
                background: white;
                margin: 0;
            }

            .report-container {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            th,
            td {
                padding: 6px 8px !important;
            }
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #2980b9);
            color: white;
            padding: 25px 35px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0 0 5px 0;
            font-size: 26px;
            font-weight: 700;
        }

        .header .subtitle {
            margin: 0;
            font-size: 16px;
            opacity: 0.95;
        }

        .party-info {
            padding: 18px 35px;
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 14.5px;
        }

        .info-block h3 {
            margin: 0 0 10px 0;
            font-size: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 4px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 14px;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: 500;
        }

        td {
            padding: 8px 8px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-end {
            text-align: right;
        }

        .opening {
            background: #e8f4f8 !important;
            font-weight: 600;
        }

        .closing {
            background: #d4edda !important;
            font-weight: 700;
            font-size: 15.5px;
        }

        .debit {
            color: #e74c3c;
        }

        .credit {
            color: #27ae60;
        }

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 12px;
            font-size: 13px;
            margin-top: 10px;
        }

        /* Floating Action Buttons */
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
            width: 58px;
            height: 58px;
            border: none;
            border-radius: 50%;
            color: #fff;
            font-size: 22px;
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

        @media print {
            .floating-actions {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="report-container">
        <!-- Header -->
        <div class="header">
            <h1>Customer Ledger Report</h1>
            <p class="subtitle">Transaction Statement</p>
            <p class="subtitle">Branch: {{ auth()->user()->currentBranchName() }}</p>
            <p style="margin: 8px 0 0 0; font-size: 15px;">
                <strong>Period:</strong> {{ $fromDate }} — {{ $toDate }}
            </p>
        </div>

        <!-- Customer Info -->
        <div class="party-info">
            <div>
                <h3>Customer Information</h3>
                <strong>{{ $party->full_name ?? 'Customer Name' }}</strong><br>
                {{ $party->type }}<br>
                {{ $party->phone ?? '' }} &nbsp; | &nbsp; {{ $party->email ?? '' }}
            </div>
            <div style="text-align: right;">
                <h3>Company</h3>
                <strong>Your Company Name</strong><br>
                Your Company Address<br>
                Report Date: {{ date('d-m-Y') }}
            </div>
        </div>

        <!-- Table -->
        <div style="padding: 0 35px 20px;">
            @if ($data)
                <table id="party-ledger-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">#</th>
                            <th style="width: 95px;">Date</th>
                            <th>Narration </th>
                            <th style="width: 110px;" class="text-end">Reference</th>
                            <th style="width: 115px;" class="text-end">Debit</th>
                            <th style="width: 115px;" class="text-end">Credit</th>
                            <th style="width: 125px;" class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Opening Balance -->
                        <tr class="opening">
                            <td colspan="3" style="text-align: right; font-weight: 600;">Opening Balance as on
                                {{ date('d-m-Y', strtotime($fromDate ?? now())) }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-end">{{ number_format($openingBalance, 2) }}</td>
                        </tr>

                        @php $balance = $openingBalance ?? 0; @endphp

                        @foreach ($data as $row)
                            @php
                                $balance += ($row->debit ?? 0) - ($row->credit ?? 0);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ date('d-m-Y', strtotime($row->date)) }}</td>
                                <td>{{ $row->narration }}</td>
                                <td class="text-end">{{ $row->reference_no }}</td>
                                <td class="text-end debit">{{ number_format($row->debit, 2) }}</td>
                                <td class="text-end credit">{{ number_format($row->credit, 2) }}</td>
                                <td class="text-end fw-bold">{{ number_format($balance, 2) }}</td>
                            </tr>
                        @endforeach

                        <!-- Closing Balance -->
                        <tr class="closing">
                            <td colspan="3" style="text-align: right; font-weight: 700;">Closing Balance</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-end">{{ number_format($balance, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p style="text-align:center; padding: 40px; color:#666;">No transactions found.</p>
            @endif
        </div>

        <div class="footer">
            This is a computer generated report • No signature required
        </div>
    </div>

    <!-- Print Buttons -->
    <div class="floating-actions">

        <button class="fab back-btn" onclick="history.back()" title="Back">
            ←
        </button>

        <button class="fab pdf-btn" onclick="window.print()" title="Save as PDF">
            📄
        </button>

        <button class="fab print-btn" onclick="window.print()" title="Print">
            🖨️
        </button>

    </div>
</body>

</html>
