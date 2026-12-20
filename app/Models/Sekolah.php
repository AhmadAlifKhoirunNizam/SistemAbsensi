<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    public $timestamps = false;

    protected $fillable = [
        'npsn',
        'nama_sekolah',
        'alamat',
        'email',
        'no_telp',
        'logo'
    ];

    // Relasi: Sekolah memiliki banyak Kelas
    public function getKelas()
    {
        return $this->hasMany(Kelas::class, 'id_sekolah');
    }
}
