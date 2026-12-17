<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_register_creates_a_nasabah_account(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Warga Baru',
            'email' => 'warga@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            // upaya "mass assignment" ini harus diabaikan
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'warga@example.test')->firstOrFail();
        $this->assertSame(Role::Nasabah, $user->role);
        $this->assertSame(0, $user->points_balance);
    }

    public function test_each_role_sees_its_own_dashboard(): void
    {
        foreach (['admin' => 'Dashboard admin', 'petugas' => 'Dashboard petugas', 'nasabah' => 'Saldo poin'] as $role => $text) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee($text);
        }
    }

    public function test_nasabah_cannot_open_staff_or_admin_pages(): void
    {
        $nasabah = User::factory()->create(['role' => 'nasabah']);

        $this->actingAs($nasabah)->get(route('deposits.create'))->assertForbidden();
        $this->actingAs($nasabah)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($nasabah)->get(route('admin.reports.index'))->assertForbidden();
    }

    public function test_petugas_cannot_open_admin_pages(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)->get(route('deposits.create'))->assertOk();
        $this->actingAs($petugas)->get(route('admin.rewards.index'))->assertForbidden();
    }

    public function test_nasabah_cannot_view_another_nasabahs_deposit(): void
    {
        $a = User::factory()->create(['role' => 'nasabah']);
        $b = User::factory()->create(['role' => 'nasabah']);
        $officer = User::factory()->create(['role' => 'petugas']);

        $deposit = app(\App\Services\DepositService::class)->record(
            $a, $officer, [['waste_category_id' => $this->category()->id, 'weight_kg' => 2]]
        );

        $this->actingAs($b)->get(route('deposits.show', $deposit))->assertForbidden();
        $this->actingAs($a)->get(route('deposits.show', $deposit))->assertOk();
    }

    private function category(): \App\Models\WasteCategory
    {
        return \App\Models\WasteCategory::create(['name' => 'Kardus', 'points_per_kg' => 20, 'price_per_kg' => 2000]);
    }
}
