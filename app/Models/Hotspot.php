<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotspot extends Model
{
    use HasFactory;

    protected $fillable = [

        'cover_photo',
        'name',
        'address',
        'municipality',
        'province',
        'desc',
    ];
}
