<!DOCTYPE html>
<html>
<head>

<title>Edit Data Siswa</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="{{ asset('css/siswa.css') }}">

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

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow form-card">

                <div class="form-header">

                    <h3>
                    Edit Data Siswa
                    </h3>

                    <p class="mb-0">
                        Perbaharui data siswa
                    </p>

                </div>

                <div class="card-body p-4">

                    <form
                    action="/siswa/{{ $siswa->id_siswa }}"
                    method="POST"
                    >

                        @csrf
                        @method('PUT')

                            <div class="mb-3">

                            <label class="form-label">
                                NIS
                            </label>

                                <input
                                type="text"
                                name="nis"
                                value="{{ $siswa->nis }}"
                                class="form-control"
                                >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                                <input
                                type="text"
                                name="email"
                                value="{{ $siswa->email }}"
                                class="form-control"
                                >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Siswa
                            </label>

                            <input
                            type="text"
                            name="nama_siswa"
                            value="{{ $siswa->nama_siswa }}"
                            class="form-control"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Kelas
                            </label>

                            <select
                            name="kelas"
                            class="form-select"
                            >
                            <option value="TK">TK</option>

                            @for($i = 1; $i <= 12; $i++)
                                   <option value="{{ $i }}">
                                   Kelas {{ $i }}
                                   </option>
                            @endfor
                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nomor WhatsApp
                            </label>

                                <input
                                type="text"
                                name="no_whatsapp"
                                placeholder="mohon gunakan format 62"
                                value="{{ $siswa->no_whatsapp }}"
                                class="form-control"
                                >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-custom"
                        >
                            Simpan
                        </button>

                        <a
                            href="/siswa"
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
    
</body>
</html>