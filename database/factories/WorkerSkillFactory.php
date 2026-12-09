<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkerSkill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkerSkill>
 */
class WorkerSkillFactory extends Factory
{
    protected $model = WorkerSkill::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Desain Grafis',
            'Laravel',
            'Excel',
            'Penulisan Konten',
            'Editing Video',
            'UI/UX Design',
        ]);

        return [
            'user_id' => User::factory(),
            'name' => $name,
            'skill_key' => mb_strtolower($name),
            'portfolio_url' => fake()->optional()->url(),
        ];
    }
}
