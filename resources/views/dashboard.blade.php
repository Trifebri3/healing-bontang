@extends('layouts.admin')

@section('admin_content')
@php
    // Ambil Statistik Dasar
    $totalVisits = \App\Models\Visitor::count();
    $todayVisits = \App\Models\Visitor::where('visit_date', now()->toDateString())->count();

    // Data Grafik (7 Hari Terakhir)
    $chartData = \App\Models\Visitor::selectRaw('visit_date, count(*) as total')
        ->where('visit_date', '>=', now()->subDays(7))
        ->groupBy('visit_date')
        ->orderBy('visit_date', 'asc')
        ->get();

    // Statistik Perangkat
    $deviceStats = \App\Models\Visitor::selectRaw('device, count(*) as total')
        ->groupBy('device')
        ->get();
@endphp

<!-- Tambahkan Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div data-aos="fade-up">
    <h2 style="margin-bottom: 20px; font-weight: 800; color: #0f172a;">Dashboard Analitik</h2>

    <!-- Statistik Sederhana -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #10b981;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Total Kunjungan</p>
            <h3 style="font-size: 1.8rem; color: #1e293b; margin: 10px 0;">{{ number_format($totalVisits) }}</h3>
            <small style="color: #10b981; font-weight: 600;">Lifetime</small>
        </div>

        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #3b82f6;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Kunjungan Hari Ini</p>
            <h3 style="font-size: 1.8rem; color: #1e293b; margin: 10px 0;">{{ number_format($todayVisits) }}</h3>
            <small style="color: #64748b;">Live Update</small>
        </div>

        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #f59e0b;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Top Device</p>
            <h3 style="font-size: 1.5rem; color: #1e293b; margin: 10px 0;">
                {{ $deviceStats->sortByDesc('total')->first()->device ?? 'N/A' }}
            </h3>
        </div>
    </div>

    <!-- Grafik Utama -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        <!-- Grafik Kunjungan -->
        <div style="background: white; padding: 25px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);">
            <h4 style="margin-bottom: 20px; color: #0f172a;">Tren Kunjungan (7 Hari Terakhir)</h4>
            <canvas id="visitorChart" height="120"></canvas>
        </div>

        <!-- Grafik Perangkat -->
        <div style="background: white; padding: 25px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);">
            <h4 style="margin-bottom: 20px; color: #0f172a;">Perangkat</h4>
            <canvas id="deviceChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Konfigurasi Grafik Kunjungan
    const visitCtx = document.getElementById('visitorChart').getContext('2d');
    new Chart(visitCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('visit_date')->map(fn($d) => date('d M', strtotime($d)))) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($chartData->pluck('total')) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { display: false } } }
        }
    });

    // Konfigurasi Grafik Perangkat
    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    new Chart(deviceCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($deviceStats->pluck('device')) !!},
            datasets: [{
                data: {!! json_encode($deviceStats->pluck('total')) !!},
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
</script>
@endsection
