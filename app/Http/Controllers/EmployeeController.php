<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $employees = Employee::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where('employee_id', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        $departments = Department::orderBy('department_name')->get();

        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'      => 'required|unique:employees',
            'first_name'       => 'required|max:255',
            'last_name'        => 'required|max:255',
            'email'            => 'required|email|unique:employees',
            'phone'            => 'required',
            'department_id'    => 'required|exists:departments,id',
            'designation'      => 'required',
            'date_of_joining'  => 'required|date',
            'salary'           => 'required|numeric',
            'status'           => 'required',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }

    public function show(Employee $employee)
{
    $employee->load('department');

    return view('employees.show', compact('employee'));
}

    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('department_name')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_id'      => 'required|unique:employees,employee_id,' . $employee->id,
            'first_name'       => 'required|max:255',
            'last_name'        => 'required|max:255',
            'email'            => 'required|email|unique:employees,email,' . $employee->id,
            'phone'            => 'required',
            'department_id'    => 'required|exists:departments,id',
            'designation'      => 'required',
            'date_of_joining'  => 'required|date',
            'salary'           => 'required|numeric',
            'status'           => 'required',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}