<?php

namespace App\Models;

use App\Models\BurialCost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BurialSpace extends Model
{

    use HasFactory;
    
    protected $table = "burial_spaces";
    protected $guarded = [];

    public function costEstimator()
    {
        return $this->hasMany(BurialCost::class);
    }
}
