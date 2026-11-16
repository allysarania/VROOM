<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'tanggal',
        'jam',
        'kuota'
    ];

    public function bookings() { return $this->hasMany(Booking::class); }
}
