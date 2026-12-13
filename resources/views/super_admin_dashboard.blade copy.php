@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

@php
    $totalDebit = (float) ($entryTotals->debit ?? 0);
    $totalCredit = (float) ($entryTotals->credit ?? 0);
    $monthDebit = (float) ($monthTotals->debit ?? 0);
    $monthCredit = (float) ($monthTotals->credit ?? 0);
    $todayDebit = (float) ($todayTotals->debit ?? 0);
    $todayCredit = (float) ($todayTotals->credit ?? 0);
    $ledgerGap = abs($totalDebit - $totalCredit);
    $maxFlow = max($cashFlow->max(fn ($day) => max($day['debit'], $day['credit'])) ?? 0, 1);
@endphp

<style>
    .accounting-hero {
        background:
            radial-gradient(circle at top left, rgba(52, 195, 143, .22), transparent 30%),
            linear-gradient(135deg, #0f1f3d 0%, #172b4d 52%, #1d4f73 100%);
        border: 0;
        color: #fff;
        overflow: hidden;
    }

    .accounting-hero:after {
        background: rgba(255, 255, 255, .08);
        border-radius: 999px;
        content: "";
        height: 220px;
        position: absolute;
        right: -80px;
        top: -90px;
        width: 220px;
    }

    .dashboard-stat {
        border: 0;
        box-shadow: 0 .5rem 1rem rgba(15, 31, 61, .06);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dashboard-stat:hover {
        box-shadow: 0 .75rem 1.5rem rgba(15, 31, 61, .1);
        transform: translateY(-3px);
    }

    .stat-icon {
        align-items: center;
        display: inline-flex;
        height: 46px;
        justify-content: center;
        width: 46px;
    }

    .cash-flow-bar {
        background: #eef3f8;
        border-radius: 999px;
        height: 8px;
        overflow: hidden;
    }

    .cash-flow-bar span {
        display: block;
        height: 100%;
    }

    .quick-action-card {
        border: 1px solid #edf1f5;
        transition: border-color .2s ease, transform .2s ease;
    }

    .quick-action-card:hover {
        border-color: #556ee6;
        transform: translateY(-2px);
    }
</style>

<div class="row mb-3">
    <div class="col-12">
        <div class="card accounting-hero position-relative">
            <div class="card-body p-4 position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-success-subtle text-success mb-3">Accounting Control Room</span>
                        <h3 class="text-white mb-2">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h3>
                        <p class="text-white-50 mb-0">
                            Track journal movement, party exposure, and ledger balance from one clean dashboard.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <p class="text-white-50 mb-1">Ledger Difference</p>
                        <h2 class="text-white mb-2">{{ number_format($ledgerGap, 2) }}</h2>
                        @if ($ledgerGap == 0)
                            <span class="badge bg-success">Balanced</span>
                        @else
                            <span class="badge bg-warning text-dark">Needs Review</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Total Debit</p>
                        <h4 class="mb-1">{{ number_format($totalDebit, 2) }}</h4>
                        <span class="text-muted font-size-12">All journal entries</span>
                    </div>
                    <div class="stat-icon rounded-circle bg-primary-subtle text-primary">
                        <i class="bx bx-trending-up font-size-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Total Credit</p>
                        <h4 class="mb-1">{{ number_format($totalCredit, 2) }}</h4>
                        <span class="text-muted font-size-12">All journal entries</span>
                    </div>
                    <div class="stat-icon rounded-circle bg-success-subtle text-success">
                        <i class="bx bx-trending-down font-size-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Active Parties</p>
                        <h4 class="mb-1">{{ number_format($partyCounts->active ?? 0) }}</h4>
                        <span class="text-muted font-size-12">{{ number_format($partyCounts->total ?? 0) }} total ledgers</span>
                    </div>
                    <div class="stat-icon rounded-circle bg-info-subtle text-info">
                        <i class="bx bx-group font-size-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-stat">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Entries Today</p>
                        <h4 class="mb-1">{{ number_format($todayTotals->entries ?? 0) }}</h4>
                        <span class="text-muted font-size-12">Dr {{ number_format($todayDebit, 0) }} / Cr {{ number_format($todayCredit, 0) }}</span>
                    </div>
                    <div class="stat-icon rounded-circle bg-warning-subtle text-warning">
                        <i class="bx bx-notepad font-size-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">7 Day Debit / Credit Flow</h4>
                        <p class="card-title-desc mb-0">Daily activity from journal entries.</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">This Week</span>
                </div>

                @foreach ($cashFlow as $day)
                    @php
                        $debitWidth = ($day['debit'] / $maxFlow) * 100;
                        $creditWidth = ($day['credit'] / $maxFlow) * 100;
                    @endphp
                    <div class="row align-items-center mb-3">
                        <div class="col-sm-2 text-muted">{{ $day['label'] }}</div>
                        <div class="col-sm-5 mb-2 mb-sm-0">
                            <div class="d-flex justify-content-between font-size-12 mb-1">
                                <span>Debit</span>
                                <span>{{ number_format($day['debit'], 0) }}</span>
                            </div>
                            <div class="cash-flow-bar">
                                <span class="bg-primary" style="width: {{ $debitWidth }}%"></span>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="d-flex justify-content-between font-size-12 mb-1">
                                <span>Credit</span>
                                <span>{{ number_format($day['credit'], 0) }}</span>
                            </div>
                            <div class="cash-flow-bar">
                                <span class="bg-success" style="width: {{ $creditWidth }}%"></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">This Month</h4>

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <p class="text-muted mb-1">Debit Posted</p>
                        <h5 class="mb-0">{{ number_format($monthDebit, 2) }}</h5>
                    </div>
                    <i class="bx bx-up-arrow-circle text-primary font-size-24"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <p class="text-muted mb-1">Credit Posted</p>
                        <h5 class="mb-0">{{ number_format($monthCredit, 2) }}</h5>
                    </div>
                    <i class="bx bx-down-arrow-circle text-success font-size-24"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Monthly Entries</p>
                        <h5 class="mb-0">{{ number_format($monthTotals->entries ?? 0) }}</h5>
                    </div>
                    <i class="bx bx-calendar-check text-info font-size-24"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Ledger Mix</h4>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-primary-subtle text-primary p-2">Customers: {{ number_format($partyCounts->customers ?? 0) }}</span>
                    <span class="badge bg-success-subtle text-success p-2">Suppliers: {{ number_format($partyCounts->suppliers ?? 0) }}</span>
                    <span class="badge bg-info-subtle text-info p-2">Both: {{ number_format($partyCounts->party_both ?? 0) }}</span>
                    <span class="badge bg-secondary-subtle text-secondary p-2">Users: {{ number_format($usersCount ?? 0) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Recent Journal Activity</h4>
                    @can('journal_entries.view')
                        <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    @endcan
                </div>

                <div class="table-responsive">
                    <table class="table table-nowrap align-middle mb-0">
                        <thead class="table-light">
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
                                    <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                    <td>{{ $entry->party->full_name ?? 'No Party' }}</td>
                                    <td>
                                        <span class="badge {{ $entry->type === 'debit' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}">
                                            {{ ucfirst($entry->type) }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ number_format($entry->debit, 2) }}</td>
                                    <td class="text-end">{{ number_format($entry->credit, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No journal entries yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Top Party Balances</h4>

                @forelse ($partyBalances as $party)
                    <div class="d-flex align-items-center justify-content-between {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                        <div>
                            <h6 class="mb-1">{{ $party->full_name }}</h6>
                            <span class="text-muted font-size-12">{{ ucfirst($party->type) }}</span>
                        </div>
                        <div class="text-end">
                            <h6 class="mb-1 {{ $party->balance >= 0 ? 'text-primary' : 'text-success' }}">
                                {{ number_format(abs($party->balance), 2) }}
                            </h6>
                            <span class="badge {{ $party->balance >= 0 ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}">
                                {{ $party->balance >= 0 ? 'Debit' : 'Credit' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No parties found yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Quick Actions</h4>
                <div class="row g-3">
                    @can('journal_entries.create')
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('journal-entries.create') }}" class="quick-action-card card mb-0 text-body">
                                <div class="card-body">
                                    <i class="bx bx-list-plus text-primary font-size-24 mb-2"></i>
                                    <h6 class="mb-1">New Journal Entry</h6>
                                    <p class="text-muted mb-0 font-size-12">Record debit or credit</p>
                                </div>
                            </a>
                        </div>
                    @endcan

                    @can('parties.view')
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('parties.index') }}" class="quick-action-card card mb-0 text-body">
                                <div class="card-body">
                                    <i class="bx bx-user-plus text-success font-size-24 mb-2"></i>
                                    <h6 class="mb-1">Manage Parties</h6>
                                    <p class="text-muted mb-0 font-size-12">Customers and suppliers</p>
                                </div>
                            </a>
                        </div>
                    @endcan

                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('accounting-reports.supplier-balances.index') }}" class="quick-action-card card mb-0 text-body">
                            <div class="card-body">
                                <i class="bx bx-spreadsheet text-info font-size-24 mb-2"></i>
                                <h6 class="mb-1">Supplier Balance</h6>
                                <p class="text-muted mb-0 font-size-12">Review debit vs credit</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('accounting-reports.customer-balances.index') }}" class="quick-action-card card mb-0 text-body">
                            <div class="card-body">
                                <i class="bx bx-wallet text-warning font-size-24 mb-2"></i>
                                <h6 class="mb-1">Customer Balance</h6>
                                <p class="text-muted mb-0 font-size-12">Receivables and payables</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
