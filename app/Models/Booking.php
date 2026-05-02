<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'boat_id',
        'schedule_id',
        'full_name',
        'age',
        'address',
        'contact_number',
        'nationality',
        'category',
        'price',
    ];

    public function boat()
    {
        return $this->belongsTo(Boat::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
