<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition()
    {
        return [
            'user_id' => User::factory()->create(['account_type' => 'company']),
            'company_name' => $this->faker->company(),
            'industry' => $this->faker->randomElement(['IT', 'Finance', 'Healthcare', 'Education']),
            'established_year' => $this->faker->year(),
            'tax_license' => strtoupper($this->faker->bothify('??#####')),
            'company_size' => $this->faker->randomElement(['1-10', '11-50', '51-200', '200+']),
            'description' => $this->faker->sentence(),
            'phone' => $this->faker->phoneNumber(),
            'city' => $this->faker->city(),
            'address' => $this->faker->address(),
            'postal_code' => $this->faker->postcode(),
        ];
    }
}

