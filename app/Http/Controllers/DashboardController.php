<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();

        $totalDepartments = Department::count();

        $presentToday = Attendance::whereDate('attendance_date', today())
                            ->where('status', 'Present')
                            ->count();

        $absentToday = Attendance::whereDate('attendance_date', today())
                            ->where('status', 'Absent')
                            ->count();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'presentToday',
            'absentToday'
        ));
    }
}