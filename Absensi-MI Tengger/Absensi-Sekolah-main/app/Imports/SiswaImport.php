<?php

namespace App\Imports; // Pastikan namespace ini sudah benar!

use App\Models\Siswa; 
use Maatwebsite\Excel\Concerns\ToModel; // LOKASI ERROR
use Maatwebsite\Excel\Concerns\WithHeadingRow; 

class SiswaImport implements ToModel, WithHeadingRow
{
    protected $id_kelas;

    public function __construct($id_kelas)
    {
        $this->id_kelas = $id_kelas;
    }

    public function model(array $row)
    {
        
        return new Siswa([
        'nis'       => $row['nis'],       
        'nama'      => $row['nama'],      
        'jenis_kelamin'        => $row['jenis_kelamin'],           
        'id_kelas'  => $this->id_kelas,
        ]);
    }
}