<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlowerShop extends Model
{

    use HasFactory;

    protected $table = 'flower_shops';
    protected $guarded = [];

    protected $casts = [
        'additional_images' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
