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
    ];
}
