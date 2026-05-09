<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'departments' => Department::count(),
            'employees' => Employee::count(),
            'attendances' => Attendance::count(),
            'today_attendances' => Attendance::whereDate('time_in', now()->toDateString())->count(),
        ];

        $latestEmployees = Employee::with('department')
            ->latest()
            ->take(5)
            ->get();

        $latestAttendances = Attendance::with('employee.department')
            ->latest('time_in')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'latestEmployees', 'latestAttendances'));
    }
}
