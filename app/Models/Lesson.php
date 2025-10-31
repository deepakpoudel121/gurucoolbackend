<?php

namespace App\Models;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasUuid;
    protected $guarded = [];


    public function course()
    {
        return $this->belongsTo(Course::class, 'instructor_id');
    }


}
