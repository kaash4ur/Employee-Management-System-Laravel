@extends('adminlte::page')

@section('title', 'Add Employee')

@section('content_header')
    <h1>Add Employee</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('employees.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Employee ID</label>
                    <input type="text" name="employee_id" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Department</label>
                    <select name="department_id" class="form-control" required>

                        <option value="">Select Department</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">
                                {{ $department->department_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Designation</label>
                    <input type="text" name="designation" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Date of Joining</label>
                    <input type="date" name="date_of_joining" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Salary</label>
                    <input type="number" name="salary" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1">Active</option>
                        <option value="0">Inactive</option>

                    </select>

                </div>

            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Save Employee
            </button>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

@stop