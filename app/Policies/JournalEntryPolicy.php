<?php

namespace App\Policies;

use App\Enums\Sensitivity;
use App\Models\JournalEntry;
use App\Models\User;

class JournalEntryPolicy
{
    private function canAccess(User $user, JournalEntry $journalEntry): bool
    {
        $party = $journalEntry->party;
        // Can access all sensitivities
        if ($user->can('party_sensitivity.all')) {
            return true;
        }

        $levels = [
            Sensitivity::LOW->value, // Everyone with access gets LOW
        ];
        
        if ($user->can('party_sensitivity.medium')) {
            $levels[] = Sensitivity::MEDIUM->value;
        }

        if ($user->can('party_sensitivity.high')) {
            $levels[] = Sensitivity::HIGH->value;
        }

        return in_array($party->sensitivity, $levels, true);
    }
    
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, JournalEntry $journalEntry): bool
    {
        return $this->canAccess($user, $journalEntry);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, JournalEntry $journalEntry): bool
    {
        return $this->canAccess($user, $journalEntry);
    }

   
}
