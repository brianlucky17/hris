<?php

return [

    /*
    |--------------------------------------------------------------------------
    | HRIS Enterprise Configuration
    |--------------------------------------------------------------------------
    */

    'company' => [
        'max_companies' => env('HRIS_MAX_COMPANIES', 10),
        'max_branches_per_company' => env('HRIS_MAX_BRANCHES', 50),
    ],

    /*
    |--------------------------------------------------------------------------
    | Attendance Configuration
    |--------------------------------------------------------------------------
    */
    'attendance' => [
        'default_late_tolerance_minutes' => env('HRIS_DEFAULT_LATE_TOLERANCE', 15),
        'default_early_checkout_tolerance_minutes' => 15,
        'default_geofence_radius_meters' => env('HRIS_DEFAULT_GEOFENCE_RADIUS', 100),
        'require_selfie' => true,
        'require_gps' => true,
        'detect_fake_gps' => true,
        'working_days' => [1, 2, 3, 4, 5], // Monday to Friday
        'default_work_start' => '08:00',
        'default_work_end' => '17:00',
    ],

    /*
    |--------------------------------------------------------------------------
    | Payroll Configuration
    |--------------------------------------------------------------------------
    */
    'payroll' => [
        'currency' => 'IDR',
        'decimal_places' => 0,
        'pay_period' => 'monthly', // monthly, bi-weekly, weekly
        'cutoff_date' => 25, // day of month
        'pay_date' => 28, // day of month
    ],

    /*
    |--------------------------------------------------------------------------
    | BPJS Configuration (2024/2025 Rates)
    |--------------------------------------------------------------------------
    */
    'bpjs' => [
        'kesehatan' => [
            'rate' => 5.0, // 5% total
            'employer_rate' => 4.0, // 4% employer
            'employee_rate' => 1.0, // 1% employee
            'max_salary' => 12000000, // Maximum salary for kesehatan
        ],
        'ketenagakerjaan' => [
            'jht' => [
                'employer_rate' => 3.7,
                'employee_rate' => 2.0,
            ],
            'jkk' => [
                'employer_rate' => 0.24, // Assuming low risk
                'employee_rate' => 0.0,
            ],
            'jkm' => [
                'employer_rate' => 0.3,
                'employee_rate' => 0.0,
            ],
            'jp' => [
                'employer_rate' => 2.0,
                'employee_rate' => 1.0,
                'max_salary' => 10043800, // JP max salary
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Overtime Configuration
    |--------------------------------------------------------------------------
    */
    'overtime' => [
        'multiplier' => [
            'first_hour' => 1.5,
            'subsequent_hours' => 2.0,
            'holiday_first_8_hours' => 2.0,
            'holiday_9th_hour' => 3.0,
            'holiday_subsequent_hours' => 4.0,
        ],
    ],
];