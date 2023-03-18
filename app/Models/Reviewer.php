<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use App\Contracts\Auth\MustWelcomeEmail;
use Illuminate\Notifications\Notifiable;
use App\Traits\MustWelcomeEmail as WelcomeEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;

/**
 * @method static EloquentBuilder where($column, $operator = null, $value = null, $boolean = 'and') Add a basic where clause to the query.
 */
class Reviewer extends Authenticatable implements MustWelcomeEmail
{
    use HasApiTokens, HasFactory, Notifiable, WelcomeEmail;

    protected $guard = "reviewer";

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'total_reviews',
        'name',
        'slug',
        'email',
        'password',
        'type',
        'social_id',
        'industry_code',
        'public_url',
        'profile_pic',
        'forgot_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the user's profile picture.
     *
     * @return Attribute
     */
    protected function profilePic(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (!empty($value) && $value != 'default.jpg') ? asset_url(config('global.user_picture_path.medium', '') . $value) : 'https://goodfirms-dev.s3.ap-south-1.amazonaws.com/avatars1/default.jpg',
        );
    }

    /**
     * Send the password reset notification.
     *
     * @param string $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function companyReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function companyReview($companyId): HasMany
    {
        return $this->companyReviews()->where('company_profile_id', $companyId)->where('publish_status', '>', 0);
    }
}
