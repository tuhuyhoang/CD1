<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #212529;
            color: white;
            padding-top: 20px;
            position: fixed;
            width: 220px;
        }
        .sidebar a {
            color: #dee2e6;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 6px 10px;
            transition: all 0.2s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }
        .content-area {
            margin-left: 220px;
            padding: 24px;
        }
        .brand-title {
            font-size: 20px;
            font-weight: bold;
            padding: 0 20px 20px;
            border-bottom: 1px solid #495057;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand-title">CMS Admin</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        <a href="{{ route('lessons.index') }}"
           class="{{ request()->routeIs('lessons.*') ? 'active' : '' }}">
            Lessons
        </a>
        <a href="{{ route('enrollments.index') }}"
           class="{{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
            Enrollments
        </a>
    </div>

    <div class="content-area">
        @include('components.alert')
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
