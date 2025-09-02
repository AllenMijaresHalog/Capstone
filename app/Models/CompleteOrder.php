<?php

namespace App\Models;

use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompleteOrder extends Model
{

    use HasFactory;
    protected $table = 'complete_orders';
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(order::class, 'order_id');
    }
}
