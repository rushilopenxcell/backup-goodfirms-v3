<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
            get: fn($value, $attributes) => ($value == '') ? asset_url('assets/img/default-reviewer.svg', true) : asset_url($attributes['company_profile_id'] . '/reviews/' . rawurlencode($value), true),
        );
    }

    function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'review_details')->withTimestamps();
    }

    public static function checkCompany($id, $current_userId): Model|Builder|null
    {
        return CompanyProfile::where([
            'is_active' => true,
            'id' => $id
        ])
            ->where('user_id', '!=', $current_userId)
            ->first(['id', 'company_name', 'tagline', 'slug', 'company_pic', 'total_reviews', 'final_average_rating']);
    }

    public function addOrUpdate(array $data, $user = null, $company = null)
    {
        $this->reviewer_id = $this->reviewer_id ?? ($user->id ?? 0);
        $this->project_name = $data['project_name'] ?? ($this->project_name ?? "");
        $this->cost = $data['cost'] ?? ($this->cost ?? "");
        $this->industry_id = $data['industry_id'] ?? ($this->industry_id ?? "");
        $this->project_status = strip_tags($data['project_status'] ?? ($this->project_status ?? ""));
        $this->project_summary = strip_tags($data['project_summary'] ?? ($this->project_summary ?? ""));
        $this->publish_status = 0;

        if (isset($data['category_id']) && is_array($data['category_id']))
            $this->categories()->sync($data['category_id']);

        $this->category_id = $this->category_id ?? ($data['category_id'][0] ?? 0);

        $this->company_profile_id = $company->id ?? ($this->company_profile_id ?? 0);
        $this->conclusion = strip_tags($data['conclusion'] ?? ($this->conclusion ?? ""));
        $this->feedback_summary = strip_tags($data['feedback_summary'] ?? ($this->feedback_summary ?? ""));
        $this->strength = strip_tags($data['strength'] ?? ($this->strength ?? ""));
        $this->weakness = strip_tags($data['weakness'] ?? ($this->weakness ?? ""));
        $this->quality = $data['quality'] ?? ($this->quality ?? 0);
        $this->ability = $data['ability'] ?? ($this->ability ?? 0);
        $this->reliability = $data['reliability'] ?? ($this->reliability ?? 0);
        $this->overall = $data['overall'] ?? ($this->overall ?? 0);

        $this->client_name = ($data['client_name'] ?? $this->client_name) ?? ($user->name ?? "");
        $this->client_email = ($data['client_email'] ?? $this->client_email) ?? ($user->email ?? "");
        $this->client_company_name = ($data['client_company_name'] ?? $this->client_company_name) ?? ($user->company_name ?? "");
        $this->position = ($data['position'] ?? $this->position) ?? ($user->position ?? "");
        $this->location = ($data['location'] ?? $this->location) ?? ($user->location ?? "");
        $this->client_profile_link = ($data['client_profile_link'] ?? $this->client_profile_link) ?? str_contains($user->public_url, 'linkedin') ? $user->public_url : "";
        $this->client_company_website = ($data['client_company_website'] ?? $this->client_company_website) ?? ($data['client_company_website'] ?? "");

        $this->hidden_identity = $data['hidden_identity'] ?? ($this->hidden_identity ?? 1);

        if (is_null($this->step))
            $this->step = 1;
        if ($this->step < 2)
            $this->step = 2;

        $this->save();
    }
}
