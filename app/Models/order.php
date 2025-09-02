<?php

namespace App\Models;

use App\Models\User;
use App\Models\Flower;
use App\Models\Deceased;
use App\Models\CompleteOrder;
use App\Models\TombCleanings;
use App\Models\CancelledOrder;
use App\Models\PaymentDetails;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class order extends Model
{

    use HasFactory;

    protected $table = 'orders';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function deceased()
    {
        return $this->belongsTo(Deceased::class, 'deceased_id');
    }
    public function flower()
    {
        return $this->belongsTo(Flower::class, 'flower_id');
    }
    public function payment()
    {
        return $this->belongsTo(PaymentDetails::class, 'payment_id');
    }
    public function complete()
    {
        return $this->hasOne(CompleteOrder::class);
    }
    public function cancel()
    {
        return $this->hasOne(CancelledOrder::class);
    }
    public function tomb()
    {
        return $this->belongsTo(TombCleanings::class, 'tomb_id');
    }
}
