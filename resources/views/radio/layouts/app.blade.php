<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'رادیو') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 RTL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
-
    {{-- Persian Font Vazirmatn --}}
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700&display=swap" rel="stylesheet">

    {{-- Custom style --}}
    <style>
        body {
            font-family: "Vazirmatn", sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background: #1b3b47;
            color: #fff;
            padding-top: 1rem;
        }
        .sidebar a {
            color: #cfd8dc;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            margin: 5px 0;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #223662;
            color: #fff;
        }
        .content {
            padding: 20px;
        }
        .navbar {
            background: #15263e;
        }
        .navbar .navbar-brand {
            color: #fff;
            font-weight: 700;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Top Navbar --}}
<nav class="navbar navbar-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('radio.dashboard') }}">🎵 {{ config('app.name', 'رادیو') }}</a>
        <div class="d-flex">
            <form method="POST" action="{{ route('radio.logout') }}">
                @csrf
                <button class="btn btn-danger btn-sm">خروج</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-3 col-lg-2 sidebar">
            <h6 class="px-3 mb-3">منو</h6>
            <a href="{{ route('radio.dashboard') }}" class="{{ request()->routeIs('radio.dashboard') ? 'active' : '' }}">
                📊 داشبورد
            </a>
            <a href="#">
                🎶 پلی‌لیست‌ها
            </a>
            <a href="#">
                📁 آهنگ‌ها
            </a>
            <a href="#">
                ⚙️ تنظیمات
            </a>
        </div>

        {{-- Main Content --}}
        <div class="col-md-9 col-lg-10 content">
            @yield('content')
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
