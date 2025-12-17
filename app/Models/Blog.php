<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'content',
        'image',
        'status',
        'meta_title',
        'meta_description',
        'views',
        'category_id',
        'tags',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class);
    }
}
