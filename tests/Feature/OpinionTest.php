<?php

namespace Tests\Feature;

use App\Models\Opinion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpinionTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_opinion_cannot_be_voted_on(): void
    {
        $user = User::factory()->create();
        $opinion = Opinion::create([
            'title' => '已截止議題',
            'content' => '已截止測試內容',
            'agree' => 0,
            'disagree' => 0,
            'count' => 0,
            'status' => 1,
            'finished_time' => now()->subMinute(),
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson("/opinions/{$opinion->id}/agree")
            ->assertStatus(409)
            ->assertJson(['error' => '此議題投票已截止']);

        $this->assertDatabaseCount('records', 0);
    }

    public function test_disabled_opinion_cannot_be_voted_on(): void
    {
        $user = User::factory()->create();
        $opinion = Opinion::create([
            'title' => '停用議題',
            'content' => '停用測試內容',
            'agree' => 0,
            'disagree' => 0,
            'count' => 0,
            'status' => 0,
            'finished_time' => now()->addDay(),
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson("/opinions/{$opinion->id}/agree")
            ->assertStatus(409)
            ->assertJson(['error' => '此議題已停止投票']);

        $this->assertDatabaseCount('records', 0);
    }

    public function test_user_can_vote_once(): void
    {
        $user = User::factory()->create();
        $opinion = Opinion::create([
            'title' => '投票測試',
            'content' => '投票測試內容',
            'agree' => 0,
            'disagree' => 0,
            'count' => 0,
            'status' => 1,
            'finished_time' => now()->addDay(),
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson("/opinions/{$opinion->id}/agree")
            ->assertOk()
            ->assertJson(['totalVotes' => 1, 'agreeVotes' => 1]);

        $this->actingAs($user)
            ->postJson("/opinions/{$opinion->id}/disagree")
            ->assertStatus(409)
            ->assertJson(['error' => '您已經對這個議題投過票']);

        $this->assertDatabaseCount('records', 1);
        $this->assertDatabaseHas('opinions', [
            'id' => $opinion->id,
            'agree' => 1,
            'disagree' => 0,
            'count' => 1,
        ]);
    }
}
