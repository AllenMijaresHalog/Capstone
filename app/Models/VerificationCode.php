<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationCode extends Model
{
    use HasFactory;
    
    protected $table = 'verification_codes';

    protected $fillable = [
        'email',
        'code',
        'expires_at',
    ];

    protected $dates = [
        'expires_at',
    ];
    
    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

}
