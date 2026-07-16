<?php

namespace App\Enums;

enum ContractType: string
{
    case Permanent = 'permanent';
    case Contract = 'contract';
    case Probation = 'probation';

    public function label(): string
    {
        return match ($this) {
            self::Permanent => 'PKWTT (Tetap)',
            self::Contract => 'PKWT (Kontrak)',
            self::Probation => 'Percobaan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Permanent => 'success',
            self::Contract => 'info',
            self::Probation => 'warning',
        };
    }
}
