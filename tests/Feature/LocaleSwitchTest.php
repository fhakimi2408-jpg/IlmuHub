<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test switching locale to Bahasa Malaysia (ms).
     */
    public function test_can_switch_locale_to_ms(): void
    {
        $response = $this->from('/login')->post(route('locale.switch', 'ms'));

        $response->assertRedirect('/login');
        $response->assertSessionHas('locale', 'ms');
    }

    /**
     * Test switching locale back to English (en).
     */
    public function test_can_switch_locale_to_en(): void
    {
        $response = $this->withSession(['locale' => 'ms'])
            ->from('/login')
            ->post(route('locale.switch', 'en'));

        $response->assertRedirect('/login');
        $response->assertSessionHas('locale', 'en');
    }

    /**
     * Test invalid locale falls back or is ignored.
     */
    public function test_invalid_locale_is_not_stored_in_session(): void
    {
        $response = $this->from('/login')->post(route('locale.switch', 'invalid_lang'));

        $response->assertRedirect('/login');
        $response->assertSessionMissing('locale');
    }
}
