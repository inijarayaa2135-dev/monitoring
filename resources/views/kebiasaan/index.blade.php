<!DOCTYPE html>
<html>
<head>

<title>Data Kebiasaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/kebiasaan.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>

    <div class="topbar">

        <div class="topbar-left">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

            <div>
                <h4>SIMON 7 KAHI</h4>
                <small>Sistem Monitoring 7 Kebiasaan Anak Hebat Indonesia - SLB-B Prima Bhakti Mulia</small>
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

            <a href="/dashboard-guru"
            class="{{ request()->is('dashboard-guru') ? 'active' : '' }}">
                Dashboard >
            </a>

            <a href="/siswa"
            class="{{ request()->is('siswa*') ? 'active' : '' }}">
                Data Siswa >
            </a>

            <a href="/kebiasaan"
            class="{{ request()->is('kebiasaan*') ? 'active' : '' }}">
                Data Kebiasaan >
            </a>

            <a href="/verifikasi"
            class="{{ request()->is('verifikasi*') ? 'active' : '' }}">
                Verifikasi >
            </a>

            <a href="/laporan"
            class="{{ request()->is('laporan*') ? 'active' : '' }}">
                Laporan >
            </a>

        </div>


    <div class="content">
        <div class="container-fluid mt-4">

        <div class="page-header">

            <h2 class="page-title">
                Data Kebiasaan
            </h2>

            <a
                href="/kebiasaan/create"
                class="btn btn-custom"
            >
                ➕ Tambah Kebiasaan
            </a>

        </div>


        <div class="card shadow-sm card-custom">
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

        
            <div class="card-body">

              <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Kebiasaan</th>
                        <th>Deskripsi</th>
                        <th>Gambar Contoh</th>
                        <th>Aktivitas</th>
                        <th>Jam Tenggat</th>
                        <th>Aksi</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach($kebiasaan as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>
                                {{ $item->nama_kebiasaan }}
                            </strong>
                        </td>

                        <td class="deskripsi">
                            {{ $item->deskripsi }}
                        </td>

                        <td>
                            @php
                                $gambarPertama = explode(',', $item->gambar_contoh)[0] ?? null;
                            @endphp

                            @if($gambarPertama)

                                <img
                                    src="{{ asset('storage/'.trim($gambarPertama)) }}"
                                    width="80"
                                    class="rounded">

                            @else
                                -
                            @endif

                        </td>

                        <td>
                            {{ $item->pilihan_aktivitas }}
                        </td>

                        <td>
                            <span class="badge-jam">
                                ⏰ {{ $item->jam_tenggat }}
                            </span>
                        </td>

                        <td>

                            <a
                                href="/kebiasaan/{{ $item->id_kebiasaan }}/edit"
                                class="btn btn-warning btn-sm btn-edit"
                            >
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm btn-hapus"
                            >
                                Hapus
                            </button>

                            <form
                                id="hapusForm{{ $item->id_kebiasaan }}"
                                action="/kebiasaan/{{ $item->id_kebiasaan }}"
                                method="POST"
                                style="display:inline"
                            >
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
    document.querySelectorAll('.btn-hapus')
    .forEach((btn,index)=>{

        btn.addEventListener('click',function(){

            Swal.fire({
                title:'Hapus Data?',
                text:'Data yang dihapus tidak dapat dikembalikan.',
                icon:'warning',
                showCancelButton:true,
                confirmButtonText:'Ya, Hapus',
                cancelButtonText:'Batal'
            }).then((result)=>{

                if(result.isConfirmed){

                    document
                    .querySelectorAll('form[id^="hapusForm"]')
                    [index]
                    .submit();

                }

            });

        });

    });
    </script>

</body>
</html>