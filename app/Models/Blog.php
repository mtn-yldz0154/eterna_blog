<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    protected $fillable = [
        'blogToken',
        'writerToken',
        'blogTitle',
        'blogContent',
        'blogImage',
        'blogSlug',
        'blogPublishedAt',
        'status',
    ];

    public function writer()
    {
        return $this->belongsTo(User::class, 'writerToken', 'userToken');
    }

    public function blogCategories()
    {
        return $this->hasMany(BlogCategory::class, 'blogToken', 'blogToken');
    }
    
    public function blogComments()
    {
        return $this->hasMany(BlogComment::class, 'blogToken', 'blogToken');
    }
}
