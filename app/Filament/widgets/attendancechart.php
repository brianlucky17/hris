<?php

namespace App\Filament\Widgets;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class AttendanceChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected ?string $heading = '7-Day Attendance Trend';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('D, M d');
            $data[] = Attendance::whereDate('date', $date)
                ->whereIn('status', [
                    AttendanceStatus::Present,
                    AttendanceStatus::Late,
                    AttendanceStatus::HalfDay,
                ])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Employees Present',
                    'data' => $data,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.2)',
                    'borderColor' => '#6366f1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
