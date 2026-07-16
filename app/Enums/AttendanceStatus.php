<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case EarlyOut = 'early_out';
    case Absent = 'absent';
    case HalfDay = 'half_day';
    case Leave = 'leave';
    case Holiday = 'holiday';
    case Weekend = 'weekend';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Hadir',
            self::Late => 'Terlambat',
            self::EarlyOut => 'Pulang Awal',
            self::Absent => 'Tidak Hadir',
            self::HalfDay => 'Setengah Hari',
            self::Leave => 'Cuti',
            self::Holiday => 'Libur',
            self::Weekend => 'Akhir Pekan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Present => 'success',
            self::Late => 'warning',
            self::EarlyOut => 'warning',
            self::Absent => 'danger',
            self::HalfDay => 'info',
            self::Leave => 'primary',
            self::Holiday => 'gray',
            self::Weekend => 'gray',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Present => 'heroicon-o-check-circle',
            self::Late => 'heroicon-o-clock',
            self::EarlyOut => 'heroicon-o-arrow-left-start-on-rectangle',
            self::Absent => 'heroicon-o-x-circle',
            self::HalfDay => 'heroicon-o-sun',
            self::Leave => 'heroicon-o-calendar-days',
            self::Holiday => 'heroicon-o-star',
            self::Weekend => 'heroicon-o-calendar',
        };
    }
}
