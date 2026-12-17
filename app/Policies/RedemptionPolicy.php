<?php

namespace App\Policies;

use App\Models\Redemption;
use App\Models\User;

class RedemptionPolicy
{
    public function view(User $user, Redemption $redemption): bool
    {
        return $user->isStaff() || $redemption->user_id === $user->id;
    }

    /** Hanya penukaran berstatus pending yang bisa dibatalkan, oleh pemilik atau staf. */
    public function cancel(User $user, Redemption $redemption): bool
    {
        return $redemption->isPending() && $this->view($user, $redemption);
    }
}
