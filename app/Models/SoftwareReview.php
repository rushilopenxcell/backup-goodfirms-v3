<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Jenssegers\Mongodb\Eloquent\HybridRelations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\Rule;

/**
 * Class Software
 * @package App\Models
 * @property SoftwareUrl softwareUrl
 *
 * @property string reviewer_id
 * @property int|boolean is_featured
 * @property boolean is_active
 * @property string use_in_time
 * @property string use_time_format
 * @property string frequent_use
 * @property array features
 * @property string software_pricing
 * @property string is_integrated
 * @property string switched_from
 * @property array used_software
 * @property array integrate_software
 * @property ObjectId software_id
 * @property string str_software_id
 * @property string software_name
 * @property string software_slug
 * @property string reason
 * @property string response
 * @property string response_date
 * @property string title
 * @property string summary
 * @property string strength
 * @property string weakness
 * @property double ease_of_use
 * @property double features_functionality
 * @property double customer_support
 * @property double overall
 * @property string client_name
 * @property string client_email
 * @property string client_company_name
 * @property string client_company_website
 * @property string client_profile_link
 * @property string position
 * @property string location
 * @property int hidden_identity
 * @property int step
 * @property int submitted_by
 */
class SoftwareReview extends MongoApp
{
    use HybridRelations;

