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
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            font-size: 12.5px;
            color: #1a1a1a;
            background: #fff;
            line-height: 1.45;
        }

        .container {
            width: 92%;
            max-width: 900px;
            margin: 0 auto;
            padding: 18px 12px 40px;
        }

        /* ========== BRAND HEADER ========== */
        .brand-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #d4a017;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .brand-left h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .brand-left .subtitle {
            font-size: 11px;
            color: #666;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .brand-right {
            text-align: right;
        }

        .brand-right .doc-title {
            font-size: 18px;
            font-weight: 700;
            color: #d4a017;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .brand-right .date-range {
            font-size: 12px;
            color: #444;
            margin-top: 3px;
        }

        /* ========== META INFO ========== */
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .meta-row .label {
            color: #555;
            font-weight: 500;
        }

        .meta-row .value {
            font-weight: 600;
            color: #111;
        }

        .opening-box {
            background: #faf6eb;
            border: 1px solid #e8d9a8;
            border-left: 4px solid #d4a017;
            padding: 8px 14px;
            border-radius: 4px;
            display: inline-block;
        }

        /* ========== LEDGER TABLE ========== */
        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .ledger-table th {
            background: #1f2a44;
            color: #fff;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 9px 8px;
            border: 1px solid #1f2a44;
            text-align: center;
        }

        .ledger-table td {
            border: 1px solid #d0d0d0;
            padding: 7px 8px;
            vertical-align: top;
        }

        .ledger-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .ledger-table .amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 12.5px;
        }

        .ledger-table .party-name {
            font-weight: 600;
            color: #222;
        }

        .ledger-table .narration {
            color: #444;
            font-size: 12px;
        }

        /* Unapproved highlight – soft red, still printable */
        .table-danger {
            background-color: #fff0f0 !important;
        }

        .table-danger td {
            border-color: #e8b4b4;
        }

        /* Total row */
        .total-row {
            background: #1f2a44 !important;
            color: #fff;
            font-weight: 700;
        }

        .total-row td {
            border-color: #1f2a44;
            padding: 9px 8px;
        }

        /* ========== SUMMARY BOX ========== */
        .summary-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 8px;
        }

        .summary {
            width: 280px;
            border-collapse: collapse;
            border: 1px solid #d4a017;
        }

        .summary th {
            background: #d4a017;
            color: #1a1a1a;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            padding: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .summary td {
            border: 1px solid #e0d0a0;
            padding: 7px 12px;
            font-size: 12.5px;
        }

        .summary .label {
            color: #444;
            font-weight: 500;
        }

        .summary .amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-family: 'Consolas', 'Courier New', monospace;
            font-weight: 600;
        }

        .summary .closing {
            background: #1f2a44;
            color: #fff;
            font-weight: 700;
        }

        .summary .closing td {
            border-color: #1f2a44;
            padding: 9px 12px;
        }

        /* ========== FOOTER ========== */
        .print-footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            color: #777;
        }

        /* ========== FLOATING ACTION BUTTONS (screen only) ========== */
        .floating-actions {
            position: fixed;
            bottom: 28px;
            right: 28px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 9999;
        }

        .fab {
            width: 56px;
            height: 56px;
            border: none;
            border-radius: 50%;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
            transition: all .25s ease;
        }

        .fab:hover {
            transform: translateY(-3px) scale(1.07);
        }

        .print-btn { background: #2980b9; }
        .pdf-btn   { background: #27ae60; }
        .back-btn  { background: #e67e22; }

        /* ========== PRINT STYLES ========== */
        @media print {
            body {
                font-size: 11.5px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .container {
                width: 100%;
                max-width: none;
                padding: 0;
            }

            .floating-actions {
                display: none !important;
            }

            .brand-header {
                border-bottom-width: 2.5px;
            }

            .ledger-table th {
                background: #1f2a44 !important;
                color: #fff !important;
            }

            .total-row {
                background: #1f2a44 !important;
                color: #fff !important;
            }

            .summary th {
                background: #d4a017 !important;
                color: #1a1a1a !important;
            }

            .summary .closing {
                background: #1f2a44 !important;
                color: #fff !important;
            }

            .opening-box {
                background: #faf6eb !important;
                border-left-color: #d4a017 !important;
            }

            .table-danger {
                background-color: #fff0f0 !important;
            }

            @page {
                margin: 12mm 10mm;
                size: A4;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <!-- Brand Header -->
        <div class="brand-header">
            <div class="brand-left">
                <h1>Accounting Control Room</h1>
                <div class="subtitle">Day Book Report</div>
                <div class="subtitle">Branch: {{ auth()->user()->currentBranchName() }}</div>
            </div>
            <div class="brand-right">
                <div class="doc-title">Day Book</div>
                <div class="date-range">
                    @if (isset($fromDate) && isset($toDate))
                        {{ date('d M Y', strtotime($fromDate)) }}
                        &nbsp;–&nbsp;
                        {{ date('d M Y', strtotime($toDate)) }}
                    @else
                        {{ date('d M Y') }}
                    @endif
                </div>
            </div>
        </div>

        <!-- Opening Balance -->
        <div class="meta-row">
            <div></div>
            <div class="opening-box">
                <span class="label">Opening Balance :</span>
                <span class="value">{{ number_format($openingBalance, 2) }}</span>
            </div>
        </div>

        <!-- Main Ledger Table -->
        <table class="ledger-table">
            <thead>
                <tr>
                    <th width="11%">Date</th>
                    <th width="18%">Party</th>
                    <th width="41%">Narration</th>
                    <th width="15%">Credit</th>
                    <th width="15%">Debit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($creditJournalEntries as $entry)
                    <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                        <td>{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                        <td class="party-name">{{ $entry->party->full_name ?? '—' }}</td>
                        <td class="narration">{{ $entry->narration }}</td>
                        <td class="amount">{{ number_format($entry->credit, 2) }}</td>
                        <td class="amount">{{ number_format($entry->debit, 2) }}</td>
                    </tr>
                @endforeach

                @foreach ($debitJournalEntries as $entry)
                    <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                        <td>{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                        <td class="party-name">{{ $entry->party->full_name ?? '—' }}</td>
                        <td class="narration">{{ $entry->narration }}</td>
                        <td class="amount">{{ number_format($entry->credit, 2) }}</td>
                        <td class="amount">{{ number_format($entry->debit, 2) }}</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="3" style="text-align: right; padding-right: 14px;">TOTAL</td>
                    <td class="amount">{{ number_format($totalCredit, 2) }}</td>
                    <td class="amount">{{ number_format($totalDebit, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary-wrapper">
            <table class="summary">
                <thead>
                    <tr>
                        <th colspan="2">Summary</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="label">Opening Balance</td>
                        <td class="amount">{{ number_format($openingBalance, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Total Credit</td>
                        <td class="amount">{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Total Debit</td>
                        <td class="amount">{{ number_format($totalDebit, 2) }}</td>
                    </tr>
                    <tr class="closing">
                        <td>Closing Balance</td>
                        <td class="amount">{{ number_format($newBalance, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="print-footer">
            <div>Generated on {{ now()->format('d M Y, h:i A') }}</div>
            <div>Accounting Control Room</div>
        </div>

    </div>

    <!-- Floating Action Buttons (hidden on print) -->
    <div class="floating-actions">
        <button class="fab back-btn" onclick="history.back()" title="Back">←</button>
        <button class="fab pdf-btn" onclick="window.print()" title="Save as PDF">📄</button>
        <button class="fab print-btn" onclick="window.print()" title="Print">🖨️</button>
    </div>

</body>
</html>