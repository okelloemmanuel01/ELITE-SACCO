<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    /**
     * Determine if the user can view the loan.
     */
    public function view(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id || $user->isAdmin();
    }

    /**
     * Determine if the user can update the loan.
     */
    public function update(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id || $user->isAdmin();
    }
}
