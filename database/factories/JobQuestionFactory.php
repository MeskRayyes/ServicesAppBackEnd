<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\JobQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobQuestionFactory extends Factory
{
    protected $model = JobQuestion::class;

    public function definition()
    {
        return [
            'job_id' => Job::factory(),
            'question_text' => $this->faker->sentence(),
        ];
    }
}