    protected $collection = 'software-reviews';

    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->created = strtotime(date("Y-m-d H:i:s"));
            $model->updated = strtotime(date("Y-m-d H:i:s"));
        });
    }


    public function addOrUpdate(array $data, $user = null, $software = null)
    {
        self::validate_with_prefix($data, [
            'category_id' => [ Rule::requiredIf(function () use ($data) {
                return key_exists('use_in_time', $data) || key_exists('use_time_format', $data) || key_exists('frequent_use', $data);
            }), 'array'],
            'category_id.*' => 'required|exists:categories,id',
            'use_in_time' => 'sometimes|required|numeric|min:0',
            'use_time_format' => 'sometimes|required|string',
            'frequent_use' => 'sometimes|required|string',
            'software_pricing' => [ Rule::requiredIf(function () use ($data) {
                return key_exists('use_in_time', $data) || key_exists('use_time_format', $data) || key_exists('frequent_use', $data);
            }), 'string'],
            'is_integrated' => [ Rule::requiredIf(function () use ($data) {
                return key_exists('use_in_time', $data) || key_exists('use_time_format', $data) || key_exists('frequent_use', $data);
            }), 'string'],
            'integrate_software' => 'required_if:is_integrated,yes|array',
            'switched_from' => [ Rule::requiredIf(function () use ($data) {
                return key_exists('use_in_time', $data) || key_exists('use_time_format', $data) || key_exists('frequent_use', $data);
            }), 'string'],
            'used_software' => 'required_if:switched_from,yes|array',
            'title' => 'sometimes|required|string|max:100',
            'summary' => 'sometimes|required|string|max:1000',
            'strength' => 'sometimes|required|string|max:500',
            'weakness' => 'sometimes|required|string|max:500',
            'ease_of_use' => 'sometimes|required|numeric|between:1,5',
            'features_functionality' => 'sometimes|required|numeric|between:1,5',
            'customer_support' => 'sometimes|required|numeric|between:1,5',
            'overall' => 'sometimes|required|numeric|between:1,5',
            'client_name' => 'sometimes|required|string|max:50',
            'client_company_name' => 'sometimes|required|string|max:150',
            'location' => 'sometimes|required',
            'client_company_website' => 'sometimes|required|url|max:150',
            'client_email' => 'sometimes|required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i|max:150',
            'client_profile_link' => 'nullable|url',
        ]);

        $this->reviewer_id = $this->reviewer_id ?? (string)$user->id;
        $this->features = array_key_exists('category_id', $data) ? ['category' => $data['category_id']] : ($this->features ?? []);
        $this->use_in_time = array_key_exists('use_in_time', $data) ? $data['use_in_time'] : ($this->use_in_time ?? "");
        $this->use_time_format = array_key_exists('use_time_format', $data) ? $data['use_time_format'] : ($this->use_time_format ?? "");
        $this->frequent_use = array_key_exists('frequent_use', $data) ? $data['frequent_use'] : ($this->frequent_use ?? "");
        $this->software_pricing = array_key_exists('software_pricing', $data) ? $data['software_pricing'] : ($this->software_pricing ?? "");
        $this->is_integrated = array_key_exists('is_integrated', $data) ? $data['is_integrated'] : ($this->is_integrated ?? "");
        if ($this->is_integrated == 'yes')
            $this->integrate_software = $data['integrate_software'] ?? ($this->integrate_software ?? []);
        else
            $this->integrate_software = $data['integrate_software'] ?? [];
        $this->switched_from = $data['switched_from'] ?? ($this->switched_from ?? "");
        if ($this->switched_from == 'yes')
            $this->used_software = $data['used_software'] ?? ($this->used_software ?? []);
        else
            $this->used_software = $data['used_software'] ?? [];
        $this->is_active = 0;

        $this->software_id = $this->software_id ?? new ObjectId($software->_id ?? "");
        $this->str_software_id = ($this->str_software_id ?? (string)$software->_id) ?? "";
        $this->software_name = ($this->software_name ?? $software->name) ?? "";
        $this->software_slug = ($this->software_slug ?? $software->slug) ?? "";

        $this->reason = array_key_exists('reason', $data)? $data['reason'] : ($this->reason ?? "");
        $this->response = array_key_exists('response', $data)? $data['response'] : ($this->response ?? "");
        $this->response_date = array_key_exists('response_date', $data)? $data['response_date'] : ($this->response_date ?? "");
        $this->submitted_by = 1;  // 1 => reviewer, 2 => company/software, 3 => admin

        $this->title = array_key_exists('title', $data)? $data['title'] : ($this->title ?? "");
        $this->summary = array_key_exists('summary', $data)? $data['summary'] : ($this->summary ?? "");
        $this->strength = array_key_exists('strength', $data)? $data['strength'] : ($this->strength ?? "");
        $this->weakness = array_key_exists('weakness', $data)? $data['weakness'] : ($this->weakness ?? "");
        $this->ease_of_use = array_key_exists('ease_of_use', $data)? $data['ease_of_use'] : ($this->ease_of_use ?? 0);
        $this->features_functionality = array_key_exists('features_functionality', $data)? $data['features_functionality'] : ($this->features_functionality ?? 0);
        $this->customer_support = array_key_exists('customer_support', $data)? $data['customer_support'] : ($this->customer_support ?? 0);
        $this->overall = array_key_exists('overall', $data)? $data['overall'] : ($this->overall ?? 0);

        $this->client_name = (array_key_exists('client_name', $data)? $data['client_name'] : $this->client_name) ?? ($user->name ?? "");
        $this->client_email = (array_key_exists('client_email', $data)? $data['client_email'] : $this->client_email) ?? ($user->email ?? "");
        $this->client_company_name = (array_key_exists('client_company_name', $data)? $data['client_company_name'] : $this->client_company_name) ?? ($user->company_name ?? "");
        $this->position = (array_key_exists('position', $data)? $data['position'] : $this->position) ?? ($user->position ?? "");
        $this->location = (array_key_exists('location', $data)? $data['location'] : $this->location) ?? ($user->location ?? "");
        $this->client_profile_link = (array_key_exists('client_profile_link', $data)? $data['client_profile_link'] : $this->client_profile_link) ?? str_contains($user->public_url, 'linkedin') ? $user->public_url : "";
        $this->client_company_website = (array_key_exists('client_company_website', $data)? $data['client_company_website'] : $this->client_company_website) ?? ($data['client_company_website'] ?? "");
        $this->client_img = $user->client_img ?? "";
        $this->hidden_identity = array_key_exists('hidden_identity', $data)? $data['hidden_identity'] : ($this->hidden_identity ?? 1);
        $this->is_featured = 0;
        $this->is_abandoned = false;
        if (is_null($this->step))
            $this->step = 1;
        else if ($this->step < 2)
            $this->step = 2;

        $this->save();

        return $this;
    }

    function reviewReminderLog()
    {
        return ReviewReminderLog::where('review_id', $this->_id)->where('reviewer_id', (int)$this->reviewer_id)->first();
    }

    public static function checkSoftware($id, $current_userId): Model|Builder|null
    {
        return Software::where('_id', $id)
            ->first(['id', 'name', 'tagline', 'slug', 'logo', 'total_reviews', 'average', 'categories']);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Reviewer::class, 'reviewer_id');
    }
}
