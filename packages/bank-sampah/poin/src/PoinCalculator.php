<?php

declare(strict_types=1);

namespace BankSampah\Poin;

use InvalidArgumentException;

/**
 * Menghitung poin setoran memakai aritmatika bilangan bulat (gram) agar
 * hasilnya tidak terpengaruh kesalahan pembulatan floating point.
 *
 *   poin = floor( gram x poin_per_kg x pengali% / (1000 x 100) )
 */
final class PoinCalculator
{
    /** @var list<Tier> terurut naik berdasarkan minGrams */
    private array $tiers = [];

    /**
     * @param array<string, array{label: string, min_kg: int|float, multiplier: int}> $tiersConfig
     */
    public function __construct(array $tiersConfig)
    {
        foreach ($tiersConfig as $key => $config) {
            $this->tiers[] = new Tier(
                (string) $key,
                (string) $config['label'],
                (int) round($config['min_kg'] * 1000),
                (int) $config['multiplier'],
            );
        }

        if ($this->tiers === []) {
            throw new InvalidArgumentException('Minimal satu level (tier) harus dikonfigurasi.');
        }

        usort($this->tiers, fn (Tier $a, Tier $b) => $a->minGrams <=> $b->minGrams);
    }

    /** Level tertinggi yang sudah dicapai berdasarkan total berat seumur hidup. */
    public function tierFor(int $lifetimeGrams): Tier
    {
        $current = $this->tiers[0];

        foreach ($this->tiers as $tier) {
            if ($lifetimeGrams >= $tier->minGrams) {
                $current = $tier;
            }
        }

        return $current;
    }

    /** Level berikutnya, atau null jika sudah level tertinggi. */
    public function nextTier(int $lifetimeGrams): ?Tier
    {
        foreach ($this->tiers as $tier) {
            if ($tier->minGrams > $lifetimeGrams) {
                return $tier;
            }
        }

        return null;
    }

    public function calculate(int $weightGrams, int $pointsPerKg, Tier $tier): int
    {
        if ($weightGrams < 0 || $pointsPerKg < 0) {
            throw new InvalidArgumentException('Berat dan poin per kg tidak boleh negatif.');
        }

        return intdiv($weightGrams * $pointsPerKg * $tier->multiplierPercent, 1000 * 100);
    }

    /** @return list<Tier> */
    public function tiers(): array
    {
        return $this->tiers;
    }
}
