<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS para dashboard -->
    <style>
        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* ====== MENU LATERAL ====== */
        .sidebar {
            width: 240px;
            background: #0a58ca;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 20px 10px;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar h2 {
            font-size: 22px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin: 6px 0;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s ease;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: rgb(13 110 253);
        }

        /* ====== BOTÓN HAMBURGUESA PARA SIDEBAR ====== */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 3px;
            left: 15px;
            background: #0a58ca;
            color: white;
            border: none;
            padding: 8px;
            border-radius: 6px;
            z-index: 1100;
        }

        /* ====== CONTENIDO ====== */
        .content {
            margin-left: 240px;
            padding: 30px;
            flex: 1;
            transition: margin-left 0.3s ease;
        }

        /* ====== RESPONSIVO ====== */
        @media (max-width: 768px) {
            .sidebar {
                left: -240px;
            }
            .sidebar.active {
                left: 0;
            }
            .menu-toggle {
                display: block;
            }
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <div id="app">
        <!-- NAVBAR SUPERIOR -->
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
              <div class="container-fluid">

                {{-- Botón hamburguesa SOLO desktop --}}
                <button class="navbar-toggler d-none d-md-block" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent"
                        aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{-- Navbar desktop --}}
                <div class="collapse navbar-collapse d-none d-md-flex" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto"></ul>

                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>

                {{-- Usuario móvil con icono + flecha --}}
                @auth
                    <div class="d-flex d-md-none ms-auto dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                        href="#"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                            <i class="bi bi-person-circle fs-5 me-1"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </nav>

        <!-- BOTÓN HAMBURGUESA PARA SIDEBAR -->
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>

        <!-- MENU LATERAL -->
        <div class="sidebar" id="sidebar">
            <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Inicio</a>
            <a href="{{ route('pacientes.index') }}"><i class="bi bi-people"></i> Pacientes</a>
            <a href="{{ route('medicos.index') }}"><i class="bi bi-person-badge"></i> Medicos</a>
            <a href="{{ route('citas.index') }}"><i class="bi bi-calendar-event"></i> Citas</a>
            <a href="{{ route('historial-clinicos.index') }}"><i class="bi bi-journal-medical"></i> Historial</a>
            <a href="{{ route('pagos.index') }}"><i class="bi bi-credit-card"></i> Pagos</a>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="content py-4">
            @yield('content')
        </main>
    </div>

    <!-- Script para el menú lateral -->
    <script>
        function toggleMenu() {
            document.getElementById("sidebar").classList.toggle("active");
        }
    </script>
    @livewireScripts
</body>
</html>
