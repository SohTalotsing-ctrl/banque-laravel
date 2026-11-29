<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackAndNoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_send_feedback_and_admin_can_delete_it(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($client)->post(route('client.feedback.store'), [
            'message' => 'Please help me with my account.',
        ]);

        $response->assertRedirect(route('client.feedback'));
        $feedback = Feedback::sole();
        $this->assertSame($client->id, $feedback->user_id);

        $this->actingAs($client)
            ->get(route('client.feedback'))
            ->assertOk()
            ->assertSee('Please help me with my account.');

        $this->actingAs($admin)
            ->get(route('admin.feedback.index'))
            ->assertOk()
            ->assertSee('Please help me with my account.')
            ->assertSee($client->name);

        $this->delete(route('admin.feedback.destroy', $feedback))
            ->assertRedirect(route('admin.feedback.index'));

        $this->assertDatabaseMissing('feedback', ['id' => $feedback->id]);
    }

    public function test_admin_can_send_a_notice_and_only_its_recipient_can_read_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin)
            ->get(route('admin.notices.create', $client))
            ->assertOk()
            ->assertSee($client->name);

        $response = $this->actingAs($admin)->post(
            route('admin.notices.store', $client),
            ['message' => 'Your account statement is ready.']
        );

        $response->assertRedirect(route('admin.home'));
        $notice = Notice::sole();
        $this->assertSame($client->id, $notice->user_id);
        $this->assertSame($admin->id, $notice->sender_id);

        $this->actingAs($client)
            ->get(route('client.notice'))
            ->assertOk()
            ->assertSee('Your account statement is ready.')
            ->assertSee($admin->name)
            ->assertSee('1 unread notifications')
            ->assertDontSee('Other client notice');

        $this->get('/client/home')
            ->assertOk()
            ->assertSee('Your account statement is ready.');

        $otherNotice = $otherClient->receivedNotices()->create([
            'sender_id' => $admin->id,
            'message' => 'Other client notice',
        ]);

        $this->get(route('client.notice'))
            ->assertDontSee('Other client notice');

        $this->post(route('client.notices.read', $notice))
            ->assertRedirect(route('client.notice'));
        $this->assertNotNull($notice->fresh()->read_at);
        $this->get(route('client.notice'))
            ->assertDontSee('1 unread notifications');

        $this->post(route('client.notices.read', $otherNotice))
            ->assertNotFound();
    }

    public function test_admin_cannot_send_a_notice_to_a_non_client(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($admin)
            ->get(route('admin.notices.create', $cashier))
            ->assertNotFound();

        $this->assertSame(0, Notice::count());
    }

    public function test_non_client_cannot_submit_feedback(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)
            ->post(route('client.feedback.store'), ['message' => 'Not allowed'])
            ->assertForbidden();

        $this->assertSame(0, Feedback::count());
    }
}
