@extends('layouts.app')

@section('title', $title ?? env('APP_NAME'))

@section('content')

    <style>
        /* ========== Brand Colors ========== */
        :root {
            --gold-400: #f0c14b;
            --gold-500: #d4a017;
            --gold-600: #b8860b;
            --gold-glow: rgba(212, 160, 23, 0.25);
        }

        /* ========== Hero ========== */
        .accounting-hero {
            background: linear-gradient(135deg, #0a0a0a 0%, #111111 45%, #1a1a1a 100%);
            border: 1px solid rgba(212, 160, 23, 0.15);
            border-radius: 1rem;
            color: #fff;
            overflow: hidden;
            position: relative;
        }

        [data-bs-theme="light"] .accounting-hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #3a3a3a 100%);
        }

        .accounting-hero::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -60px;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(212, 160, 23, 0.18) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .accounting-hero::after {
            content: "";
            position: absolute;
            bottom: -100px;
            left: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(212, 160, 23, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-badge {
            background: rgba(212, 160, 23, 0.15);
            color: var(--gold-400);
            border: 1px solid rgba(212, 160, 23, 0.3);
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        /* ========== Stat Cards ========== */
        .dashboard-stat {
            border: 1px solid transparent;
            border-radius: 1rem;
            transition: all 0.25s ease;
            height: 100%;
        }

        [data-bs-theme="dark"] .dashboard-stat {
            background: #161616;
            border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        [data-bs-theme="light"] .dashboard-stat {
            background: #fff;
            border-color: #edf1f5;
            box-shadow: 0 0.5rem 1rem rgba(15, 31, 61, 0.06);
        }

        .dashboard-stat:hover {
            transform: translateY(-4px);
        }

        [data-bs-theme="dark"] .dashboard-stat:hover {
            border-color: rgba(212, 160, 23, 0.35);
            box-shadow: 0 12px 32px rgba(212, 160, 23, 0.12);
        }

        [data-bs-theme="light"] .dashboard-stat:hover {
            box-shadow: 0 0.75rem 1.5rem rgba(15, 31, 61, 0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.35rem;
        }

        .stat-icon.gold {
            background: rgba(212, 160, 23, 0.15);
            color: var(--gold-400);
        }

        .stat-icon.primary {
            background: rgba(85, 110, 230, 0.15);
            color: #556ee6;
        }

        .stat-icon.success {
            background: rgba(52, 195, 143, 0.15);
            color: #34c38f;
        }

        .stat-icon.info {
            background: rgba(80, 165, 241, 0.15);
            color: #50a5f1;
        }

        .stat-icon.warning {
            background: rgba(241, 180, 76, 0.15);
            color: #f1b44c;
        }

        .stat-icon.danger {
            background: rgba(244, 106, 106, 0.15);
            color: #f46a6a;
        }

        /* ========== Section Cards ========== */
        .section-card {
            border-radius: 1rem;
            border: 1px solid transparent;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .section-card {
            background: #161616;
            border-color: rgba(255, 255, 255, 0.06);
        }

        [data-bs-theme="light"] .section-card {
            background: #fff;
            border-color: #edf1f5;
            box-shadow: 0 0.5rem 1rem rgba(15, 31, 61, 0.04);
        }

        .section-card .card-title {
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        /* ========== Tables ========== */
        [data-bs-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e9ecef;
            --bs-table-border-color: rgba(255, 255, 255, 0.06);
            --bs-table-striped-bg: rgba(255, 255, 255, 0.02);
            --bs-table-hover-bg: rgba(212, 160, 23, 0.06);
        }

        [data-bs-theme="dark"] .table thead th {
            background: rgba(255, 255, 255, 0.03);
            color: #adb5bd;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        [data-bs-theme="light"] .table thead th {
            background: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* ========== Quick Actions ========== */
        .quick-action-card {
            border-radius: 1rem;
            transition: all 0.25s ease;
            height: 100%;
            text-decoration: none !important;
        }

        [data-bs-theme="dark"] .quick-action-card {
            background: #1a1a1a;
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        [data-bs-theme="light"] .quick-action-card {
            background: #fff;
            border: 1px solid #edf1f5;
        }

        .quick-action-card:hover {
            transform: translateY(-4px);
        }

        [data-bs-theme="dark"] .quick-action-card:hover {
            border-color: rgba(212, 160, 23, 0.4);
            box-shadow: 0 12px 28px rgba(212, 160, 23, 0.12);
            background: #1e1e1e;
        }

        [data-bs-theme="light"] .quick-action-card:hover {
            border-color: #556ee6;
            box-shadow: 0 8px 20px rgba(85, 110, 230, 0.1);
        }

        .quick-action-card .action-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        /* Gold gradient button */
        .btn-gold {
            background: linear-gradient(135deg, #f0c14b 0%, #d4a017 50%, #b8860b 100%);
            color: #0a0a0a !important;
            border: none;
            font-weight: 600;
        }

        .btn-gold:hover {
            opacity: 0.92;
            color: #0a0a0a !important;
        }

        .btn-outline-gold {
            border: 1px solid rgba(212, 160, 23, 0.5);
            color: var(--gold-400);
            background: transparent;
        }

        .btn-outline-gold:hover {
            background: rgba(212, 160, 23, 0.12);
            border-color: var(--gold-400);
            color: var(--gold-400);
        }
    </style>

    {{-- ===================== HERO ===================== --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card accounting-hero">
                <div class="card-body p-4 p-lg-5 position-relative">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <span class="badge hero-badge mb-3 px-3 py-2">
                                <i class="bx bx-shield-quarter me-1"></i> Accounting Control Room
                            </span>
                            <h3 class="text-white mb-2 fw-bold">
                                Welcome back, {{ auth()->user()->name ?? 'Admin' }}
                            </h3>
                            <p class="text-white-50 mb-0" style="max-width: 520px;">
                                Track journal movement, party exposure, and ledger balance from one clean dashboard.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                                style="background: rgba(212,160,23,0.12); border: 1px solid rgba(212,160,23,0.25);">
                                <i class="bx bx-calendar text-warning"></i>
                                <span class="text-white fw-medium">{{ $today->format('d M Y') }}</span>
                                <span class="text-white-50">• {{ $today->format('l') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== STAT CARDS ===================== --}}
    <div class="row g-3 mb-4">

        {{-- Today's Date --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Today's Date</p>
                            <h4 class="mb-1 fw-semibold">{{ $today->format('d M Y') }}</h4>
                            <span class="text-muted font-size-12">{{ $today->format('l') }}</span>
                        </div>
                        <div class="stat-icon gold">
                            <i class="bx bx-calendar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active Parties --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Active Parties</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalActiveParties) }}</h4>
                            <span class="text-muted font-size-12">Active ledgers</span>
                        </div>
                        <div class="stat-icon info">
                            <i class="bx bx-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today's Entries --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Today's Entries</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalTodayEntriesCount) }}</h4>
                            <span class="text-muted font-size-12">Entries created today</span>
                        </div>
                        <div class="stat-icon warning">
                            <i class="bx bx-notepad"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        {{-- Today's Balance (Public) --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Today's Balance</p>
                            <h4 class="mb-1 fw-semibold">
                                {{ number_format($totalTodayBalanceIncludingSensitiveParties, 2) }}</h4>
                            {{-- <span class="text-muted font-size-12">Low & Medium sensitivity only</span> --}}
                            <span class="text-muted font-size-12">All parties</span>
                        </div>
                        <div class="stat-icon primary">
                            <i class="bx bx-shield-quarter"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- Total Balance (Public) --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Total Balance</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalBalanceIncludingSensitiveParties, 2) }}
                            </h4>
                            {{-- <span class="text-muted font-size-12">Low & Medium sensitivity only</span> --}}
                            <span class="text-muted font-size-12">All parties</span>
                        </div>
                        <div class="stat-icon info">
                            <i class="bx bx-shield-quarter"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>


    {{-- ===================== QUICK ACTIONS ===================== --}}
    <div class="row">
        <div class="col-12">
            <div class="card section-card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Quick Actions</h5>
                    <div class="row g-3">

                        @can('journal_entries.create')
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ route('journal-entries.create') }}" class="quick-action-card card mb-0">
                                    <div class="card-body">
                                        <div class="action-icon gold">
                                            <i class="bx bx-list-plus"></i>
                                        </div>
                                        <h6 class="mb-1 fw-semibold">New Journal Entry</h6>
                                        <p class="text-muted mb-0 font-size-12">Record debit or credit</p>
                                    </div>
                                </a>
                            </div>
                        @endcan

                        @can('parties.view')
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ route('parties.index') }}" class="quick-action-card card mb-0">
                                    <div class="card-body">
                                        <div class="action-icon success">
                                            <i class="bx bx-user-plus"></i>
                                        </div>
                                        <h6 class="mb-1 fw-semibold">Manage Parties</h6>
                                        <p class="text-muted mb-0 font-size-12">Customers and suppliers</p>
                                    </div>
                                </a>
                            </div>
                        @endcan

                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('accounting-reports.party-balances.index') }}"
                                class="quick-action-card card mb-0">
                                <div class="card-body">
                                    <div class="action-icon info">
                                        <i class="bx bx-spreadsheet"></i>
                                    </div>
                                    <h6 class="mb-1 fw-semibold">Party Balance</h6>
                                    <p class="text-muted mb-0 font-size-12">Review debit vs credit</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('accounting-reports.party-ledger.index') }}"
                                class="quick-action-card card mb-0">
                                <div class="card-body">
                                    <div class="action-icon warning">
                                        <i class="bx bx-wallet"></i>
                                    </div>
                                    <h6 class="mb-1 fw-semibold">Party Ledgers</h6>
                                    <p class="text-muted mb-0 font-size-12">Customer & supplier statements</p>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
{{-- ===================== CHART.JS ===================== --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ---------- 1. Entries Status (Doughnut) ----------
            new Chart(document.getElementById('entriesStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Unapproved'],
                    datasets: [{
                        data: [{{ $totalApprovedEntries }}, {{ $totalUnapprovedEntries }}],
                        backgroundColor: ['#34c38f', '#f46a6a'],
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => `${ctx.label}: ${ctx.raw.toLocaleString()}`
                            }
                        }
                    }
                }
            });

            {{-- // ---------- 2. Balance Exposure (Doughnut) ----------
            new Chart(document.getElementById('balanceExposureChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Public (Low+Med)', 'Sensitive'],
                    datasets: [{
                        data: [
                            {{ max(0, $totalBalanceExcludingSensitiveParties) }},
                            {{ max(0, $sensitiveBalanceDiff) }}
                        ],
                        backgroundColor: ['#556ee6', '#f1b44c'],
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx =>
                                    `${ctx.label}: ${Number(ctx.raw).toLocaleString(undefined, {minimumFractionDigits: 0})}`
                            }
                        }
                    }
                }
            }); --}}

            // ---------- 3. Balance Trend (Bar) ----------
            const historyLabels = @json(collect($balanceHistories)->pluck('date'));
            const closingBalances = @json(collect($balanceHistories)->pluck('new_balance'));

            new Chart(document.getElementById('balanceTrendChart'), {
                type: 'bar',
                data: {
                    labels: historyLabels,
                    datasets: [{
                        label: 'Closing Balance',
                        data: closingBalances,
                        backgroundColor: 'rgba(85, 110, 230, 0.75)',
                        borderColor: '#556ee6',
                        borderWidth: 1,
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => 'CB: ' + Number(ctx.raw).toLocaleString(undefined, {
                                    minimumFractionDigits: 2
                                })
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            },
                            ticks: {
                                callback: v => Number(v).toLocaleString()
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
