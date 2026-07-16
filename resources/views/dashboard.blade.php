@extends('adminlte::page')

@section('plugins.Bootstrap', true)

@section('title', 'Dashboard')

@section('content_header')
    <h1>EMS Pro Dashboard</h1>
@stop

@section('content')

<style>

.small-box{
    border-radius:15px;
    transition:all .3s ease;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.small-box:hover{

    transform:translateY(-6px);

    box-shadow:0 15px 30px rgba(0,0,0,.18);

}

.card{

    border-radius:15px;

    box-shadow:0 6px 18px rgba(0,0,0,.08);

}

</style>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h2 class="mb-2">
                    👋 Welcome Back,
                    <strong>{{ Auth::user()->name }}</strong>
                </h2>

                <p class="text-muted mb-0">
                    Employee Management System (EMS Pro)
                </p>

            </div>

            <div class="col-md-4 text-md-end">

    <h3 id="live-clock" class="font-weight-bold text-primary"></h3>

    <h5 class="mb-1">
        {{ now()->format('l') }}
    </h5>

    <h6 class="text-muted">
        {{ now()->format('d F Y') }}
    </h6>

</div>

        </div>

    </div>
</div>

<div class="row"></div>

<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary employee-card" style="cursor:pointer;">
            <div class="inner">
                <h3>{{ $totalEmployees }}</h3>
                <p>Total Employees</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
        
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success department-card" style="cursor:pointer;">
            <div class="inner">
                <h3>{{ $totalDepartments }}</h3>
                <p>Total Departments</p>
            </div>
            <div class="icon">
                <i class="fas fa-building"></i>
            </div>
        </div>
        
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning attendance-card" style="cursor:pointer;">
            <div class="inner">
                <h3>{{ $presentToday }}</h3>
                <p>Present Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
        
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger attendance-card" style="cursor:pointer;">
            <div class="inner">
                <h3>{{ $absentToday }}</h3>
                <p>Absent Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-times"></i>
            </div>
        </div>
       
    </div>

</div>

@section('js')

<script>

function updateClock() {

    const now = new Date();

    document.getElementById('live-clock').innerHTML =
        now.toLocaleTimeString();

}

updateClock();

setInterval(updateClock,1000);

// Employee Card
document.querySelector('.employee-card').onclick = function () {
    window.location.href = "{{ route('employees.index') }}";
};

// Department Card
document.querySelector('.department-card').onclick = function () {
    window.location.href = "{{ route('departments.index') }}";
};

// Attendance Cards
document.querySelectorAll('.attendance-card').forEach(function(card) {
    card.onclick = function () {
        window.location.href = "{{ route('attendances.index') }}";
    };
});

</script>

@stop
@stop