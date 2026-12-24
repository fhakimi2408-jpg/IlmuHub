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
        $response->assertSee('Meta');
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

    public function test_registration_assigns_senior_role_for_matric_d2024_or_below(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Senior Student',
            'username' => 'senior2024',
            'matric_no' => 'D2024109876',
            'email' => 'senior2024@siswa.upsi.edu.my',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'senior2024',
            'matric_no' => 'D2024109876',
            'role' => 'senior',
        ]);
    }

    public function test_registration_assigns_junior_role_for_matric_d2025_or_above(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Junior Student',
            'username' => 'junior2025',
            'matric_no' => 'D2025101234',
            'email' => 'junior2025@siswa.upsi.edu.my',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'junior2025',
            'matric_no' => 'D2025101234',
            'role' => 'junior',
        ]);
    }

    public function test_registration_assigns_alumni_role_for_matric_d2022_or_below(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Alumni Student',
            'username' => 'alumni2022',
            'matric_no' => 'D2022105678',
            'email' => 'alumni2022@siswa.upsi.edu.my',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'alumni2022',
            'matric_no' => 'D2022105678',
            'role' => 'alumni',
            'semester' => null,
        ]);
    }

    public function test_registration_auto_assigns_semester_from_matric_number(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Auto Sem Test',
            'username' => 'autosem2024',
            'matric_no' => 'D2024109999',
            'email' => 'autosem2024@siswa.upsi.edu.my',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // No semester supplied
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'autosem2024',
            'matric_no' => 'D2024109999',
            'semester' => 5, // Auto Semester 5 for D2024
            'role' => 'senior',
        ]);
    }

    public function test_registration_cannot_manually_override_semester_when_matric_is_provided(): void
    {
        // Student attempts to submit semester 1 manually, but matric D2024 enforces Semester 5
        $response = $this->post(route('register'), [
            'name' => 'Tamper Sem Test',
            'username' => 'tampersem2024',
            'matric_no' => 'D2024108888',
            'email' => 'tampersem2024@siswa.upsi.edu.my',
            'semester' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'tampersem2024',
            'matric_no' => 'D2024108888',
            'semester' => 5, // Strictly calculated as 5
            'role' => 'senior',
        ]);
    }

    public function test_registration_rejects_non_meta_faculty(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Non Meta Student',
            'username' => 'nonmeta123',
            'email' => 'nonmeta@siswa.upsi.edu.my',
            'faculty' => 'Faculty of Music and Performing Arts',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('faculty');
        $this->assertDatabaseMissing('users', ['username' => 'nonmeta123']);
    }

    public function test_registration_accepts_meta_faculty_program(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Meta SE Student',
            'username' => 'metase123',
            'email' => 'metase@siswa.upsi.edu.my',
            'faculty' => 'Software Engineering (AC10)',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'username' => 'metase123',
            'faculty' => 'Software Engineering (AC10)',
        ]);
    }

    public function test_profile_update_rejects_non_meta_faculty(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdausprofile',
            'email' => 'firdausprofile@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'faculty' => User::FACULTY_NAME,
        ]);

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Firdaus Hakimi',
            'username' => 'firdausprofile',
            'email' => 'firdausprofile@siswa.upsi.edu.my',
            'faculty' => 'Faculty of Languages and Communication',
        ]);

        $response->assertSessionHasErrors('faculty');
        $this->assertEquals(User::FACULTY_NAME, $user->fresh()->faculty);
    }

    public function test_demo_login_authenticates_roles_and_redirects(): void
    {
        $senior = User::create([
            'name' => 'Demo Senior',
            'username' => 'demosenior',
            'email' => 'demosenior@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'faculty' => 'Software Engineering (AC10)',
        ]);

        $junior = User::create([
            'name' => 'Demo Junior',
            'username' => 'demojunior',
            'email' => 'demojunior@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'junior',
            'faculty' => 'Information Technology (AT20)',
        ]);

        $alumni = User::create([
            'name' => 'Demo Alumni',
            'username' => 'demoalumni',
            'email' => 'demoalumni@alumni.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'alumni',
            'faculty' => 'Multimedia (AT46)',
        ]);

        // Test Senior 1-click
        $response = $this->post(route('demo.login'), ['role' => 'senior']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($senior);

        // Test Junior 1-click
        $response = $this->post(route('demo.login'), ['role' => 'junior']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($junior);

        // Test Alumni 1-click
        $response = $this->post(route('demo.login'), ['role' => 'alumni']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($alumni);
    }
}
