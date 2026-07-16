<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;
        $employee->load([
            'department',
            'position',
            'supervisor',
            'bankAccounts',
            'emergencyContacts',
            'activeContract',
            'educations',
        ]);

        return view('employee.profile.index', compact('user', 'employee'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string', 'max:500'],
            'city'     => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
        ]);

        $employee = $request->user()->employee;
        $employee->update($request->only(['phone', 'address', 'city', 'province', 'postal_code']));

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
