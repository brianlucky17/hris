<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsEmployee
{
    /**
     * Ensure the authenticated user has an active employee record.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('employee.login');
        }

        // Check that user has an employee record and is active
        if (!$user->employee || !$user->employee->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('employee.login')
                ->with('error', 'Akun Anda tidak memiliki akses ke Portal Karyawan. Silakan hubungi HR.');
        }

        return $next($request);
    }
}
