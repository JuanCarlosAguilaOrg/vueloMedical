@extends('layouts.app')

@section('template_title')
    {{ __('Create') }} Paciente
@endsection
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

@section('content')
    <section class="content container">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Create') }} Paciente</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('pacientes.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('paciente.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
