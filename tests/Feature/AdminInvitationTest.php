<?php

namespace Tests\Feature;

use App\Mail\AdminInvite;
use App\Models\AdminInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminInvitationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    /** Invites an address as an admin and returns the token from the queued email. */
    private function invite(string $email): string
    {
        Mail::fake();
        $this->actingAs($this->admin())->post('/admin/invitations', ['invite_email' => $email])->assertRedirect();
        $token = '';
        Mail::assertQueued(AdminInvite::class, function ($mail) use ($email, &$token) {
            $token = $mail->token;

            return $mail->hasTo($email);
        });
        auth()->logout();

        return $token;
    }

    public function test_invited_person_goes_from_pending_to_accepted_and_becomes_admin(): void
    {
        $token = $this->invite('new@example.test');
        $invitation = AdminInvitation::sole();
        $this->assertSame('Pending', $invitation->status());
        $this->assertNotSame($token, $invitation->token_hash);

        $this->get("/admin/invitation/{$token}")->assertOk()->assertSee('new@example.test');
        $this->post("/admin/invitation/{$token}", ['name' => 'New', 'email' => 'other@example.test', 'password' => 'a-long-password-1', 'password_confirmation' => 'a-long-password-1'])
            ->assertRedirect(route('admin.dashboard'));

        $user = User::where('email', 'new@example.test')->sole();
        $this->assertTrue($user->is_admin);
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Accepted', $invitation->fresh()->status());
        $this->get('/admin/users')->assertOk()->assertSee('Accepted');

        auth()->logout();
        $this->post("/admin/invitation/{$token}", [])->assertForbidden();
        $this->get("/admin/invitation/{$token}")->assertSee('not valid');
    }

    public function test_bad_expired_and_revoked_links_and_outsiders_are_refused(): void
    {
        $this->post('/admin/invitations', ['invite_email' => 'x@example.test'])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->post('/admin/invitations', ['invite_email' => 'x@example.test'])->assertForbidden();
        auth()->logout();
        $this->post('/admin/invitation/nonsense', [])->assertForbidden();

        $token = $this->invite('late@example.test');
        $this->travel(AdminInvitation::DAYS + 1)->days();
        $this->assertSame('Expired', AdminInvitation::sole()->status());
        $this->post("/admin/invitation/{$token}", [])->assertForbidden();

        $admin = $this->admin();
        $this->actingAs($admin)->delete('/admin/invitations/'.AdminInvitation::sole()->id);
        $this->assertDatabaseCount('admin_invitations', 0);
        $this->actingAs($admin)->post('/admin/invitations', ['invite_email' => $admin->email])->assertSessionHasErrors('invite_email');
    }

    public function test_email_contains_the_link_and_queued_payload_hides_it(): void
    {
        $invitation = AdminInvitation::create(['email' => 'a@example.test', 'token_hash' => hash('sha256', 't'), 'expires_at' => now()->addDay()]);
        (new AdminInvite($invitation, 'plain-token'))->assertSeeInHtml('/admin/invitation/plain-token', false);

        config(['queue.default' => 'database']);
        Mail::to('a@example.test')->queue(new AdminInvite($invitation, 'plain-token'));
        $this->assertStringNotContainsString('plain-token', \Illuminate\Support\Facades\DB::table('jobs')->value('payload'));
    }
}
