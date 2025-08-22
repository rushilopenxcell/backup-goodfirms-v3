<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Arr;

class HelpCenter extends MongoApp
{
    protected $table = 'help-center';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'organization', 'company_profile_id', 'software_id', 'fullName', 'email', 'website', 'phone', 'message', 'type', 'category_id', 'software_category_id', 'plan', 'linkedin', 'business_email', 'profile_changes', 'message', 'user_address', 'goodfirms_profile_url','created','country','company'
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->user_address = request()->ip();
            $model->created = strtotime(date("Y-m-d H:i:s"));
        });
    }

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
