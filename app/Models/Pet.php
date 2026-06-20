<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'shelter_id', 'name', 'type', 'breed',
        'gender', 'age_months', 'description', 'profile_image', 'status',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function shelter() { return $this->belongsTo(Shelter::class); }
    public function events()  { return $this->hasMany(PetEvent::class); }
}