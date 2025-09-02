<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FuneralHome extends Model
{
    use HasFactory;
    
    protected $table = 'funeral_homes';
    protected $guarded = [];

    protected $casts = [
        'additional_images' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
