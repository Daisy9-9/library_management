<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RUPP Library')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root { --lib-green: #3f8a5b; }
        body { background: #f6f8fa; }
        .navbar-lib { background: var(--lib-green); }
        .navbar-lib .nav-link { color: rgba(255,255,255,.7); }
        .navbar-lib .nav-link.active, .navbar-lib .nav-link:hover { color: #fff; }
        .btn-lib { background: var(--lib-green); color: #fff; }
        .btn-lib:hover { background: #33734b; color: #fff; }
        .badge-copies { background: var(--lib-green); }
        .badge-category { background: #fff; color: #212529; border: 1px solid #dee2e6; font-weight: 600; }
        .table thead th { background: #f6f8fa; }
        .pagination { --bs-pagination-active-bg: var(--lib-green);
                      --bs-pagination-active-border-color: var(--lib-green);
                      --bs-pagination-color: var(--lib-green); margin-bottom: 0; }
        .card-footer nav p { margin-bottom: 0; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark navbar-lib">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ url('/') }}"><i class="bi bi-book"></i> RUPP Library</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a>
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a>
</li>
        </ul>
        <a href="{{ route('books.create') }}" class="btn btn-light btn-sm"><i class="bi bi-plus-lg"></i> New book</a>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top py-3 text-center small text-muted">
    Web &amp; Cloud Technology | Faculty of Engineering, RUPP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>