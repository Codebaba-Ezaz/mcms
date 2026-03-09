<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'slug', 'content', 'category_id', 'feature_image', 'status'];

    // each blog belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
