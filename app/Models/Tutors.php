<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;


class Tutors extends Model
{
    use HasFactory, HasUuid;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'bio',
        'qualifications',
        'years_of_experience',
        'hourly_rate',
        'profile_video_url',
        'is_verified',
        'average_rating',
        'total_sessions',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'hourly_rate' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'years_of_experience' => 'integer',
        'total_sessions' => 'integer',
    ];

   public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

    
}