<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ระบบรายงานโรคระบาด') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Style -->
    <style>
        body {
            background: #f8f9fa;
        }

        .navbar {
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .sidebar {
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #ddd;
            padding: 20px;
        }

        .sidebar h5 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .sidebar a {
            display: block;
            padding: 8px 0;
            font-weight: 500;
            color: #333;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover {
            color: #0d6efd;
            text-decoration: underline;
            padding-left: 6px;
        }

        .active-link {
            color: #0d6efd !important;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">📊 ระบบรายงานโรคระบาด</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">หน้าหลัก</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">เกี่ยวกับ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">เอกสาร</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">ติดต่อ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (อยู่ที่เดียวเท่านั้น) -->
            <div class="col-md-2 sidebar">
                <h5>เมนู</h5>
                <a href="{{ route('vhv.dashboard') }}" class="{{ request()->routeIs('vhv.dashboard') ? 'active-link' : '' }}">📊 แดชบอร์ด</a>
                <a href="{{ route('vhv.info') }}" class="{{ request()->routeIs('vhv.info') ? 'active-link' : '' }}">📋 ข้อมูล อสม.</a>
                <a href="{{ route('vhv.area') }}" class="{{ request()->routeIs('vhv.area') ? 'active-link' : '' }}">🗺️ พื้นที่รับผิดชอบ</a>
                <a href="{{ route('vhv.alerts') }}" class="{{ request()->routeIs('vhv.alerts') ? 'active-link' : '' }}">📢 การแจ้งเตือน</a>
                <a href="{{ route('vhv.forward') }}" class="{{ request()->routeIs('vhv.forward') ? 'active-link' : '' }}">📤 การส่งต่อข้อมูล</a>
            </div>

            <!-- Content -->
            <div class="col-md-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
