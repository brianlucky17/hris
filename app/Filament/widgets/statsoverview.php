<?php

namespace App\Filament\Widgets;

use App\Enums\ApprovalStatus;
use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Carbon::today();

        $totalEmployees = Employee::where('is_active', true)->count();

        $presentToday = Attendance::whereDate('date', $today)
            ->whereIn('status', [
                AttendanceStatus::Present,
                AttendanceStatus::Late,
                AttendanceStatus::HalfDay,
            ])
            ->count();

        $pendingLeave = LeaveRequest::where('status', ApprovalStatus::Pending)->count();

        return [
            Stat::make('Total Employees', $totalEmployees)
                ->description('Active employees in the system')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('Present Today', $presentToday)
                ->description('Employees clocked in today')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            Stat::make('Pending Leave Requests', $pendingLeave)
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
