<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat atau mengambil owner.
        $owner = User::firstOrCreate(
            ['email' => 'contract-owner@example.test'],
            [
                'name' => 'Contract Test Owner',
                'password' => 'password',
            ]
        );

        // Membuat atau mengambil worker.
        $worker = User::firstOrCreate(
            ['email' => 'contract-worker@example.test'],
            [
                'name' => 'Contract Test Worker',
                'password' => 'password',
            ]
        );

        // Membuat atau mengambil lowongan milik owner.
        $job = JobListing::firstOrCreate(
            [
                'user_id' => $owner->id,
                'title' => 'Website Development Test Contract',
            ],
            [
                'description' => 'Pekerjaan pengembangan website untuk pengujian kontrak.',
                'category' => 'Web Development',
                'budget' => 1500000,
                'deadline' => now()->addDays(14)->toDateString(),
                'status' => 'open',
            ]
        );

        // Membuat atau mengambil lamaran worker.
        $application = Application::firstOrCreate(
            [
                'job_listing_id' => $job->id,
                'user_id' => $worker->id,
            ],
            [
                'message' => 'Saya bersedia mengerjakan pekerjaan ini.',
                'status' => Application::STATUS_ACCEPTED,
            ]
        );

        // Memastikan lamaran pengujian berstatus accepted.
        if ($application->status !== Application::STATUS_ACCEPTED) {
            $application->update([
                'status' => Application::STATUS_ACCEPTED,
            ]);
        }

        // Membuat satu kontrak untuk lamaran tersebut.
        Contract::firstOrCreate(
            ['application_id' => $application->id],
            [
                'job_listing_id' => $job->id,
                'owner_id' => $owner->id,
                'worker_id' => $worker->id,
                'amount' => $job->budget,
                'deadline' => $job->deadline,
                'status' => Contract::STATUS_ACTIVE,
                'revision_count' => 0,
            ]
        );
    }
}
