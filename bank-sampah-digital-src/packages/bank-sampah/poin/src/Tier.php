<?php

declare(strict_types=1);

namespace BankSampah\Poin;

/**
 * Value object level nasabah. Immutable.
 */
final readonly class Tier
{
    public function __construct(
        public string $key,
        public string $label,
        public int $minGrams,
        public int $multiplierPercent,
    ) {
    }

    /** Pengali dalam bentuk desimal, mis. 1.25 */
    public function multiplier(): float
    {
        return $this->multiplierPercent / 100;
    }
}
