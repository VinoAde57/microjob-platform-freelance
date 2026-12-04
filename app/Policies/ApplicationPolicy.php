<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function withdraw(User $user, Application $application): bool
    {
        return $user->id === $application->user_id
            && $application->status === Application::STATUS_PENDING;
    }

    public function decide(User $user, Application $application): bool
    {
        $job = $application->jobListing()->withTrashed()->first();

        return $job !== null
            && $user->id === $job->user_id
            && $application->status === Application::STATUS_PENDING;
    }
}
