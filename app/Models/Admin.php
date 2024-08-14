<?php

namespace App\Models;

use App\Contracts\Auth\MustWelcomeEmail;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use App\Traits\MustWelcomeEmail as WelcomeEmail;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @method static EloquentBuilder where($column, $operator = null, $value = null, $boolean = 'and') Add a basic where clause to the query.
 */
class Admin extends Authenticatable implements MustWelcomeEmail
{
    use HasApiTokens, HasFactory, Notifiable, WelcomeEmail;

    protected string $guard = "admin";

    const string CREATED_AT = 'created';
    const string UPDATED_AT = 'updated';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role',
        'firstname',
        'lastname',
        'email',
        'password',
        'is_admin',
        'about',
        'profile_pic',
        'forgot_token',
        'enable_maskmail',
        'sw_enable_maskmail',
        'linkedin',
        'facebook',
        'twitter',
        'google'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password'
    ];

    /**
     * Get the user's profile picture.
     *
     * @return Attribute
     */
    protected function profilePic(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ( !empty($value) && $value !== 'default.jpg' ) ? asset_url(config('global.user_picture_path.medium', '') . $value) : 'https://goodfirms-dev.s3.ap-south-1.amazonaws.com/avatars1/default.jpg',
        );
    }

    /**
     * Send the password reset notification.
     *
     * @param string $token
     * @return void
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
