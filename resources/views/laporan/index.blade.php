<!DOCTYPE html>
<html>
<head>

<title>Data Laporan</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link
rel="stylesheet"
href="{{ asset('css/dashboard-guru.css') }}">

<link
rel="stylesheet"
href="{{ asset('css/laporan.css') }}">

</head>

<body>

<div class="topbar">

    <div class="topbar-left">

        <img
        src="{{ asset('images/logo.png') }}"
        alt="Logo"
        class="logo">

        <div>
            <h4>SIMON 7 KAIH</h4>
            <small>
                Sistem Monitoring 7 Kebiasaan Anak Indonesia Hebat -
                SLB-B Prima Bhakti Mulia
            </small>
        </div>

    </div>

    <div class="topbar-right">

        <form
        action="/logout"
        method="POST"
        id="logoutForm"
        style="margin:0;">

            @csrf

            <button
            type="submit"
            class="btn-logout">

                <i class="bi bi-box-arrow-right"></i>
                Keluar

            </button>

        </form>

    </div>

</div>

<div class="main-layout">

    <div class="sidebar">

        <a href="/dashboard-guru">
            Dashboard >
        </a>

        <a href="/siswa">
            Data Siswa >
        </a>

        <a href="/kebiasaan">
            Data Kebiasaan >
        </a>

        <a href="/verifikasi">
            Verifikasi >
        </a>

        <a href="/laporan" class="active">
            Laporan >
        </a>

    </div>

    <div class="content">

        <div class="container-fluid mt-4">


            <div class="header-card">

                <h2>
                    Data Laporan
                </h2>

                <p class="mb-0">
                    Monitoring dan Rekapitulasi Laporan Pelaksanaan Program 7 Kebiasaan Anak Indonesia Hebat
                </p>

            </div>

            <!-- FILTER -->

            <div class="card filter-card shadow-sm mb-4">

                <div class="card-body">

                    <form
                    method="GET"
                    action="/laporan"
                    class="row g-3">

                        <div class="col-md-3">

                            <label>Bulan</label>

                            <select
                            name="bulan"
                            class="form-control">

                                <option value="">
                                    Semua Bulan
                                </option>

                                @for($i = 1; $i <= 12; $i++)

                                    <option
                                        value="{{ $i }}"
                                        {{ $bulan == $i ? 'selected' : '' }}>

                                        {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="col-md-3">

                            <label>Tahun</label>

                            <select
                            name="tahun"
                            class="form-control">

                                <option value="">
                                    Semua Tahun
                                </option>

                                @for($i = date('Y'); $i >= 2024; $i--)

                                    <option
                                        value="{{ $i }}"
                                        {{ $tahun == $i ? 'selected' : '' }}>

                                        {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="col-md-2 d-flex align-items-end">

                            <button
                            type="submit"
                            class="btn-filter">

                                Tampilkan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <!-- STATISTIK -->

            <div class="row mb-4">

                <div class="col-3 mb-3">

                    <div class="card stat-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Total Laporan</h6>

                            <h2>
                                {{ $totalLaporan }}
                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-3 mb-3">

                    <div class="card stat-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Terverifikasi</h6>

                            <h2>
                                {{ $terverifikasi }}
                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-3 mb-3">

                    <div class="card stat-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Menunggu</h6>

                            <h2>
                                {{ $menunggu }}
                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-3 mb-3">

                    <div class="card stat-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Perlu Perbaikan</h6>

                            <h2>
                                {{ $perluPerbaikan }}
                            </h2>

                        </div>

                    </div>

                </div>

            </div>


            <div class="d-flex justify-content-end gap-2 mb-3">

                <a
                href="/laporan/pdf?bulan={{ $bulan }}&tahun={{ $tahun }}"
                class="btn-export-pdf">

                    <i class="bi bi-file-earmark-pdf"></i>
                    Export PDF

                </a>



            </div>

            <!-- TABEL -->

            <div class="card table-card shadow-sm">

                <div class="card-body">

                    <h4 class="mb-4">
                        Data Laporan Pengisian Program 7 Kebiasaan Anak Indoneisa Hebat
                    </h4>

                    <table class="table table-hover">

                        <thead>

                            <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Program Selesai</th>
                            </tr>

                        </thead>

                        <tbody>

@foreach($laporan as $item)

<tr>
    <td>{{ $loop->iteration }}</td>

    <td>{{ $item->nis }}</td>

    <td>{{ $item->nama_siswa }}</td>

    <td>
        <span class="badge bg-success">
             {{ $item->total_selesai }}/{{ $totalTarget }}
        </span>
    </td>
</tr>

@endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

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

</body>
</html>