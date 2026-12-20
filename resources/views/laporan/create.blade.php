<!DOCTYPE html>
<html>

<head>

<title>Pengisian Laporan Program</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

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

<div class="container mt-5">

    <div class="row justify-content-center">


        <div class="col-md-8">

            <div class="card shadow form-card">

                <div class="form-header">

                    <h3>
                        📝 Laporan Kegiatan
                    </h3>

                    <p class="mb-0">
                        {{ $kebiasaan->nama_kebiasaan }}
                    </p>

                </div>

                <div class="card-body p-4">

                    @if(session('error'))

                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>

                    @endif

                    <div class="info-box">

                        <strong>
                            📌 Petunjuk
                        </strong>

                        <br>

                        Ceritakan kegiatan yang sudah dilakukan
                        dan unggah satu foto bukti maksimal 2 MB.

                    </div>

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                    <form
                        action="/laporan/store"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                    @csrf

                    <input
                        type="hidden"
                        name="id_kebiasaan"
                        value="{{ $kebiasaan->id_kebiasaan }}"
                    >

                    <div class="mb-3">

                        <label class="form-label">
                            Contoh Kegiatan
                        </label>

                        @if($kebiasaan->gambar_contoh)

                            @php
                                $gambarList = explode(',', $kebiasaan->gambar_contoh);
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
                        $aktivitas = explode(',', $kebiasaan->pilihan_aktivitas);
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

                    <div class="mb-3">

                        <label class="form-label">
                            Foto Bukti
                        </label>

                        <input
                            type="file"
                            name="foto_bukti"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                            required
                        >

                        <small class="text-muted">
                            Maksimal ukuran file 2 MB
                        </small>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-custom"
                    >
                        🚀 Kirim Laporan
                    </button>

                    <a
                        href="/dashboard-siswa"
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