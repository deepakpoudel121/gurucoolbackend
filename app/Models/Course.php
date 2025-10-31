<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

class Course extends Model
{
    use HasUuid;

    protected $fillable = [
        'instructor_id',
        'category_id',
        'title',
        'description',
        'short_description',
        'price',
        'difficulty_level',
        'thumbnail_url',
        'preview_video_url',
        'duration_hours',
        'is_published',
        'published_at',
        'total_enrollments',
        'average_rating',
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
}
