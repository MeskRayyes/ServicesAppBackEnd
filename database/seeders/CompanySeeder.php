<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JobSkill;
use App\Models\JobQuestion;
use App\Models\Job;
use App\Models\Company;



class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::factory()
            ->count(3)
            ->has(
                Job::factory()
                    ->count(2)
                    ->has(JobSkill::factory()->count(2), 'skills')
                    ->has(JobQuestion::factory()->count(2), 'questions')
            , 'user')
            ->create();
    }
}
