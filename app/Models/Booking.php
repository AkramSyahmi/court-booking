<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Columns that can be filled using Booking::create() and $booking->update()
    protected $fillable = [
        'user_id',
        'vip_name',
        'vip_phone',
        'court_id',
        'booking_date',
        'start_time',
        'price',
        'status',
    ];
}
