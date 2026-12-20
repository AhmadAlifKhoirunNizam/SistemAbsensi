<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = false;

    protected $fillable = [
        'id_sekolah',
        'id_guru',
        'nama_kelas',
    ];

    // FK ke tabel sekolah
    public function getSekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah');
    }

    // FK ke guru sebagai wali kelas
    public function getWaliKelas()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    // Relasi ke siswa (kelas memiliki banyak siswa)
    public function getSiswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas');
    }

}
