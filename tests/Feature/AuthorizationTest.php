<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_owner_can_delete_post(): void
    {
        $owner = User::factory()->create();
        $post = Post::create([
            'title' => '授權測試貼文',
            'content' => '授權測試內容',
            'tag' => '學習問題',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->delete("/forum/posts/{$post->id}")
            ->assertRedirect(route('forum.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_other_user_cannot_delete_post(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::create([
            'title' => '授權測試貼文',
            'content' => '授權測試內容',
            'tag' => '學習問題',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($other)
            ->delete("/forum/posts/{$post->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_admin_can_delete_other_users_file(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['administration' => 5]);
        $file = File::create([
            'title' => '授權測試檔案',
            'content' => '授權測試內容',
            'filename' => 'test.txt',
            'path' => 'files/test.txt',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($admin)
            ->delete("/files/{$file->id}")
            ->assertRedirect(route('file.index'));

        $this->assertDatabaseMissing('files', ['id' => $file->id]);
    }
}
