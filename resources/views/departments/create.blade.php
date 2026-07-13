@extends('adminlte::page')

@section('title', 'Add Department')

@section('content_header')
    <h1>Add Department</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('departments.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Department Name</label>

                <input type="text"
                       name="department_name"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">Department Code</label>

                <input type="text"
                       name="department_code"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"></textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Status</label>

                <select name="status" class="form-control">

                    <option value="1">Active</option>

                    <option value="0">Inactive</option>

                </select>

            </div>

            <button type="submit" class="btn btn-success">

                Save Department

            </button>

            <a href="{{ route('departments.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@stop