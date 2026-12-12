<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Oldpass123')]);

        $this->actingAs($user)->put('/profile', [
            'password' => 'Oldpass123',
            'new_password' => 'Newpass123',
            'name' => '測試使用者',
            'email' => $user->email,
            'cellphone' => $user->cellphone,
            'birthday' => $user->birthday,
        ])
            ->assertRedirect(route('profile.index'));

        $this->assertTrue(Hash::check('Newpass123', $user->fresh()->password));
    }

    public function test_user_cannot_change_password_with_wrong_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Oldpass123')]);

        $this->actingAs($user)->from('/profile')->put('/profile', [
            'password' => 'Wrongpass123',
            'new_password' => 'Newpass123',
            'name' => '測試使用者',
            'email' => $user->email,
            'cellphone' => $user->cellphone,
            'birthday' => $user->birthday,
        ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('Oldpass123', $user->fresh()->password));
    }
}
