<?php

namespace App\Models;

use App\Models\BurialSpace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BurialCost extends Model
{

    use HasFactory;
    protected $table = "BurialCosts";
    protected $guarded = [];

    public function burialSpace()
    {
        return $this->belongsTo(BurialSpace::class, 'BurialSpace_id');
    }
}
