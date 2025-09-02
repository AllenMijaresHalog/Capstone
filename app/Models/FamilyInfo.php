<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FamilyInfo extends Model
{

    use HasFactory;

    protected $table = 'family_info';
    protected $guarded = [];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}
}
