<?php

namespace App\Models;

class CompanyRecommendation extends App
{

    const CREATED_AT = 'created_at';

    const UPDATED_AT = 'updated_at';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'job_title',
        'email',
        'phone_number',
        'category_id',
        'budget',
        'project_description'
    ];

    function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
