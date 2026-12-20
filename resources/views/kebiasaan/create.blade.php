<!DOCTYPE html>
<html>

<head>

<title>Tambah Data Kebiasaan</title>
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
                            ➕ Tambah Kebiasaan
                        </h3>

                        <p class="mb-0">
                            Tambahkan kegiatan pada Program 7 Kebiasaan Anak Hebat Indonesia
                        </p>

                    </div>

                    <div class="card-body p-4">

                        <form action="/kebiasaan" method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Kebiasaan
                                </label>

                                <input
                                    type="text"
                                    name="nama_kebiasaan"
                                    class="form-control"
                                    placeholder="Contoh: Bangun Pagi"
                                    required
                                >

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gambar Contoh</label>
                                <input type="file"
                                    name="gambar_contoh[]"
                                    class="form-control"
                                    accept="image/*"
                                    multiple>
                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Deskripsi
                                </label>

                                <textarea
                                    name="deskripsi"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Masukkan deskripsi kegiatan..."
                                    required
                                ></textarea>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilihan Aktivitas</label>

                                <textarea
                                    name="pilihan_aktivitas"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Futsal,Sholat,Makan Tempe,Gotong Royong,Tugas Matematika,Tidur Jam 9 Malam"></textarea>

                                <small class="text-muted">
                                    Pisahkan dengan tanda koma (,)
                                </small>
                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Jam Tenggat
                                </label>

                                <input
                                    type="time"
                                    name="jam_tenggat"
                                    class="form-control"
                                    required
                                >

                                <small class="text-muted">
                                    Waktu terakhir siswa dapat mengirim laporan kegiatan.
                                </small>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary btn-custom"
                            >
                                💾 Simpan
</button>

                            <a
                                href="/kebiasaan"
                                class="btn btn-secondary btn-custom"
                            >
                                Kembali
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
    

</body>
</html>