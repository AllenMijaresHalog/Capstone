<?php

namespace App\Models;

use App\Models\User;
use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Flower extends Model
{

    use HasFactory;

    protected $table = 'flowers';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function order()
    {
        return $this->hasMany(order::class);
    }
}
