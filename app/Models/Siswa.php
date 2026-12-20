<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'nis';

    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nis',
        'id_kelas',
        'nama',
        'jenis_kelamin'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function getKelas() {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function getAbsensi() {
        return $this->hasMany(Absensi::class, 'nis');
    }
}

