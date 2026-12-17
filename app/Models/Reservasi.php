<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'kendaraan_id',
        'jenis_service',
        'keluhan',
        'tanggal_reservasi',
        'jam_reservasi',
        'status',
        'catatan_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatusReservasi::class, 
            'reservasi_id'
        );
    }
}