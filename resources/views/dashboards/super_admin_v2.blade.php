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

        {{-- Active Users --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Active Users</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalActiveUsers) }}</h4>
                            <span class="text-muted font-size-12">System users</span>
                        </div>
                        <div class="stat-icon success">
                            <i class="bx bx-user"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active Branches --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Active Branches</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalActiveBranches) }}</h4>
                            <span class="text-muted font-size-12">Currently active branches</span>
                        </div>
                        <div class="stat-icon primary">
                            <i class="bx bx-buildings"></i>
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

        {{-- Today's Unapproved --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Today's Unapproved</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalTodayUnapprovedEntries) }}</h4>
                            <span class="text-muted font-size-12">Pending approval today</span>
                        </div>
                        <div class="stat-icon warning">
                            <i class="bx bx-time-five"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today's Balance (All) --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Today's Balance (All)</p>
                            <h4 class="mb-1 fw-semibold">
                                {{ number_format($totalTodayBalanceIncludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">Including all sensitivity levels</span>
                        </div>
                        <div class="stat-icon success">
                            <i class="bx bx-wallet"></i>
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
                            <p class="text-muted fw-medium mb-2">Today's Balance (Public)</p>
                            <h4 class="mb-1 fw-semibold">
                                {{ number_format($totalTodayBalanceExcludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">Low & Medium sensitivity only</span>
                        </div>
                        <div class="stat-icon primary">
                            <i class="bx bx-shield-quarter"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Entries --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Total Entries</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalEntriesCount) }}</h4>
                            <span class="text-muted font-size-12">All journal entries</span>
                        </div>
                        <div class="stat-icon primary">
                            <i class="bx bx-notepad"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Unapproved Entries --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Unapproved Entries</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalUnapprovedEntries) }}</h4>
                            <span class="text-muted font-size-12">Pending approval</span>
                        </div>
                        <div class="stat-icon danger">
                            <i class="bx bx-error-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Balance (All) --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Total Balance (All)</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalBalanceIncludingSensitiveParties, 2) }}
                            </h4>
                            <span class="text-muted font-size-12">Including all sensitivity levels</span>
                        </div>
                        <div class="stat-icon success">
                            <i class="bx bx-wallet"></i>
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
                            <p class="text-muted fw-medium mb-2">Total Balance (Public)</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($totalBalanceExcludingSensitiveParties, 2) }}
                            </h4>
                            <span class="text-muted font-size-12">Low & Medium sensitivity only</span>
                        </div>
                        <div class="stat-icon info">
                            <i class="bx bx-shield-quarter"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Current Month Stock In --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Current Month Stock In</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($currentMonthStockIn) }}</h4>
                            <span class="text-muted font-size-12">Total purchased qty</span>
                        </div>
                        <div class="stat-icon success">
                            <i class="bx bx-download"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Current Month Stock Out --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Current Month Stock Out</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($currentMonthStockOut) }}</h4>
                            <span class="text-muted font-size-12">Total sold qty</span>
                        </div>
                        <div class="stat-icon warning">
                            <i class="bx bx-upload"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Available Stock --}}
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium mb-2">Available Stock</p>
                            <h4 class="mb-1 fw-semibold">{{ number_format($availableStock) }}</h4>
                            <span class="text-muted font-size-12">Overall balance qty</span>
                        </div>
                        <div class="stat-icon primary">
                            <i class="bx bx-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== CHARTS ROW ===================== --}}
    <div class="row g-3 mb-4">
        {{-- Doughnut: Approved vs Unapproved --}}
        <div class="col-xl-4 col-lg-6">
            <div class="card section-card h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Entries Status</h5>
                    <div class="chart-container" style="position: relative; height: 260px;">
                        <canvas id="entriesStatusChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-4 mt-3">
                        <div class="text-center">
                            <div class="fw-semibold text-success">{{ number_format($totalApprovedEntries) }}</div>
                            <small class="text-muted">Approved</small>
                        </div>
                        <div class="text-center">
                            <div class="fw-semibold text-danger">{{ number_format($totalUnapprovedEntries) }}</div>
                            <small class="text-muted">Unapproved</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Doughnut: Sensitive vs Public Balance --}}
        <div class="col-xl-4 col-lg-6">
            <div class="card section-card h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Balance Exposure</h5>
                    <div class="chart-container" style="position: relative; height: 260px;">
                        <canvas id="balanceExposureChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-4 mt-3">
                        <div class="text-center">
                            <div class="fw-semibold text-primary">
                                {{ number_format($totalBalanceExcludingSensitiveParties, 0) }}</div>
                            <small class="text-muted">Public</small>
                        </div>
                        <div class="text-center">
                            <div class="fw-semibold text-warning">{{ number_format($sensitiveBalanceDiff, 0) }}</div>
                            <small class="text-muted">Sensitive</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bar: Balance History (last 6 days) --}}
        <div class="col-xl-4">
            <div class="card section-card h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Balance Trend (6 Days)</h5>
                    <div class="chart-container" style="position: relative; height: 260px;">
                        <canvas id="balanceTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== TABLES ===================== --}}
    <div class="row g-3 mb-4">
        {{-- Recent Journal Activity --}}
        <div class="col-xl-6">
            <div class="card section-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Recent Journal Activity</h5>
                        @can('journal_entries.view')
                            <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-outline-gold">
                                View All
                            </a>
                        @endcan
                    </div>

                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Party</th>
                                    <th class="text-end">Debit</th>
                                    <th class="text-end">Credit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentEntries as $entry)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                        <td class="fw-medium">{{ $entry->party->full_name ?? 'No Party' }}</td>
                                        <td class="text-end">{{ number_format($entry->debit, 2) }}</td>
                                        <td class="text-end">{{ number_format($entry->credit, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="bx bx-info-circle font-size-20 d-block mb-2"></i>
                                            No journal entries yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Balance History Table --}}
        <div class="col-xl-6">
            <div class="card section-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Balance History</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>OB</th>
                                    <th>DR</th>
                                    <th>CR</th>
                                    <th>CB</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($balanceHistories as $history)
                                    <tr>
                                        <td>{{ $history['date'] }}</td>
                                        <td>{{ number_format($history['previous_balance'], 2) }}</td>
                                        <td>{{ number_format($history['debit'], 2) }}</td>
                                        <td>{{ number_format($history['credit'], 2) }}</td>
                                        <td class="fw-medium">{{ number_format($history['new_balance'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            <i class="bx bx-info-circle font-size-20 d-block mb-2"></i>
                                            No History To Show.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== BRANCH BALANCES (All Branches mode) ===================== --}}
    @if ($branchBalances->isNotEmpty())
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card section-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Branch Balances</h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-nowrap align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Branch</th>
                                        <th>Status</th>
                                        <th>Entries</th>
                                        <th>DR</th>
                                        <th>CR</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($branchBalances as $branchBalance)
                                        <tr>
                                            <td>{{ $branchBalance['name'] }}</td>
                                            <td>
                                                @if ($branchBalance['is_active'])
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($branchBalance['entries_count']) }}</td>
                                            <td>{{ number_format($branchBalance['total_debit'], 2) }}</td>
                                            <td>{{ number_format($branchBalance['total_credit'], 2) }}</td>
                                            <td class="fw-medium">{{ number_format($branchBalance['balance'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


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

            // ---------- 2. Balance Exposure (Doughnut) ----------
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
            });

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
