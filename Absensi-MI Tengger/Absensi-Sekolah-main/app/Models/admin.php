<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    // Pakai tabel admin (bukan users)
    protected $table = 'users';

    // Kolom yang boleh diisi
    protected $fillable = [
        'username',
        'password',
    ];

    // Kolom yang merupakan primary key (kalau bukan id)
    protected $primaryKey = 'id'; // ubah jika primary key bukan 'id'

    // Laravel default pakai email, kita ubah jadi username
    public function username()
    {
        return 'username';
    }

    // Matikan timestamps kalau tabel admin tidak punya created_at, updated_at
    public $timestamps = false;
}
