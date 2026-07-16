<?php

namespace App\Enums;

enum WarningLetterType: string
{
    case SP1 = 'sp1';
    case SP2 = 'sp2';
    case SP3 = 'sp3';

    public function label(): string
    {
        return match ($this) {
            self::SP1 => 'Surat Peringatan 1',
            self::SP2 => 'Surat Peringatan 2',
            self::SP3 => 'Surat Peringatan 3',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SP1 => 'warning',
            self::SP2 => 'danger',
            self::SP3 => 'danger',
        };
    }

    public function severity(): int
    {
        return match ($this) {
            self::SP1 => 1,
            self::SP2 => 2,
            self::SP3 => 3,
        };
    }
}
