<?php

namespace App\Repositories\Contracts;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;

interface AttendanceRepositoryInterface
{
    public function find(string $id): ?Attendance;

    public function create(array $data): Attendance;

    public function update(string $id, array $data): bool;

    public function getTodayAttendance(string $employeeId, string $date): ?Attendance;

    public function getMonthlyAttendanceReport(string $employeeId, int $month, int $year): Collection;
}
