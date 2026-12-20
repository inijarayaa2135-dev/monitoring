<!DOCTYPE html>
<html>

<head>
    <title>Verifikasi Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/verifikasi.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

    <div class="main-layout">

        <div class="sidebar">

            <a href="/dashboard-guru" class="{{ request()->is('dashboard-guru') ? 'active' : '' }}">
                Dashboard >
            </a>

            <a href="/siswa" class="{{ request()->is('siswa*') ? 'active' : '' }}">
                Data Siswa >
            </a>

            <a href="/kebiasaan" class="{{ request()->is('kebiasaan*') ? 'active' : '' }}">
                Data Kebiasaan >
            </a>

            <a href="/verifikasi" class="{{ request()->is('verifikasi*') ? 'active' : '' }}">
                Verifikasi >
            </a>

            <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">
                Laporan >
            </a>

        </div>

    <div class="content">
        <div class="container-fluid mt-4">


        <div class="page-header">

            <h2 class="page-title">
                Verifikasi Pelaporan
            </h2>

        </div>

        <div class="card shadow-sm card-custom">

            <div class="card-body">

                <table class="table table-hover">

                    <thead>

                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Kebiasaan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach($laporan as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td class="nama-siswa">
                            {{ $item->siswa->nama_siswa }}
                        </td>

                        <td>
                            {{ $item->kebiasaan->nama_kebiasaan }}
                        </td>

                        <td>

                            @if($item->status_verifikasi == 'Menunggu Verifikasi')

                                <span class="badge-menunggu">
                                    Menunggu Verifikasi
                                </span>

                            @elseif($item->status_verifikasi == 'Terverifikasi')

                                <span class="badge-verifikasi">
                                    Terverifikasi
                                </span>

                            @elseif($item->status_verifikasi == 'Perlu Perbaikan')

                                <span class="badge-perbaikan">
                                    Perlu Perbaikan
                                </span>

                            @endif

                        </td>

                        <td>
                            @if($item->status_verifikasi == 'Terverifikasi')
                                <button class="btn btn-selesai btn-sm" disabled>
                                    Selesai
                                </button>
                            @else
                                <a
                                    href="/verifikasi/{{ $item->id_laporan }}"
                                    class="btn btn-primary btn-sm btn-detail"
                                >
                                    Detail
                                </a>
                            @endif
                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>
</html>