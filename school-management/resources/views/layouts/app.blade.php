
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'School Management System')</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet"
      href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
      <link rel="stylesheet"
      href="{{ asset('assets/fontawesome/css/all.min.css') }}">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background: #212529;
        }

        .sidebar a {
            display: block;
            color: #ced4da;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .main-content {
            padding: 25px;
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-white mb-4">School Manager</h5>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="#">Teachers</a>
            <a href="#">Classes</a>
            <a href="#">Attendance</a>
            <a href="#">Fees</a>
            <a href="#">Exams</a>
            <a href="#">Reports</a>
        </aside>

        <!-- Main Content -->
        <main class="col-md-10">

            <nav class="navbar bg-white shadow-sm px-3">
                <span class="navbar-brand mb-0 h5">
                    School Management System
                </span>

                <span class="text-muted">Administrator</span>
            </nav>

            <div class="main-content">
                @yield('content')
            </div>

        </main>
        <i class="fa-solid fa-house"></i> Dashboard

<i class="fa-solid fa-user-graduate"></i> Students

<i class="fa-solid fa-chalkboard-user"></i> Teachers

<i class="fa-solid fa-calendar-check"></i> Attendance

<i class="fa-solid fa-wallet"></i> Fees

<i class="fa-solid fa-chart-line"></i> Reports

    </div>
</div>

<!-- Bootstrap JavaScript -->
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>
