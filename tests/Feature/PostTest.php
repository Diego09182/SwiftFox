<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_post()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/forum/post', [
            'title' => '測試文章標題',
            'content' => '這是一篇測試文章內容',
            'tag' => '學習問題',
        ]);

        $response->assertRedirect(route('forum.index'));

        $this->assertDatabaseCount('posts', 1);

        $this->assertDatabaseHas('posts', [
            'title' => '測試文章標題',
            'content' => '這是一篇測試文章內容',
            'tag' => '學習問題',
            'user_id' => $user->id,
            'view' => 0,
            'like' => 0,
            'dislike' => 0,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'points' => 10,
        ]);
    }

    public function test_user_cannot_evaluate_the_same_post_twice()
    {
        $user = User::factory()->create();
        $post = Post::create([
            'title' => '評價測試',
            'content' => '評價測試內容',
            'tag' => '學習問題',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)->postJson("/forum/posts/{$post->id}/like")
            ->assertOk()
            ->assertJson(['like' => 1]);

        $this->actingAs($user)->postJson("/forum/posts/{$post->id}/like")
            ->assertStatus(403)
            ->assertJson(['message' => '已經評價過了']);

        $this->assertDatabaseCount('evaluations', 1);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'like' => 1,
        ]);
    }

    public function test_user_cannot_create_post_with_invalid_data()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/forum/post/create')->post('/forum/post', [
            'title' => 'A',
            'content' => '',
            'tag' => '無效分類',
        ]);

        $response->assertRedirect('/forum/post/create');
        $response->assertSessionHasErrors(['title', 'content', 'tag']);
        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'points' => 0,
        ]);
    }
}
