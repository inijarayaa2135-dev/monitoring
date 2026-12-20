<?php

namespace App\Http\Controllers;

use App\Models\Kebiasaan;
use Illuminate\Http\Request;

class KebiasaanController extends Controller
{
    public function index()
    {
        $kebiasaan = Kebiasaan::all();

        return view('kebiasaan.index', compact('kebiasaan'));
    }

    public function create()
    {
        return view('kebiasaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kebiasaan' => 'required',
            'deskripsi' => 'required',
            'jam_tenggat' => 'required',

            'gambar_contoh' => 'nullable|array',
            'gambar_contoh.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar_contoh')) {

            $gambarList = [];

            foreach ($request->file('gambar_contoh') as $file) {

                $path = $file->store('contoh-kegiatan', 'public');

                $gambarList[] = $path;
            }

            $gambar = implode(',', $gambarList);
        }


        Kebiasaan::create([
            'nama_kebiasaan' => $request->nama_kebiasaan,
            'deskripsi' => $request->deskripsi,
            'jam_tenggat' => $request->jam_tenggat,
            'gambar_contoh' => $gambar,
            'pilihan_aktivitas' => $request->pilihan_aktivitas
        ]);

        return redirect('/kebiasaan');
    }

    public function edit($id)
    {
        $kebiasaan = Kebiasaan::findOrFail($id);

        return view('kebiasaan.edit', compact('kebiasaan'));
    }

    public function update(Request $request, $id)
    {
        $kebiasaan = Kebiasaan::findOrFail($id);

        $gambar = $request->gambar_lama;

        if ($request->hasFile('gambar_contoh')) {

            $gambarList = [];

            foreach ($request->file('gambar_contoh') as $file) {

                $path = $file->store('contoh-kegiatan', 'public');

                $gambarList[] = $path;
            }

            $gambar = implode(',', $gambarList);
        }

        $kebiasaan->update([
            'nama_kebiasaan' => $request->nama_kebiasaan,
            'deskripsi' => $request->deskripsi,
            'jam_tenggat' => $request->jam_tenggat,
            'pilihan_aktivitas' => $request->pilihan_aktivitas,
            'gambar_contoh' => $gambar
        ]);

        return redirect('/kebiasaan');
    }

    public function destroy($id)
    {
        $kebiasaan = Kebiasaan::findOrFail($id);

        $kebiasaan->delete();

        return redirect('/kebiasaan');
    }
}