<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        $payslips = Payroll::where('employee_id', $employee->id)
            ->whereIn('status', ['locked', 'paid', 'approved', 'calculated'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->paginate(12);

        return view('employee.payroll.index', compact('payslips'));
    }

    public function unlock(Request $request, Payroll $payroll)
    {
        $employee = $request->user()->employee;

        // Security: ensure payroll belongs to this employee
        if ($payroll->employee_id !== $employee->id) {
            abort(403);
        }

        $request->validate([
            'password' => ['required', 'string'],
        ]);

        // Verify password (format: PREFIX + DOB in ddMMyyyy)
        $prefix = config('hris.payslip.password_prefix', 'HRIS');
        $dob = $employee->date_of_birth?->format('dmY');
        $expectedPassword = $prefix . $dob;

        if ($request->password !== $expectedPassword) {
            return back()->with('error', 'Password slip gaji salah. Gunakan format tanggal lahir (DDMMYYYY).');
        }

        // Load full payroll details
        $payroll->load(['details', 'employee']);

        return view('employee.payroll.show', compact('payroll'));
    }
}
