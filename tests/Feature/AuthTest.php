<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ===========================
    // REGISTER TEST
    // ===========================

    public function test_user_dapat_register()
    {
        $response = $this->postJson('/api/v1/register', [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@gmail.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'user' => ['id', 'name', 'email'],
                         'token'
                     ]
                 ])
                 ->assertJson(['success' => true]);
    }

    public function test_register_gagal_jika_email_sudah_ada()
    {
        // buat user dulu
        User::factory()->create(['email' => 'budi@gmail.com']);

        // coba register dengan email yang sama
        $response = $this->postJson('/api/v1/register', [
            'name'                  => 'Budi Lain',
            'email'                 => 'budi@gmail.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);
    }

    public function test_register_gagal_jika_data_tidak_lengkap()
    {
        $response = $this->postJson('/api/v1/register', []);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);
    }

    // ===========================
    // LOGIN TEST
    // ===========================

    public function test_user_dapat_login()
    {
        User::factory()->create([
            'email'    => 'budi@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email'    => 'budi@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => ['token', 'user']
                 ])
                 ->assertJson(['success' => true]);
    }

    public function test_login_gagal_jika_password_salah()
    {
        User::factory()->create([
            'email'    => 'budi@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email'    => 'budi@gmail.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertStatus(401)
                 ->assertJson(['success' => false]);
    }

    // ===========================
    // LOGOUT TEST
    // ===========================

    public function test_user_dapat_logout()
    {
        $user  = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/v1/logout');

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }
}
