@extends('adminlte::page')

@section('title', 'Edit Attendance')

@section('content_header')
    <h1>Edit Attendance</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Employee</label>

                    <select name="employee_id" class="form-control" required>

                        @foreach($employees as $employee)

                            <option value="{{ $employee->id }}"
                                {{ $attendance->employee_id == $employee->id ? 'selected' : '' }}>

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
                           value="{{ $attendance->attendance_date }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Present" {{ $attendance->status == 'Present' ? 'selected' : '' }}>Present</option>
                        <option value="Absent" {{ $attendance->status == 'Absent' ? 'selected' : '' }}>Absent</option>
                        <option value="Leave" {{ $attendance->status == 'Leave' ? 'selected' : '' }}>Leave</option>
                        <option value="Half Day" {{ $attendance->status == 'Half Day' ? 'selected' : '' }}>Half Day</option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Check In</label>

                    <input type="time"
                           name="check_in"
                           class="form-control"
                           value="{{ $attendance->check_in }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Check Out</label>

                    <input type="time"
                           name="check_out"
                           class="form-control"
                           value="{{ $attendance->check_out }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Remarks</label>

                    <input type="text"
                           name="remarks"
                           class="form-control"
                           value="{{ $attendance->remarks }}">

                </div>

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-save"></i> Update Attendance

            </button>

            <a href="{{ route('attendances.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@stop