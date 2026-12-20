<!DOCTYPE html>
<html>
<head>
    <title>detail laporan</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="{{ asset('css/verifikasi.css') }}">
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

        <a href="/verifikasi"
        class="{{ request()->is('verifikasi*') ? 'active' : '' }}">
            Verifikasi >
        </a>

        <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">
            Laporan >
        </a>

    </div>

<div class="content">

    <div class="container-fluid mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow detail-card">

                <div class="detail-header">

                    <h3>
                        📋 Detail Laporan
                    </h3>

                    <p class="mb-0">
                        Verifikasi laporan kegiatan siswa
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="info-item">

                        <div class="info-label">
                            Nama Siswa
                        </div>

                        <div>
                            {{ $laporan->siswa->nama_siswa }}
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Kegiatan
                        </div>

                        <div>
                            📚 {{ $laporan->kebiasaan->nama_kebiasaan }}
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Deskripsi Laporan
                        </div>

                        <div>
                            {{ $laporan->deskripsi }}
                        </div>

                    </div>

                    <hr>

                    <div class="info-item">

                        <div class="info-label mb-2">
                            Foto Bukti
                        </div>

                            <img
                                src="{{ asset('storage/'.$laporan->foto_bukti) }}"
                                class="foto-bukti"
                                alt="Foto Bukti"
                            >

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">

                            <form
                                action="/verifikasi/{{ $laporan->id_laporan }}/setujui"
                                method="POST"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-success btn-verifikasi w-100"
                                >
                                    ✅ Verifikasi
                                </button>

                            </form>

                        </div>

                        <div class="col-md-6">

                            <form
                                action="/verifikasi/{{ $laporan->id_laporan }}/perbaikan"
                                method="POST"
                            >

                                @csrf

                                <textarea
                                    name="catatan_guru"
                                    class="form-control mb-3"
                                    rows="4"
                                    placeholder="Tuliskan alasan mengapa laporan perlu diperbaiki..."
                                    required
                                ></textarea>

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-verifikasi w-100"
                                >
                                    ❌ Perlu Perbaikan
                                </button>

                            </form>

                            </div>

                        </div>
                        
                        <a href="/verifikasi" class="btn btn-secondary btn-custom" > Kembali </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>