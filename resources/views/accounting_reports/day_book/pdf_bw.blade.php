<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Day Book</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #000;
        }

        .container {
            width: 80%;
            padding: 15px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .header-table td {
            padding: 5px;
            font-size: 14px;
        }

        .header-table .right {
            text-align: right;
        }

        .ledger-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ledger-table th,
        .ledger-table td {

            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;

        }

        .ledger-table th {
            background: #efefef;
            text-align: center;
        }

        .amount {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #efefef;
            color: #000;
        }

        .summary {

            width: 40%;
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
        .table-warning {
            background-color: #fff3cd !important;
        }
        .table-danger {
            background-color: #f8d7da !important;
        }
        .table-muted {
            color: #6c757d !important;
        }

        .back-btn {
            background: #e67e22;
        }

        @media print {
            .floating-actions {
                display: none !important;
            }
        }

        @page {
            margin: 15mm;
        }

        @media print {

            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }

        }
    </style>

</head>

<body>
    <div class="container">

        <h2>DAY BOOK</h2>
        <div style="text-align: center;">Branch: {{ auth()->user()->currentBranchName() }}</div>

        <table class="header-table">
            <tr>
                <td width="50%">
                    <strong>Date :</strong>

                    @if (isset($fromDate) && isset($toDate))
                        {{ date('d-m-Y', strtotime($fromDate)) }}
                        -
                        {{ date('d-m-Y', strtotime($toDate)) }}
                    @else
                        {{ date('d-m-Y') }}
                    @endif
                </td>

                <td class="right">
                    <strong>Opening Balance :</strong>
                    {{ number_format($openingBalance, 2) }}
                </td>
            </tr>
        </table>

        <table class="ledger-table">

            <thead>
                
                <tr>
                    <th width="10%">Date</th>
                    <th width="15%">Party</th>
                    <th width="45%">Narration</th>
                    <th width="15%">Credit</th>
                    <th width="15%">Debit</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($creditJournalEntries as $entry)
                    <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                        <td>{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                        <td>{{ $entry->party->full_name }}</td>
                        <td>{{ $entry->narration }}</td>
                        <td class="amount">{{ number_format($entry->credit, 2) }}</td>
                        <td class="amount">{{ number_format($entry->debit, 2) }}</td>
                    </tr>
                @endforeach
                @foreach ($debitJournalEntries as $entry)
                    <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                        <td>{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                        <td>{{ $entry->party->full_name }}</td>
                        <td>{{ $entry->narration }}</td>
                        <td class="amount">{{ number_format($entry->credit, 2) }}</td>
                        <td class="amount">{{ number_format($entry->debit, 2) }}</td>
                    </tr>
                @endforeach

                <tr class="total">
                    <td colspan="3">Total</td>
                    <td class="amount">{{ number_format($totalCredit, 2) }}</td>
                    <td class="amount">{{ number_format($totalDebit, 2) }}</td>
                </tr>

        </table>

        <table class="summary">

            <tr>
                <th colspan="2">Summary</th>
            </tr>

            <tr>
                <td>Opening Balance</td>
                <td class="amount">
                    {{ number_format($openingBalance, 2) }}
                </td>
            </tr>

            <tr>
                <td>Total Credit</td>
                <td class="amount">
                    {{ number_format($totalCredit, 2) }}
                </td>
            </tr>


            <tr>
                <td>Total Debit</td>
                <td class="amount">
                    {{ number_format($totalDebit, 2) }}
                </td>
            </tr>

            
            <tr>
                <td><strong>Closing Balance</strong></td>
                <td class="amount">
                    <strong>{{ number_format($newBalance, 2) }}</strong>
                </td>
            </tr>

        </table>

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
