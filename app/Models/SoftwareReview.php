<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Jenssegers\Mongodb\Eloquent\HybridRelations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Software
 * @package App\Models
 * @property SoftwareUrl softwareUrl
 *
 * @property string name
 * @property string tagline
 * @property array categories
 * @property string website
 * @property string facebook
 * @property string twitter
 * @property string linkedin
 * @property string title
 * @property string summary
 * @property string video
 * @property string pricing_plan
 * @property string vendor_name
 * @property string vendor_price_link
 * @property string trial
 * @property array Deployment
 * @property array Devices Supported
 * @property array Pricing Model
 * @property array Resources
 * @property array Support
 * @property array Business Size
 * @property array Users
 * @property string logo
 * @property string slug
 * @property int user_id
 * @property double average
 * @property int total_reviews
 * @property int|boolean is_featured
 * @property int|boolean is_claimed
 * @property boolean is_active
 * @property int visit_website_counter
 * @property array screenshots
 * @property string visit_profile
 * @property int accounting-software
 * @property array custom
 * @property string brand_namename
 * @property int total_question
 * @property boolean is_sponsored
 * @property int video_review
 * @property array review
 * @property string free_version
 * @property array knowledge_base
 * @property string open_api
 * @property string pricing_plan_package
 * @property string reviewer_id
 * @property array features
 * @property string use_in_time
 * @property string use_time_format
 * @property string frequent_use
 * @property string software_pricing
 * @property string is_integrated
 * @property string switched_from
 * @property string used_software
 * @property ObjectId software_id
 * @property string str_software_id
 * @property string software_name
 * @property string software_slug
 * @property string reason
 * @property string response
 * @property string response_date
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
        $this->reviewer_id = $this->reviewer_id ?? (string)$user->id;
        $this->features = isset($data['category_id']) ? ['category' => $data['category_id']] : ($this->features ?? []);
        $this->use_in_time = $data['use_in_time'] ?? ($this->use_in_time ?? "");
        $this->use_time_format = $data['use_time_format'] ?? ($this->use_time_format ?? "");
        $this->frequent_use = $data['frequent_use'] ?? ($this->frequent_use ?? "");
        $this->software_pricing = $data['software_pricing'] ?? ($this->software_pricing ?? "");
        $this->is_integrated = $data['is_integrated'] ?? ($this->is_integrated ?? "");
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

        $this->reason = $data['reason'] ?? ($this->reason ?? "");
        $this->response = $data['response'] ?? ($this->response ?? "");
        $this->response_date = $data['response_date'] ?? ($this->response_date ?? "");
        $this->submitted_by = 1;  // 1 => reviewer, 2 => company/software, 3 => admin

        $this->title = $data['title'] ?? ($this->title ?? "");
        $this->summary = $data['summary'] ?? ($this->summary ?? "");
        $this->strength = $data['strength'] ?? ($this->strength ?? "");
        $this->weakness = $data['weakness'] ?? ($this->weakness ?? "");
        $this->ease_of_use = $data['ease_of_use'] ?? ($this->ease_of_use ?? 0);
        $this->features_functionality = $data['features_functionality'] ?? ($this->features_functionality ?? 0);
        $this->customer_support = $data['customer_support'] ?? ($this->customer_support ?? 0);
        $this->overall = $data['overall'] ?? ($this->overall ?? 0);

        $this->client_name = ($data['client_name'] ?? $this->client_name) ?? ($user->name ?? "");
        $this->client_email = ($data['client_email'] ?? $this->client_email) ?? ($user->email ?? "");
        $this->client_company_name = ($data['client_company_name'] ?? $this->client_company_name) ?? ($user->company_name ?? "");
        $this->position = ($data['position'] ?? $this->position) ?? ($user->position ?? "");
        $this->location = ($data['location'] ?? $this->location) ?? ($user->location ?? "");
        $this->client_profile_link = ($data['client_profile_link'] ?? $this->client_profile_link) ?? str_contains($user->public_url, 'linkedin') ? $user->public_url : "";
        $this->client_company_website = ($data['client_company_website'] ?? $this->client_company_website) ?? ($data['client_company_website'] ?? "");

        $this->hidden_identity = $data['hidden_identity'] ?? ($this->hidden_identity ?? 1);
        $this->is_featured = 0;
        if (is_null($this->step))
            $this->step = 1;
        if ($this->step < 2)
            $this->step = 2;

        $this->save();

        return $this;
    }

    public static function checkSoftware($id, $current_userId): Model|Builder|null
    {
        return Software::where('is_active', true)
            ->where('_id', $id)
            ->where('user_id', '!=', $current_userId)
            ->first(['id', 'name', 'tagline', 'slug', 'logo', 'total_reviews', 'average', 'categories']);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Reviewer::class, 'reviewer_id');
    }
}
