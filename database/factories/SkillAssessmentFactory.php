<?php

namespace Database\Factories;

use App\Models\SkillAssessment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkillAssessment>
 */
class SkillAssessmentFactory extends Factory
{
    protected $model = SkillAssessment::class;

    public function definition(): array
    {
        $score = fake()->numberBetween(0, 100);

        return [
            'user_id' => User::factory(),
            'skill_name' => fake()->randomElement([
                'Laravel',
                'Desain Grafis',
                'Penulisan Konten',
                'Analisis Data',
                'Digital Marketing',
            ]),
            'score' => $score,
            'level' => match (true) {
                $score >= 80 => SkillAssessment::LEVEL_ADVANCED,
                $score >= 50 => SkillAssessment::LEVEL_INTERMEDIATE,
                default => SkillAssessment::LEVEL_BEGINNER,
            },
            'assessed_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function forSkill(string $skillName): static
    {
        return $this->state(fn (array $attributes) => ['skill_name' => $skillName]);
    }

    public function advanced(): static
    {
        return $this->state(fn (array $attributes) => [
            'score' => fake()->numberBetween(80, 100),
            'level' => SkillAssessment::LEVEL_ADVANCED,
        ]);
    }
}
