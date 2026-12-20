<!DOCTYPE html>
<html>
<head>

<title>Tambah Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

</head>

    </body>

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
                                Tambah Siswa
                            </h3>

                            <p class="mb-0">
                                Masukkan data siswa baru
                            </p>

                        </div>

                        <div class="card-body p-4">

                            <form action="/siswa" method="POST">

                                @csrf

                                <div class="mb-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input
                                        type="text"
                                        name="nis"
                                        class="form-control"
                                        placeholder="Masukkan NIS"
                                        required
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Nama Siswa
                                    </label>

                                    <input
                                        type="text"
                                        name="nama_siswa"
                                        class="form-control"
                                        placeholder="Masukkan nama siswa"
                                        required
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
                                        class="form-control"
                                        placeholder="08xxxxxxxxxx"
                                        required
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