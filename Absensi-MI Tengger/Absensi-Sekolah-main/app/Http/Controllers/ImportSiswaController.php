<?php

namespace App\Http\Controllers;

use App\Imports\SiswaImport;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportSiswaController extends Controller
{
    public function showForm($kelasId)
    {
        $kelasList = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('siswa.import', compact('kelasList', 'kelasId'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'id_kelas' => 'required|exists:kelas,id_kelas',
        ]);

        try {
            Excel::import(new SiswaImport($request->id_kelas), $request->file('file'));

            return redirect()->back()->with('success', 'Data siswa berhasil diimport dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
    public function downloadTemplate()
{
    $filePath = public_path('Template Tambah Siswa via Excel/template_siswa.xlsx');

    if (file_exists($filePath)) {
        return response()->download($filePath, 'Mentahan_Import_Siswa.xlsx');
    }

    return back()->with('error', 'Waduh Bos, file mentahannya ilang atau belum di-upload!');
}
}