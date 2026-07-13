<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $departments = Department::when($search, function ($query) use ($search) {
            $query->where('department_name', 'like', "%{$search}%")
                  ->orWhere('department_code', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(5);

    return view('departments.index', compact('departments', 'search'));
}

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required|max:255',
            'department_code' => 'required|unique:departments',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        //
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
        'department_name' => 'required|max:255',
        'department_code' => 'required|unique:departments,department_code,' . $department->id,
        'description' => 'nullable',
        'status' => 'required',
        ]);

        $department->update([
            'department_name' => $request->department_name,
            'department_code' => $request->department_code,
            'description'     => $request->description,
            'status'          => $request->status,
        ]);

    return redirect()->route('departments.index')
        ->with('success', 'Department updated successfully.');
}

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}