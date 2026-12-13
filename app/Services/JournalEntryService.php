<?php

namespace App\Services;

use App\Models\JournalEntry;

class JournalEntryService 
{
    /**
     * @param $startDate
     */
    public function calculateOpeningBalance($user,$startDate)
    {   
        return JournalEntry::query()
        ->with('party:id,full_name,sensitivity')
        ->visibleTo($user)
        ->where('date','<',$startDate)
        ->selectRaw('COALESCE(SUM(credit),0) - COALESCE(SUM(debit),0) as opening_balance') 
        ->value('opening_balance');
    }

    public function getJournalEntriesByType($user,$startDate, $endDate, $type)
    {
        return JournalEntry::query()
        ->with(['party:id,full_name,sensitivity', 'media'])
        ->visibleTo($user)
        ->where('type',$type)
        ->whereBetween('date', [$startDate, $endDate])
        ->orderBy('date', 'asc')
        ->orderBy('id', 'asc')
        ->get();
    }

    public function calculatePartyOpeningBalance($partyId, ?string $startDate = null)
    {
        if (!$startDate) {
            return 0;
        }

        return JournalEntry::query()
            ->where('party_id', $partyId)
            ->whereDate('date', '<', $startDate)
            ->selectRaw(
                'COALESCE(SUM(credit), 0) - COALESCE(SUM(debit), 0) as opening_balance'
            )
            ->value('opening_balance');
    }

    public function getPartyLedger(
    int $partyId,
    ?string $startDate = null,
    ?string $endDate = null
    ) {
        return JournalEntry::query()
            ->where('party_id', $partyId)
            ->when($startDate, fn ($query) =>
                $query->whereDate('date', '>=', $startDate)
            )
            ->when($endDate, fn ($query) =>
                $query->whereDate('date', '<=', $endDate)
            )
            ->with('media')
            ->orderBy('date')
            ->orderBy('id')
            ->get();
    }





}