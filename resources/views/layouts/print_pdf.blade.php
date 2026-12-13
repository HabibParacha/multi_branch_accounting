<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Report')</title>

    <style>
        /* =========================================================
           SHARED PRINT REPORT STYLES
           Change anything here → all reports update automatically
           ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Calibri', sans-serif;
            font-size: 12px;
            line-height: 1.35;
            color: #222;
            background: #fff;
        }

        .container {
            width: 95%;
            max-width: 1100px;
            padding: 12px 15px;
            margin: 0 auto;
        }

        /* ---------- Headings ---------- */
        h2,
        .doc-title {
            text-align: center;
            margin-bottom: 6px;
            text-transform: uppercase;
            font-size: 15px;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 12px;
            color: #555;
            font-size: 12px;
        }

        .doc-date {
            font-size: 12px;
            font-weight: bold;
            text-align: right;
        }

        /* ---------- Generic tables ---------- */
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 4px 6px;
            vertical-align: middle;
        }

        th {
            background-color: #f3f4f6;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: center;
        }

        /* ---------- Utility classes ---------- */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .label-cell {
            background-color: #f9fafb;
            font-weight: 600;
            width: 110px;
        }

        /* ---------- Amount colors (Ledger style) ---------- */
        .credit {
            color: #059669;
            font-weight: 500;
            text-align: right;
        }

        .debit {
            color: #dc2626;
            font-weight: 500;
            text-align: right;
        }

        .balance-positive {
            color: #059669;
            font-weight: 600;
            text-align: right;
        }

        .balance-negative {
            color: #dc2626;
            font-weight: 600;
            text-align: right;
        }

        /* ---------- Totals / Summary ---------- */
        .total,
        .summary-row {
            font-weight: bold;
            background: #f4f4f4;
        }

        .summary {
            width: 320px;
            margin-top: 20px;
            margin-left: auto;
        }

        .summary th {
            background: #efefef;
            text-align: left;
        }

        /* ---------- Header block (optional) ---------- */
        .header-block {
            width: 100%;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #2A3042;
        }

        .header-block td {
            border: none;
            padding: 2px 0;
            vertical-align: middle;
        }

        /* ---------- Footer ---------- */
        .footer {
            width: 100%;
            margin-top: 20px;
            border-top: 1px solid #d6d6d6;
            padding-top: 10px;
            font-size: 10px;
            color: #2A3042;
        }

        .footer td {
            border: none;
            padding: 4px 0;
            vertical-align: top;
        }

        /* ---------- Floating Action Buttons ---------- */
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
            font-size: 18px;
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

        /* ---------- Print settings ---------- */
        @page {
            size: A4 portrait;
            margin: 10mm 8mm;
        }

        @media print {
            body {
                margin: 5px;
            }

            .container {
                width: 100%;
                padding: 10px;
            }

            .no-print,
            .floating-actions {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        @yield('content')

        <table class="footer">
            <tr>
                <td style="width:20%;text-align:left;">
                    Powered by <strong>Tijarat ERP</strong>
                </td>

                <td style="width:60%;text-align:center;">
                    Computer-generated document • No signature required
                </td>

                <td style="width:20%;text-align:right;">
                    www.tijaraterp.com
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
