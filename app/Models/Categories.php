<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

class Categories extends Model
{
     
   use HasFactory, HasUuid;

   protected $guarded = [];

   public function parent()
    {
        return $this->belongsTo(Categories::class, 'parent_category_id');
    }
}
