<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Student Record System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="topbar" aria-label="Main">
            <a class="brand" href="{{ route('dashboard') }}">Student Record System</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('students.create') }}">Add Student</a>
            <button type="button" id="themeToggle" class="btn btn-sm btn-light">Dark / Light</button>
        </nav>
    </header>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
