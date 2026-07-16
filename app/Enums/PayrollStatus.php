<?php

namespace App\Enums;

enum PayrollStatus: string
{
    case Draft = 'draft';
    case Calculated = 'calculated';
    case Approved = 'approved';
    case Locked = 'locked';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Calculated => 'Terhitung',
            self::Approved => 'Disetujui',
            self::Locked => 'Terkunci',
            self::Paid => 'Dibayar',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Calculated => 'info',
            self::Approved => 'warning',
            self::Locked => 'primary',
            self::Paid => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Draft => 'heroicon-o-document',
            self::Calculated => 'heroicon-o-calculator',
            self::Approved => 'heroicon-o-check-circle',
            self::Locked => 'heroicon-o-lock-closed',
            self::Paid => 'heroicon-o-banknotes',
        };
    }
}
