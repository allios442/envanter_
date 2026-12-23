@extends('layouts.app')

@section('baslik', 'Envanter Özeti')

@push('stiller')
<style>
    body.dashboard-body {
        background: #f3f5f8;
    }

    .dashboard-main {
        max-width: none;
        margin: 0;
        padding: 0 !important;
    }

    .dashboard-content {
        min-width: 0;
        padding: 2rem;
    }

    .dashboard-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .dashboard-heading h1 {
        margin: 0;
        color: #1d2c40;
        font-size: clamp(1.45rem, 2vw, 1.9rem);
        font-weight: 700;
    }

    .dashboard-heading p {
        margin: .35rem 0 0;
        color: #758196;
    }

    .dashboard-total {
        flex-shrink: 0;
        padding: .65rem .9rem;
        border: 1px solid #dfe5ec;
        border-radius: .75rem;
        color: #33465e;
        background: #fff;
        font-size: .9rem;
        font-weight: 600;
    }

    .dashboard-chart-card {
        height: 100%;
        border: 1px solid #e6eaf0;
        border-radius: .8rem;
        background: #fff;
        box-shadow: 0 3px 12px rgba(24, 39, 58, .05);
    }

    .dashboard-chart-card .card-header {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid #edf0f4;
        border-radius: .8rem .8rem 0 0;
        color: #25364c;
        font-weight: 650;
    }

    .dashboard-chart-card .card-body {
        padding: 1.35rem 1.25rem;
    }

    .asset-chart-container {
        position: relative;
        height: 320px;
    }

    .department-chart-scroll {
        overflow-x: auto;
        padding: .25rem .25rem 1.2rem;
    }

    .department-chart-container {
        position: relative;
        height: 330px;
    }

    @media (max-width: 767.98px) {
        .dashboard-content {
            padding: 1.25rem 1rem;
        }

        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('icerik')
<section class="dashboard-content">
    <header class="dashboard-heading">
        <div>
            <h1>Envanter Özeti</h1>
            <p>Cihazların tür ve departmanlara göre dağılımı</p>
        </div>
        <div class="dashboard-total">
            <i class="bi bi-hdd-stack me-1"></i>Toplam cihaz: {{ $cihazSayisi }}
        </div>
    </header>

    <div class="row g-4">
            <div class="col-12 col-xxl-6">
                <section class="card dashboard-chart-card">
                    <div class="card-header">Demirbaş türüne göre cihaz sayısı (ilk 8)</div>
                    <div class="card-body">
                        @if ($turDagilimi->isEmpty())
                            <p class="text-muted mb-0">Grafik için cihaz verisi bulunmuyor.</p>
                        @else
                            <div class="asset-chart-container">
                                <canvas id="assetTypeChart" role="img"
                                        aria-label="Demirbaş türüne göre cihaz sayısı grafiği"></canvas>
                            </div>
                            <ul class="visually-hidden" aria-label="Demirbaş türü grafiği veri özeti">
                                @foreach ($turDagilimi as $tur)
                                    <li>{{ $tur->etiket }}: {{ $tur->cihaz_sayisi }} cihaz</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>

            <div class="col-12 col-xxl-6">
                <section class="card dashboard-chart-card">
                    <div class="card-header">Departmana göre cihaz sayısı</div>
                    <div class="card-body">
                        @if ($departmanDagilimi->isEmpty())
                            <p class="text-muted mb-0">Grafik için departman verisi bulunmuyor.</p>
                        @else
                            <div class="department-chart-scroll">
                                <div class="department-chart-container"
                                     style="min-width: {{ max(650, $departmanDagilimi->count() * 70) }}px">
                                    <canvas id="departmentChart" role="img"
                                            aria-label="Departmanlara göre cihaz sayısı grafiği"></canvas>
                                </div>
                            </div>
                            <ul class="visually-hidden" aria-label="Departman grafiği veri özeti">
                                @foreach ($departmanDagilimi as $departman)
                                    <li>{{ $departman->etiket }}: {{ $departman->cihaz_sayisi }} cihaz</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>
    </div>
</section>
@endsection

@push('scriptler')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
    const turGrafikVerisi = {{ Illuminate\Support\Js::from($turGrafikVerisi) }};
    const departmanGrafikVerisi = {{ Illuminate\Support\Js::from($departmanGrafikVerisi) }};

    const turGrafik = document.getElementById('assetTypeChart');
    if (turGrafik) {
        new Chart(turGrafik, {
            type: 'bar',
            data: {
                labels: turGrafikVerisi.map((tur) => tur.etiket),
                datasets: [{
                    label: 'Cihaz sayısı',
                    data: turGrafikVerisi.map((tur) => tur.sayi),
                    backgroundColor: '#233f66',
                    borderRadius: 3,
                    barThickness: 18,
                }],
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.parsed.x} cihaz`,
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                    y: {
                        grid: { display: false },
                    },
                },
            },
        });
    }

    const departmanGrafik = document.getElementById('departmentChart');
    if (departmanGrafik) {
        new Chart(departmanGrafik, {
            type: 'bar',
            data: {
                labels: departmanGrafikVerisi.map((departman) => departman.etiket),
                datasets: [{
                    label: 'Cihaz sayısı',
                    data: departmanGrafikVerisi.map((departman) => departman.sayi),
                    backgroundColor: '#793be8',
                    borderRadius: 3,
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.parsed.y} cihaz`,
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 55,
                            minRotation: 55,
                        },
                    },
                },
            },
        });
    }
</script>
@endpush
