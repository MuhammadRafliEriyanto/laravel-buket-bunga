@extends('layouts.admin-sidebar')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<!-- Statistik Cards -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="card card-stat text-white bg-primary">
            <div class="card-body">
                <h5><i class="fa fa-users me-2"></i>Total Users</h5>
                <h2>{{ \App\Models\User::where('role','user')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat text-white bg-success">
            <div class="card-body">
                <h5><i class="fa fa-user-shield me-2"></i>Total Admins</h5>
                <h2>{{ \App\Models\User::where('role','admin')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat text-white bg-warning">
            <div class="card-body">
                <h5><i class="fa fa-box me-2"></i>Total Produk</h5>
                <h2>{{ \App\Models\Product::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat text-white bg-danger">
            <div class="card-body">
                <h5><i class="fa fa-shopping-cart me-2"></i>Total Pesanan</h5>
                <h2>{{ \App\Models\Order::count() }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Pembelian -->
<div class="mt-5">
    <h3>Grafik Pembelian Bulanan</h3>
    <canvas id="salesChart" height="100"></canvas>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) {
        console.error("Canvas tidak ditemukan!");
        return;
    }

    // Ambil data dari Laravel
    const labels = {!! json_encode($chartLabels) !!};
    let data = {!! json_encode($chartData) !!};

    // Jika datanya kosong, isi dengan dummy
    const hasRealData = data.some(val => val > 0);
    if (!hasRealData) {
        data = [5, 8, 6, 3, 7, 10, 4, 9, 2, 11, 5, 6]; // Dummy data untuk testing
        console.log("Menampilkan dummy data karena belum ada pesanan.");
    }

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Pembelian',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Pembelian Bulanan (Dummy jika belum ada data)' }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
});
</script>
@endsection
