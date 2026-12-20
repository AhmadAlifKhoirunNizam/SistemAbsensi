<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    public $timestamps = false;

    protected $fillable = [
        'nis',
        'id_guru',
        'tanggal',
        'status'
    ];

    // Relasi: Absensi milik satu siswa
    public function getSiswa()
    {
        return $this->belongsTo(Siswa::class, 'nis');
    }

    // Relasi: Absensi dicatat oleh satu guru
    public function getGuru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }
}
