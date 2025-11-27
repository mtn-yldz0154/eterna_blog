<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'notificationToken',
        'userToken',
        'title',
        'content',
        'type',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userToken', 'userToken');
    }
}
