<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $name = 'Botol plastik PET', int $ppk = 40, int $price = 4000): WasteCategory
    {
        return WasteCategory::create(['name' => $name, 'points_per_kg' => $ppk, 'price_per_kg' => $price]);
    }

    public function test_petugas_records_deposit_and_points_are_credited(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $pet = $this->category();
        $kardus = $this->category('Kardus', 20, 2000);

        $this->actingAs($petugas)->post(route('deposits.store'), [
            'user_id' => $nasabah->id,
            'items' => [
                ['waste_category_id' => $pet->id, 'weight_kg' => '2.5'],     // 100 poin
                ['waste_category_id' => $kardus->id, 'weight_kg' => '4'],    // 80 poin
            ],
            'note' => 'Setoran pertama',
        ])->assertRedirect();

        $deposit = Deposit::firstOrFail();
        $this->assertSame(6500, $deposit->total_weight_grams);
        $this->assertSame(180, $deposit->total_points);
        $this->assertStringStartsWith('STR-', $deposit->code);

        $nasabah->refresh();
        $this->assertSame(180, $nasabah->points_balance);
        $this->assertSame(6500, $nasabah->lifetime_weight_grams);
        $this->assertDatabaseHas('point_ledgers', ['user_id' => $nasabah->id, 'type' => 'earn', 'points' => 180, 'balance_after' => 180]);
    }

    public function test_silver_tier_gets_a_bonus_multiplier(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $nasabah->forceFill(['lifetime_weight_grams' => 60_000])->save(); // >= 50 kg => Silver (110%)
        $pet = $this->category();

        $this->actingAs($petugas)->post(route('deposits.store'), [
            'user_id' => $nasabah->id,
            'items' => [['waste_category_id' => $pet->id, 'weight_kg' => '10']],
        ])->assertRedirect();

        $this->assertSame(440, $nasabah->fresh()->points_balance); // 10 x 40 x 1,1
    }

    public function test_validation_rejects_bad_input_and_nothing_is_saved(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $pet = $this->category();

        $this->actingAs($petugas)->post(route('deposits.store'), [
            'user_id' => $nasabah->id,
            'items' => [['waste_category_id' => $pet->id, 'weight_kg' => '-3']],
        ])->assertSessionHasErrors('items.0.weight_kg');

        $this->actingAs($petugas)->post(route('deposits.store'), ['user_id' => $nasabah->id, 'items' => []])
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('deposits', 0);
        $this->assertSame(0, $nasabah->fresh()->points_balance);
    }

    public function test_inactive_category_cannot_be_deposited(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $cat = $this->category();
        $cat->update(['is_active' => false]);

        $this->actingAs($petugas)->post(route('deposits.store'), [
            'user_id' => $nasabah->id,
            'items' => [['waste_category_id' => $cat->id, 'weight_kg' => '1']],
        ])->assertSessionHasErrors('items.0.waste_category_id');
    }

    public function test_admin_can_void_a_deposit_and_points_are_reversed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);

        $deposit = app(\App\Services\DepositService::class)->record(
            $nasabah, $petugas, [['waste_category_id' => $this->category()->id, 'weight_kg' => 5]]
        );
        $this->assertSame(200, $nasabah->fresh()->points_balance);

        $this->actingAs($admin)->patch(route('admin.deposits.void', $deposit), ['reason' => 'Salah timbang'])
            ->assertRedirect(route('deposits.show', $deposit));

        $nasabah->refresh();
        $this->assertSame(0, $nasabah->points_balance);
        $this->assertSame(0, $nasabah->lifetime_weight_grams);
        $this->assertSame('void', $deposit->fresh()->status->value);
    }

    public function test_petugas_cannot_void_a_deposit(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $deposit = app(\App\Services\DepositService::class)->record(
            $nasabah, $petugas, [['waste_category_id' => $this->category()->id, 'weight_kg' => 1]]
        );

        $this->actingAs($petugas)->patch(route('admin.deposits.void', $deposit), ['reason' => 'x'])->assertForbidden();
    }

    public function test_void_is_blocked_when_points_were_already_spent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);

        $deposit = app(\App\Services\DepositService::class)->record(
            $nasabah, $petugas, [['waste_category_id' => $this->category()->id, 'weight_kg' => 5]]
        );
        $nasabah->forceFill(['points_balance' => 50])->save(); // simulasi: poin sudah terpakai

        $this->actingAs($admin)->patch(route('admin.deposits.void', $deposit), ['reason' => 'Coba batal'])
            ->assertSessionHasErrors('general');

        $this->assertSame('completed', $deposit->fresh()->status->value);
    }

    public function test_receipt_pdf_is_generated(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $nasabah = User::factory()->create(['role' => 'nasabah']);
        $deposit = app(\App\Services\DepositService::class)->record(
            $nasabah, $petugas, [['waste_category_id' => $this->category()->id, 'weight_kg' => 1]]
        );

        $response = $this->actingAs($nasabah)->get(route('deposits.receipt', $deposit));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
