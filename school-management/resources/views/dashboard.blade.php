
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-muted mb-0">Welcome to School Management System</p>
        </div>

        <span class="badge bg-primary p-2">
            Administrator
        </span>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Students</p>
                            <h3 class="fw-bold">{{ $totalStudents }}</h3>
                        </div>
                        <i class="fa-solid fa-user-graduate fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Teachers</p>
                            <h3 class="fw-bold">0</h3>
                        </div>
                        <i class="fa-solid fa-chalkboard-user fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Classes</p>
                            <h3 class="fw-bold">0</h3>
                        </div>
                        <i class="fa-solid fa-school fs-2 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Today's Attendance</p>
                            <h3 class="fw-bold">0%</h3>
                        </div>
                        <i class="fa-solid fa-calendar-check fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Students -->
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Recent Students</h5>
        </div>

        <div class="card-body">
            <p class="text-muted mb-0">
                Student records will appear here.
            </p>
        </div>

    </div>

</div>

@endsection
