<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Club Event Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #8984ec;
            --brand-dark: #4338ca;
            --brand-2: #4f3184;
        }

        body { background: #f4f5fb; }

        a { color: var(--brand); }
        a:hover { color: var(--brand-dark); }

        /* Navbar */
        .app-navbar {
            background: linear-gradient(90deg, var(--brand), var(--brand-2));
            box-shadow: 0 2px 10px rgba(79, 70, 229, .25);
        }
        .app-navbar .nav-link {
            color: rgba(255, 255, 255, .85);
            border-radius: .5rem;
            padding: .45rem .8rem;
        }
        .app-navbar .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .12); }
        .app-navbar .nav-link.active { color: #fff; background: rgba(255, 255, 255, .2); }

        /* Buttons */
        .btn-primary {
            --bs-btn-bg: var(--brand);
            --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark);
            --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark);
            --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand);
            --bs-btn-disabled-border-color: var(--brand);
        }
        .btn-link {
            --bs-btn-color: var(--brand);
            --bs-btn-hover-color: var(--brand-dark);
        }

        /* Cards and tables */
        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(30, 41, 59, .07) !important;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eef0f6;
            font-weight: 600;
            border-radius: 1rem 1rem 0 0 !important;
        }
        .table-light { --bs-table-bg: #f1f2fb; }

        /* Forms */
        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 .2rem rgba(79, 70, 229, .2);
        }

        /* Pagination */
        .page-link { color: var(--brand); }
        .page-item.active .page-link {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }

        /* Helpers used by the dashboard and login pages */
        .hero {
            background: linear-gradient(120deg, var(--brand), var(--brand-2));
            color: #fff;
            border-radius: 1rem;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: .9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .bg-primary-subtle { background-color: #e0e7ff !important; }
        .text-primary-emphasis { color: #6fbcf4 !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
                <i class="bi bi-calendar-event-fill me-2"></i>Club Event Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    @auth
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}"
                           href="{{ route('events.index') }}">
                            <i class="bi bi-calendar-event me-1"></i>Events
                        </a>

                        @if (auth()->user()->role === 'student')
                            <a class="nav-link {{ request()->routeIs('registrations.*') ? 'active' : '' }}"
                               href="{{ route('registrations.index') }}">
                                <i class="bi bi-bookmark-check me-1"></i>My events
                            </a>
                        @endif

                        @if (auth()->user()->role === 'admin')
                            <a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}"
                               href="{{ route('companies.index') }}">
                                <i class="bi bi-building me-1"></i>Sponsors
                            </a>
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                               href="{{ route('users.index') }}">
                                <i class="bi bi-people me-1"></i>Users
                            </a>
                        @endif

                        <span class="navbar-text d-flex align-items-center gap-2 ms-lg-3 me-lg-2 text-white">
                            <i class="bi bi-person-circle fs-5"></i>
                            {{ auth()->user()->name }}
                            <span class="badge rounded-pill text-bg-light text-capitalize">
                                {{ auth()->user()->role }}
                            </span>
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted small py-4 mt-4">
        Club Event Manager &middot; Built with Laravel
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>