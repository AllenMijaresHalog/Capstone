<?php

namespace App\Models;

use App\Models\Rent;
use App\Models\User;
use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deceased extends Model
{

    use HasFactory;
    protected $table = "deceaseds";
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class, 'deceased_family_user')
                    ->withPivot('relationship');
    }
    public function order()
    {
        return $this->hasMany(order::class);
    }
    public function rent()
    {
        return $this->hasOne(Rent::class);
    }
}
