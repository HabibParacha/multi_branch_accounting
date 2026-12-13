<?php

namespace App\Policies;

use App\Enums\Sensitivity;
use App\Models\Party;
use App\Models\User;

class PartyPolicy
{
    
    private function canAccess(User $user, Party $party): bool
    {
        // Party sensitivity is disabled: every party of the branch is visible.
        // To enable it again, remove the next line and uncomment the block.
        return true;

        // if ($user->can('party_sensitivity.all')) {
        //     return true;
        // }

        // $levels = [Sensitivity::LOW->value];

        // if ($user->can('party_sensitivity.medium')) {
        //     $levels[] = Sensitivity::MEDIUM->value;
        // }

        // if ($user->can('party_sensitivity.high')) {
        //     $levels[] = Sensitivity::HIGH->value;
        // }

        // return in_array($party->sensitivity, $levels, true);

    }

    public function view(User $user, Party $party): bool
    {
        return $this->canAccess($user, $party);
    }

    public function update(User $user, Party $party): bool
    {
        return $this->canAccess($user, $party);
    }

    public function delete(User $user, Party $party): bool
    {
        return $this->canAccess($user, $party);
    }


}
