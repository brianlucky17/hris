<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case Permanent = 'permanent';
    case Contract = 'contract';
    case Probation = 'probation';
    case Intern = 'intern';
    case Freelance = 'freelance';

    public function label(): string
    {
        return match ($this) {
            self::Permanent => 'Karyawan Tetap',
            self::Contract => 'Karyawan Kontrak',
            self::Probation => 'Masa Percobaan',
            self::Intern => 'Magang',
            self::Freelance => 'Freelance',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Permanent => 'success',
            self::Contract => 'info',
            self::Probation => 'warning',
            self::Intern => 'gray',
            self::Freelance => 'primary',
        };
    }
}
