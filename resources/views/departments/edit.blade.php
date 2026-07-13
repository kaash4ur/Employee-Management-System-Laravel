@extends('adminlte::page')

@section('title', 'Edit Department')

@section('content_header')
    <h1>Edit Department</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('departments.update', $department->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Department Name</label>

                <input
                    type="text"
                    name="department_name"
                    class="form-control"
                    value="{{ $department->department_name }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Department Code</label>

                <input
                    type="text"
                    name="department_code"
                    class="form-control"
                    value="{{ $department->department_code }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3">{{ $department->description }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Status</label>

                <select name="status" class="form-control">

                    <option value="1" {{ $department->status ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ !$department->status ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-primary">

                Update Department

            </button>

            <a href="{{ route('departments.index') }}" class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@stop