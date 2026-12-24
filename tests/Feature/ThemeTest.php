<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test updating theme via profile update form.
     */
    public function test_user_can_update_theme_in_settings(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'username' => 'testuser123',
            'email' => 'user123@siswa.upsi.edu.my',
            'theme' => 'dark',
        ]);

        $response = $this->actingAs($user)
            ->post(route('profile.update'), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'theme' => 'light',
            ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertEquals('light', $user->fresh()->theme);
    }

    /**
     * Test quick theme endpoint.
     */
    public function test_user_can_quick_toggle_theme(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'username' => 'toggleuser123',
            'email' => 'toggle123@siswa.upsi.edu.my',
            'theme' => 'dark',
        ]);

        $response = $this->actingAs($user)
            ->post(route('profile.theme'), [
                'theme' => 'light',
            ]);

        $response->assertRedirect();
        $this->assertEquals('light', $user->fresh()->theme);
    }
}
