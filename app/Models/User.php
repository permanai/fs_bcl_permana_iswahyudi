<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
   
    protected $table = 'users';
    use Notifiable, HasRoles;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    // 🔹 Relasi
    public function pemesanans()
    {
        return $this->hasMany(pemesanan::class, 'user_id');
    }

    public function pengirimanSebagaiDriver()
    {
        return $this->hasMany(pengiriman::class, 'driver_id');
    }

    public function checkins()
    {
        return $this->hasMany(lokasi_checkin::class, 'driver_id');
    }
}
