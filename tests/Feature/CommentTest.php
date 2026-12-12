<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_delete_comment(): void
    {
        $user = User::factory()->create();
        $post = Post::create([
            'title' => '留言測試貼文',
            'content' => '留言測試內容',
            'tag' => '學習問題',
            'user_id' => $user->id,
        ]);
        $comment = Comment::create([
            'title' => '留言標題',
            'content' => '留言內容',
            'post_id' => $post->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->delete("/forum/posts/{$post->id}/comments/{$comment->id}")
            ->assertRedirect("/forum/posts/{$post->id}/comment");

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_other_user_cannot_delete_comment(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::create([
            'title' => '留言測試貼文',
            'content' => '留言測試內容',
            'tag' => '學習問題',
            'user_id' => $owner->id,
        ]);
        $comment = Comment::create([
            'title' => '留言標題',
            'content' => '留言內容',
            'post_id' => $post->id,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($other)
            ->delete("/forum/posts/{$post->id}/comments/{$comment->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }
}
