<?php

namespace App\Models;

use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CancelledOrder extends Model
{

    use HasFactory;
    protected $table = 'cancelled_orders';
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(order::class, 'order_id');
    }
}
