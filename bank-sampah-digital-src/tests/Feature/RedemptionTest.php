<?php

namespace Tests\Feature;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedemptionTest extends TestCase
{
    use RefreshDatabase;

    private function nasabahWithPoints(int $points): User
    {
        $user = User::factory()->create(['role' => 'nasabah']);
        $user->forceFill(['points_balance' => $points])->save();

        return $user;
    }

    private function item(int $cost = 170, int $stock = 5): RewardItem
    {
        return RewardItem::create(['name' => 'Minyak goreng 1 liter', 'unit' => 'liter', 'points_cost' => $cost, 'stock' => $stock]);
    }

    public function test_nasabah_redeems_points_for_an_item(): void
    {
        $user = $this->nasabahWithPoints(500);
        $item = $this->item();

        $this->actingAs($user)->post(route('redemptions.store'), ['reward_item_id' => $item->id, 'quantity' => 2])
            ->assertRedirect(route('redemptions.index'));

        $this->assertSame(160, $user->fresh()->points_balance);   // 500 - 2x170
        $this->assertSame(3, $item->fresh()->stock);
        $this->assertDatabaseHas('redemptions', ['user_id' => $user->id, 'status' => 'pending', 'points_spent' => 340]);
        $this->assertDatabaseHas('point_ledgers', ['user_id' => $user->id, 'type' => 'redeem', 'points' => -340]);
    }

    public function test_redemption_fails_when_points_are_insufficient(): void
    {
        $user = $this->nasabahWithPoints(100);
        $item = $this->item();

        $this->actingAs($user)->post(route('redemptions.store'), ['reward_item_id' => $item->id, 'quantity' => 1])
            ->assertSessionHasErrors('general');

        $this->assertSame(100, $user->fresh()->points_balance);
        $this->assertSame(5, $item->fresh()->stock);               // rollback: stok tidak berkurang
        $this->assertDatabaseCount('redemptions', 0);
    }

    public function test_redemption_fails_when_stock_is_insufficient(): void
    {
        $user = $this->nasabahWithPoints(5000);
        $item = $this->item(170, 1);

        $this->actingAs($user)->post(route('redemptions.store'), ['reward_item_id' => $item->id, 'quantity' => 2])
            ->assertSessionHasErrors('general');

        $this->assertSame(5000, $user->fresh()->points_balance);
    }

    public function test_petugas_completes_a_pending_redemption(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = $this->nasabahWithPoints(500);
        $redemption = app(\App\Services\RedemptionService::class)->request($user, $this->item(), 1);

        $this->actingAs($petugas)->patch(route('redemptions.complete', $redemption))->assertRedirect();

        $redemption->refresh();
        $this->assertSame('completed', $redemption->status->value);
        $this->assertSame($petugas->id, $redemption->handled_by);
    }

    public function test_cancel_refunds_points_and_restores_stock(): void
    {
        $user = $this->nasabahWithPoints(500);
        $item = $this->item();
        $redemption = app(\App\Services\RedemptionService::class)->request($user, $item, 2);

        $this->actingAs($user)->patch(route('redemptions.cancel', $redemption), ['reason' => 'Berubah pikiran'])->assertRedirect();

        $this->assertSame(500, $user->fresh()->points_balance);
        $this->assertSame(5, $item->fresh()->stock);
        $this->assertSame('cancelled', $redemption->fresh()->status->value);
    }

    public function test_completed_redemption_cannot_be_cancelled(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = $this->nasabahWithPoints(500);
        $redemption = app(\App\Services\RedemptionService::class)->request($user, $this->item(), 1);
        app(\App\Services\RedemptionService::class)->complete($redemption, $petugas);

        $this->actingAs($user)->patch(route('redemptions.cancel', $redemption))->assertForbidden();
    }

    public function test_nasabah_cannot_cancel_someone_elses_redemption(): void
    {
        $owner = $this->nasabahWithPoints(500);
        $other = $this->nasabahWithPoints(0);
        $redemption = app(\App\Services\RedemptionService::class)->request($owner, $this->item(), 1);

        $this->actingAs($other)->patch(route('redemptions.cancel', $redemption))->assertForbidden();
        $this->assertSame('pending', Redemption::first()->status->value);
    }

    public function test_staff_cannot_use_the_nasabah_only_redeem_endpoint(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)->post(route('redemptions.store'), ['reward_item_id' => $this->item()->id, 'quantity' => 1])
            ->assertForbidden();
    }
}
