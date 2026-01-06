@extends('layouts.app')

@section('content')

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

    /* ====== BOTÓN HAMBURGUESA ====== */
    .menu-toggle {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        background: #0a58ca;
        color: white;
        border: none;
        padding: 10px;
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

    /* ====== TARJETAS ====== */
    .card-dashboard {
        border: none;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s ease;
    }

    .card-dashboard:hover {
        transform: translateY(-3px);
    }

    .card-dashboard .icon {
        font-size: 26px;
        color: #0a58ca;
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

<!-- BOTÓN HAMBURGUESA -->

    @include('layouts.dashboard-section')


<!-- Script Menu -->
<script>

    // Chart.js

</script>
@endsection
