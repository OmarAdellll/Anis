<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchResult extends Model
{
    protected $fillable = [
        'request_id', 'matched_type',
        'matched_id', 'confidence_score'
    ];

    public function request() { return $this->belongsTo(PetMatchRequest::class, 'request_id'); }
}