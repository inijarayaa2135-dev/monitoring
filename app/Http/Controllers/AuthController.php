<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // cek guru
        $guru = Guru::where(
            'email',
            $request->email
        )->first();

        if (
            $guru &&
            Hash::check(
                $request->password,
                $guru->password
            )
        ) {

            session([
                'id_guru' => $guru->id_guru,
                'nama_guru' => $guru->nama_guru,
                'role' => 'guru'
            ]);

            return redirect('/dashboard-guru');
        }

        // cek siswa
        $siswa = Siswa::where(
            'email',
            $request->email
        )->first();

        if (
            $siswa &&
            Hash::check(
                $request->password,
                $siswa->password
            )
        ) {

            session([
                'id_siswa' => $siswa->id_siswa,
                'nama_siswa' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas,
                'role' => 'siswa'
            ]);

            return redirect('/dashboard-siswa');
        }

        return back()->with(
            'error',
            'Email atau password salah'
        );
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}