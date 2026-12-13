<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        return [
            'application_id' => Application::factory()->accepted(),
            'job_listing_id' => 1,
            'owner_id' => 1,
            'worker_id' => 1,
            'amount' => fake()->randomFloat(2, 100000, 5000000),
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => Contract::STATUS_ACTIVE,
            'revision_count' => 0,
            'submission_note' => null,
            'submission_url' => null,
            'revision_note' => null,
            'submitted_at' => null,
            'approved_at' => null,
            'paid_at' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Contract $contract) {
            $application = Application::with('jobListing.user')
                ->findOrFail($contract->application_id);

            $contract->job_listing_id = $application->job_listing_id;
            $contract->worker_id = $application->user_id;
            $contract->owner_id = $application->jobListing->user_id;
        });
    }

    public function submitted(): static
    {
        return $this->state(fn () => [
            'status' => Contract::STATUS_SUBMITTED,
            'submission_url' => 'https://example.com/hasil-pekerjaan',
            'submission_note' => 'Hasil awal pekerjaan sudah diserahkan.',
            'submitted_at' => now(),
        ]);
    }

    public function revisionRequested(): static
    {
        return $this->state(fn () => [
            'status' => Contract::STATUS_REVISION_REQUESTED,
            'submission_url' => 'https://example.com/hasil-pekerjaan',
            'submission_note' => 'Hasil awal pekerjaan sudah diserahkan.',
            'revision_note' => 'Mohon perbaiki bagian yang belum sesuai.',
            'revision_count' => 1,
            'submitted_at' => now()->subHours(2),
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => Contract::STATUS_APPROVED,
            'submission_url' => 'https://example.com/hasil-final',
            'submission_note' => 'Hasil pekerjaan sudah disetujui owner.',
            'submitted_at' => now()->subDay(),
            'approved_at' => now(),
        ]);
    }
}
