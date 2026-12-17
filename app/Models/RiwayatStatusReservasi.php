<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatusReservasi extends Model
{
    protected $table = 'riwayat_status_reservasi';
    
    protected $fillable = [
        'reservasi_id',
        'user_id',
        'status',
        'keterangan',
    ];

    public function reservasi()
    {
        return $this->belongsTo(
            Reservasi::class, 
            'reservasi_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}