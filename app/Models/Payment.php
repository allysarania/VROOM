<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
     protected $fillable = [
        'booking_id', 
        'metode', 
        'jumlah', 
        'waktu_bayar', 
        'no_kuitansi'
        ];
        //yg diisi lewat kode masukin ke $fillable

    protected $casts = [ 'waktu_bayar' => 'datetime']; //kolom bertipe datetime masukkin ke $casts

    public function booking() { return $this->belongsTo(Booking::class); }
}
