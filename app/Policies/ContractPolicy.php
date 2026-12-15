<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    /**
     * Hanya owner dan worker yang terlibat
     * dalam kontrak yang boleh melihatnya.
     */
    public function view(User $user, Contract $contract): bool
    {
        return (int) $user->id === (int) $contract->owner_id
            || (int) $user->id === (int) $contract->worker_id;
    }
}
