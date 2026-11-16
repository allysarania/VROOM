<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $fillable = [
        'user_id', 
        'plat_nomor', 
        'merek', 
        'tipe'
        ];

    public function user()     { return $this->belongsTo(User::class); } //1 motor 1 pemilik (belongsTo)
    public function bookings() { return $this->hasMany(Booking::class); } //satu motor banyak booking(hasMany)
}
