<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tourist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'type',
        'country',
        'continent',
        'hotel',
        'owner_id',
        'manager',
        'id_type',
        'id_no',
        'email',
        'phone_no',
        'purpose',
        'check_in',
        'check_in_time',
        'check_out',
        'check_out_time',
        'days',
        'companion_of',
        'municipality',
        'checked_out',
        'created',
    ];

    function establishments()
    {
        return $this->belongsTo(Establishment::class, 'hotel');
    }
}
