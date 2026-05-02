<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'date',
        'time',
        'max_passengers',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
