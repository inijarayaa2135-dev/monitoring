<!DOCTYPE html>
<html>
<head>

<title>Dashboard Guru</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link
rel="stylesheet"
href="{{ asset('css/dashboard-guru.css') }}">

</head>
<body>

<div class="topbar">

    <div class="topbar-left">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

        <div>
            <h4>SIMON 7 KAIH</h4>
            <small>Sistem Monitoring 7 Kebiasaan Anak Indonesia Hebat - SLB-B Prima Bhakti Mulia</small>
        </div>
    </div>

        <div class="topbar-right">

        <form action="/logout" method="POST" id="logoutForm" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>

        </form>

        <script>
document.getElementById('logoutForm').addEventListener('submit', function(e){

    e.preventDefault();

    Swal.fire({
        title: 'Keluar dari sistem?',
        text: 'Anda akan keluar dari akun saat ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed){
            this.submit();
        }
    });

});
</script>

    </div>


</div>

<nav class="menu-nav">

    <a href="/dashboard-guru" class="active">
        <i class="bi bi-grid"></i>
        Dashboard
    </a>

    <a href="/siswa">
        <i class="bi bi-people"></i>
        Data Siswa
    </a>

    <a href="/kebiasaan">
        <i class="bi bi-journal-check"></i>
        Data Kebiasaan
    </a>

    <a href="/verifikasi">
        <i class="bi bi-clipboard-check"></i>
        Verifikasi
    </a>

    <a href="/laporan">
        <i class="bi bi-file-earmark-bar-graph"></i>
        Laporan
    </a>

</nav>




    <div class="content">
    <div class="container-fluid mt-4">
<div class="header-card">

    <h2>
        Selamat Datang, Administrator!
    </h2>

    <p class="mb-0">
        Pantau Pelaksanaan Program 7 Kebiasaan Anak Indonesia Hebat Di Lingkungan Rumah
    </p>

</div>

<div class="row">

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Total Siswa</h6>
            <h2>{{ $totalSiswa }}</h2>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Total Kebiasaan</h6>
            <h2>{{ $totalKebiasaan }}</h2>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Laporan Hari Ini</h6>
            <h2>{{ $laporanHariIni }}</h2>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Menunggu Verifikasi</h6>
            <h2>{{ $menunggu }}</h2>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Terverifikasi</h6>
            <h2>{{ $terverifikasi }}</h2>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card stat-card shadow-sm">
        <div class="card-body">
            <h6>Perlu Perbaikan</h6>
            <h2>{{ $perluPerbaikan }}</h2>
        </div>
    </div>
</div>

</div>

<div class="card table-card shadow-sm">

<div class="card-body">

<h4>
    Laporan Terbaru
</h4>

<table class="table table-striped">

<tr>
    <th>Siswa</th>
    <th>Kegiatan</th>
    <th>Status</th>
</tr>

@foreach($laporanTerbaru as $laporan)

<tr>

<td>
{{ $laporan->siswa->nama_siswa }}
</td>

<td>
{{ $laporan->kebiasaan->nama_kebiasaan }}
</td>

<td>

@if($laporan->status_verifikasi == 'Menunggu Verifikasi')

<span class="badge bg-warning text-dark">
    Menunggu Verifikasi
</span>

@endif

@if($laporan->status_verifikasi == 'Terverifikasi')

<span class="badge bg-success">
    Terverifikasi
</span>

@endif

@if($laporan->status_verifikasi == 'Perlu Perbaikan')

<span class="badge bg-danger">
    Perlu Perbaikan
</span>

@endif


</td>

</tr>

@endforeach

</table>

</div>

</div>

<br>

<div class="row">

    <div class="col-lg-6 mb-4">
        <div class="card chart-card shadow-sm">
            <div class="card-body">
                <h4>Grafik Jumlah Laporan</h4>

                <div class="chart-wrapper">
                    <canvas id="grafikLaporan"></canvas>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card chart-card shadow-sm">
            <div class="card-body">
                <h4>Grafik Jam Pelaporan</h4>

                <div class="chart-wrapper">
                    <canvas id="grafikJam"></canvas>
                </div>

            </div>
        </div>
    </div>

</div>

<script>

const labels = [
    @foreach($grafikLaporan as $data)
        "{{ $data->nama_kebiasaan }}",
    @endforeach
];

const jumlah = [
    @foreach($grafikLaporan as $data)
        {{ $data->total }},
    @endforeach
];

new Chart(
    document.getElementById('grafikLaporan'),
    {
        type: 'bar',

        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: jumlah
            }]
        },

options: {
    responsive: true,
    maintainAspectRatio: false,

    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 5
            }
        }
    }
}
    }
);

</script>

<script>

const labelJam = [
    @foreach($grafikJam as $data)
        "{{ sprintf('%02d:00', $data->jam) }}",
    @endforeach
];

const jumlahJam = [
    @foreach($grafikJam as $data)
        {{ $data->total }},
    @endforeach
];

new Chart(
    document.getElementById('grafikJam'),
    {
        type: 'line',

        data: {
            labels: labelJam,

            datasets: [{
                label: 'Jumlah Laporan per Jam',
                data: jumlahJam
            }]
        },

options: {
    responsive: true,
    maintainAspectRatio: false,

    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 5
            }
        }
    }
}
    }
);

</script>
</div>
</div>
</body>
</html>