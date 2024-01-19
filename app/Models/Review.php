<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Review
 * @package App\Models
 *
 * @property string project_name
 * @property string cost
 * @property int industry_id
 * @property boolean project_status
 * @property string project_summary
 * @property int reviewer_id
 * @property int user_id
 * @property int company_profile_id
 * @property string client_name
 * @property int category_id
 * @property string conclusion
 * @property string feedback_summary
 * @property string strength
 * @property string weakness
 * @property double quality
 * @property double reliability
 * @property double ability
 * @property double overall
 * @property string hidden_identity
 * @property string client_company_name
 * @property string client_company_website
 * @property string position
 * @property string location
 * @property string client_email
 * @property string client_profile_link
 * @property boolean publish_status
 * @property int step
 */
class Review extends App
{
    /**
     * Get the user's profile picture.
     *
     * @return Attribute
     */
    protected function clientImg(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => (isset($attributes['user_id']) && $attributes['user_id'] > 0) ? asset_url((!empty($value) && $value !== 'default.jpg') ? 'profile/thumb/' . rawurlencode($value) : 'assets/img/default-reviewer.svg', true) : asset_url((!empty($value) && $value !== 'default.jpg') ? $attributes['company_profile_id'] . '/reviews/' . rawurlencode($value) : 'assets/img/default-reviewer.svg', true),
        );
    }

    function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'review_details')->withTimestamps();
    }

    public static function checkCompany($id, $current_userId): Model|Builder|null
    {
        return CompanyProfile::where('is_active', true)->where([
            'id' => $id
        ])->where('user_id', '!=', $current_userId)
            ->first(['id', 'company_name', 'tagline', 'slug', 'company_pic', 'total_reviews', 'final_average_rating']);
    }



    public function addOrUpdate(array $data, $user = null, $company = null)
    {
        dd($data);
        //$this->reviewer_id = $this->reviewer_id ?? ($user->id ?? 0);
        $this->user_id = $this->user_id ?? ($user->id ?? 0); //ReviewerMerge
        $this->project_name = array_key_exists('project_name', $data)? $data['project_name'] : ($this->project_name ?? "");
        $this->cost = array_key_exists('cost', $data)? $data['cost'] : ($this->cost ?? "");
        $this->industry_id = array_key_exists('industry_id', $data)? $data['industry_id'] : ($this->industry_id ?? "");
        $this->project_status = strip_tags(array_key_exists('project_status', $data)? $data['project_status'] : ($this->project_status ?? ""));
        $this->project_summary = strip_tags(array_key_exists('project_summary', $data)? $data['project_summary'] : ($this->project_summary ?? ""));
        $this->publish_status = 0;

        if (isset($data['category_id']) && is_array($data['category_id']))
            $this->categories()->sync($data['category_id']);

        $this->category_id = $data['category_id'][0] ?? ($this->category_id ?? 1);

        $this->company_profile_id = $company->id ?? ($this->company_profile_id ?? 0);
        $this->conclusion = strip_tags(array_key_exists('conclusion', $data)? $data['conclusion'] : ($this->conclusion ?? ""));
        $this->feedback_summary = strip_tags(array_key_exists('feedback_summary', $data)? $data['feedback_summary'] : ($this->feedback_summary ?? ""));
        $this->strength = strip_tags(array_key_exists('strength', $data)? $data['strength'] : ($this->strength ?? ""));
        $this->weakness = strip_tags(array_key_exists('weakness', $data)? $data['weakness'] : ($this->weakness ?? ""));
        $this->quality = array_key_exists('quality', $data)? $data['quality'] : ($this->quality ?? 0);
        $this->ability = array_key_exists('ability', $data)? $data['ability'] : ($this->ability ?? 0);
        $this->reliability = array_key_exists('reliability', $data)? $data['reliability'] : ($this->reliability ?? 0);

        $this->overall = array_key_exists('overall', $data)? $data['overall'] : ($this->overall ?? 0);

        $this->client_name = (array_key_exists('client_name', $data)? $data['client_name'] : $this->client_name) ?? ($user->name ?? "");
        $this->client_email = (array_key_exists('client_email', $data)? $data['client_email'] : $this->client_email) ?? ($user->email ?? "");
        $this->client_company_name = (array_key_exists('client_company_name', $data)? $data['client_company_name'] : $this->client_company_name) ?? ($user->company_name ?? "");
        $this->position = (array_key_exists('position', $data)? $data['position'] : $this->position) ?? ($user->position ?? "");
        $this->location = (array_key_exists('location', $data)? $data['location'] : $this->location) ?? ($user->location ?? "");
        $this->client_profile_link = (array_key_exists('client_profile_link', $data)? $data['client_profile_link'] : $this->client_profile_link) ?? str_contains($user->public_url, 'linkedin') ? $user->public_url : "";
        $this->client_company_website = (array_key_exists('client_company_website', $data)? $data['client_company_website'] : $this->client_company_website) ?? ($data['client_company_website'] ?? "");
        $this->client_img = $user->getRawOriginal('profile_pic') ?? '';
        $this->hidden_identity = array_key_exists('hidden_identity', $data)? $data['hidden_identity'] : ($this->hidden_identity ?? 1);

        //save user details if empty
        if (!isset($this->step))
            $this->step = 1;
        else if ($this->step < 2)
            $this->step = 2;

        $this->save();

    }

    function reviewReminderLog(): Model|ReviewReminderLog|null
    {
        return ReviewReminderLog::where('review_id', $this->id) ->first();
    }

    function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }
}
