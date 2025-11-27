<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'categoryToken',
        'categoryName',
        'status',
    ];

    public function blogCategories()
    {
        return $this->hasMany(BlogCategory::class, 'categoryToken', 'categoryToken');
    }
}
