<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeachingClass extends Model
{
    /** @use HasFactory<\Database\Factories\TeachingClassFactory> */
    use HasFactory;
    public function teacher()
        {
            return $this->belongsTo(User::class, 'teacher_id');
        }

    public function bookings()
        {
            return $this->hasMany(Booking::class, 'class_id');
        }

    public function reviews()
        {
            return $this->hasMany(Review::class, 'class_id');
        }

}
