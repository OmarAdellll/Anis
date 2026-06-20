<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PetEvent extends Model
{
    use HasFactory;

    protected $fillable = ['pet_id', 'title', 'description', 'event_date', 'is_done'];

    protected $casts = [
        'event_date' => 'datetime',
        'is_done'    => 'boolean',
    ];

    public function pet() { return $this->belongsTo(Pet::class); }
}