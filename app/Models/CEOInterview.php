<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;

class CEOInterview extends App
{
    use Notifiable;

    protected $table = 'ceo_interviews';

    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email',
        'organization',
        'company_profile_id',
        'software_id',
        'fullName',
        'website',
        'message'
    ];

    protected function message(): Attribute
    {
        return Attribute::make(
            set: fn ($message) => (!empty($message)) ? preg_replace('#<script(.*?)>(.*?)</script>#is', '', strip_tags($message)) : '',
        );
    }

    protected function getMailMessageAttribute(): ?string
    {
        return Arr::get($this->toArray(), 'message', '');
    }
}
