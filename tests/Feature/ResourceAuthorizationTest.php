<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Club;
use App\Models\User;
use App\Models\Video;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_delete_article(): void
    {
        $owner = User::factory()->create();
        $article = Article::create([
            'title' => '授權文章',
            'tag' => '學習',
            'content' => '授權文章內容',
            'summary' => '摘要',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->delete("/articles/{$article->id}")
            ->assertRedirect(route('article.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_other_user_cannot_delete_article(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $article = Article::create([
            'title' => '授權文章',
            'tag' => '學習',
            'content' => '授權文章內容',
            'summary' => '摘要',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($other)
            ->delete("/articles/{$article->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }

    public function test_admin_can_delete_work(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['administration' => 5]);
        $work = Work::create(['name' => '管理作品', 'user_id' => $owner->id]);

        $this->actingAs($admin)
            ->delete("/works/{$work->id}")
            ->assertRedirect(route('work.index'));

        $this->assertDatabaseMissing('works', ['id' => $work->id]);
    }

    public function test_club_owner_can_delete_club(): void
    {
        $owner = User::factory()->create();
        $club = Club::create([
            'title' => '測試社團',
            'tag' => '學習',
            'content' => '社團內容',
            'teacher' => '教師',
            'director' => '負責人',
            'vice_director' => '副負責人',
            'filename' => 'club.jpg',
            'path' => 'clubs/club.jpg',
        ]);

        $this->actingAs($owner)
            ->delete("/clubs/{$club->id}")
            ->assertForbidden();
    }

    public function test_video_owner_can_delete_video(): void
    {
        $owner = User::factory()->create();
        $video = Video::create([
            'title' => '測試影片',
            'content' => '影片內容',
            'filename' => 'video.mp4',
            'path' => 'videos/video.mp4',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->delete("/videos/{$video->id}")
            ->assertRedirect(route('video.index'));

        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
    }
}
