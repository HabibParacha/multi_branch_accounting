@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')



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
                            <p class="text-muted fw-medium mb-2">Today's Date</p>
                            <h4 class="mb-1">{{ $today->format('d M Y') }}</h4>
                            <span class="text-muted font-size-12">
                                {{ $today->format('l') }}
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-primary-subtle text-primary">
                            <i class="bx bx-calendar font-size-24"></i>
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
                            <h4 class="mb-1">{{ number_format($totalActiveParties) }}</h4>
                            <span class="text-muted font-size-12">
                                Active ledgers
                            </span>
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
                            <p class="text-muted fw-medium mb-2">Active Users</p>
                            <h4 class="mb-1">{{ number_format($totalActiveUsers) }}</h4>
                            <span class="text-muted font-size-12">
                                System users
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-success-subtle text-success">
                            <i class="bx bx-user font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Active Branches</p>
                            <h4 class="mb-1">{{ number_format($totalActiveBranches) }}</h4>
                            <span class="text-muted font-size-12">
                                Currently active branches
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-info-subtle text-info">
                            <i class="bx bx-buildings font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Today's Entries</p>
                            <h4 class="mb-1">{{ number_format($totalTodayEntriesCount) }}</h4>
                            <span class="text-muted font-size-12">
                                Entries created today
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-warning-subtle text-warning">
                            <i class="bx bx-notepad font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Today's Unapproved Entries</p>
                            <h4 class="mb-1">{{ number_format($totalTodayUnapprovedEntries) }}</h4>
                            <span class="text-muted font-size-12">
                                Pending approval today
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-warning-subtle text-warning">
                            <i class="bx bx-time-five font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Today's Balance (All Parties)</p>
                            <h4 class="mb-1">{{ number_format($totalTodayBalanceIncludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">
                                Including all sensitivity levels
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-success-subtle text-success">
                            <i class="bx bx-wallet font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Today's Balance (Public)</p>
                            <h4 class="mb-1">{{ number_format($totalTodayBalanceExcludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">
                                Low & Medium sensitivity only
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-primary-subtle text-primary">
                            <i class="bx bx-shield-quarter font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Total Entries</p>
                            <h4 class="mb-1">{{ number_format($totalEntriesCount) }}</h4>
                            <span class="text-muted font-size-12">
                                All journal entries
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-primary-subtle text-primary">
                            <i class="bx bx-notepad font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Unapproved Entries</p>
                            <h4 class="mb-1">{{ number_format($totalUnapprovedEntries) }}</h4>
                            <span class="text-muted font-size-12">
                                Pending approval
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-danger-subtle text-danger">
                            <i class="bx bx-error-circle font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Total Balance (All Parties)</p>
                            <h4 class="mb-1">{{ number_format($totalBalanceIncludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">
                                Including all sensitivity levels
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-success-subtle text-success">
                            <i class="bx bx-wallet font-size-24"></i>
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
                            <p class="text-muted fw-medium mb-2">Total Balance (Public)</p>
                            <h4 class="mb-1">{{ number_format($totalBalanceExcludingSensitiveParties, 2) }}</h4>
                            <span class="text-muted font-size-12">
                                Low & Medium sensitivity only
                            </span>
                        </div>
                        <div class="stat-icon rounded-circle bg-info-subtle text-info">
                            <i class="bx bx-shield-quarter font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Recent Journal Activity</h4>
                        @can('journal_entries.view')
                            <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-outline-primary">View
                                All</a>
                        @endcan
                    </div>

                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead class="table-light">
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
                                        <td>{{ $entry->party->full_name ?? 'No Party' }}</td>
                                        <td class="text-end">{{ number_format($entry->debit, 2) }}</td>
                                        <td class="text-end">{{ number_format($entry->credit, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No journal entries yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Balance History</h4>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead class="table-light">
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
                                        <td>{{ $history['previous_balance'] }}</td>
                                        <td>{{ $history['credit'] }}</td>
                                        <td>{{ $history['debit'] }}</td>
                                        <td>{{ $history['new_balance'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No History To Show.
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Quick Actions</h4>
                    <div class="row g-3">
                        @can('journal_entries.create')
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ route('journal-entries.create') }}"
                                    class="quick-action-card card mb-0 text-body">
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
                            <a href="{{ route('accounting-reports.party-balances.index') }}"
                                class="quick-action-card card mb-0 text-body">
                                <div class="card-body">
                                    <i class="bx bx-spreadsheet text-info font-size-24 mb-2"></i>
                                    <h6 class="mb-1">Party Balance</h6>
                                    <p class="text-muted mb-0 font-size-12">Review debit vs credit</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('accounting-reports.party-ledger.index') }}"
                                class="quick-action-card card mb-0 text-body">
                                <div class="card-body">
                                    <i class="bx bx-wallet text-warning font-size-24 mb-2"></i>
                                    <h6 class="mb-1">Party Ledgers</h6>
                                    <p class="text-muted mb-0 font-size-12">Customer & supplier account statements</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
