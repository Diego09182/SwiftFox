<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_authenticated_user_cannot_access_welcome_page()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/welcome')
            ->assertRedirect(route('main'));
    }
}
