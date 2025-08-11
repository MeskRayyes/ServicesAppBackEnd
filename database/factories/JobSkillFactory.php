<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\JobSkill;
use App\Models\Job;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobSkill>
 */
class JobSkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = JobSkill::class;

    public function definition()
    {
        return [
            'job_id' => Job::factory(),
            'skill'  => $this->faker->randomElement([
                'Laravel', 'Flutter', 'React', 'Node.js', 'Python', 'Django'
            ]),
        ];
    }
}
