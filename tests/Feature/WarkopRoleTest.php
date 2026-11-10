<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarkopRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();
    }

    public function test_cashier_cannot_open_admin_pages(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $this->actingAs($cashier)->get('/products')->assertForbidden();
        if (\Illuminate\Support\Facades\Route::has('reports.index')) {
            $this->actingAs($cashier)->get('/laporan')->assertForbidden();
        }
        $this->actingAs($cashier)->get('/pengguna')->assertForbidden();
    }

    public function test_cashier_is_redirected_from_dashboard_to_pos(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $this->actingAs($cashier)->get('/dashboard')->assertRedirect(route('pos.index'));
    }

    public function test_admin_can_open_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get('/pengguna')->assertOk();
    }

    public function test_profile_deletion_is_blocked_to_preserve_transactions(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->delete('/profile')->assertForbidden();
    }

    public function test_admin_cannot_disable_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->patch('/pengguna/'.$admin->id, [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'admin',
            'is_active' => 0,
        ])->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_inactive_user_cannot_access_cashier(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => false]);
        $this->actingAs($cashier)->get('/kasir')->assertRedirect(route('login'));
    }
}
