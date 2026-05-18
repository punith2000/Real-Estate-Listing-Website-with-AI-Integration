<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Estate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="brand-box">
            <h4>Estate Admin</h4>
            <small>Real Estate</small>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('admin.properties.index') }}" class="nav-link"><i class="bi bi-house-door"></i> Properties</a>
            <a href="{{ route('admin.enquiries.index') }}" class="nav-link"><i class="bi bi-chat-dots"></i> Enquiries</a>
            {{-- <a href="{{ route('admin.ai.index') }}" class="nav-link"><i class="bi bi-robot"></i> AI Generator</a> --}}
            <a href="{{ route('admin.login') }}" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <h5 class="mb-0">Dashboard</h5>
            </div>
            <div class="admin-top-actions">
                <span class="admin-pill">Admin</span>
            </div>
        </header>

        <section class="admin-content">
            @yield('content')
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>