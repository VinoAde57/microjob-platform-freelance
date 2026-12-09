<?php

namespace Database\Seeders;

use App\Models\SkillAssessment;
use App\Models\User;
use App\Models\WorkerSkill;
use Illuminate\Database\Seeder;

class SkillAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $worker = User::factory()->create([
            'name' => 'Worker Contoh',
            'email' => 'worker.contoh@example.com',
        ]);

        $assessor = User::factory()->create([
            'name' => 'Owner Contoh',
            'email' => 'owner.contoh@example.com',
        ]);

        $skill = WorkerSkill::factory()->create([
            'user_id' => $worker->id,
            'name' => 'Desain Grafis',
            'skill_key' => 'desain grafis',
            'portfolio_url' => 'https://example.com/portfolio',
        ]);

        SkillAssessment::factory()->count(3)->create([
            'worker_skill_id' => $skill->id,
            'assessor_id' => $assessor->id,
        ]);
    }
}
