<?php

namespace App\Models;

use App\Models\order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentDetails extends Model
{

    use HasFactory;
    protected $table = 'payment_details';
    protected $guarded = [];

    public function order()
    {
        return $this->hasOne(order::class);
    }
}
