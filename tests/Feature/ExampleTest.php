<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public welcome landing page.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test authenticated student dashboard renders successfully.
     */
    public function test_authenticated_user_can_access_home_dashboard(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
            'semester' => 5,
            'faculty' => 'Software Engineering (AC10)',
        ]);

        $response = $this->actingAs($user)->get('/home');

        $response->assertStatus(200);
        $response->assertSee('Firdaus Hakimi');
        $response->assertSee('Software Engineering');
    }
}
