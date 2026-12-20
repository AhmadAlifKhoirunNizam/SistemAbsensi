<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Absensi;
class SiswaController extends Controller
{
    public function create(Request $request)
    {
        $backId = $request->query('kelas_id');
        $kelasList = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('create', compact('kelasList','backId'));
        if (!session()->has('url.intended')) {
        session(['url.intended' => url()->previous()]);
    }
    return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'id_kelas' => $request->id_kelas,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->back()->with('success', 'Data siswa berhasil ditambahkan.');
    }
    public function destroy($nis)
{
    // Cari siswa berdasarkan nis
    $siswa = Siswa::where('nis', $nis)->first();

    if ($siswa) {
        $siswa->delete();
        return back()->with('success', 'Siswa berhasil dihapus.');
    } else {
        return back()->with('error', 'Siswa tidak ditemukan.');
    }
}
}
