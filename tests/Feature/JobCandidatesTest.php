<?php

namespace Tests\Feature;

use App\Models\Job;
use Tests\TestCase;
use App\Models\Solo;
use App\Models\User;
use App\Models\ApplyService;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobCandidatesTest extends TestCase
{
    use RefreshDatabase;

   private function makeSoloProvider(array $overrides = []): User
{
    
    $user = User::factory()->create([
        'user_role'      => 'provider',
        'account_type'   => 'solo',
        'email_verified' => true,
    ]);


    Solo::create(array_merge([
        'user_id'               => $user->id,
        'full_name'             => 'Mohamed Ahmed',
        'age'                   => 25,
        'gender'                => 'male',
        'phone'                 => '01000000000',
        'city'                  => 'Cairo',
        'zip_code'              => '12345',
        'job_title'             => 'Developer',
        'years_experience'      => 2,
        'education_level'       => 'Bachelor',
        'preferred_work_nature' => 'full-time',   // or your enum value
        'skills'                => ['PHP','HTML'],// JSON array
    ], $overrides));

    return $user;
}
  /** @test */
    public function can_search_by_candidate_name_and_city()
    {
        $requester = User::factory()->create(['email_verified' => true]);
        $job = Job::factory()->create(['user_id' => $requester->id]);

        $pMatch = $this->makeSoloProvider(['full_name' => 'Mohamed Adel', 'city' => 'Cairo']);
        $pOther = $this->makeSoloProvider(['full_name' => 'Laila Hassan', 'city' => 'Giza']);

        ApplyService::create(['user_id' => $pMatch->id, 'job_id' => $job->id, 'answers' => []]);
        ApplyService::create(['user_id' => $pOther->id, 'job_id' => $job->id, 'answers' => []]);

        Sanctum::actingAs($requester);

        $this->getJson("/api/jobs/{$job->id}/candidates?q=mohamed&city=Cairo")
             ->assertOk()
             ->assertJsonCount(1, 'data')
             ->assertJsonPath('data.0.user.solo.full_name', 'Mohamed Adel');
    }
}
