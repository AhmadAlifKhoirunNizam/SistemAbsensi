<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function deleteAllSiswa($id_kelas)
    {
        // Hapus semua siswa yang terkait dengan kelas ini
        Siswa::where('id_kelas', $id_kelas)->delete();

        return back()->with('success', 'Semua siswa di kelas ini berhasil dihapus.');
    }
}