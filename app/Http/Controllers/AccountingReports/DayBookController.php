<?php

namespace App\Http\Controllers\AccountingReports;

use App\Http\Controllers\Controller;
use App\Services\JournalEntryService;
use Illuminate\Http\Request;

class DayBookController extends Controller
{
    public function __construct(
        protected JournalEntryService $journalEntryService
    ) {
        $this->middleware('permission:accounting_reports.day_book')
            ->only(['index', 'pdf']);
    }

    public function index(Request $request)
    {
       
        // Only validate if request has data
        if ($request->all()) {
            $this->validateRequest($request);
        }

        [$startDate, $endDate] = $this->getDateRange($request);

        return view(
            'accounting_reports.day_book.index',
            $this->reportData($startDate, $endDate) + [
                'title' => 'Day Book Report',
            ]
        );
    }

    public function pdf(Request $request)
    {
        [$startDate, $endDate] = $this->getDateRange($request);

        return view(
            'accounting_reports.day_book.pdf',
            $this->reportData($startDate, $endDate) + [
                'title' => 'Day Book',
            ]
        );
    }

    private function reportData($startDate, $endDate): array
    {
        $openingBalance = $this->journalEntryService->calculateOpeningBalance(auth()->user(),$startDate);
        $debitJournalEntries = $this->journalEntryService->getJournalEntriesByType(auth()->user(),$startDate, $endDate, 'debit');
        $creditJournalEntries = $this->journalEntryService->getJournalEntriesByType(auth()->user(),$startDate, $endDate, 'credit');
        $totalDebit = $debitJournalEntries->sum('debit');
        $totalCredit = $creditJournalEntries->sum('credit');
        $newBalance = $openingBalance + ($totalCredit - $totalDebit);

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'openingBalance' => $openingBalance,
            'debitJournalEntries' => $debitJournalEntries,
            'creditJournalEntries' => $creditJournalEntries,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'newBalance' => $newBalance,
        ];
    }

    private function validateRequest(Request $request): void
    {
        $request->validate([
            'start_date' => ['date'],
            'end_date' => ['nullable', 'required_if:multiple_dates,1', 'date', 'after_or_equal:start_date'],
            'multiple_dates' => ['boolean'],
        ]);
    }

    private function getDateRange(Request $request): array
    {
        $startDate = $request->input('start_date',date('Y-m-d'));

        $endDate = $request->boolean('multiple_dates')
            ? $request->input('end_date')
            : $startDate;

        return [$startDate, $endDate];
    }
}