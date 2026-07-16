<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\EmployeeSelfServiceController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Kredensial yang diberikan salah.',
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/dashboard', function () {
    $user = Auth::user();
    $employee = $user->employee;
    return view('dashboard', compact('user', 'employee'));
})->name('dashboard')->middleware('auth');

// Web API wrapper endpoints utilizing standard session authentication
Route::middleware(['auth'])->prefix('web-api')->group(function () {
    Route::post('/clock-in', [EmployeeSelfServiceController::class, 'clockIn']);
    Route::post('/clock-out', [EmployeeSelfServiceController::class, 'clockOut']);
    Route::get('/attendance-today', [EmployeeSelfServiceController::class, 'attendanceToday']);
    Route::get('/attendance-history', [EmployeeSelfServiceController::class, 'attendanceHistory']);
    Route::post('/leave-request', [EmployeeSelfServiceController::class, 'requestLeave']);
    Route::get('/leave-history', [EmployeeSelfServiceController::class, 'leaveHistory']);
    Route::get('/payslips', [EmployeeSelfServiceController::class, 'payslips']);
    Route::post('/payslips/{id}/unlock', [EmployeeSelfServiceController::class, 'unlockPayslip']);
});