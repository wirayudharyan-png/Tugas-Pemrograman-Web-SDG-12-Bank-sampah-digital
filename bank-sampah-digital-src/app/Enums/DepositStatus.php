<?php

namespace App\Enums;

enum DepositStatus: string
{
    case Completed = 'completed';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Completed => 'Selesai',
            self::Void => 'Dibatalkan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Completed => 'badge-green',
            self::Void => 'badge-red',
        };
    }
}
