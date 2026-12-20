<!DOCTYPE html>
<html>
<head>
    <title>Perbaiki Laporan</title>
    <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="{{ asset('css/laporan.css') }}">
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

        </div></div>

    <div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-11">

            <div class="card shadow form-card">

                <div class="form-header">
                    <h2>Perbaiki Laporan</h2>

                    <p>
                        Catatan Guru:
                        <strong>{{ $laporan->catatan_guru }}</strong>
                    </p>
                </div>

                <div class="card-body p-4">

                    <form
                        action="/laporan/update/{{ $laporan->id_laporan }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <label class="form-label">
                            Contoh Kegiatan
                        </label>

                        @if($laporan->kebiasaan->gambar_contoh)

                            @php
                                $gambarList = explode(',', $laporan->kebiasaan->gambar_contoh);
                            @endphp

                            <div class="row mb-3">

                                @foreach($gambarList as $gambar)

                                    <div class="col-md-3 mb-3 text-center">

                                        <img
                                            src="{{ asset('storage/'.trim($gambar)) }}"
                                            class="gambar-contoh">

                                    </div>

                                @endforeach

                            </div>

                        @endif

                    </div>

                    @php
                       $aktivitas = explode(',', $laporan->kebiasaan->pilihan_aktivitas);
                    @endphp

                    <div class="mb-3">

                        <label class="form-label">
                            Pilih Aktivitas
                        </label>

                        <select
                            name="aktivitas"
                            class="form-select"
                            required
                        >

                            <option value="">
                                -- Pilih Aktivitas --
                            </option>

                            @foreach($aktivitas as $item)
                                <option value="{{ trim($item) }}">
                                    {{ trim($item) }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Baru</label>

                            <input
                                type="file"
                                name="foto_bukti"
                                class="form-control"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-custom"
                        >
                            Simpan Perbaikan
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>