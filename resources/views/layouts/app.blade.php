<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Panel'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

    <nav class="navbar navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-secondary" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <i class="bi bi-list"></i>
            </button>



            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item">Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start bg-light" tabindex="-1" id="sidebar">
        <div class="offcanvas-header border-bottom">
            <h6 class="mb-0">Menú</h6>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body p-2">
            <nav class="nav flex-column gap-1">
                <a href="{{ route('personal.index') }}"
                    class="nav-link {{ request()->routeIs('personal.index') ? 'active fw-semibold bg-secondary bg-opacity-25 rounded' : '' }}">
                    <i class="bi bi-people me-1"></i> Personal
                </a>

                <a href="{{ route('personal.stats') }}"
                    class="nav-link {{ request()->routeIs('personal.stats*') ? 'active fw-semibold bg-secondary bg-opacity-25 rounded' : '' }}">
                    <i class="bi bi-graph-up me-1"></i> Estadísticas Personal
                </a>
            </nav>
        </div>

    </div>

    <main class="container-fluid py-4">
        @yield('content')
    </main>

    @if (session('swal'))
        <script>
            Swal.fire(@json(session('swal')));
        </script>
    @endif

</body>

</html>
