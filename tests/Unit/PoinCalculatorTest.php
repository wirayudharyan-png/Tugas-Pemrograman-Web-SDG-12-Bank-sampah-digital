<?php

namespace Tests\Unit;

use BankSampah\Poin\PoinCalculator;
use PHPUnit\Framework\TestCase;

class PoinCalculatorTest extends TestCase
{
    private function calculator(): PoinCalculator
    {
        return new PoinCalculator([
            'bronze' => ['label' => 'Bronze', 'min_kg' => 0, 'multiplier' => 100],
            'silver' => ['label' => 'Silver', 'min_kg' => 50, 'multiplier' => 110],
            'gold' => ['label' => 'Gold', 'min_kg' => 200, 'multiplier' => 125],
        ]);
    }

    public function test_tier_is_determined_by_lifetime_weight(): void
    {
        $c = $this->calculator();

        $this->assertSame('bronze', $c->tierFor(0)->key);
        $this->assertSame('bronze', $c->tierFor(49_999)->key);
        $this->assertSame('silver', $c->tierFor(50_000)->key);
        $this->assertSame('gold', $c->tierFor(250_000)->key);
    }

    public function test_next_tier_is_null_at_the_top(): void
    {
        $c = $this->calculator();

        $this->assertSame('silver', $c->nextTier(0)->key);
        $this->assertNull($c->nextTier(200_000));
    }

    public function test_points_use_integer_math_and_round_down(): void
    {
        $c = $this->calculator();
        $bronze = $c->tierFor(0);
        $silver = $c->tierFor(50_000);

        // 2,5 kg x 40 poin/kg = 100 poin
        $this->assertSame(100, $c->calculate(2500, 40, $bronze));
        // 1 kg x 5 poin x 1,1 = 5,5 -> 5
        $this->assertSame(5, $c->calculate(1000, 5, $silver));
        // 10 kg x 40 x 1,1 = 440
        $this->assertSame(440, $c->calculate(10_000, 40, $silver));
        $this->assertSame(0, $c->calculate(0, 40, $bronze));
    }

    public function test_negative_input_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->calculator()->calculate(-1, 10, $this->calculator()->tierFor(0));
    }
}
