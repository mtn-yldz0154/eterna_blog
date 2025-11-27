<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $table = 'blog_categories';

    protected $fillable = [
        'blogCategoryToken',
        'blogToken',
        'categoryToken',
        'status',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class, 'blogToken', 'blogToken');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryToken', 'categoryToken');
    }
}
