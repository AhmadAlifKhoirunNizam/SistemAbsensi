<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function dashboardView()
{
   $user = auth()->user();

    // 1. Cek kalau dia GURU
    if ($user->role == 'guru') {
        // Cari kelas yang wali kelasnya adalah guru ini
        $kelas = \App\Models\Kelas::where('id_guru', $user->id_guru)->first();

        if ($kelas) {
            // Kalau ada kelasnya, lempar ke halaman absensi kelas dia
            return redirect()->route('absensi.show', ['id' => $kelas->id_kelas]);
        } else {
            // NAH INI FIX-NYA: Kalau dia guru tapi GAK PUNYA kelas
            // Jangan dikasih lanjut ke bawah (dashboard admin)!
            auth()->logout(); // Langsung keluarin aja demi keamanan
            return redirect()->route('login')->with('error', 'Akun Guru Anda belum ditugaskan di kelas mana pun. Silahkan Hubungi Admin!');
        }
    }

    // 2. Kalau dia ADMIN, baru boleh lanjut ke sini
    $kelasList = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
    $stats = [
        'total_guru'  => \App\Models\Guru::count(),
        'total_siswa' => \App\Models\Siswa::count(),
        'total_kelas' => \App\Models\Kelas::count(),
        'guru_baru'   => \App\Models\Guru::whereDoesntHave('user')->count(), 
    ];

    return view('admin.dashboard', compact('stats', 'kelasList'));
}
}