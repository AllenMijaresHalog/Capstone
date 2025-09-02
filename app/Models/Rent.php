<?php

namespace App\Models;

use App\Models\User;
use App\Models\Deceased;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rent extends Model
{

    use HasFactory;

    protected $table = 'rents';
    protected $guarded = [];

    public function deceased()
    {
        return $this->belongsTo(Deceased::class, 'deceased_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
