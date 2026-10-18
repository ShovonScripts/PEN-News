<?php

namespace Tests\Feature;

use App\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class RedirectTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_active_redirect_is_applied_and_counts_a_hit(): void
    {
        Redirect::create(['old_url' => '/old-page', 'new_url' => '/new-page', 'status_code' => 301, 'is_active' => true]);

        $this->get('/old-page')->assertRedirect('/new-page');
        $this->assertSame(1, Redirect::where('old_url', '/old-page')->value('hits'));
    }

    public function test_inactive_redirect_is_ignored(): void
    {
        Redirect::create(['old_url' => '/old-page', 'new_url' => '/new-page', 'status_code' => 301, 'is_active' => false]);

        $this->get('/old-page')->assertNotFound();
    }

    public function test_admin_store_normalizes_paths_and_blocks_javascript_urls(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/seo/redirects', [
            'old_url' => 'foo',
            'new_url' => 'javascript:alert(1)',
            'status_code' => 301,
        ])->assertRedirect(route('admin.seo.redirects'));

        $this->assertDatabaseHas('redirects', [
            'old_url' => '/foo',
            'new_url' => '/javascript:alert(1)',
        ]);
    }
}
