<!DOCTYPE html>
<html>
<head>

<title>Dashboard Siswa</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link
rel="stylesheet"
href="{{ asset('css/dashboard-siswa.css') }}">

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


</div>

    <div class="content">
    <div class="container-fluid mt-4">


@php
$kelasOrtu = [
    'TK',
    '1',
    '2',
    '3',
    '4'
];
@endphp
<div
class="welcome-card
{{ in_array(session('kelas'), $kelasOrtu) ? 'parent-theme' : 'student-theme' }}"
>

@php
$kelas = session('kelas');
@endphp

@if(
    $kelas == 'TK' ||
    $kelas == '1' ||
    $kelas == '2' ||
    $kelas == '3' ||
    $kelas == '4'
)

    <h2>
        Halo Ayah/Bundanya {{ session('nama_siswa') }}👋
    </h2>

    <p>
        Terima kasih telah mendampingi ananda menjalankan kegiatan hari ini 🌟
    </p>

@else

    <h2>
        Halo {{ session('nama_siswa') }}👋
    </h2>

    <p>
        Semangat menjalankan 7 Kebiasaan Anak Hebat Indonesia hari ini 🚀
    </p>

@endif

</div>

@php
$videos = [
    [
        'judul' => 'Menyanyi Bersama',
        'youtube' => 'https://youtu.be/SoldpISFaeg?si=pigd8XZk7ihm_N5Z',
        'thumbnail' => 'https://img.youtube.com/vi/SoldpISFaeg/maxresdefault.jpg'
    ],
    [
        'judul' => 'Senam 7 Kebiasaan Anak Indonesia Hebat',
        'youtube' => 'https://youtu.be/qvQSLvi_5WA?si=PKOj-HdD9ckKiOPb',
        'thumbnail' => 'https://img.youtube.com/vi/qvQSLvi_5WA/maxresdefault.jpg'
    ],
    [
        'judul' => 'Mini-Vlog',
        'youtube' => 'https://youtu.be/uRlPDkNvD8s?si=aCp_CBH_80Ka7VNx',
        'thumbnail' => 'https://img.youtube.com/vi/uRlPDkNvD8s/maxresdefault.jpg'
    ]
];
@endphp

@if(session('success'))
    <div class="flash-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))

<div class="alert alert-danger shadow-sm">

    {{ session('error') }}

</div>

@endif

@if(session('success'))
<script>
setTimeout(() => {
    const flash = document.querySelector('.flash-success');

    if (flash) {
        flash.style.transition = "0.5s";
        flash.style.opacity = "0";

        setTimeout(() => {
            flash.remove();
        }, 500);
    }
}, 3000);
</script>
@endif

<div class="video-section mb-4">
    <h4 class="mb-3">
        🎥 Video Edukasi 7 Kebiasaan Anak Indonesia Hebat
    </h4>

    <div id="videoCarousel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

            @foreach($videos as $key => $video)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                <a href="{{ $video['youtube'] }}" target="_blank">
                    <div class="video-card">
                        <img src="{{ $video['thumbnail'] }}"
                             class="d-block w-100"
                             alt="{{ $video['judul'] }}">

                        <div class="video-overlay">
                            <div class="play-button">
                                <i class="bi bi-play-fill"></i>
                            </div>

                            <h5>{{ $video['judul'] }}</h5>
                        </div>
                    </div>
                </a>

            </div>
            @endforeach

        </div>

        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#videoCarousel"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#videoCarousel"
                data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</div>

@if($soal)

<div class="card border-0 shadow-sm mb-4 game-card">
    <div class="card-body text-center">

        <h4 class="fw-bold mb-3">
            🎮 Tebak Aktivitas Hari Ini
        </h4>

        <img
            src="{{ asset('storage/'.$gambarGame) }}"
            class="img-fluid rounded"
            style="
                max-height:250px;
                object-fit:cover;
            "
        >

        <p class="fw-bold">
            Aktivitas apa yang ada pada gambar ini?
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2">

            @foreach($opsiGame as $opsi)

            <button
                class="btn btn-outline-primary"
                onclick="
                    cekJawaban(
                        '{{ $opsi->nama_kebiasaan }}'
                    )
                "
            >
                {{ $opsi->nama_kebiasaan }}
            </button>

            @endforeach

        </div>

    </div>
