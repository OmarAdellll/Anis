<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
protected $fillable = [
    'name', 'email', 'phone', 'password',
    'profile_image', 'role', 'status', 'google_id', 'facebook_id',
];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function userPets()
    {
        return $this->hasMany(\App\Models\Pet::class, 'user_id');
    }

    public function strayReports()
    {
        return $this->hasMany(StrayReport::class);
    }

    public function rescueClaims()
    {
        return $this->hasMany(RescueClaim::class);
    }

    public function chatbotSessions()
    {
        return $this->hasMany(ChatbotSession::class);
    }

    public function petMatchRequests()
    {
        return $this->hasMany(PetMatchRequest::class);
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