<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
public function show($id_kelas)
{
    $user = auth()->user();

    // 1. Ambil data kelas dengan relasi siswanya
    $query = \App\Models\Kelas::with(['getSiswa.getAbsensi']);
    
    // Kalau bukan admin, dia cuma boleh liat kelasnya sendiri
    if ($user->role !== 'admin') {
        $query->where('id_guru', $user->id_guru);
    }

    $kelas = $query->where('id_kelas', $id_kelas)->first();

    // 2. Cek kalau kelas gak ketemu atau bukan hak aksesnya
    if (!$kelas) {
        return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
    }

    // 3. AMBIL DATA GURU (Wajib buat Modal Ganti Wali Kelas)
    // Kita urutin biar rapi di dropdown
    $guruList = \App\Models\Guru::orderBy('nama', 'asc')->get();

    // 4. Kirim SEMUA variabel dalam SATU return saja
    return view('show', compact('kelas', 'guruList'));
}

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array',
            'status.*' => 'required|in:Hadir,Sakit,Izin,Alfa',
        ]);

        foreach ($request->status as $nis => $status) {
            \App\Models\Absensi::updateOrCreate(
                [
                    'nis' => $nis, // Ganti siswa_id menjadi nis
                    'tanggal' => $request->tanggal
                ],
                [
                    'status' => $status
                ]
            );
        }

        return redirect()->back()->with('success', 'Absensi berhasil disimpan!');
    }

    public function update(Request $request, $nis)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Sakit,Izin,Alfa', // Ganti Alpha menjadi Alfa
        ]);

        // Simpan ke tabel absensi
        Absensi::updateOrCreate(
            [
                'nis' => $nis,
                'tanggal' => Carbon::today()->format('Y-m-d') // Gunakan Carbon untuk tanggal hari ini
            ],
            [
                'status' => $request->status,
            ]
        );

        return back()->with('success', 'Status absensi berhasil diperbarui.');
    }

    // Tambahkan fungsi untuk menampilkan absensi hari ini
    public function hariIni($id_kelas)
    {
        $kelas = Kelas::with(['getSiswa.getAbsensi' => function($query) {
            $query->where('tanggal', Carbon::today()->format('Y-m-d'));
        }])->where('id_kelas', $id_kelas)->firstOrFail();

        return view('absensi.hari_ini', compact('kelas'));
    }
    
    // Di dalam class AbsensiController
    public function destroy($nis)
    {
        // Ambil tanggal hari ini
        $tanggal = \Carbon\Carbon::today()->format('Y-m-d');

        // Cari dan hapus data absensi untuk nis dan tanggal hari ini
        $absensi = Absensi::where('nis', $nis)->where('tanggal', $tanggal)->first();

        if ($absensi) {
            $absensi->delete();
            return back()->with('success', 'Data absensi berhasil dihapus.');
        } else {
            return back()->with('error', 'Data absensi tidak ditemukan.');
        }
    }
}