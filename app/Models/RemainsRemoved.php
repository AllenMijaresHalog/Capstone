<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemainsRemoved extends Model
{
    use HasFactory;

    protected $table = 'remains_removed';
    protected $guarded = [];

    protected $casts = [
        'birth_date'    => 'date',
        'deceased_date' => 'date',
        'date_removed'  => 'date',
    ];
}