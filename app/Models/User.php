<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class);
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}