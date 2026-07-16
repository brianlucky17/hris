<?php

namespace App\Enums;

enum PayrollComponentType: string
{
    case Earning = 'earning';
    case Deduction = 'deduction';

    public function label(): string
    {
        return match ($this) {
            self::Earning => 'Pendapatan',
            self::Deduction => 'Potongan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Earning => 'success',
            self::Deduction => 'danger',
        };
    }
}
