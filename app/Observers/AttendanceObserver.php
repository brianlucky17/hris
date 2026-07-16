<?php

namespace App\Observers;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use Carbon\Carbon;

class AttendanceObserver
{
    /**
     * Handle the Attendance "saving" event.
     */
    public function saving(Attendance $attendance): void
    {
        // Get settings for the company/branch
        $setting = AttendanceSetting::where('company_id', $attendance->company_id)
            ->where(function ($q) use ($attendance) {
                $q->where('branch_id', $attendance->branch_id)
                  ->orWhereNull('branch_id');
            })
            ->first();

        if (!$setting) {
            return;
        }

        $workStart = Carbon::parse($attendance->date->toDateString() . ' ' . $setting->work_start_time);
        $workEnd = Carbon::parse($attendance->date->toDateString() . ' ' . $setting->work_end_time);

        // 1. Calculate Clock In status and late minutes
        if ($attendance->clock_in) {
            $clockInTime = Carbon::parse($attendance->clock_in);
            if ($clockInTime->greaterThan($workStart)) {
                $lateMinutes = $clockInTime->diffInMinutes($workStart);
                if ($lateMinutes > $setting->late_tolerance_minutes) {
                    $attendance->late_minutes = $lateMinutes;
                    $attendance->status = 'late';
                } else {
                    $attendance->late_minutes = 0;
                    $attendance->status = 'present';
                }
            } else {
                $attendance->late_minutes = 0;
                $attendance->status = 'present';
            }
        }

        // 2. Calculate Clock Out status and working hours
        if ($attendance->clock_in && $attendance->clock_out) {
            $clockInTime = Carbon::parse($attendance->clock_in);
            $clockOutTime = Carbon::parse($attendance->clock_out);
            
            $hours = $clockOutTime->diffInMinutes($clockInTime) / 60;
            if ($hours > 4) {
                $hours -= 1; // Subtract break hour
            }
            $attendance->working_hours = max(0, round($hours, 2));

            // Calculate early leave
            if ($clockOutTime->lessThan($workEnd)) {
                $earlyMinutes = $workEnd->diffInMinutes($clockOutTime);
                $attendance->early_leave_minutes = $earlyMinutes;
            } else {
                $attendance->early_leave_minutes = 0;
            }
        }
    }
}