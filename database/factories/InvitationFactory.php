<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvitationFactory extends Factory
{
    protected $model = Invitation::class;

    public function definition()
    {
        return [
            'job_id'       => Job::factory(),
            'requester_id' => User::factory(),
            'provider_id'  => User::factory(),
            'status'       => $this->faker->randomElement(['pending', 'accepted', 'rejected']),
        ];
    }
}
