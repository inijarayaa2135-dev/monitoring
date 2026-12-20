<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;


class SiswaController extends Controller
{
    public function index(Request $request)
    {
        // Daftar kelas yang tersedia
        $daftarKelas = ['TK', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        // Menghitung jumlah siswa untuk setiap kelas
        $jumlahDatabase = Siswa::selectRaw('kelas, COUNT(*) as total')
            ->groupBy('kelas')
            ->pluck('total', 'kelas');

        // Memastikan semua card tetap muncul meskipun jumlahnya 0
        $jumlahSiswaPerKelas = collect($daftarKelas)->mapWithKeys(
            function ($kelas) use ($jumlahDatabase) {
                return [
                    $kelas => (int) ($jumlahDatabase[$kelas] ?? 0)
                ];
            }
        );

        // Menghitung seluruh siswa
        $totalSiswa = Siswa::count();

        // Mengambil filter kelas dari URL
        $kelasDipilih = $request->query('kelas');

        // Hanya menerima kelas yang tersedia
        if (!in_array($kelasDipilih, $daftarKelas, true)) {
            $kelasDipilih = null;
        }

        // Query data siswa
        $query = Siswa::query();

        // Jika card kelas diklik, tampilkan kelas tersebut saja
        if ($kelasDipilih !== null) {
            $query->where('kelas', $kelasDipilih);
        }

        // Mengurutkan kelas TK, kemudian kelas 1 sampai 9
        $siswa = $query
            ->orderByRaw("
                CASE
                    WHEN kelas = 'TK' THEN 0
                    ELSE CAST(kelas AS UNSIGNED)
                END
            ")
            ->orderBy('nama_siswa')
            ->get();

        return view('siswa.index', compact(
            'siswa',
            'daftarKelas',
            'jumlahSiswaPerKelas',
            'totalSiswa',
            'kelasDipilih'
        ));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'no_whatsapp' => 'required'
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'no_whatsapp' => $request->no_whatsapp,
            'email' => $request->nis . '@slbbpm.sch.id',
            'password' => Hash::make($request->nis)
        ]);

        return redirect('/siswa')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'no_whatsapp' => $request->no_whatsapp,
            'email' => $request->nis . '@slbbpm.sch.id'
        ]);

        return redirect('/siswa')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect('/siswa')
            ->with('success', 'Data siswa berhasil dihapus');
    }

    public function resetPassword($id)
    {
        $siswa = Siswa::findOrFail($id);

        $passwordBaru = $siswa->nis;

        $siswa->password = Hash::make($passwordBaru);
        $siswa->save();

        return redirect('/siswa')
            ->with('success', 'Password berhasil direset sesuai NIS siswa');
    }
}
