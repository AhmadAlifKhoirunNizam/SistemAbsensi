<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run()
    {
        $kelas = [
            'Kelas 1', 'Kelas 2', 'Kelas 3', 
            'Kelas 4', 'Kelas 5', 'Kelas 6'
        ];

        foreach ($kelas as $k) {
            Kelas::create(['nama' => $k]);
        }
    }
}
