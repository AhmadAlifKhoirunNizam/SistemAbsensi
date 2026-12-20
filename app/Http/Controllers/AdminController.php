<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;

class AdminController extends Controller
{
    public function index() {
        $guruList = \App\Models\Guru::with('user')->get();
        return view('admin.guru.index', compact('guruList'));
    }
    public function createGuruForm(Request $request)
    {
        $from = $request->query('from', 'dashboard');
        $guruList = \App\Models\Guru::orderBy('nama', 'asc')->get();
        $kelasList = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.guru.create', compact('guruList', 'kelasList', 'from'));
    }

    public function storeGuru(Request $request)
{
    // Validasi: Username & Password cuma wajib kalau salah satunya diisi
    $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'nullable|unique:users,email', 
        'password' => 'nullable|min:6',
    ]);

    // 1. Cek atau Buat Data Guru
    if ($request->filled('id_guru')) {
        $id_guru = $request->id_guru;
    } else {
        $newGuru = \App\Models\Guru::create([
            'nama' => $request->name,
            'nip'  => $request->nip ?? '-',
        ]);
        $id_guru = $newGuru->id_guru;
    }

    // 2. LOGIC BARU: Buat Akun User HANYA JIKA username diisi
    if ($request->filled('username')) {
        \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->username,
            'password' => bcrypt($request->password ?? 'guru123'), // Default pass kalau kosong
            'role'     => 'guru',
            'id_guru'  => $id_guru
        ]);
    }

    // 3. Update tabel kelas (jika dipilih)
    if ($request->filled('id_kelas')) {
        \App\Models\Kelas::where('id_kelas', $request->id_kelas)
                         ->update(['id_guru' => $id_guru]);
    }

    $pesan = $request->filled('username') ? 'Guru & Akun berhasil dibuat!' : 'Data Guru berhasil disimpan (Tanpa Akun).';
    return redirect()->route('admin.guru.index')->with('success', $pesan);
}
    // Fitur Reset Password (Request Dosen)
    public function resetPassword(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);
    
    // Kalau Admin ngisi input 'new_password', pake itu. Kalau kosong, pake 'guru123'
    $passwordBaru = $request->new_password ?: 'guru123';

    $user->update([
        'password' => bcrypt($passwordBaru)
    ]);

    return redirect()->back()->with('success', 'Password ' . $user->name . ' berhasil diganti jadi: ' . $passwordBaru);
}
    public function destroyGuru($id_guru)
{
    try {
        // 1. Cari data guru
        $guru = \App\Models\Guru::where('id_guru', $id_guru)->firstOrFail();

        // 2. Set id_guru di tabel kelas jadi NULL biar nggak error pas buka rekap
        \App\Models\Kelas::where('id_guru', $id_guru)->update(['id_guru' => null]);

        // 3. Hapus akun di tabel users (otomatis kehapus karena relasi id_guru)
        \App\Models\User::where('id_guru', $id_guru)->delete();

        // 4. Hapus data di tabel guru
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru dan akun aksesnya berhasil di Hapus!');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal hapus: ' . $e->getMessage());
    }
}
}