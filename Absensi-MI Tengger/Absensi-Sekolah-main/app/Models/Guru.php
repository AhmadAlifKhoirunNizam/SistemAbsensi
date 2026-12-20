<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama',
    ];

    // Relasi: Guru menjadi wali dari satu kelas
    public function getKelasWali()
    {
        return $this->hasOne(Kelas::class, 'id_guru');
    }

    // Relasi: Guru mencatat banyak absensi
    public function getAbsensiDicatat()
    {
        return $this->hasMany(Absensi::class, 'id_guru');
    }

    public function user()
    {
    // Hubungin id_guru di tabel guru ke id_guru di tabel users
    return $this->hasOne(User::class, 'id_guru', 'id_guru');
    }
}
