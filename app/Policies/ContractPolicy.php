<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    /**
     * Hanya owner (client) dan worker yang terlibat pada kontrak ini yang boleh melihatnya.
     */
    public function view(User $user, Contract $contract): bool
    {
        $ownerId = $contract->owner_id ?? $contract->client_id ?? $contract->jobListing?->user_id;
        $workerId = $contract->worker_id ?? $contract->application?->user_id;

        if (! $ownerId || ! $workerId) {
            return false;
        }

        return (int) $user->id === (int) $ownerId
            || (int) $user->id === (int) $workerId;
    }
}