<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Solo;

use App\Models\JobSkill;
use App\Models\JobQuestion;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SoloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Solo::factory()
            ->count(5)
            ->has(
                Job::factory()
                    ->count(2)
                    ->has(JobSkill::factory()->count(2), 'skills')
                    ->has(JobQuestion::factory()->count(3), 'questions')
            , 'user')
            ->create();
    }
}