</div>

@endif


@if($belumLapor > 0)

<div class="alert alert-warning shadow-sm">

    ⚠ Masih ada

    <strong>
        {{ $belumLapor }}
    </strong>

    kegiatan yang belum dilaporkan hari ini.

</div>

@else

<div class="alert alert-success shadow-sm">

    🎉 Hebat!

    Semua kegiatan hari ini sudah dilaporkan.

</div>

@endif

<div class="card shadow-sm mb-4 progress-card">
    

    <div class="card-body">

        <h5>
            🎯 Progress Hari Ini
        </h5>

        <p>
            {{ $selesai }}
            dari
            {{ $totalKebiasaan }}
            kebiasaan selesai
        </p>

        <div class="progress">

            <div
                class="progress-bar"
                role="progressbar"
                style="width: {{ $persen }}%"
            >
                {{ round($persen) }}%
            </div>

        </div>

    </div>

</div>

@php
$statusLaporan = [];

foreach ($laporan as $itemLaporan)
{
    $statusLaporan[$itemLaporan->id_kebiasaan] = $itemLaporan;
}
@endphp


<div class="row">

@foreach($kebiasaan as $item)

<div class="col-md-4 mb-4">

<div class="card kebiasaan-card shadow-sm h-100">

<div class="card-body">

    <h4>
        {{ $item->nama_kebiasaan }}
    </h4>

    <p>
        {{ $item->deskripsi }}
    </p>

    <p class="deadline-info">
    ⏰ Tenggat:
    <strong>
        {{ \Carbon\Carbon::parse($item->jam_tenggat)->format('H:i') }}
    </strong>
    </p>

    @if(isset($statusLaporan[$item->id_kebiasaan]))

        @php
            $lapor = $statusLaporan[$item->id_kebiasaan];
        @endphp

        @if($lapor->status_verifikasi == 'Menunggu Verifikasi')

            <span class="badge bg-warning text-dark">
            ⏳ Menunggu Verifikasi
            </span>

        @elseif($lapor->status_verifikasi == 'Terverifikasi')

            <span class="badge bg-success">
            ✅ Terverifikasi
            </span>

        @elseif($lapor->status_verifikasi == 'Perlu Perbaikan')

            <span class="badge bg-danger">
            ❌ Perlu Perbaikan
            </span>

            <div class="catatan">

            <strong>
            📌 Catatan Guru
            </strong>

            <br>

            {{ $lapor->catatan_guru }}

            </div>

            <br>
        <a href="/laporan/edit/{{ $lapor->id_laporan }}" class="btn btn-custom">
            Perbaiki Laporan
        </a>

        @endif

    @else

@php
$kelas = session('kelas');
@endphp

@if(
    $kelas == 'TK' ||
    $kelas == '1' ||
    $kelas == '2' ||
    $kelas == '3' ||
    $kelas == '4'
)

@php
    $sudahLewat =
        now()->format('H:i:s') > $item->jam_tenggat;
@endphp

@if($sudahLewat)

    <button
        class="btn btn-secondary"
        disabled
    >
        ⛔ Tenggat Berakhir
    </button>

@else

    <a
        href="/laporan/create/{{ $item->id_kebiasaan }}"
        class="btn btn-custom"
    >
        📝 Isi Laporan Ananda
    </a>

@endif

@else

@php
    $sudahLewat =
        now()->format('H:i:s') > $item->jam_tenggat;
@endphp

@if($sudahLewat)

    <button
        class="btn btn-secondary"
        disabled
    >
        ⛔ Tenggat Berakhir
    </button>

@else

    <a
        href="/laporan/create/{{ $item->id_kebiasaan }}"
        class="btn btn-custom"
    >
        🚀 Isi Kegiatan
    </a>

@endif

@endif
    @endif

</div>
</div>
</div>

@endforeach

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function cekJawaban(jawaban)
{
    let benar =
        "{{ $soal->nama_kebiasaan ?? '' }}";

    if(jawaban === benar)
    {
        Swal.fire({
            icon:'success',
            title:'Hebat! 🎉',
            text:'Jawaban kamu benar!'
        });
    }
    else
    {
        Swal.fire({
            icon:'error',
            title:'Oops 😅',
            text:'Jawaban belum tepat.'
        });
    }
}

</script>
</body>
</html>