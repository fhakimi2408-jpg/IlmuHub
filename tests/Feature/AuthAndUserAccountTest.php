<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndUserAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_is_accessible(): void
    {
        $response = $this->get(route('welcome'));
        $response->assertStatus(200);
        $response->assertSee('Welcome to IlmuHub');
    }

    public function test_user_can_register_with_valid_upsi_email(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Aiman Khaer',
            'username' => 'aimankhaer',
            'email' => 'aimankhaer@siswa.upsi.edu.my',
            'semester' => 5,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'remember' => '1',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Sign Up Successful!');
        $this->assertDatabaseHas('users', [
            'username' => 'aimankhaer',
            'email' => 'aimankhaer@siswa.upsi.edu.my',
            'role' => 'senior', // Semester 5 is Senior
        ]);
        $this->assertAuthenticated();
    }

    public function test_registration_rejects_non_institutional_email(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'johndoe@gmail.com', // Non-UPSI email
            'semester' => 2,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['username' => 'johndoe']);
    }

    public function test_registration_rejects_password_mismatch(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Nurin Sazali',
            'username' => 'nurinsazali',
            'email' => 'nurin@siswa.upsi.edu.my',
            'semester' => 2,
            'password' => 'secret123',
            'password_confirmation' => 'wrongsecret',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['username' => 'nurinsazali']);
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'semester' => 6,
        ]);

        $response = $this->post(route('login'), [
            'login' => 'firdaus',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
        ]);

        $response = $this->post(route('login'), [
            'login' => 'firdaus',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_user_can_update_profile(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'semester' => 5,
        ]);

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Firdaus Hakimi Updated',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'semester' => 6,
            'faculty' => 'Meta Faculty',
            'bio' => 'New bio text',
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Firdaus Hakimi Updated',
            'bio' => 'New bio text',
        ]);
    }

    public function test_user_can_clear_cache(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
        ]);

        $response = $this->actingAs($user)->post(route('profile.clear-cache'));
        $response->assertRedirect(route('profile.show'));
        $response->assertSessionHas('success', 'Cache cleared successfully!');
    }
}
