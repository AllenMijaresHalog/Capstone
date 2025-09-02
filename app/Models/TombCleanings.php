<?php

namespace App\Models;

use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TombCleanings extends Model
{

    use HasFactory;
    protected $table = "tomb_cleanings";
    protected $guarded = [];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function order()
    {
        return $this->hasMany(order::class);
    }
}
