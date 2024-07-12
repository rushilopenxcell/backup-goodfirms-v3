<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\BSON\ObjectId;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\HybridRelations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class Software
 * @package App\Models
 * @property SoftwareUrl softwareUrl
 *
 * @property string user_id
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
 * @property integer|double ease_of_use
 * @property integer|double features_functionality
 * @property integer|double customer_support
 * @property integer|double overall
 * @property string client_img
 * @property string client_name
 * @property string client_email
 * @property string client_company_name
 * @property string client_company_website
 * @property string client_profile_link
 * @property string position
 * @property string location
 * @property int hidden_identity
 * @property bool is_abandoned
 * @property int step
 * @property int submitted_by
 */
class SoftwareReview extends MongoApp
{
    use HybridRelations;

    protected $collection = 'software-reviews';

    public $timestamps = false;

    protected static function boot(): void
    {
        parent::boot();

        static::saving(static function ($model) {
            $model->created = strtotime(date("Y-m-d H:i:s"));
            $model->updated = strtotime(date("Y-m-d H:i:s"));
        });
    }

    protected function reviewerInfo(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {

                if(isset($attributes['hidden_identity'])) {
                    return match ($attributes['hidden_identity']) {
                        0, 1, '0', '1' => $attributes['client_name'] . ((!empty($attributes['position']) ? ', ' . $attributes['position'] : '') . (!empty($attributes['client_company_name']) && !strripos($attributes['position'], ' at ') ? ' at ' . $attributes['client_company_name'] : '')),
                        2, '2' => $attributes['client_name'],
                        3, '3' => (!empty($attributes['position']) ? $attributes['position'] : '') . (!empty($attributes['client_company_name']) && !strripos($attributes['position'], ' at ') ? ' at ' . $attributes['client_company_name'] : ''),
                        default => 'Anonymous',
                    };
                }

                return $attributes['client_name'] . ((!empty($attributes['position']) ? ', ' . $attributes['position'] : '') . (!empty($attributes['client_company_name']) && !strripos($attributes['position'], ' at ') ? ' at ' . $attributes['client_company_name'] : ''));
            }
        );
    }

    protected function reviewerName(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                if(isset($attributes['hidden_identity'])) {
                    return match ($attributes['hidden_identity']) {
                        0, 1, 2, '0', '1', '2' => !empty($attributes['client_name']) ? $attributes['client_name'] : 'Anonymous',
                        default => 'Anonymous'
                    };
                }

                return !empty($attributes['client_name']) ? $attributes['client_name'] : 'Anonymous';
            }
        );
    }

    protected function reviewerProfileImage(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                if(isset($attributes['hidden_identity'])) {
                    if($attributes['hidden_identity'] <= 2 && (!empty($attributes['client_img']) && $attributes['client_img'] !== 'default.jpg')) {
                        if(!empty($attributes['user_id'])) {
                            $reviewerImage = asset_url('profile/thumb/' . rawurlencode($attributes['client_img']), true);
                        } else {
                            $reviewerImage = asset_url('software/reviews/' . rawurlencode($attributes['client_img']), true);
                        }

                        return $reviewerImage;
                    }

                    return asset_url('assets/img/default-reviewer.svg');
                }

                if(!empty($attributes['client_img']) && $attributes['client_img'] !== 'default.jpg') {
                    if (!empty($attributes['user_id'])) {
                        $reviewerImage = asset_url('profile/thumb/' . rawurlencode($attributes['client_img']), true);
                    } else {
                        $reviewerImage = asset_url('software/reviews/' . rawurlencode($attributes['client_img']), true);
                    }

                    return $reviewerImage;
                }

                return asset_url('assets/img/default-reviewer.svg');
            }
        );
    }

    public function addOrUpdate(array $data, $user = null, $software = null): static
    {
        $this->user_id = $this->user_id ?? (string) $user->id;
        $this->features = array_key_exists('category_id', $data) ? ['category' => $data['category_id']] : ($this->features ?? []);
        $this->use_in_time = array_key_exists('use_in_time', $data) ? $data['use_in_time'] : ($this->use_in_time ?? "");
        $this->use_time_format = array_key_exists('use_time_format', $data) ? $data['use_time_format'] : ($this->use_time_format ?? "");
        $this->frequent_use = array_key_exists('frequent_use', $data) ? $data['frequent_use'] : ($this->frequent_use ?? "");
        $this->software_pricing = array_key_exists('software_pricing', $data) ? $data['software_pricing'] : ($this->software_pricing ?? "");
        $this->is_integrated = array_key_exists('is_integrated', $data) ? $data['is_integrated'] : ($this->is_integrated ?? "");
        $this->switched_from = $data['switched_from'] ?? ($this->switched_from ?? "");

        if ($this->is_integrated === 'yes') {
            $this->integrate_software = $data['integrate_software'] ?? ($this->integrate_software ?? []);
        }
        else {
            $this->integrate_software = $data['integrate_software'] ?? [];
        }

        if ($this->switched_from === 'yes') {
            $this->used_software = $data['used_software'] ?? ($this->used_software ?? []);
        }
        else {
            $this->used_software = $data['used_software'] ?? [];
        }

        $this->is_active = 0;
        $this->software_id = $this->software_id ?? new ObjectId($software->_id ?? "");
        $this->str_software_id = ($this->str_software_id ?? (string) $software->_id) ?? "";
        $this->software_name = ($this->software_name ?? $software->name) ?? "";
        $this->software_slug = ($this->software_slug ?? $software->slug) ?? "";

        $this->reason = array_key_exists('reason', $data) ? $data['reason'] : ($this->reason ?? "");
        $this->response = array_key_exists('response', $data) ? $data['response'] : ($this->response ?? "");
        $this->response_date = array_key_exists('response_date', $data) ? $data['response_date'] : ($this->response_date ?? "");
        $this->submitted_by = 1;  // 1 => reviewer, 2 => company/software, 3 => admin

        $this->title = array_key_exists('title', $data) ? $data['title'] : ($this->title ?? "");
        $this->summary = array_key_exists('summary', $data) ? $data['summary'] : ($this->summary ?? "");
        $this->strength = array_key_exists('strength', $data) ? $data['strength'] : ($this->strength ?? "");
        $this->weakness = array_key_exists('weakness', $data) ? $data['weakness'] : ($this->weakness ?? "");
        $this->ease_of_use = array_key_exists('ease_of_use', $data) ? $data['ease_of_use'] : ($this->ease_of_use ?? 0);
        $this->features_functionality = array_key_exists('features_functionality', $data) ? $data['features_functionality'] : ($this->features_functionality ?? 0);
        $this->customer_support = array_key_exists('customer_support', $data) ? $data['customer_support'] : ($this->customer_support ?? 0);
        $this->overall = array_key_exists('overall', $data) ? $data['overall'] : ($this->overall ?? 0);

        $this->client_name = (array_key_exists('client_name', $data) ? $data['client_name'] : $this->client_name) ?? ($user->name ?? "");
        $this->client_email = (array_key_exists('client_email', $data) ? $data['client_email'] : $this->client_email) ?? ($user->email ?? "");
        $this->client_company_name = (array_key_exists('client_company_name', $data) ? $data['client_company_name'] : $this->client_company_name) ?? ($user->company_name ?? "");
        $this->position = (array_key_exists('position', $data) ? $data['position'] : $this->position) ?? ($user->position ?? "");
        $this->location = (array_key_exists('location', $data) ? $data['location'] : $this->location) ?? ($user->location ?? "");
        $this->client_profile_link = (array_key_exists('client_profile_link', $data) ? $data['client_profile_link'] : $this->client_profile_link) ?? str_contains($user->public_url, 'linkedin') ? $user->public_url : "";
        $this->client_company_website = (array_key_exists('client_company_website', $data) ? $data['client_company_website'] : $this->client_company_website) ?? ($data['client_company_website'] ?? "");
        $this->client_img = $user->getRawOriginal('profile_pic') ?? "";
        $this->hidden_identity = array_key_exists('hidden_identity', $data)? $data['hidden_identity'] : ($this->hidden_identity ?? 1);
        $this->is_featured = 0;
        $this->is_abandoned = false;

        if (is_null($this->step)) {
            $this->step = 1;
        }
        elseif ($this->step < 2) {
            $this->step = 2;
        }

        $this->save();

        return $this;
    }

    public function reviewReminderLog(): Model|Builder|null
    {
        return ReviewReminderLog::where('review_id', $this->_id)->first();
    }

    public static function checkSoftware($id, $current_userId): Model|Builder|null
    {
        return Software::where('is_active', true)->where('_id', $id)->where('user_id', '!=', $current_userId)
            ->first(['id', 'name', 'tagline', 'slug', 'logo', 'total_reviews', 'average', 'categories']);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function getListingReviews(LengthAwarePaginator $softwares): Collection
    {
        $softwareReviews = collect();
        if($softwares->isNotEmpty()) {
            $softwareList = $softwares->items();
            $softwareIdList = Arr::map(data_get($softwareList, '*.id', []), static function ($id) {
                return new ObjectId($id);
            });

            $softwareReviews = self::whereIn('software_id', $softwareIdList)
                ->where('is_active', 1)
                ->where('summary', '!=', '')
                ->orderBy('is_featured', 'DESC')
                ->orderBy('publish_date', 'DESC')
                ->orderBy('youtube_video_id', 'ASC')
                ->orderBy('video', 'ASC')
                ->get();

            $softwareReviews = $softwareReviews->groupBy('software_id');
        }

        return $softwareReviews;
    }
}
