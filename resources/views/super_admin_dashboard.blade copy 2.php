@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

<style>
    /* ========== HERO ========== */
    .accounting-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #0f766e 100%);
        border: 0;
        border-radius: 1.25rem;
        color: #fff;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.35);
    }

    .accounting-hero::before {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(45, 212, 191, 0.25) 0%, transparent 70%);
        top: -120px;
        right: -80px;
        pointer-events: none;
    }

    .accounting-hero::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, transparent 70%);
        bottom: -60px;
        left: 40%;
        pointer-events: none;
    }

    /* ========== STAT CARDS ========== */
    .dashboard-stat {
        border: 0;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        overflow: hidden;
        position: relative;
    }

    .dashboard-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
    }

    .dashboard-stat .card-body {
        padding: 1.35rem 1.4rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        color: #64748b;
        margin-bottom: 0.35rem;
        text-transform: uppercase;
    }

    .stat-value {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.15rem;
        line-height: 1.2;
    }

    .stat-sub {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    /* Color accents */
    .icon-primary   { background: #e0e7ff; color: #4f46e5; }
    .icon-success   { background: #d1fae5; color: #059669; }
    .icon-info      { background: #e0f2fe; color: #0284c7; }
    .icon-warning   { background: #fef3c7; color: #d97706; }
    .icon-danger    { background: #fee2e2; color: #dc2626; }
    .icon-teal      { background: #ccfbf1; color: #0d9488; }

    /* ========== SECTION CARDS ========== */
    .section-card {
        border: 0;
        border-radius: 1.15rem;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .section-card .card-body {
        padding: 1.5rem 1.6rem;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0;
    }

    /* ========== TABLE ========== */
    .modern-table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        padding: 0.85rem 1rem;
    }

    .modern-table tbody td {
        padding: 0.95rem 1rem;
        vertical-align: middle;
        border-color: #f1f5f9;
        font-size: 0.9rem;
        color: #334155;
    }

    .modern-table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-soft-debit {
        background: #e0e7ff;
        color: #4338ca;
        font-weight: 600;
        font-size: 0.72rem;
        padding: 0.35em 0.7em;
        border-radius: 6px;
    }

    .badge-soft-credit {
        background: #d1fae5;
        color: #047857;
        font-weight: 600;
        font-size: 0.72rem;
        padding: 0.35em 0.7em;
        border-radius: 6px;
    }

    /* ========== QUICK ACTIONS ========== */
    .quick-action-card {
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: #fff;
        transition: all 0.22s ease;
        height: 100%;
        text-decoration: none !important;
        display: block;
    }

    .quick-action-card:hover {
        border-color: #6366f1;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.12);
    }

    .quick-action-card .card-body {
        padding: 1.35rem 1.25rem;
    }

    .qa-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 0.85rem;
    }

    .qa-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.2rem;
    }

    .qa-desc {
        font-size: 0.78rem;
        color: #94a3b8;
        margin: 0;
    }

    /* Spacing helpers */
    .stat-row {
        row-gap: 1.25rem;
    }
</style>

{{-- ==================== HERO ==================== --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card accounting-hero">
            <div class="card-body p-4 p-lg-5 position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-teal-subtle text-teal mb-3 px-3 py-2" style="background:rgba(45,212,191,.18);color:#5eead4;border-radius:50px;font-weight:600;">
                            <i class="bx bx-pulse me-1"></i> Accounting Control Room
                        </span>
                        <h2 class="text-white fw-bold mb-2" style="letter-spacing:-0.02em;">
                            Welcome back, {{ auth()->user()->name ?? 'Admin' }}
                        </h2>
                        <p class="text-white-50 mb-0 fs-6" style="max-width:480px;">
                            Track journal movement, party exposure, and ledger balances from one clean command center.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end d-none d-lg-block">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                             style="background:rgba(255,255,255,.1);backdrop-filter:blur(8px);">
                            <i class="bx bx-calendar text-teal-300"></i>
                            <span class="text-white-50 small">{{ $today->format('l, d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== STATS GRID ==================== --}}
<div class="row stat-row mb-4">
    {{-- Today's Date --}}
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Today’s Date</div>
                        <div class="stat-value">{{ $today->format('d M Y') }}</div>
                        <div class="stat-sub">{{ $today->format('l') }}</div>
                    </div>
                    <div class="stat-icon icon-primary">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Active Parties</div>
                        <div class="stat-value">{{ number_format($totalActiveParties) }}</div>
                        <div class="stat-sub">Active ledgers</div>
                    </div>
                    <div class="stat-icon icon-info">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Active Users</div>
                        <div class="stat-value">{{ number_format($totalActiveUsers) }}</div>
                        <div class="stat-sub">System users</div>
                    </div>
                    <div class="stat-icon icon-success">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Active Branches</div>
                        <div class="stat-value">{{ number_format($totalActiveBranches) }}</div>
                        <div class="stat-sub">Currently active</div>
                    </div>
                    <div class="stat-icon icon-teal">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Today’s Entries</div>
                        <div class="stat-value">{{ number_format($totalTodayEntriesCount) }}</div>
                        <div class="stat-sub">Created today</div>
                    </div>
                    <div class="stat-icon icon-warning">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Today’s Unapproved</div>
                        <div class="stat-value">{{ number_format($totalTodayUnapprovedEntries) }}</div>
                        <div class="stat-sub">Pending approval</div>
                    </div>
                    <div class="stat-icon icon-warning">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Today’s Balance (All)</div>
                        <div class="stat-value">{{ number_format($totalTodayBalanceIncludingSensitiveParties, 2) }}</div>
                        <div class="stat-sub">All sensitivity levels</div>
                    </div>
                    <div class="stat-icon icon-success">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Today’s Balance (Public)</div>
                        <div class="stat-value">{{ number_format($totalTodayBalanceExcludingSensitiveParties, 2) }}</div>
                        <div class="stat-sub">Low & Medium only</div>
                    </div>
                    <div class="stat-icon icon-primary">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Total Entries</div>
                        <div class="stat-value">{{ number_format($totalEntriesCount) }}</div>
                        <div class="stat-sub">All journal entries</div>
                    </div>
                    <div class="stat-icon icon-primary">
                        <i class="bx bx-file"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Unapproved Entries --}}
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Unapproved Entries</div>
                        <div class="stat-value">{{ number_format($totalUnapprovedEntries) }}</div>
                        <div class="stat-sub">Pending approval</div>
                    </div>
                    <div class="stat-icon icon-danger">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Total Balance (All)</div>
                        <div class="stat-value">{{ number_format($totalBalanceIncludingSensitiveParties, 2) }}</div>
                        <div class="stat-sub">All sensitivity levels</div>
                    </div>
                    <div class="stat-icon icon-success">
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
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-label">Total Balance (Public)</div>
                        <div class="stat-value">{{ number_format($totalBalanceExcludingSensitiveParties, 2) }}</div>
                        <div class="stat-sub">Low & Medium only</div>
                    </div>
                    <div class="stat-icon icon-info">
                        <i class="bx bx-shield-quarter"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== RECENT ACTIVITY + QUICK ACTIONS ==================== --}}
<div class="row g-4">
    {{-- Recent Journal Activity --}}
    <div class="col-xl-8">
        <div class="card section-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="section-title">
                        <i class="bx bx-list-ul me-2 text-primary"></i>
                        Recent Journal Activity
                    </h5>
                    @can('journal_entries.view')
                        <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            View All <i class="bx bx-right-arrow-alt ms-1"></i>
                        </a>
                    @endcan
                </div>

                <div class="table-responsive">
                    <table class="table modern-table table-nowrap align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Party</th>
                                <th>Type</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Credit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentEntries as $entry)
                                <tr>
                                    <td class="fw-medium">{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                    <td>{{ $entry->party->full_name ?? 'No Party' }}</td>
                                    <td>
                                        <span class="{{ $entry->type === 'debit' ? 'badge-soft-debit' : 'badge-soft-credit' }}">
                                            {{ ucfirst($entry->type) }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ number_format($entry->debit, 2) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($entry->credit, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bx bx-inbox font-size-24 d-block mb-2 opacity-50"></i>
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

    {{-- Quick Actions --}}
    <div class="col-xl-4">
        <div class="card section-card h-100">
            <div class="card-body">
                <h5 class="section-title mb-4">
                    <i class="bx bx-zap me-2 text-warning"></i>
                    Quick Actions
                </h5>

                <div class="row g-3">
                    @can('journal_entries.create')
                        <div class="col-12">
                            <a href="{{ route('journal-entries.create') }}" class="quick-action-card">
                                <div class="card-body">
                                    <div class="qa-icon" style="background:#e0e7ff;color:#4f46e5;">
                                        <i class="bx bx-list-plus"></i>
                                    </div>
                                    <div class="qa-title">New Journal Entry</div>
                                    <p class="qa-desc">Record debit or credit</p>
                                </div>
                            </a>
                        </div>
                    @endcan

                    @can('parties.view')
                        <div class="col-12">
                            <a href="{{ route('parties.index') }}" class="quick-action-card">
                                <div class="card-body">
                                    <div class="qa-icon" style="background:#d1fae5;color:#059669;">
                                        <i class="bx bx-user-plus"></i>
                                    </div>
                                    <div class="qa-title">Manage Parties</div>
                                    <p class="qa-desc">Customers & suppliers</p>
                                </div>
                            </a>
                        </div>
                    @endcan

                    <div class="col-12">
                        <a href="{{ route('accounting-reports.supplier-balances.index') }}" class="quick-action-card">
                            <div class="card-body">
                                <div class="qa-icon" style="background:#e0f2fe;color:#0284c7;">
                                    <i class="bx bx-spreadsheet"></i>
                                </div>
                                <div class="qa-title">Supplier Balance</div>
                                <p class="qa-desc">Review debit vs credit</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12">
                        <a href="{{ route('accounting-reports.customer-balances.index') }}" class="quick-action-card">
                            <div class="card-body">
                                <div class="qa-icon" style="background:#fef3c7;color:#d97706;">
                                    <i class="bx bx-wallet"></i>
                                </div>
                                <div class="qa-title">Customer Balance</div>
                                <p class="qa-desc">Receivables & payables</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection