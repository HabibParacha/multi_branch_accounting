@extends('layouts.app')

@section('title', 'View Invoice #' . $invoice->id)

@section('content')
    <style>
        /* ========== Screen Styles ========== */
        .invoice-wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        .invoice-header {
            /*background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%);*/
            background: #0f0f0f !important;
            color: white;
            border-radius: 10px;
            padding: 1.4rem 1.75rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 20px -5px rgba(30, 58, 95, 0.2);
        }

        .invoice-header h2 {
            font-weight: 700;
            font-size: 1.6rem;
            margin-bottom: 0.15rem;
        }

        .invoice-meta {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .info-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 3px 6px -1px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .info-card .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: #1e293b;
        }

        .info-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.15rem;
            font-weight: 600;
        }

        .info-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
        }

        .info-value.primary {
            color: #1e40af;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.7rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .items-table tbody td {
            padding: 0.7rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Summary under table */
        .invoice-summary {
            border-top: 2px solid #e2e8f0;
            background: #fafafa;
        }

        .invoice-summary td {
            padding: 0.55rem 0.75rem !important;
            font-size: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .invoice-summary .label {
            text-align: right;
            font-weight: 500;
            color: #475569;
            width: 70%;
        }

        .invoice-summary .value {
            text-align: right;
            font-weight: 600;
            width: 30%;
        }

        .invoice-summary .total-row td {
            background: #f1f5f9;
            font-weight: 700;
            border-top: 1px solid #e2e8f0;
        }

        .invoice-summary .net-row td {
            /*background: #1e3a5f !important;*/
            background: #0f0f0f !important;
            color: white;
            font-size: 1.05rem;
            font-weight: 700;
            /*border-top: 2px solid #1e3a5f;*/
            border-top: 2px solid #0f0f0f;
        }

        .text-plus {
            color: #059669;
        }

        .text-minus {
            color: #dc2626;
        }

        .action-buttons {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .btn-print {
            background: #0f766e;
            border-color: #0f766e;
            color: white;
        }

        .btn-print:hover {
            background: #0d9488;
            border-color: #0d9488;
            color: white;
        }

        /* ========== PRINT STYLES ========== */
        @media print {
            @page {
                size: A4;
                margin: 12mm 10mm;
            }

            body {
                font-size: 11px !important;
                line-height: 1.3 !important;
                color: #000 !important;
                background: white !important;
            }

            body * {
                visibility: hidden;
            }

            .invoice-wrapper,
            .invoice-wrapper * {
                visibility: visible;
            }

            .invoice-wrapper {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .invoice-header {
                /*background: #1e3a5f !important;*/
                background: #0f0f0f !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                border-radius: 5px !important;
                padding: 10px 14px !important;
                margin-bottom: 10px !important;
                box-shadow: none !important;
            }

            .invoice-header h2 {
                font-size: 16px !important;
                margin-bottom: 2px !important;
            }

            .invoice-meta {
                font-size: 10px !important;
            }

            .info-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                border-radius: 4px !important;
                margin-bottom: 10px !important;
            }

            .info-card .card-header {
                background: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                padding: 6px 10px !important;
                font-size: 11px !important;
            }

            .info-label {
                font-size: 8px !important;
                margin-bottom: 1px !important;
            }

            .info-value {
                font-size: 11px !important;
            }

            .items-table thead th {
                background: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-size: 9px !important;
                padding: 5px 6px !important;
            }

            .items-table tbody td {
                font-size: 10px !important;
                padding: 5px 6px !important;
            }

            .invoice-summary td {
                padding: 4px 6px !important;
                font-size: 10px !important;
            }

            .invoice-summary .net-row td {
                /*background: #1e3a5f !important;*/
                background: #0f0f0f !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-size: 12px !important;
            }

            .info-card,
            .invoice-header {
                break-inside: avoid;
            }
        }
    </style>

    @php
        $totalBags = $invoice->details->sum('sold_qty');
        $totalAmount = $invoice->details->sum('amount');

        $brokerageTotal = $totalBags * ($invoice->brokerage ?? 0);
        $cartageTotal = $totalBags * ($invoice->cartage ?? 0);
        $weighingTotal = $totalBags * ($invoice->weighing_charges ?? 0);

        $plusAmount = $invoice->plus_amount ?? 0;
        $minusAmount = $invoice->minus_amount ?? 0;

        $netAmount = $totalAmount - $brokerageTotal + $cartageTotal + $weighingTotal + $plusAmount - $minusAmount;
    @endphp

    <div class="invoice-wrapper">

        <!-- Top Action Bar (Hidden on Print) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Invoice Details</h4>
                <small class="text-muted">Invoice #{{ $invoice->id }}</small>
            </div>
            <div class="action-buttons">
                <button onclick="window.print()" class="btn btn-print btn-sm">
                    <i class="bx bx-printer me-1"></i> Print / Save PDF
                </button>

                @can('invoices.update')
                    <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-edit me-1"></i> Edit
                    </a>
                @endcan

                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h2 class="mb-0">INVOICE</h2>
                    <div class="invoice-meta">
                        #{{ $invoice->id }} &nbsp;•&nbsp;
                        {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') : '-' }}
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-semibold" style="font-size: 1.1rem;">{{ $invoice->party->full_name ?? 'Customer Name' }}
                    </div>
                    <div class="invoice-meta mt-1">
                        Due: {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') : 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Information -->
        <div class="info-card">
            <div class="card-header d-flex align-items-center">
                <i class="bx bx-info-circle me-2"></i> Invoice Information
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    <div class="col-md-3 col-3">
                        <div class="info-label">Customer / Party</div>
                        <div class="info-value primary">{{ $invoice->party->full_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-3 col-3">
                        <div class="info-label">Invoice Date</div>
                        <div class="info-value">
                            {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '-' }}
                        </div>
                    </div>

                    <div class="col-md-3 col-3">
                        <div class="info-label">Due Date</div>
                        <div class="info-value">
                            {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : '-' }}
                        </div>
                    </div>

                    <div class="col-md-3 col-3">
                        <div class="info-label">No. of Days</div>
                        <div class="info-value">
                            @if($invoice->invoice_date && $invoice->due_date)
                                {{ \Carbon\Carbon::parse($invoice->invoice_date)->diffInDays(\Carbon\Carbon::parse($invoice->due_date)) }} Days
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="col-md-3 col-3">
                        <div class="info-label">Broker Name</div>
                        <div class="info-value">{{ $invoice->broker_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-3 col-3">
                        <div class="info-label">Delivery Point</div>
                        <div class="info-value">{{ $invoice->delivery_point ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 col-6">
                        <div class="info-label">Remarks</div>
                        <div class="info-value">{{ $invoice->remarks ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Items + Summary (Classic Style) -->
        <div class="info-card">
            <div class="card-header d-flex align-items-center">
                <i class="bx bx-package me-2"></i> Invoice Items
            </div>

            <div class="table-responsive">
                <table class="items-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Marka</th>
                            <th>Lot / Garden</th>
                            <th class="text-end">Sold Qty</th>
                            <th class="text-end">Wgt/Unit</th>
                            <th class="text-end">Shortage</th>
                            <th class="text-end">Sold Wgt</th>
                            <th class="text-end">Rate</th>
                            <th class="text-end pe-3">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoice->details as $detail)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $detail->purchaseDetail->purchase->marka->name ?? '-' }}
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $detail->purchaseDetail->lot_no ?? '-' }}</div>
                                    <small class="text-muted"
                                        style="font-size: 0.8rem;">{{ $detail->purchaseDetail->garden_name ?? '-' }}</small>
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    {{ number_format($detail->sold_qty, 2) }}
                                </td>
                                <td class="text-end">{{ number_format($detail->wgt_per_unit, 2) }}</td>
                                <td class="text-end text-danger">{{ number_format($detail->shortage_wgt, 2) }}</td>
                                <td class="text-end fw-medium">{{ number_format($detail->sold_wgt, 2) }}</td>
                                <td class="text-end">{{ number_format($detail->rate, 2) }}</td>
                                <td class="text-end pe-3 fw-bold">{{ number_format($detail->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No items found for this invoice.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <!-- ===================== SUMMARY UNDER TABLE ===================== -->
                    <tfoot class="invoice-summary">
                        <!-- Total Bags + Total Amount -->
                        <tr class="total-row">
                            <td colspan="6" class="label">Total Bags</td>
                            <td colspan="2" class="value">{{ number_format($totalBags, 2) }}</td>
                        </tr>
                        <tr class="total-row">
                            <td colspan="6" class="label">Total Amount</td>
                            <td colspan="2" class="value">{{ number_format($totalAmount, 2) }}</td>
                        </tr>

                        <!-- Brokerage (only if > 0) -->
                        @if ($brokerageTotal > 0)
                            <tr>
                                <td colspan="6" class="label text-minus">
                                    Brokerage (−)
                                    <small class="text-muted">@ {{ number_format($invoice->brokerage ?? 0, 2) }}</small>
                                </td>
                                <td colspan="2" class="value text-minus">− {{ number_format($brokerageTotal, 2) }}</td>
                            </tr>
                        @endif

                        <!-- Cartage (only if > 0) -->
                        @if ($cartageTotal > 0)
                            <tr>
                                <td colspan="6" class="label text-plus">
                                    Cartage (+)
                                    <small class="text-muted">@ {{ number_format($invoice->cartage ?? 0, 2) }}</small>
                                </td>
                                <td colspan="2" class="value text-plus">+ {{ number_format($cartageTotal, 2) }}</td>
                            </tr>
                        @endif

                        <!-- Weighing (only if > 0) -->
                        @if ($weighingTotal > 0)
                            <tr>
                                <td colspan="6" class="label text-plus">
                                    Weighing (+)
                                    <small class="text-muted">@
                                        {{ number_format($invoice->weighing_charges ?? 0, 2) }}</small>
                                </td>
                                <td colspan="2" class="value text-plus">+ {{ number_format($weighingTotal, 2) }}</td>
                            </tr>
                        @endif

                        <!-- Plus Amount (only if > 0) -->
                        @if ($plusAmount > 0)
                            <tr>
                                <td colspan="6" class="label text-plus">
                                    Plus: {{ $invoice->plus_description ?: 'Other' }} (+)
                                </td>
                                <td colspan="2" class="value text-plus">+ {{ number_format($plusAmount, 2) }}</td>
                            </tr>
                        @endif

                        <!-- Minus Amount (only if > 0) -->
                        @if ($minusAmount > 0)
                            <tr>
                                <td colspan="6" class="label text-minus">
                                    Minus: {{ $invoice->minus_description ?: 'Other' }} (−)
                                </td>
                                <td colspan="2" class="value text-minus">− {{ number_format($minusAmount, 2) }}</td>
                            </tr>
                        @endif

                        <!-- Net Amount -->
                        <tr class="net-row">
                            <td colspan="6" class="label">Net Amount</td>
                            <td colspan="2" class="value">{{ number_format($netAmount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
