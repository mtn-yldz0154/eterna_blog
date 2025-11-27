<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogComment extends Model
{
    use SoftDeletes;

    protected $table = 'blog_comments';

    protected $fillable = [
        'commentToken',
        'blogToken',
        'commenterToken',
        'commentContent',
        'status',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class, 'blogToken', 'blogToken');
    }

    public function commenter()
    {
        return $this->belongsTo(User::class, 'commenterToken', 'userToken');
    }
}
