<?php

namespace App\Models;

class SoftwareReviewRequest extends MongoApp
{
    protected $collection = 'software-review-request';

    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->created = strtotime(date("Y-m-d H:i:s"));
            $model->updated = strtotime(date("Y-m-d H:i:s"));
        });
    }
}
