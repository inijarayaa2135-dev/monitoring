<!DOCTYPE html>
<html>

<head>
<title>Edit Data Kebiasaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/kebiasaan.css') }}">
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

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow form-card">

                    <div class="form-header">

                        <h3>
                            Edit Kebiasaan
                        </h3>

                        <p class="mb-0">
                            Perbarui data kebiasaan yang dipilih
                        </p>

                    </div>

                    <div class="card-body p-4">

                    <form
                        action="/kebiasaan/{{ $kebiasaan->id_kebiasaan }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Kebiasaan
                                </label>

                                <input
                                    type="text"
                                    name="nama_kebiasaan"
                                    value="{{ $kebiasaan->nama_kebiasaan }}"
                                    class="form-control"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Deskripsi
                                </label>

                                <textarea
                                    name="deskripsi"
                                    class="form-control"
                                    rows="5"
                                    required
                                >{{ $kebiasaan->deskripsi }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Gambar Contoh
                                </label>

                                @if($kebiasaan->gambar_contoh)

                                    @php
                                        $gambarList = explode(',', $kebiasaan->gambar_contoh);
                                    @endphp

                                    @php
                                        $gambarList = explode(',', $kebiasaan->gambar_contoh);
                                    @endphp

                                    <input
                                        type="hidden"
                                        name="gambar_lama"
                                        id="gambar_lama"
                                        value="{{ $kebiasaan->gambar_contoh }}"
                                    >

                                    <div class="row mb-3" id="galeriGambar">

                                        @foreach($gambarList as $index => $gambar)

                                        <div class="col-md-3 mb-3 gambar-item">

                                            <div class="gambar-wrapper">

                                                <img
                                                    src="{{ asset('storage/'.trim($gambar)) }}"
                                                    class="gambar-preview">

                                                <button
                                                    type="button"
                                                    class="btn-hapus-gambar"
                                                    data-gambar="{{ trim($gambar) }}">
                                                    🗑
                                                </button>

                                            </div>

                                        </div>

                                        @endforeach

                                    </div>

                                @endif

                                <input
                                    type="file"
                                    name="gambar_contoh[]"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                    multiple
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Pilihan Aktivitas
                                </label>

                                <textarea
                                    name="pilihan_aktivitas"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Futsal,Sholat,Makan Tempe,Gotong Royong,Tugas Matematika,Tidur Jam 9 Malam"
                                    required
                                >{{ $kebiasaan->pilihan_aktivitas }}</textarea>

                                <small class="text-muted">
                                    Pisahkan setiap aktivitas dengan tanda koma (,)
                                </small>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Jam Tenggat
                                </label>

                                <input
                                    type="time"
                                    name="jam_tenggat"
                                    value="{{ substr($kebiasaan->jam_tenggat,0,5) }}"
                                    class="form-control"
                                    required
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary btn-custom"
                            >
                                💾 Update
                            </button>

                            <a
                                href="/kebiasaan"
                                class="btn btn-secondary btn-custom2"
                            >
                                Kembali
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>

    document.querySelectorAll('.btn-hapus-gambar')
    .forEach(button => {

        button.addEventListener('click', function(){

            const gambar = this.dataset.gambar;

            let daftar = document
                .getElementById('gambar_lama')
                .value
                .split(',');

            daftar = daftar.filter(item =>
                item.trim() !== gambar
            );

            document.getElementById('gambar_lama').value =
                daftar.join(',');

            this.closest('.gambar-item').remove();

        });

    });

    </script>

</body>
</html>