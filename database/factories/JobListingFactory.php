<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement([
                'Web Development',
                'Design',
                'Writing',
                'Data Entry',
                'Digital Marketing',
            ]),
            'budget' => fake()->randomFloat(2, 100000, 5000000),
            'deadline' => now()->addDays(fake()->numberBetween(7, 30))->toDateString(),
            'status' => 'open',
        ];
    }
}
