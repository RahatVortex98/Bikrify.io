<?php

namespace Tests\Feature;

use App\Mail\NewDemoRequest;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DemoRequestMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_request_is_saved_and_queued_to_every_admin_only(): void
    {
        config(['queue.default' => 'sync']);
        Mail::fake();
        $admins = User::factory()->count(2)->create()->each(fn ($u) => $u->forceFill(['is_admin' => true])->save());
        $other = User::factory()->create();

        $this->post('/demo', ['name' => 'Rahim', 'phone' => '01700000000', 'service' => 'POS'])->assertRedirect();

        $this->assertDatabaseHas('leads', ['name' => 'Rahim', 'phone' => '01700000000']);
        Mail::assertQueued(NewDemoRequest::class, 2);
        foreach ($admins as $admin) {
            Mail::assertQueued(NewDemoRequest::class, fn ($mail) => $mail->hasTo($admin->email));
        }
        Mail::assertNotQueued(NewDemoRequest::class, fn ($mail) => $mail->hasTo($other->email));
    }

    public function test_email_shows_the_details_and_escapes_visitor_input(): void
    {
        $lead = Lead::create(['name' => 'Rahim', 'phone' => '01700000000', 'message' => '<script>x</script>']);

        (new NewDemoRequest($lead))
            ->assertSeeInHtml('Rahim')
            ->assertSeeInHtml('https://wa.me/8801700000000', false)
            ->assertDontSeeInHtml('<script>x</script>', false);
    }
}
