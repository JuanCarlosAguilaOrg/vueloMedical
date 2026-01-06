@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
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
        color: #7367f0;
    }
</style>

<!-- DASHBOARD -->
<div class="dashboard py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card-dashboard bg-white text-center">
                    <div class="icon mb-2"><i class="bi bi-people"></i></div>
                    <h6>Pacientes</h6>
                    <h4>{{ $pacientes ?? 0 }}</h4>
                    <span class="text-success"><i class="bi bi-arrow-up"></i> +12%</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card-dashboard bg-white text-center">
                    <div class="icon mb-2"><i class="bi bi-person-badge"></i></div>
                    <h6>Medicos</h6>
                    <h4>{{ $psicologos ?? 0 }}</h4>
                    <span class="text-success"><i class="bi bi-arrow-up"></i> +5%</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card-dashboard bg-white text-center">
                    <div class="icon mb-2"><i class="bi bi-calendar-event"></i></div>
                    <h6>Citas del Mes</h6>
                    <h4>{{ $citas ?? 0 }}</h4>
                    <span class="text-danger"><i class="bi bi-arrow-down"></i> -3%</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card-dashboard bg-white text-center">
                    <div class="icon mb-2"><i class="bi bi-currency-dollar"></i></div>
                    <h6>Ingresos</h6>
                    <h4>${{ $ingresos ?? 0 }}</h4>
                    <span class="text-success"><i class="bi bi-arrow-up"></i> +18%</span>
                </div>
            </div>
        </div>

        <!-- GRÁFICO -->
      <!--  <div class="card p-4 shadow-sm border-0">
            <h5 class="mb-3">Pacientes por Mes</h5>
            <canvas id="myChart"></canvas>
        </div>
       -->
        <div class="card p-4 shadow-sm border-0 mt-4">
            <h5 class="mb-3">Agenda mensual</h5>
        <div id="calendar"></div>
</div>
    </div>
</div>

<!-- Script Chart -->
<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Pacientes',
                data: [10, 15, 8, 12, 20, 18, 25],
                borderColor: '#7367f0',
                backgroundColor: 'rgba(115, 103, 240, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    
</script>
<script>
   document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        events: '{{ route('citas.calendar.events') }}',

        // 👉 CLICK EN ESPACIO VACÍO
        dateClick(info) {
            window.location.href = `/citas/create?fecha=${info.dateStr}`;
        },

        // 👉 CLICK EN CITA EXISTENTE
        eventClick(info) {
            if (info.event.url) {
                window.location.href = info.event.url;
                info.jsEvent.preventDefault();
            }
        }
    });

    calendar.render();
});
</script>    
@endsection
