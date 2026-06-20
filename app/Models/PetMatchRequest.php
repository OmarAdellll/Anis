<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetMatchRequest extends Model
{
    protected $fillable = ['user_id', 'uploaded_image', 'search_scope'];

    public function user() { return $this->belongsTo(User::class); }
    public function matchResults() { return $this->hasMany(MatchResult::class, 'request_id'); }
}