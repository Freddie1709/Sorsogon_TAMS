<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establishment extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'logo',
        'hotel_name',
        'address',
        'municipality',
        'province',
        'est_date',
        'rooms',
        'license_no',
        'desc',
        'status',
        'isAccredited',
        'verified',
        'manager',
    ];

    function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    function managers()
    {
        return $this->belongsTo(User::class, 'manager');
    }

    public function tourists()
    {
        return $this->hasMany(Tourist::class);
    }

    public function events()
    {
        return $this->hasMany(HotelEvent::class);
    }


}
