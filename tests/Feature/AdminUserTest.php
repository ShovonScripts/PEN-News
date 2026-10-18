<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_last_admin_cannot_be_demoted_via_role_toggle(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/users/'.$admin->id.'/toggle-role', ['role' => 'user'])
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_admin);
    }

    public function test_last_admin_cannot_be_deactivated(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/users/'.$admin->id.'/toggle-active')
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_last_admin_cannot_be_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete('/admin/users/'.$admin->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_another_admin_cannot_demote_the_last_admin(): void
    {
        $owner = $this->admin(['email' => 'owner@example.com']);
        $other = $this->admin(['email' => 'other@example.com']);

        // owner demotes other -> allowed
        $this->actingAs($owner)->post('/admin/users/'.$other->id.'/toggle-role', ['role' => 'user'])
            ->assertSessionHas('success');

        // now owner is the only admin; a second admin attempt is impossible, so
        // verify self-protection still holds on update
        $this->actingAs($owner)->put('/admin/users/'.$owner->id, [
            'name' => $owner->name,
            'email' => $owner->email,
            'is_admin' => false,
            'is_active' => true,
        ])->assertSessionHas('error');

        $this->assertTrue($owner->fresh()->is_admin);
    }
}
