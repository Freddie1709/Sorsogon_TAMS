<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'cover_photo',
        'event_name',
        'hotel_id',
        'start_date',
        'end_date',
        'desc',

        'owner_id',
        'manager',
    ];

    function hotel()
    {
        return $this->belongsTo(Establishment::class, 'hotel_id');
    }
}
