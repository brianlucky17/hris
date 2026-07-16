<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use App\Services\LeaveService;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Payroll;
use Carbon\Carbon;

class EmployeeSelfServiceController extends Controller
{
    protected AttendanceService $attendanceService;
    protected LeaveService $leaveService;

    public function __construct(AttendanceService $attendanceService, LeaveService $leaveService)
    {
        $this->attendanceService = $attendanceService;
        $this->leaveService = $leaveService;
    }

    // ─── Attendance Endpoints ─────────────────────────────────

    public function clockIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'selfie' => 'nullable|string',
            'address' => 'nullable|string',
            'device' => 'nullable|array',
        ]);

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        try {
            $attendance = $this->attendanceService->clockIn(
                $employee->id,
                $employee->company_id,
                $employee->branch_id,
                $request->all()
            );

            return response()->json([
                'message' => 'Berhasil Clock In!',
                'attendance' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function clockOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'selfie' => 'nullable|string',
            'address' => 'nullable|string',
            'device' => 'nullable|array',
        ]);

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        try {
            $attendance = $this->attendanceService->clockOut(
                $employee->id,
                $request->all()
            );

            return response()->json([
                'message' => 'Berhasil Clock Out!',
                'attendance' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function attendanceToday(Request $request)
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->first();

        return response()->json($attendance);
    }

    public function attendanceHistory(Request $request)
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $history = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->take(30)
            ->get();

        return response()->json($history);
    }

    // ─── Leave Endpoints ─────────────────────────────────────

    public function leaveTypes(Request $request)
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $types = LeaveType::where('company_id', $employee->company_id)
            ->where('is_active', true)
            ->get();

        return response()->json($types);
    }

    public function requestLeave(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        try {
            $leaveRequest = $this->leaveService->requestLeave(
                $employee->id,
                $request->leave_type_id,
                $request->start_date,
                $request->end_date,
                $request->reason
            );

            return response()->json([
                'message' => 'Pengajuan cuti berhasil diajukan.',
                'leave_request' => $leaveRequest
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function leaveHistory(Request $request)
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $history = LeaveRequest::with('leaveType')
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($history);
    }

    // ─── Payslip Endpoints ───────────────────────────────────

    public function payslips(Request $request)
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $payslips = Payroll::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return response()->json($payslips);
    }

    public function unlockPayslip(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Profile karyawan tidak ditemukan.'], 404);
        }

        $expectedPassword = $employee->date_of_birth->format('dmY');

        if ($request->password !== $expectedPassword) {
            return response()->json(['message' => 'Tanggal lahir salah. Akses ditolak.'], 403);
        }

        $payroll = Payroll::with('details')->where('employee_id', $employee->id)->findOrFail($id);

        return response()->json([
            'id' => $payroll->id,
            'month' => $payroll->month,
            'year' => $payroll->year,
            'period_name' => $payroll->period_name,
            'employee_name' => $employee->name,
            'employee_nik' => $employee->employee_id_number,
            'basic_salary' => $payroll->basic_salary,
            'net_salary' => $payroll->net_salary,
            'components' => $payroll->details->map(function ($detail) {
                return [
                    'name' => $detail->name,
                    'amount' => $detail->amount,
                    'type' => $detail->type,
                ];
            })
        ]);
    }
}