@extends('adminlte::page')

@section('title', 'Departments')

@section('content_header')
    <h1>Departments</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

    <h3 class="card-title">
        Department List
    </h3>

    <div class="d-flex align-items-center gap-2">

    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary">

        <i class="fas fa-home"></i> Dashboard

    </a>

        <form action="{{ route('departments.index') }}" method="GET" class="me-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search Department..."
                   value="{{ $search }}">

        </form>

        <a href="{{ route('departments.create') }}"
           class="btn btn-primary">

            Add Department

        </a>

    </div>

</div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Department Name</th>

                    <th>Department Code</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($departments as $department)

                    <tr>

                        <td>{{ $department->id }}</td>

                        <td>{{ $department->department_name }}</td>

                        <td>{{ $department->department_code }}</td>

                        <td>

                            @if($department->status)

                                <span class="badge bg-success">Active</span>

                            @else

                                <span class="badge bg-danger">Inactive</span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                            </a>

                            <form action="{{ route('departments.destroy',$department->id) }}"
      method="POST"
      style="display:inline;"
      class="delete-form">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn btn-danger btn-sm">

        Delete

    </button>

</form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            No Departments Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-4">

    <div class="text-center text-muted small mb-4">
       Showing
<strong>{{ $departments->firstItem() }}</strong>
–
<strong>{{ $departments->lastItem() }}</strong>
of
<strong>{{ $departments->total() }}</strong>
Departments
    </div>

    <div class="d-flex justify-content-center">
        {{ $departments->links('pagination::bootstrap-5') }}
    </div>

</div>

    </div>

</div>

@stop

@section('adminlte_js')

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

<script>

document.querySelectorAll('.delete-form').forEach(function(form){

    form.addEventListener('submit',function(e){

        e.preventDefault();

        Swal.fire({

            title:'Delete Department?',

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