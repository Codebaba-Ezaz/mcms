<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    // a category can have many blogs
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
