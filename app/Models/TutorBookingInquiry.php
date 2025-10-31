<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TutorBookingInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'tutor_id',
        'user_id',
        'scheduled_date',
        'meeting_link',
        'status'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function tutor()
{
    return $this->belongsTo(Tutors::class, 'tutor_id', 'id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

}