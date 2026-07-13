@extends('adminlte::page')

@section('title', 'Attendance')

@section('content_header')
    <h1>Attendance</h1>
@stop

@section('content')

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: @json(session('success')),
        confirmButtonColor: '#3085d6'
    });
});
</script>
@endif

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title">
            Attendance List
        </h3>

        <div class="d-flex align-items-center gap-2">

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <form action="{{ route('attendances.index') }}" method="GET" class="me-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search Employee..."
                       value="{{ $search }}">

            </form>

            <a href="{{ route('attendances.create') }}" class="btn btn-primary">

                <i class="fas fa-plus"></i> Mark Attendance

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>#</th>
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Remarks</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($attendances as $attendance)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $attendance->employee->first_name }}
                        {{ $attendance->employee->last_name }}
                    </td>

                    <td>{{ $attendance->attendance_date }}</td>

                    <td>
                        @if($attendance->status == 'Present')
                            <span class="badge bg-success">Present</span>
                        @elseif($attendance->status == 'Absent')
                            <span class="badge bg-danger">Absent</span>
                        @elseif($attendance->status == 'Leave')
                            <span class="badge bg-warning">Leave</span>
                        @else
                            <span class="badge bg-info">Half Day</span>
                        @endif
                    </td>

                    <td>{{ $attendance->check_in }}</td>

                    <td>{{ $attendance->check_out }}</td>

                    <td>{{ $attendance->remarks }}</td>

                    <td>

                        <a href="{{ route('attendances.edit',$attendance->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('attendances.destroy',$attendance->id) }}"
                              method="POST"
                              class="delete-form d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center">

                        No Attendance Records Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3 d-flex justify-content-center">
            {{ $attendances->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@stop

@section('adminlte_js')

<script>

document.querySelectorAll('.delete-form').forEach(function(form){

    form.addEventListener('submit',function(e){

        e.preventDefault();

        Swal.fire({

            title:'Delete Attendance?',

            text:'This action cannot be undone.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#d33',

            cancelButtonColor:'#3085d6',

            confirmButtonText:'Yes, Delete'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@stop