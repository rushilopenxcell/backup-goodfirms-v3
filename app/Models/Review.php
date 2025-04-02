<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use JsonException;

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
            get: static fn($value, $attributes) => (isset($attributes['user_id']) && $attributes['user_id'] > 0) ? asset_url((!empty($value) && $value !== 'default.jpg') ? 'profile/thumb/' . rawurlencode($value) : 'assets/img/default-reviewer.svg', true) : asset_url((!empty($value) && $value !== 'default.jpg') ? $attributes['company_profile_id'] . '/reviews/' . rawurlencode($value) : 'assets/img/default-reviewer.svg', true),
        );
    }

    public function categories(): BelongsToMany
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

    public function reviewReminderLog(): Model|ReviewReminderLog|null
    {
        return ReviewReminderLog::where('review_id', $this->id) ->first();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }

    public static function getListingCompanyReviews(array $companyProfileIds = [])
    {
        $reviewsData = [];
        $companyReviews = self::select([
                            'company_profile_id',
                            'hidden_identity',
                            'client_name',
                            'client_company_name',
                            'position',
                            'conclusion',
                            'strength'
                        ])
                        ->where('publish_status', 1)
                        ->whereIn('company_profile_id', $companyProfileIds)
                        ->orderBy('video')
                        ->orderBy('youtube_video_id')
                        ->orderByDesc('id')
                        ->get();

        $companyReviews = $companyReviews->groupBy('company_profile_id');

        foreach ($companyReviews as $companyId => $reviews) {
            $reviewsData[$companyId]['items'] = $reviews->take(5)->map(function ($item) {
                $clientInfo = match($item['hidden_identity']) {
                    0, 1 => $item['client_name'] . ((!empty($item['position']) ? ', ' . $item['position'] : '') . (!empty($item['client_company_name']) && !strripos($item['position'], ' at ') ? ' at ' . $item['client_company_name'] : '')),
                    2 => $item['client_name'],
                    3 => (!empty($item['position']) ? $item['position'] : '') . (!empty($item['client_company_name']) && !strripos($item['position'], ' at ') ? ' at ' . $item['client_company_name'] : ''),
                    default => 'Anonymous',
                };
                return [
                    'conclusion' => trim(strip_tags($item->conclusion)),
                    'client_info' => $clientInfo
                ];
            })->toArray();
        }

        $companyReviews = $companyReviews->sortBy('strength');

        foreach ($companyReviews as $companyId => $reviews) {
            $iteration = 0;
            $reviews = $reviews->take(5);

            foreach($reviews as $review) {
                if($review->strength) {

                    try {
                        $reviewStrength = json_decode($review->strength, true, 512, JSON_THROW_ON_ERROR);
                    } catch (JsonException) {
                        $reviewStrength = [];
                    }

                    if(!empty($reviewStrength) && is_array($reviewStrength)) {
                        foreach($reviewStrength as $strength) {
                            $reviewsData[$companyId]['strength'][] = trim(strip_tags($strength));
                            $iteration++;
                        }
                    } else {
                        $reviewsData[$companyId]['strength'][] = trim(strip_tags($review->strength));
                        $iteration += 2;
                    }

                    if($iteration >= 5) {
                        break;
                    }
                }
            }
        }

        return $reviewsData;
    }

    public static function getLatestCompanyReviews(): array
    {
        $latestCompanyProfileIds = DB::table('reviews')
            ->select('company_profile_id', DB::raw('MAX(publish_date) as latest_publish_date'))
            ->where('publish_status', 1)
            ->where('hidden_identity', '!=', 4)
            ->groupBy('company_profile_id')
            ->orderByDesc('latest_publish_date')
            ->limit(9)
            ->pluck('company_profile_id')
            ->toArray();

        $companies = self::whereIn('company_profile_id', $latestCompanyProfileIds)
            ->where('publish_status', 1)
            ->where('hidden_identity', '!=', 4)
            ->whereIn(DB::raw('CONCAT(company_profile_id, "-", publish_date)'), function ($query) {
                $query->select(DB::raw('CONCAT(company_profile_id, "-", MAX(publish_date))'))
                    ->from('reviews')
                    ->where('publish_status', 1)
                    ->where('hidden_identity', '!=', 4)
                    ->groupBy('company_profile_id');
            })
            ->with('company:id,company_name,slug,company_pic')
            ->orderByDesc('publish_date')
            ->get([
                'id',
                'company_profile_id',
                'hidden_identity',
                'client_name',
                'client_company_name',
                'client_img',
                'position',
                'conclusion',
                'user_id',
                'overall'
            ]);

        return $companies->map(function ($item) {

            if(isset($item->company)) {
                $item->company->profile_url = route('company.profile', ['slug' => $item->company->slug]);
                $item->company->listing_logo = $item->company->listing_logo;
                $item->company = $item->company->only(['id', 'slug', 'company_name','profile_url','listing_logo']);
                return $item->toArray();
            }

            return null;

        })->filter()->toArray();

    }
}
