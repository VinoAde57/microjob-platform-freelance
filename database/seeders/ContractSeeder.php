<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner.contoh@example.com'],
            [
                'name' => 'Owner Contoh',
                'password' => Hash::make('password'),
            ]
        );

        $worker = User::firstOrCreate(
            ['email' => 'worker.contoh@example.com'],
            [
                'name' => 'Worker Contoh',
                'password' => Hash::make('password'),
            ]
        );

        // 1. Kontrak Aktif (Sedang Dikerjakan)
        $jobActive = JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Desain Banner Promosi UMKM',
            'description' => 'Membuat 3 variasi banner promosi ukuran Instagram Feed dan Story.',
            'category' => 'Desain Grafis',
            'budget' => 350000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'closed',
        ]);

        $appActive = Application::create([
            'job_listing_id' => $jobActive->id,
            'user_id' => $worker->id,
            'message' => 'Saya siap mengerjakan desain banner dalam 3 hari.',
            'status' => Application::STATUS_ACCEPTED,
        ]);

        Contract::create([
            'job_listing_id' => $jobActive->id,
            'application_id' => $appActive->id,
            'owner_id' => $owner->id,
            'worker_id' => $worker->id,
            'agreed_budget' => 350000,
            'deadline' => $jobActive->deadline,
            'status' => Contract::STATUS_ACTIVE,
            'started_at' => now()->subDay(),
        ]);

        // 2. Kontrak Selesai & Sudah Dibayar (Paid)
        $jobPaid = JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Redesign Landing Page Produk Kopi',
            'description' => 'Pembuatan desain UI/UX landing page responsif menggunakan Figma.',
            'category' => 'UI/UX Design',
            'budget' => 1200000,
            'deadline' => now()->subDays(2)->toDateString(),
            'status' => 'closed',
        ]);

        $appPaid = Application::create([
            'job_listing_id' => $jobPaid->id,
            'user_id' => $worker->id,
            'message' => 'Berpengalaman merancang landing page F&B.',
            'status' => Application::STATUS_ACCEPTED,
        ]);

        Contract::create([
            'job_listing_id' => $jobPaid->id,
            'application_id' => $appPaid->id,
            'owner_id' => $owner->id,
            'worker_id' => $worker->id,
            'agreed_budget' => 1200000,
            'deadline' => $jobPaid->deadline,
            'status' => Contract::STATUS_PAID,
            'submission_notes' => 'File Figma dan aset ekspor telah dikirimkan.',
            'submission_url' => 'https://www.figma.com/file/contoh-landing-page-kopi',
            'started_at' => now()->subDays(10),
            'submitted_at' => now()->subDays(4),
            'approved_at' => now()->subDays(3),
            'paid_at' => now()->subDays(2),
        ]);

        // 3. Tambahan 2 data uji acak via Factory
        Contract::factory()->submitted()->create();
        Contract::factory()->create();
    }
}
