<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $job = JobListing::create([
            'user_id' => $owner->id,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['Desain Grafis', 'Pemrograman Web', 'Penulisan', 'Video & Animasi']),
            'budget' => fake()->numberBetween(150000, 2500000),
            'deadline' => now()->addDays(14)->toDateString(),
            'status' => 'closed',
        ]);

        $application = Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'message' => fake()->sentence(),
            'status' => Application::STATUS_ACCEPTED,
        ]);

        return [
            'job_listing_id' => $job->id,
            'application_id' => $application->id,
            'owner_id' => $owner->id,
            'worker_id' => $worker->id,
            'agreed_budget' => $job->budget,
            'deadline' => $job->deadline,
            'status' => Contract::STATUS_ACTIVE,
            'submission_notes' => null,
            'submission_url' => null,
            'revision_notes' => null,
            'started_at' => now()->subDays(2),
            'submitted_at' => null,
            'approved_at' => null,
            'paid_at' => null,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn () => [
            'status' => Contract::STATUS_SUBMITTED,
            'submission_notes' => 'Hasil pekerjaan sudah selesai sesuai brief.',
            'submission_url' => 'https://drive.google.com/file/d/contoh-hasil-kerja',
            'submitted_at' => now()->subHour(),
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => Contract::STATUS_PAID,
            'submission_notes' => 'Final deliverable terlampir.',
            'submission_url' => 'https://drive.google.com/file/d/final-deliverable',
            'submitted_at' => now()->subDays(2),
            'approved_at' => now()->subDay(),
            'paid_at' => now(),
        ]);
    }
}
