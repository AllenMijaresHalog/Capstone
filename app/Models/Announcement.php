<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{

    use HasFactory;

    protected $table = 'announcements';
    protected $primaryKey = 'AnnounceId';
    public $incrementing = true; 
    protected $keyType = 'int'; 
    public function getRouteKeyName()
    {
        return 'AnnounceId';
    }
    protected $guarded = [];
    protected $casts = [
        'AnnounceType' => 'string',
    ];
}
