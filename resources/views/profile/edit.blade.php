@extends('adminlte::page')

@section('title', 'My Profile')

@section('content_header')
    <h1>My Profile</h1>
@stop

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Update Profile Information
                </h3>

            </div>

            <div class="card-body">

                @include('profile.partials.update-profile-information-form')

            </div>

        </div>

    </div>

</div>

<div class="row mt-3">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Change Password
                </h3>

            </div>

            <div class="card-body">

                @include('profile.partials.update-password-form')

            </div>

        </div>

    </div>

</div>

<div class="row mt-3">

    <div class="col-md-12">

        <div class="card border-danger">

            <div class="card-header bg-danger">

                <h3 class="card-title text-white">
                    Delete Account
                </h3>

            </div>

            <div class="card-body">

                @include('profile.partials.delete-user-form')

            </div>

        </div>

    </div>

</div>

@stop