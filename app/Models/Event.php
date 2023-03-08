<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'cover_photo',
        'event_name',
        'municipality',
        'province',
        'start_date',
        'end_date',
        'desc',
    ];
}
