<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Notifications\ResourceNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_center_shows_only_authenticated_users_notifications(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $user->notify(new ResourceNotification('post', 10, '貼文通知', '測試原因', '學習'));
        $other->notify(new ResourceNotification('article', 11, '文章通知', '測試原因'));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('貼文通知')
            ->assertDontSee('文章通知');
    }

    public function test_user_can_filter_notifications_by_type_and_read_status(): void
    {
        $user = User::factory()->create();
        $user->notify(new ResourceNotification('post', 10, '貼文通知', '貼文原因'));
        $user->notify(new ResourceNotification('bulletin', 11, '公告通知', '公告原因'));

        $this->actingAs($user)
            ->get(route('notifications.index', ['type' => 'post', 'read' => 'unread']))
            ->assertOk()
            ->assertSee('貼文通知')
            ->assertDontSee('公告通知');

        $notification = $user->notifications()->where('data->resource_type', 'post')->first();
        $notification?->markAsRead();

        $this->actingAs($user)
            ->get(route('notifications.index', ['read' => 'read']))
            ->assertOk()
            ->assertSee('貼文通知');
    }

    public function test_user_can_mark_one_and_all_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $notification = new ResourceNotification('comment', 10, '留言通知', '收到留言', '分類', '/forum/posts/10/comment');
        $user->notify($notification);
        $databaseNotification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $databaseNotification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($databaseNotification->fresh()->read_at);

        $user->notify(new ResourceNotification('activity', 20, '活動通知', '活動更新'));

        $this->actingAs($user)
            ->post(route('notifications.readAll'))
            ->assertRedirect();

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_user_can_update_notification_preferences(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('notifications.preferences.update'), [
                'email_enabled' => '1',
                'browser_enabled' => '1',
                'types' => ['bulletin', 'comment', 'activity'],
            ])
            ->assertRedirect();

        $preferences = $user->fresh()->notification_preferences;

        $this->assertTrue($preferences['email_enabled']);
        $this->assertTrue($preferences['browser_enabled']);
        $this->assertSame(['bulletin', 'comment', 'activity'], $preferences['types']);
    }

    public function test_comment_creates_notification_for_post_owner(): void
    {
        $owner = User::factory()->create();
        $commenter = User::factory()->create();
        $post = Post::create([
            'title' => '通知測試貼文',
            'content' => '貼文內容',
            'tag' => '學習問題',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($commenter)
            ->post(route('comment.store', ['post' => $post->id]), [
                'title' => '新留言',
                'content' => '這是一則通知測試留言',
            ])
            ->assertRedirect(route('forum.show', ['post' => $post->id]));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $owner->id,
            'type' => ResourceNotification::class,
        ]);

        $notification = $owner->notifications()->first();
        $this->assertSame('comment', $notification->data['resource_type']);
        $this->assertSame('學習問題', $notification->data['category']);
    }

    public function test_comment_by_owner_does_not_notify_owner(): void
    {
        $owner = User::factory()->create();
        $post = Post::create([
            'title' => '自留通知測試',
            'content' => '貼文內容',
            'tag' => '學習問題',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->post(route('comment.store', ['post' => $post->id]), [
                'title' => '自我留言',
                'content' => '不應通知自己',
            ])
            ->assertRedirect(route('forum.show', ['post' => $post->id]));

        $this->assertSame(0, $owner->notifications()->count());
    }

    public function test_bulletin_notifies_all_other_active_users(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['administration' => 5]);
        $active = User::factory()->create(['status' => 1]);
        $inactive = User::factory()->create(['status' => 0]);

        $this->actingAs($admin)
            ->post(route('bulletin.store'), [
                'title' => '系統公告',
                'content' => '這是測試公告',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        Notification::assertSentTo(
            $active,
            ResourceNotification::class,
            fn (ResourceNotification $notification) => $notification->toDatabase($active)['resource_type'] === 'bulletin'
        );
        Notification::assertNotSentTo($inactive, ResourceNotification::class);
        Notification::assertNotSentTo($admin, ResourceNotification::class);
    }
}
