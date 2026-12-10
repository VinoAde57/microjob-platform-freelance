<?php

namespace Database\Factories;

use App\Models\SkillAssessment;
use App\Models\User;
use App\Models\WorkerSkill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkillAssessment>
 */
class SkillAssessmentFactory extends Factory
{
    protected $model = SkillAssessment::class;

    public function definition(): array
    {
        return [
            'worker_skill_id' => WorkerSkill::factory(),
            'assessor_id' => User::factory(),
            'score' => fake()->numberBetween(1, 5),
            'feedback' => fake()->optional()->sentence(),
            'assessed_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
