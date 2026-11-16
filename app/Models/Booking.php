<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id', 
    'motor_id', 
    'schedule_id', 
    'service_id', 
    'keluhan',
    'jarak_tempuh', 
    'status', 
    'estimasi_selesai', 
    'reschedule_diminta',
    ];

protected $casts = [
    'estimasi_selesai' => 'datetime',
    'reschedule_diminta' => 'boolean',
];

public function user()     { return $this->belongsTo(User::class); }
public function motor()    { return $this->belongsTo(Motor::class); }
public function schedule() { return $this->belongsTo(Schedule::class); }
public function service()  { return $this->belongsTo(Service::class); }
public function items()    { return $this->hasMany(BookingItem::class); }
public function payment()  { return $this->hasOne(Payment::class); }
}
