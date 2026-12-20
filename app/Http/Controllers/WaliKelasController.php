<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru; 
use Illuminate\Http\Request;
use Illuminate\Database\QueryException; // Tambahkan ini untuk penanganan error DB

class WaliKelasController extends Controller
{
    /**
     * Menampilkan form untuk membuat guru baru dan menetapkannya sebagai Wali Kelas
     */
    public function editKelas($id_kelas)
    {
        // Gunakan find() untuk mencari data kelas (mengatasi error findOrFail() di Model lama)
        $kelas = Kelas::findOrFail($id_kelas);
    // Ambil semua guru buat pilihan di dropdown
    $guruList = \App\Models\Guru::all();
        // Karena form hanya untuk CREATE NEW GURU, kita tidak perlu listGuru
        
        return view('kelas.edit_wali_kelas', compact('kelas', 'guruList'));
    }

    /**
     * Memproses inputan (CREATE Guru Baru) dan UPDATE relasi Wali Kelas
     */
    public function updateKelas(Request $request, $id_kelas)
    {
        // 1. Validasi Inputan
        $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
        ]);

        try {
        // 2. Cari kelasnya
        $kelas = \App\Models\Kelas::findOrFail($id_kelas);

        // 3. UPDATE kolom id_guru dengan ID guru yang baru dipilih
        $kelas->update([
            'id_guru' => $request->id_guru
        ]);

        // 4. Balik ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('absensi.show', $id_kelas)
                         ->with('success', 'Wali Kelas berhasil diperbarui, Bos!');

    } catch (\Exception $e) {
        // Kalau error (misal database lagi ngambek)
        return back()->with('error', 'Gagal update wali kelas: ' . $e->getMessage());
    }

}   
}