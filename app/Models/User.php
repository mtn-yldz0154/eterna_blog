<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'userToken',
        'roleToken',
        'name',
        'lastName',
        'username',
        'pp',
        'email',
        'phone',
        'email_verified_at',
        'password',
        'verificationCode',
        'verificationCodeExpiredAt',
        'forgotPasswordCode',
        'forgotPasswordCodeExpiredAt',
        'verified',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verificationCode',
        'forgotPasswordCode',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verificationCodeExpiredAt' => 'datetime',
            'forgotPasswordCodeExpiredAt' => 'datetime',
            'password' => 'hashed',
            'verified' => 'integer',
            'status' => 'integer',
        ];
    }

    /**
     * Get the user role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(UserRole::class, 'roleToken', 'roleToken');
    }
}
