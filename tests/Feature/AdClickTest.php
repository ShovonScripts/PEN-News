<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdClickTest extends TestCase
{
    use RefreshDatabase;

    public function test_click_redirects_to_the_ads_own_link_and_counts_the_click(): void
    {
        $ad = Advertisement::create([
            'title' => 'ব্যানার',
            'position' => 'header',
            'type' => 'banner',
            'link_url' => 'https://example.com/real',
        ]);

        $response = $this->get('/ads/click/'.$ad->id.'?url=https://evil.example/phish');

        // Must ignore the attacker-controlled ?url and use the ad's own link.
        $response->assertRedirect('https://example.com/real');
        $this->assertSame(1, $ad->fresh()->clicks);
    }

    public function test_click_without_a_link_falls_back_to_home(): void
    {
        $ad = Advertisement::create([
            'title' => 'লিংকহীন',
            'position' => 'sidebar',
            'type' => 'banner',
        ]);

        $this->get('/ads/click/'.$ad->id.'?url=https://evil.example')->assertRedirect('/');
    }
}
