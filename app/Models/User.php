<?php

namespace App\Models;

use App\Models\Flower;
use App\Models\Deceased;
use App\Models\CasketUrn;
use App\Models\FamilyInfo;
use App\Models\FlowerShop;
use App\Models\FuneralHome;
use App\Models\FuneralRent;
use App\Models\TombCleanings;
use App\Models\FuneralPurchase;
use App\Models\PremiumSubscription;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function deceased()
    {
    return $this->belongsToMany(Deceased::class, 'deceased_family_user')
                ->withPivot('relationship');
    }
    public function subscription()
    {
        return $this->hasOne(PremiumSubscription::class);
    }
    public function CU()
    {
        return $this->hasMany(CasketUrn::class);
    }
    public function FP()
    {
        return $this->hasMany(FuneralPurchase::class);
    }
    public function FR()
    {
        return $this->hasMany(FuneralRent::class);
    }
    public function FuneralDetails()
    {
        return $this->hasMany(FuneralHome::class);
    }
    public function FlowerDetails()
    {
        return $this->hasMany(FlowerShop::class);
    }
    public function Flower()
    {
        return $this->hasMany(Flower::class);
    }
    public function rent()
    {
        return $this->hasMany(Rent::class);
    }
    public function Cleaning()
    {
        return $this->hasMany(TombCleanings::class);
    }
    public function familyInfo()
    {
        return $this->hasOne(FamilyInfo::class, 'user_id', 'id');
    }
}
