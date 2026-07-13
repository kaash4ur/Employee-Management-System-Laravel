@extends('adminlte::page')

@section('title', 'Employee Details')

@section('content_header')
    <h1>Employee Details</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Employee Profile
        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="30%">Employee ID</th>
                <td>{{ $employee->employee_id }}</td>
            </tr>

            <tr>
                <th>Full Name</th>
                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $employee->email }}</td>
            </tr>

            <tr>
                <th>Phone</th>
                <td>{{ $employee->phone }}</td>
            </tr>

            <tr>
                <th>Department</th>
                <td>{{ $employee->department->department_name }}</td>
            </tr>

            <tr>
                <th>Designation</th>
                <td>{{ $employee->designation }}</td>
            </tr>

            <tr>
                <th>Date of Joining</th>
                <td>{{ $employee->date_of_joining }}</td>
            </tr>

            <tr>
                <th>Salary</th>
                <td>₹ {{ number_format($employee->salary,2) }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>

                    @if($employee->status)

                        <span class="badge bg-success">
                            Active
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Inactive
                        </span>

                    @endif

                </td>
            </tr>

        </table>

        <br>

        <a href="{{ route('employees.index') }}"
           class="btn btn-secondary">

            Back

        </a>

        <a href="{{ route('employees.edit',$employee->id) }}"
           class="btn btn-warning">

            Edit Employee

        </a>

    </div>

</div>

@stop