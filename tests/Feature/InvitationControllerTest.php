<?php


namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InvitationControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function requester_can_send_invitation_for_own_job()
    {
        $requester = User::factory()->create();
        $provider  = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $requester->id]);

        Sanctum::actingAs($requester);

        $this->postJson('/api/invitations', [
            'job_id' => $job->id,
            'provider_id' => $provider->id,
        ])->assertCreated()
          ->assertJsonPath('invitation.job_id', $job->id)
          ->assertJsonPath('invitation.provider_id', $provider->id);

        $this->assertDatabaseHas('invitations', [
            'job_id' => $job->id,
            'requester_id' => $requester->id,
            'provider_id' => $provider->id,
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function requester_cannot_invite_for_someone_elses_job()
    {
        $badRequester = User::factory()->create();
        $realOwner    = User::factory()->create();
        $provider     = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $realOwner->id]);

        Sanctum::actingAs($badRequester);

        $this->postJson('/api/invitations', [
            'job_id' => $job->id,
            'provider_id' => $provider->id,
        ])->assertForbidden();
    }

    /** @test */
    public function provider_can_list_their_invitations()
    {
        $requester = User::factory()->create();
        $provider  = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $requester->id]);

        Invitation::factory()->create([
            'job_id' => $job->id,
            'requester_id' => $requester->id,
            'provider_id' => $provider->id,
        ]);

        Sanctum::actingAs($provider);

        $this->getJson('/api/invitations')
             ->assertOk()
             ->assertJsonPath('data.0.provider_id', $provider->id); // paginated
    }

    /** @test */
    public function provider_can_accept_and_reject_their_invitation()
    {
        $requester = User::factory()->create();
        $provider  = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $requester->id]);

        $inv = Invitation::factory()->create([
            'job_id' => $job->id,
            'requester_id' => $requester->id,
            'provider_id' => $provider->id,
            'status' => 'pending',
        ]);

        Sanctum::actingAs($provider);

        $this->postJson("/api/invitations/{$inv->id}/accept")
             ->assertOk()
             ->assertJson(['message' => 'Invitation accepted']);

        $this->assertDatabaseHas('invitations', ['id' => $inv->id, 'status' => 'accepted']);


        $inv->update(['status' => 'pending']);

        $this->postJson("/api/invitations/{$inv->id}/reject")
             ->assertOk()
             ->assertJson(['message' => 'Invitation rejected']);

        $this->assertDatabaseHas('invitations', ['id' => $inv->id, 'status' => 'rejected']);
    }
}
