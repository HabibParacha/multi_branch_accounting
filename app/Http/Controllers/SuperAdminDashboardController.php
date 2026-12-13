<?php

namespace App\Http\Controllers;

use App\Enums\Sensitivity;
use App\Models\Branch;
use App\Models\JournalEntry;
use App\Models\Party;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = Carbon::today();

        // Counts
        $totalActiveBranches = Branch::active()->count();
        $totalActiveParties  = Party::active()->count();
        $totalActiveUsers    = User::active()->ofCurrentBranch()->count();

        // Today
        $totalTodayEntriesCount                    = JournalEntry::whereDate('date', $today)->count();
        $totalTodayUnapprovedEntries               = $this->getUnapprovedEntriesCount($today);
        $totalTodayBalanceIncludingSensitiveParties = $this->getBalance($today);
        $totalTodayBalanceExcludingSensitiveParties = $this->getBalance(date: $today, excludeSensitive: true);

        // Total
        $totalEntriesCount                    = JournalEntry::count();
        $totalUnapprovedEntries               = $this->getUnapprovedEntriesCount();
        $totalBalanceIncludingSensitiveParties = $this->getBalance();
        $totalBalanceExcludingSensitiveParties = $this->getBalance(excludeSensitive: true);

        // Purchases Metrics
        $currentMonthStockIn = \App\Models\Purchase::whereMonth('purchase_date', $today->month)
                                ->whereYear('purchase_date', $today->year)
                                ->sum('total_purchased_qty');
                                
        $currentMonthStockOut = \App\Models\Purchase::whereMonth('purchase_date', $today->month)
                                ->whereYear('purchase_date', $today->year)
                                ->sum('total_sold_qty');
                                
        $availableStock = \App\Models\Purchase::sum('total_balance_qty');

        // Derived values for charts
        $totalApprovedEntries = max(0, $totalEntriesCount - $totalUnapprovedEntries);
        $sensitiveBalanceDiff = $totalBalanceIncludingSensitiveParties - $totalBalanceExcludingSensitiveParties;

        // Tables / Charts data
        $recentEntries   = $this->getRecentEntries(6);
        $balanceHistories = $this->getBalanceHistories($today, 6);

        // Super-admin only
        $branches = auth()->user()->hasRole('super-admin')
            ? Branch::active()->get()
            : collect();

        // Super-admin in "All Branches" mode: balance per branch
        $branchBalances = auth()->user()->isSuperAdmin() && ! auth()->user()->currentBranchId()
            ? $this->getBranchBalances()
            : collect();


        $isSuperAdmin = auth()->user()->hasRole('super-admin');    

        $view = $isSuperAdmin
            ? 'dashboards.super_admin_v2'
            : 'dashboards.users';

        return view($view, compact(
            'today',
            'totalActiveParties',
            'totalActiveUsers',
            'totalActiveBranches',

            'totalTodayEntriesCount',
            'totalTodayUnapprovedEntries',
            'totalTodayBalanceIncludingSensitiveParties',
            'totalTodayBalanceExcludingSensitiveParties',

            'totalEntriesCount',
            'totalUnapprovedEntries',
            'totalBalanceIncludingSensitiveParties',
            'totalBalanceExcludingSensitiveParties',

            'currentMonthStockIn',
            'currentMonthStockOut',
            'availableStock',

            // Chart helpers
            'totalApprovedEntries',
            'sensitiveBalanceDiff',

            'recentEntries',
            'balanceHistories',
            'branches',
            'branchBalances',
        ) + [
            'title' => 'Accounting Dashboard',
        ]);

    }

    private function getBalanceHistories($date, $days)
    {
        $history = [];
        $endDate = Carbon::parse($date);
        $startDate = $endDate->copy()->subDays($days - 1);

        $balance = JournalEntry::where('date', '<', $startDate->format('Y-m-d'))
            ->selectRaw('COALESCE(SUM(credit), 0) - COALESCE(SUM(debit), 0) AS balance')
            ->value('balance') ?? 0;

        for ($i = 0; $i < $days; $i++) {
            $currentDate   = $startDate->copy()->addDays($i);
            $formattedDate = $currentDate->format('Y-m-d');

            $credit = JournalEntry::whereDate('date', $formattedDate)->sum('credit');
            $debit  = JournalEntry::whereDate('date', $formattedDate)->sum('debit');

            $previousBalance = $balance;
            $newBalance      = $previousBalance + ($credit - $debit);

            $history[] = [
                'date'             => $currentDate->format('d-m-Y'),
                'previous_balance' => round($previousBalance, 2),
                'credit'           => round($credit, 2),
                'debit'            => round($debit, 2),
                'new_balance'      => round($newBalance, 2),
            ];

            $balance = $newBalance;
        }

        return $history;
    }

    private function getBranchBalances()
    {
        $totals = JournalEntry::query()
            ->selectRaw('branch_id, COUNT(*) as entries_count, COALESCE(SUM(debit),0) as total_debit, COALESCE(SUM(credit),0) as total_credit')
            ->groupBy('branch_id')
            ->get()
            ->keyBy('branch_id');

        return Branch::orderBy('name')->get()->map(function ($branch) use ($totals) {
            $total = $totals->get($branch->id);

            return [
                'name'          => $branch->name,
                'is_active'     => $branch->is_active,
                'entries_count' => (int) ($total->entries_count ?? 0),
                'total_debit'   => (float) ($total->total_debit ?? 0),
                'total_credit'  => (float) ($total->total_credit ?? 0),
                'balance'       => (float) ($total->total_credit ?? 0) - (float) ($total->total_debit ?? 0),
            ];
        });
    }

    private function getUnapprovedEntriesCount(?Carbon $date = null): int
    {
        return JournalEntry::query()
            ->when($date, fn ($q) => $q->whereDate('date', $date))
            ->where('is_approved', 0)
            ->count();
    }

    private function getBalance(?Carbon $date = null, bool $excludeSensitive = false): float
    {
        $query = JournalEntry::query();

        if ($date) {
            $query->whereDate('date', $date);
        }

        if ($excludeSensitive) {
            $query->whereHas('party', function ($q) {
                $q->whereIn('sensitivity', [
                    Sensitivity::LOW->value,
                    Sensitivity::MEDIUM->value,
                ]);
            });
        }

        return (float) $query
            ->selectRaw('COALESCE(SUM(credit),0) - COALESCE(SUM(debit),0) AS balance')
            ->value('balance');
    }

    private function getRecentEntries($count)
    {
        return JournalEntry::query()
            ->visibleTo(auth()->user())
            ->with('party:id,full_name,type')
            ->latest('date')
            ->latest('id')
            ->take($count)
            ->get();
    }
}