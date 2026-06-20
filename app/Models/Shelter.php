<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shelter extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'address', 'city', 'logo', 'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function pets()
    {
        return $this->hasMany(Pet::class);
    }
    public function strayReports()
{
    return $this->hasMany(\App\Models\StrayReport::class);
}

public function adoptionListings()
{
    return $this->hasMany(\App\Models\AdoptionListing::class);
}

public function adoptionRequests()
{
    return $this->hasMany(\App\Models\AdoptionRequest::class);
}
}