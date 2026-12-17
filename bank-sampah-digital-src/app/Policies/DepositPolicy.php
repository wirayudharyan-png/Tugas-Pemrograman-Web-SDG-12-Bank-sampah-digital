<?php

namespace App\Policies;

use App\Models\Deposit;
use App\Models\User;

class DepositPolicy
{
    /** Nasabah hanya boleh melihat setoran miliknya; staf boleh semua. */
    public function view(User $user, Deposit $deposit): bool
    {
        return $user->isStaff() || $deposit->user_id === $user->id;
    }
}
