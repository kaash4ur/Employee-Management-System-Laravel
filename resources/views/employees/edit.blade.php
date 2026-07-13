@extends('adminlte::page')

@section('title', 'Edit Employee')

@section('content_header')
    <h1>Edit Employee</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('employees.update', $employee->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Employee ID</label>
                    <input type="text" name="employee_id" class="form-control"
                           value="{{ $employee->employee_id }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Department</label>

                    <select name="department_id" class="form-control" required>

                        @foreach($departments as $department)

                            <option value="{{ $department->id }}"
                                {{ $employee->department_id == $department->id ? 'selected' : '' }}>

                                {{ $department->department_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name"
                           class="form-control"
                           value="{{ $employee->first_name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name"
                           class="form-control"
                           value="{{ $employee->last_name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ $employee->email }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ $employee->phone }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Designation</label>
                    <input type="text" name="designation"
                           class="form-control"
                           value="{{ $employee->designation }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Date of Joining</label>
                    <input type="date"
                           name="date_of_joining"
                           class="form-control"
                           value="{{ $employee->date_of_joining }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Salary</label>
                    <input type="number"
                           name="salary"
                           class="form-control"
                           value="{{ $employee->salary }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $employee->status ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ !$employee->status ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Employee
            </button>

            <a href="{{ route('employees.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@stop