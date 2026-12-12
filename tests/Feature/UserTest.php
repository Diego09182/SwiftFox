<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created()
    {
        $response = $this->post('/register', [
            'account' => 'testuser',
            'password' => 'password123',
            'email' => 'testuser@example.com',
            'name' => 'Test',
            'cellphone' => '0912345678',
            'birthday' => '2000-01-01',
        ]);

        $response->assertRedirect(route('main'));

        $this->assertDatabaseHas('users', ['account' => 'testuser']);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create(['account' => 'loginuser']);

        $this->post('/login', [
            'account' => 'loginuser',
            'password' => 'password123',
        ])
            ->assertRedirect(route('main'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'times' => 1,
        ]);
    }

    public function test_user_cannot_login_with_wrong_password()
    {
        User::factory()->create(['account' => 'loginuser']);

        $this->from('/welcome')->post('/login', [
            'account' => 'loginuser',
            'password' => 'wrong-password',
        ])
            ->assertRedirect(route('introduction'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_disabled_user_cannot_login()
    {
        User::factory()->create([
            'account' => 'disableduser',
            'status' => 0,
        ]);

        $this->post('/login', [
            'account' => 'disableduser',
            'password' => 'password123',
        ])
            ->assertRedirect(route('introduction'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_management()
    {
        $user = User::factory()->create(['administration' => 0]);

        $this->actingAs($user)
            ->get('/management')
            ->assertRedirect(route('introduction'))
            ->assertSessionHas('error');
    }

    public function test_admin_can_access_management()
    {
        $user = User::factory()->create(['administration' => 5]);

        $this->actingAs($user)
            ->get('/management')
            ->assertOk();
    }

    public function test_user_can_reset_password_with_valid_token()
    {
        $user = User::factory()->create(['email' => 'reset@example.com']);
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'reset@example.com',
            'password' => 'Newpass123',
            'password_confirmation' => 'Newpass123',
        ])
            ->assertRedirect(route('introduction'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('Newpass123', $user->fresh()->password));
    }

    public function test_password_reset_rejects_invalid_token()
    {
        User::factory()->create(['email' => 'reset@example.com']);

        $this->post('/reset-password', [
            'token' => 'invalid-token',
            'email' => 'reset@example.com',
            'password' => 'Newpass123',
            'password_confirmation' => 'Newpass123',
        ])
            ->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_cannot_access_welcome_page()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/welcome')
            ->assertRedirect(route('main'));
    }
}
