<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Kpi;
use App\Models\PerformanceReview;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        $kpis = Kpi::where('employee_id', $employee->id)
            ->with('indicators')
            ->orderByDesc('period')
            ->paginate(5);

        $performanceReviews = PerformanceReview::where('employee_id', $employee->id)
            ->with('details', 'reviewer')
            ->orderByDesc('review_period')
            ->paginate(5);

        $latestReview = PerformanceReview::where('employee_id', $employee->id)
            ->orderByDesc('review_period')
            ->first();

        return view('employee.performance.index', compact(
            'kpis',
            'performanceReviews',
            'latestReview'
        ));
    }
}
