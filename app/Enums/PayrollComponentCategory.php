<?php

namespace App\Enums;

enum PayrollComponentCategory: string
{
    case Fixed = 'fixed';
    case Variable = 'variable';
    case Tax = 'tax';
    case Insurance = 'insurance';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Tetap',
            self::Variable => 'Variabel',
            self::Tax => 'Pajak',
            self::Insurance => 'Asuransi',
        };
    }
}
