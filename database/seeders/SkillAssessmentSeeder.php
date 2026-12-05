<?php

namespace Database\Seeders;

use App\Models\SkillAssessment;
use App\Models\User;
use Illuminate\Database\Seeder;

class SkillAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'skill.tester@example.com'],
            ['name' => 'Skill Tester', 'password' => 'password'],
        );

        foreach ([
            [
                'skill_name' => 'Laravel',
                'score' => 88,
                'level' => SkillAssessment::LEVEL_ADVANCED,
            ],
            [
                'skill_name' => 'Desain Grafis',
                'score' => 67,
                'level' => SkillAssessment::LEVEL_INTERMEDIATE,
            ],
            [
                'skill_name' => 'Analisis Data',
                'score' => 42,
                'level' => SkillAssessment::LEVEL_BEGINNER,
            ],
        ] as $assessment) {
            SkillAssessment::updateOrCreate(
                ['user_id' => $user->id, 'skill_name' => $assessment['skill_name']],
                $assessment,
            );
        }
    }
}
