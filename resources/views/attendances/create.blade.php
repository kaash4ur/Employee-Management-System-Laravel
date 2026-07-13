@extends('adminlte::page')

@section('title', 'Mark Attendance')

@section('content_header')
    <h1>Mark Attendance</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('attendances.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Employee</label>

                    <select name="employee_id" class="form-control" required>

                        <option value="">Select Employee</option>

                        @foreach($employees as $employee)

                            <option value="{{ $employee->id }}">

                                {{ $employee->employee_id }} -
                                {{ $employee->first_name }}
                                {{ $employee->last_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label>Attendance Date</label>

                    <input type="date"
                           name="attendance_date"
                           class="form-control"
                           value="{{ date('Y-m-d') }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Status</label>

                    <select name="status"
                            class="form-control"
                            required>

                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                        <option value="Half Day">Half Day</option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Check In</label>

                    <input type="time"
                           name="check_in"
                           class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Check Out</label>

                    <input type="time"
                           name="check_out"
                           class="form-control">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Remarks</label>

                    <input type="text"
                           name="remarks"
                           class="form-control"
                           placeholder="Optional">

                </div>

            </div>

            <button type="submit"
                    class="btn btn-success">

                <i class="fas fa-save"></i>
                Save Attendance

            </button>

            <a href="{{ route('attendances.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@stop