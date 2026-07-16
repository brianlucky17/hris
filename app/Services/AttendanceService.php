<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\OfficeLocation;
use App\Repositories\Contracts\AttendanceRepositoryInterface;
use Carbon\Carbon;
use Exception;

class AttendanceService
{
    protected AttendanceRepositoryInterface $repository;

    public function __construct(AttendanceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function clockIn(string $employeeId, string $companyId, string $branchId, array $data): Attendance
    {
        $today = Carbon::today()->toDateString();
        $existing = $this->repository->getTodayAttendance($employeeId, $today);

        if ($existing && $existing->clock_in) {
            throw new Exception("Sudah melakukan clock in hari ini.");
        }

        $isFakeGps = false;
        if (isset($data['device']['mocked']) && $data['device']['mocked'] === true) {
            $isFakeGps = true;
        }
        if (isset($data['is_mocked']) && $data['is_mocked'] === true) {
            $isFakeGps = true;
        }

        $officeLocationId = null;
        $officeLocations = OfficeLocation::where('branch_id', $branchId)
            ->where('is_active', true)
            ->get();

        foreach ($officeLocations as $loc) {
            if ($loc->isWithinRadius($data['latitude'], $data['longitude'])) {
                $officeLocationId = $loc->id;
                break;
            }
        }

        if (!$officeLocationId) {
            $allOfficeLocations = OfficeLocation::where('company_id', $companyId)
                ->where('is_active', true)
                ->get();
            foreach ($allOfficeLocations as $loc) {
                if ($loc->isWithinRadius($data['latitude'], $data['longitude'])) {
                    $officeLocationId = $loc->id;
                    break;
                }
            }
        }

        $attendanceData = [
            'employee_id' => $employeeId,
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'date' => $today,
            'clock_in' => Carbon::now(),
            'clock_in_latitude' => $data['latitude'],
            'clock_in_longitude' => $data['longitude'],
            'clock_in_address' => $data['address'] ?? null,
            'clock_in_selfie' => $data['selfie'] ?? null,
            'clock_in_device' => $data['device'] ?? null,
            'office_location_id' => $officeLocationId,
            'is_fake_gps' => $isFakeGps,
            'notes' => $data['notes'] ?? null,
        ];

        return $this->repository->create($attendanceData);
    }

    public function clockOut(string $employeeId, array $data): Attendance
    {
        $today = Carbon::today()->toDateString();
        $attendance = $this->repository->getTodayAttendance($employeeId, $today);

        if (!$attendance) {
            throw new Exception("Belum melakukan clock in hari ini.");
        }

        if ($attendance->clock_out) {
            throw new Exception("Sudah melakukan clock out hari ini.");
        }

        $attendance->update([
            'clock_out' => Carbon::now(),
            'clock_out_latitude' => $data['latitude'],
            'clock_out_longitude' => $data['longitude'],
            'clock_out_address' => $data['address'] ?? null,
            'clock_out_selfie' => $data['selfie'] ?? null,
            'clock_out_device' => $data['device'] ?? null,
        ]);

        return $attendance;
    }
}
