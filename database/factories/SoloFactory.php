<?php

namespace Database\Factories;

use App\Models\Solo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SoloFactory extends Factory
{
    protected $model = Solo::class;

    public function definition()
    {
        return [
            'user_id' => User::factory()->create(['account_type' => 'solo']),
            'full_name' => $this->faker->name(),
            'age' => $this->faker->numberBetween(18, 60),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'phone' => $this->faker->phoneNumber(),
            'city' => $this->faker->city(),
            'zip_code' => $this->faker->postcode(),
            'job_title' => $this->faker->jobTitle(),
            'years_of_experience' => $this->faker->numberBetween(0, 20),
            'education_level' => $this->faker->randomElement(['High School', 'Bachelor', 'Master', 'PhD']),
            'preferred_work_nature' => $this->faker->randomElement(['On Site', 'Remote', 'Hybrid']),
            'skills' => [$this->faker->word(), $this->faker->word()],
        ];
    }
}

