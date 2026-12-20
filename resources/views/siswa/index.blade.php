
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    </div>

</div>

<nav class="menu-nav">
    <a href="/dashboard-guru"
       class="{{ request()->is('dashboard-guru') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="/siswa"
       class="{{ request()->is('siswa*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Data Siswa
    </a>

    <a href="/kebiasaan"
       class="{{ request()->is('kebiasaan*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Data Kebiasaan
    </a>

    <a href="/verifikasi"
       class="{{ request()->is('verifikasi*') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i> Verifikasi
    </a>

    <a href="/laporan"
       class="{{ request()->is('laporan*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
    </a>
</nav>

<div class="content">

    <div class="content">

        <div class="container-fluid mt-4">

            <div class="page-header">

                <h2 class="page-title">
                    Data Siswa
                </h2>

                <a href="/siswa/create" class="btn btn-custom">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Siswa
                </a>

            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            <div class="total-siswa-card">

                <div class="total-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>
                    <p>Total Seluruh Siswa</p>
                    <h3>{{ $totalSiswa }}</h3>

                </div>

            </div>

            <div class="klasifikasi-header">

                <div>
                    <h5>
                        <i class="bi bi-grid-fill me-2"></i>
                        Klasifikasi Siswa Berdasarkan Kelas
                    </h5>

                    <p>
                        Pilih kelas untuk melihat data siswa berdasarkan tingkat kelas.
                    </p>
                </div>

                <a href="/siswa"
                   class="btn btn-semua {{ $kelasDipilih === null ? 'active' : '' }}">

                    <i class="bi bi-people"></i>
                    Semua Kelas

                </a>

            </div>


            <div class="row g-3 mb-4">

                @foreach($daftarKelas as $kelas)

                    @php
                        $aktif = (string) $kelasDipilih === (string) $kelas;
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">

                        <a href="{{ url('/siswa') }}?kelas={{ urlencode($kelas) }}"
                           class="kelas-card-link">

                            <div class="kelas-card {{ $aktif ? 'kelas-active' : '' }}">

                                <div class="kelas-card-top">

                                    <div class="kelas-icon">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </div>

                                    @if($aktif)
                                        <i class="bi bi-check-circle-fill active-check"></i>
                                    @else
                                        <i class="bi bi-arrow-up-right-circle kelas-arrow"></i>
                                    @endif

                                </div>

                                <div class="kelas-card-info">

                                    <span class="kelas-label">
                                        {{ $kelas === 'TK' ? 'Taman Kanak-kanak' : 'Kelas' }}
                                    </span>

                                    <h3>
                                        {{ $kelas === 'TK' ? 'TK' : $kelas }}
                                    </h3>

                                    <p>
                                        <strong>{{ $jumlahSiswaPerKelas[$kelas] }}</strong>
                                        {{ $jumlahSiswaPerKelas[$kelas] == 1 ? 'Siswa' : 'Siswa' }}
                                    </p>

                                </div>

                            </div>

                        </a>

                    </div>

                @endforeach

            </div>

            <div class="card shadow-sm card-custom">

                <div class="card-body">

                    <div class="table-header">

                        <div>
                            <h5>
                                <i class="bi bi-table me-2"></i>
                                Data Siswa
                            </h5>

                            <p>
                                @if($kelasDipilih !== null)
                                    Menampilkan siswa kelas
                                    <strong>{{ $kelasDipilih }}</strong>
                                @else
                                    Menampilkan seluruh data siswa
                                @endif
                            </p>
                        </div>

                        <div class="table-tools">

                            <div class="search-box">
                                <i class="bi bi-search"></i>

                                <input
                                    type="text"
                                    id="searchSiswa"
                                    placeholder="Cari nama, NIS, kelas..."
                                    autocomplete="off"
                                >

                                <button
                                    type="button"
                                    id="clearSearch"
                                    title="Hapus pencarian"
                                    style="display:none;">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </div>

                            <span class="jumlah-data" id="jumlahData">
                                {{ $siswa->count() }} Siswa
                            </span>

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Email</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>No WA</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($siswa as $item)

                                    <tr class="data-siswa-row">

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item->nis }}</td>

                                        <td>{{ $item->email }}</td>

                                        <td>{{ $item->nama_siswa }}</td>

                                        <td>
                                            <span class="badge-kelas">
                                                {{ $item->kelas }}
                                            </span>
                                        </td>

                                        <td>{{ $item->no_whatsapp }}</td>

                                        <td class="aksi-cell">

                                            <a href="/siswa/{{ $item->id_siswa }}/edit"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <form
                                                action="/siswa/{{ $item->id_siswa }}"
                                                method="POST"
                                                class="form-hapus d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="bi bi-trash"></i>
                                                    Hapus

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr class="empty-state">
                                        <td colspan="7" class="text-center py-5">

                                            <i class="bi bi-people empty-icon"></i>

                                            <h6 class="mt-3">
                                                Belum Ada Data Siswa
                                            </h6>

                                            <p class="text-muted mb-0">
                                                @if($kelasDipilih !== null)
                                                    Belum ada siswa yang terdaftar di kelas {{ $kelasDipilih }}.
                                                @else
                                                    Silakan tambahkan data siswa terlebih dahulu.
                                                @endif
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                                <tr id="noSearchResult" style="display:none;">
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-search empty-icon"></i>
                                        <h6 class="mt-2">Siswa Tidak Ditemukan</h6>
                                        <p class="text-muted mb-0">
                                            Coba gunakan kata kunci pencarian lainnya.
                                        </p>
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.getElementById('logoutForm').addEventListener('submit', function(e) {

    e.preventDefault();

    Swal.fire({
        title: 'Keluar dari sistem?',
        text: 'Anda akan keluar dari akun saat ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#8a1e1e'
    }).then((result) => {

        if (result.isConfirmed) {
            this.submit();
        }

    });

});


document.querySelectorAll('.form-hapus').forEach(form => {

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        Swal.fire({
            title: 'Hapus Data Siswa?',
            text: 'Data siswa yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});


// SEARCH DATA SISWA
const searchInput = document.getElementById('searchSiswa');
const clearSearch = document.getElementById('clearSearch');
const jumlahData = document.getElementById('jumlahData');

if (searchInput) {

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        const rows = document.querySelectorAll('.data-siswa-row');

        const noResult = document.getElementById('noSearchResult');

        let jumlahTampil = 0;

        rows.forEach(row => {

            const dataSiswa = row.textContent.toLowerCase();

            if (dataSiswa.includes(keyword)) {

                row.style.display = '';

                jumlahTampil++;

            } else {

                row.style.display = 'none';

            }

        });

        // Tampilkan pesan jika tidak ditemukan
        if (noResult) {
            noResult.style.display =
                jumlahTampil === 0 ? '' : 'none';
        }

        // Update jumlah data
        jumlahData.textContent = jumlahTampil + ' Siswa';

        // Tombol hapus pencarian
        clearSearch.style.display =
            keyword.length > 0 ? 'block' : 'none';

    });

    // HAPUS PENCARIAN
    clearSearch.addEventListener('click', function () {

        searchInput.value = '';

        searchInput.dispatchEvent(new Event('input'));

        searchInput.focus();

    });

}


</script>


</body>
</html>
