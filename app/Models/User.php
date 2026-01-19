<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Arahkan ke tabel 'operators' milik daloRADIUS
    protected $table = 'operators';

    // Matikan timestamps karena tabel daloRADIUS biasanya tidak punya created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'firstname',
        'lastname',
        // tambahkan kolom lain sesuai struktur tabel operators Anda
    ];

    protected $hidden = [
        'password',
    ];

    // Override fungsi password auth karena kolomnya mungkin bukan 'password' atau plain text
    public function getAuthPassword()
    {
        return $this->password;
    }
}
