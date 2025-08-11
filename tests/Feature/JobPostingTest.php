<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\JobSkill;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Job;
use App\Models\Solo;
use App\Models\Company;
use App\Models\JobQuestion;

use Laravel\Sanctum\Sanctum;

class JobPostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_post_a_job()
    {

        $user = User::factory()->create([
            'user_role' => 'seeker',
            'account_type' => 'company',
        ]);


        Sanctum::actingAs($user);

        $response = $this->postJson('/api/jobs', [
            'title' => 'Facebook Social Media Manager',
            'category' => 'Marketing',
            'job_type' => 'Full Time',
            'work_place' => 'On Site',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'experience_from' => 1,
            'experience_to' => 3,
            'salary_range' => '1500$/m',
            'deadline' => '2025-02-12',
            'skills' => ['Graphic', 'Art', 'PHP'],
            'questions' => [
                'Question One',
                'Question Two',
                'Question Three'
            ]
        ]);

        $response->assertStatus(201)
                 ->assertJson(['message' => 'Job posted successfully']);
    }

    /** @test */
    public function test_it_can_list_jobs_with_posted_by_from_solo_or_company()
    {

        $soloUser = User::factory()->create(['account_type' => 'solo']);
        Solo::factory()->create([
            'user_id' => $soloUser->id,
            'full_name' => 'Solo User'
        ]);
        $soloJob = Job::factory()->for($soloUser)->create();
        JobSkill::factory()->create(['job_id' => $soloJob->id, 'skill' => 'Laravel']);


        $companyUser = User::factory()->create(['account_type' => 'company']);
        Company::factory()->create([
            'user_id' => $companyUser->id,
            'company_name' => 'Company Inc'
        ]);
        $companyJob = Job::factory()->for($companyUser)->create();
        JobSkill::factory()->create(['job_id' => $companyJob->id, 'skill' => 'Flutter']);


        $response = $this->getJson('/api/jobs');

        $response->assertStatus(200)
                 ->assertJson([
                     'status' => true,
                     'message' => 'Jobs retrieved successfully',
                 ]);


        $postedByValues = collect($response->json('data'))->pluck('posted_by');
        $this->assertTrue($postedByValues->contains('Solo User'));
        $this->assertTrue($postedByValues->contains('Company Inc'));
    }

    /** @test */
    public function it_can_show_job_details_with_posted_by()
    {

        $user = User::factory()->create(['account_type' => 'solo']);
        Solo::factory()->create([
            'user_id' => $user->id,
            'full_name' => 'Solo Detail User'
        ]);
        $job = Job::factory()->for($user)->create();
        JobSkill::factory()->create(['job_id' => $job->id, 'skill' => 'PHP']);
        JobQuestion::factory()->create(['job_id' => $job->id, 'question_text' => 'Why you?']);

        $response = $this->getJson("/api/jobs/{$job->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'status' => true,
                     'message' => 'Job details retrieved successfully',
                     'data' => [
                         'id' => $job->id,
                         'posted_by' => 'Solo Detail User'
                     ]
                 ]);
    }
}


