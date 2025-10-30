<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'sifat@gmail.com',
            'password' => bcrypt('1234'),
            'role' => 'student',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'sifat@gmail.com',
            'password' => '1234',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user'])
            ->assertJson([
                'user' => [
                    'email' => 'sifat@gmail.com',
                    'role' => 'student',
                ]
            ]);

        $this->assertNotNull($response->json('token'));
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'siam@gmail.com',
            'password' => bcrypt('1234'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'siam@gmail.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_login_requires_email_and_password()
    {
        $response = $this->postJson('/api/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }
}
