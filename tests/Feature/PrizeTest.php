<?php

namespace Tests\Feature;

use App\Models\Prize;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrizeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_redeem_prize(): void
    {
        $user = User::factory()->create(['points' => 100]);
        $prize = Prize::create([
            'prize' => '測試獎品',
            'price' => 20,
            'quantity' => 5,
        ]);

        $this->actingAs($user)->post("/prizes/{$prize->id}/redeem", [
            'quantity' => 2,
            'shipping_address' => '台北市測試地址',
            'note' => '測試兌換',
        ])
            ->assertRedirect(route('prize.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'points' => 60,
        ]);
        $this->assertDatabaseHas('prizes', [
            'id' => $prize->id,
            'quantity' => 3,
        ]);
        $this->assertDatabaseCount('prize_redemptions', 1);
    }

    public function test_user_cannot_redeem_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create(['points' => 100]);
        $prize = Prize::create([
            'prize' => '庫存不足獎品',
            'price' => 10,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post("/prizes/{$prize->id}/redeem", [
            'quantity' => 2,
            'shipping_address' => '台北市測試地址',
        ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'points' => 100,
        ]);
        $this->assertDatabaseCount('prize_redemptions', 0);
    }

    public function test_user_cannot_redeem_when_points_are_insufficient(): void
    {
        $user = User::factory()->create(['points' => 5]);
        $prize = Prize::create([
            'prize' => '點數不足獎品',
            'price' => 20,
            'quantity' => 5,
        ]);

        $this->actingAs($user)->post("/prizes/{$prize->id}/redeem", [
            'quantity' => 1,
            'shipping_address' => '台北市測試地址',
        ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('prizes', [
            'id' => $prize->id,
            'quantity' => 5,
        ]);
        $this->assertDatabaseCount('prize_redemptions', 0);
    }
}
