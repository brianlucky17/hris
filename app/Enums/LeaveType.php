<?php

namespace App\Enums;

enum LeaveType: string
{
    case Annual = 'annual';
    case Sick = 'sick';
    case Permission = 'permission';
    case WorkFromHome = 'wfh';
    case Unpaid = 'unpaid';
    case Maternity = 'maternity';
    case Paternity = 'paternity';
    case Marriage = 'marriage';
    case Bereavement = 'bereavement';

    public function label(): string
    {
        return match ($this) {
            self::Annual => 'Cuti Tahunan',
            self::Sick => 'Sakit',
            self::Permission => 'Izin',
            self::WorkFromHome => 'Work From Home',
            self::Unpaid => 'Cuti Tidak Dibayar',
            self::Maternity => 'Cuti Melahirkan',
            self::Paternity => 'Cuti Ayah',
            self::Marriage => 'Cuti Menikah',
            self::Bereavement => 'Cuti Duka',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Annual => 'primary',
            self::Sick => 'danger',
            self::Permission => 'info',
            self::WorkFromHome => 'success',
            self::Unpaid => 'gray',
            self::Maternity => 'warning',
            self::Paternity => 'warning',
            self::Marriage => 'success',
            self::Bereavement => 'gray',
        };
    }

    public function isPaid(): bool
    {
        return match ($this) {
            self::Annual, self::Sick, self::Maternity, self::Paternity, self::Marriage, self::Bereavement => true,
            self::Permission, self::WorkFromHome, self::Unpaid => false,
        };
    }

    public function requiresAttachment(): bool
    {
        return match ($this) {
            self::Sick, self::Maternity => true,
            default => false,
        };
    }
}
