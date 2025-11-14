<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use JsonException;

class CompanyDetailProfile extends App
{
    protected $table = 'company_profiles';

    /**
     * Get company's full profile picture url.
     * @return Attribute
     */
    protected function companyPic(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => ($value === 'service.png' || $value === '') ? asset_url('services/service.png', true) : asset_url('services/medium/' . rawurlencode($value), true),
        );
    }

    protected function website(): Attribute
    {
        return Attribute::make(
            get: static function ($website, $attributes) {

                if((isset($attributes['sponsor_type']) && $attributes['sponsor_type'] > 0) && (!empty($website) && empty(parse_url($website, PHP_URL_QUERY)))) {
                    return $website . '?utm_source=Goodfirms&utm_medium=referral';
                }

                return $website;
            }
        );
    }

    protected function finalAverageRating(): Attribute
    {
        return Attribute::make(
            get: static function ($value) {
                $truncated_float = floor($value * pow(10, 1)) / pow(10, 1);
                return (float) Number::format( $truncated_float,1);
            }
        );
    }
    protected function isVerified(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return (isset($attributes['sponsor_type']) && $attributes['sponsor_type'] > 0) || (isset($attributes['is_sponsered']) && $attributes['is_sponsered'] === 1) || (isset($attributes['total_reviews']) && $attributes['total_reviews'] >= 3);
            }
        )->shouldCache();
    }

    protected function writeReview(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => isUserLoggedIn() ? route('company.review.add', ['companyId' => $attributes['id']]) : route('writeReview', ['id' => $attributes['id']]),
        );
    }

    protected function companySummary(): Attribute
    {
        return Attribute::make(
            get: static fn($companySummary) => get_short_company_summary($companySummary)
        );
    }

    protected function shortSummary(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {

                if (empty($attributes['company_summary'])) {
                    return '';
                }

                // Decode HTML entities and remove extra whitespace
                $text = html_entity_decode(strip_tags($attributes['company_summary']));
                $text = preg_replace('/\s+/', ' ', $text);

                // Split text into sentences
                $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

                $shortDesc = '';
                $wordCount = 0;

                foreach ($sentences as $sentence) {
                    $sentenceWords = str_word_count($sentence);
                    if ($wordCount + $sentenceWords <= 70) {
                        $shortDesc .= $sentence . ' ';
                        $wordCount += $sentenceWords;
                    } else {
                        // Stop at last complete sentence without exceeding limit
                        break;
                    }
                }

                return $shortDesc;

            }
        );
    }

    protected function isReadMoreSummary(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => is_read_more_company_summary($attributes['company_summary'])
        );
    }

    protected function isReviewTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return ((isset($attributes['total_reviews']) && $attributes['total_reviews'] > 0)) ? $attributes['total_reviews'] : false;
            }
        );
    }

    protected function isPortfolioTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return (isset($attributes['total_portfolio']) && $attributes['total_portfolio'] > 0);
            }
        );
    }

    protected function isProMember(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                $isPro = CompanyPro::where('company_profile_id', $attributes['id'])->exists();
                if($attributes['sponsor_type'] > 0) {
                    $isPro = true;
                }

                return $isPro;
            }
        )->shouldCache();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'company_profile_id')->where('publish_status', 1);
    }

    public function text_reviews(): HasMany
    {
        return $this->reviews()->whereNull('video')->whereNull('youtube_video_id');
    }

    public function featured_review(): Model|HasMany|null
    {
        return $this->text_reviews()->where('is_featured', 1);
    }

    public function non_featured_reviews(): HasMany
    {
        return $this->reviews()->where('is_featured', 0);
    }

    protected function reviewStrengthWeakness(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return self::getReviewStrengthWeakness($attributes['id']);
            }
        )->shouldCache();
    }

    protected function certificates(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyCertificate::getCompanyCertificates(new CompanyProfile($attributes));
            }
        );
    }

    protected function partnerships(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyPartnership::getCompanyPartnerships(new CompanyProfile($attributes));
            }
        );
    }

    protected function locations(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return Location::getCompanyDetailLocations(new CompanyProfile($attributes));
            }
        );
    }

    protected function newKeyClients(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                $keyClients = [];
                if (!empty($attributes['new_key_clients'])) {

                    try {
                        $decodedClients = json_decode($attributes['new_key_clients'], true, 512, JSON_THROW_ON_ERROR) ?? [];
                        $keyClients = array_map(
                            static fn($item) => $item['value'],
                            array_filter($decodedClients, static fn($item) => !empty($item['value']))
                        );
                    } catch (JsonException) {
                    }
                }

                return collect($keyClients);
            }
        );
    }

    protected static function serviceFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getServiceGraphData($attributes['id']);
            }
        );
    }

    protected function industryFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyIndustry::getCompanyIndustryFocus(new CompanyProfile($attributes));
            }
        );
    }

    protected function clientFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyClient::getCompanyClients(new CompanyProfile($attributes));
            }
        );
    }

    protected function portfolio(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getCompanyPortfolioAndAnalytics($attributes['id']);
            }
        )->shouldCache();
    }

    protected function interview(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getInterview($attributes['id']);
            }
        )->shouldCache();
    }

    protected function resources(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getResources($attributes['id']);
            }
        )->shouldCache();
    }

    protected function latestReviewCount(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return Review::where('company_profile_id', $attributes['id'])
                    ->where('publish_status', 1)
                    ->where('created', '>=', Carbon::now()->subMonths(6)->startOfDay())
                    ->count();
            }
        )->shouldCache();
    }

    protected function proMemberLatestReviewCount(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return Review::where('company_profile_id', $attributes['id'])
                    ->where('publish_status', 1)
                    ->where('created', '>=', Carbon::now()->subYear()->startOfDay())
                    ->count();
            }
        )->shouldCache();
    }

    protected function whatUsersSay(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return Review::where('company_profile_id', $attributes['id'])
                    ->where('publish_status', 1)
                    ->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id')
                    ->limit(5)
                    ->get();
            }
        )->shouldCache();
    }

    public static function getServiceGraphData(int $companyId = 0): Collection
    {
        $serviceFoci = [];
        $userFoci = UsersFocus::select([
                'categories.id',
                'categories.name',
                'users_foci.percentage'
            ])
            ->where('users_foci.company_profile_id', $companyId)
            ->where('users_foci.category_id','!=', 4)
            ->where('users_foci.is_parent', 1)
            ->leftJoin('categories', 'categories.id', '=', 'category_id')
            ->orderByDesc('users_foci.percentage')
            ->get();
        if($userFoci->isNotEmpty()) {
            $serviceFoci = $userFoci->map(function ($item, $key) {
                $item['color'] = config('colors.' . $key, '#A58757');
                //$item['url'] = 'javascript:';
                return $item;
            })->toArray();
            $serviceFoci = Arr::keyBy($serviceFoci, 'id');

            $foci = UsersFocus::select([
                    'foci.id',
                    'users_foci.category_id',
                    'foci.name',
                    'users_foci.percentage'
                ])->where('users_foci.company_profile_id', $companyId)
                ->where('users_foci.is_parent', 0)
                ->where('users_foci.category_id','!=', 4)
                ->where('users_foci.parent_focus_id', 0)
                ->leftJoin('foci', 'foci.id', '=', 'focus_id')
                ->get();

            if($foci->isNotEmpty()) {

                $categoryFoci = $foci->mapToGroups(static function ($item) {
                    return [$item['category_id'] => $item];
                })->except([]);

                foreach ($categoryFoci as $categoryId => $fociGroup) {
                    foreach ($fociGroup as $index => $focus) {
                        if(array_key_exists($categoryId, $serviceFoci)) {
                            $focus['color'] = config('colors.' . $index, '#A58757');
                            //$focus['url'] = 'javascript:';
                            $serviceFoci[$categoryId]['foci'][$index] = $focus->toArray();
                            unset($serviceFoci[$categoryId]['foci'][$index]['category_id']);
                            collect($serviceFoci[$categoryId]['foci'][$index]);
                        }
                    }
                }
            }
        }

        return collect($serviceFoci);
    }

    public static function getInterview(int $companyId = 0): Interview|null
    {
        return Interview::where('company_profile_id', $companyId)
            ->where('is_active', 1)
            ->first();
    }

    public static function getResources(int $companyId = 0): \Illuminate\Database\Eloquent\Collection
    {
        return Resource::where('company_id', $companyId)
            ->where('platform', 1)
            ->where('is_published', true)
            ->get();
    }

    public static function getCompanyPortfolioAndAnalytics(int $companyId = 0): Collection
    {
        $response = collect();
        $companyPortfolio = CompanyPortfolio::where('company_profile_id', $companyId)
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id', 'desc')
            ->with('portfolio_images')
            ->get();

        $response->put('companyPortfolio', $companyPortfolio);
        $response->put('projectAnalytics', self::getCompanyPortfolioAnalytics($companyPortfolio));

        return $response;
    }

    protected static function getCompanyPortfolioAnalytics(Collection $companyPortfolio): array
    {
        $projectAnalytics = [];

        if($companyPortfolio->isNotEmpty()) {

            $projectAnalyticsByGroups = [];
            $notDisclosed = $onGoing = $weeks1To25 = $weeks25To50 = $weeks50To100 = $weeks100plus = 0;
            $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();

            foreach ($companyPortfolio as $portfolio) {

                if(isset($projectAnalyticsByGroups['industry'][$portfolio['industry']])) {
                    $projectAnalyticsByGroups['industry'][$portfolio['industry']] += 1;
                }
                else {
                    $projectAnalyticsByGroups['industry'][$portfolio['industry']] = 1;
                }

                if(isset($projectAnalyticsByGroups['cost'][$portfolio['cost']])) {
                    $projectAnalyticsByGroups['cost'][$portfolio['cost']] += 1;
                }
                else {
                    $projectAnalyticsByGroups['cost'][$portfolio['cost']] = 1;
                }

                $timeLine = $portfolio['time_line'];
                match (true) {
                    $timeLine === 0 => $onGoing++,
                    $timeLine === '100+' => $weeks100plus++,
                    is_numeric($timeLine) && $timeLine > 0 && $timeLine <= 25 => $weeks1To25++,
                    is_numeric($timeLine) && $timeLine > 25 && $timeLine <= 50 => $weeks25To50++,
                    is_numeric($timeLine) && $timeLine > 50 && $timeLine <= 100 => $weeks50To100++,
                    default => $notDisclosed++
                };
            }

            foreach ($projectAnalyticsByGroups as $pkey => $innerGroups)
            {
                if($pkey === 'industry')
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = [
                            'name' => $industries[$groupKeyId],
                            'percentage' => $percentage,
                            'color' => config('colors.' . $colorIndex, '#A58757')
                        ];
                        $colorIndex++;
                    }
                }
                else
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = [
                            'name' => $groupKeyId,
                            'percentage' => $percentage,
                            'color' => config('colors.' . $colorIndex, '#A58757')
                        ];
                        $colorIndex++;
                    }
                }
            }

            if($notDisclosed > 0) {
                $percentage = ($notDisclosed * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Not Disclosed', 'percentage' => $percentage, 'color' => config('colors.1', '#A58757')];
            }
            if($onGoing > 0) {
                $percentage = ($onGoing * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Ongoing', 'percentage' => $percentage, 'color' => config('colors.2', '#967B52')];
            }
            if($weeks1To25 > 0) {
                $percentage = ($weeks1To25 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '1 to 25 Weeks', 'percentage' => $percentage, 'color' => config('colors.3', '#866F4C')];
            }
            if($weeks25To50 > 0) {
                $percentage = ($weeks25To50 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '26 to 50 Weeks', 'percentage' => $percentage, 'color' => config('colors.4', '#766346')];
            }
            if($weeks50To100 > 0) {
                $percentage = ($weeks50To100 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '51 to 100 Weeks', 'percentage' => $percentage, 'color' => config('colors.5', '#665640')];
            }
            if($weeks100plus > 0) {
                $percentage = ($weeks100plus * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '100+ Weeks', 'percentage' => $percentage, 'color' => config('colors.6', '#564A3A')];
            }
        }

        return $projectAnalytics;
    }

    protected static function getReviewStrengthWeakness(int $companyId = 0): Collection
    {
        $reviews = Review::where('company_profile_id', $companyId)
            ->where('publish_status', 1)
            ->orderByDesc('strength')
            ->orderByDesc('weakness')
            ->get(['strength', 'weakness']);

        $strength = $weakness = [];
        $strengthCount = $weaknessCount = 0;

        foreach ($reviews as $review) {
            // Process strengths
            if ($strengthCount < 3 && $review->strength) {
                $strengths = self::processReviewStrengthWeaknessField($review->strength);
                foreach ($strengths as $item) {
                    if ($strengthCount < 3) {
                        $strength[] = $item;
                        $strengthCount++;
                    } else {
                        break;
                    }
                }
            }

            // Process weaknesses
            if ($weaknessCount < 3 && $review->weakness) {
                $weaknesses = self::processReviewStrengthWeaknessField($review->weakness);
                foreach ($weaknesses as $item) {
                    if ($weaknessCount < 3) {
                        $weakness[] = $item;
                        $weaknessCount++;
                    } else {
                        break;
                    }
                }
            }

            // Break early if limits are reached
            if ($strengthCount >= 3 && $weaknessCount >= 3) {
                break;
            }
        }

        return collect([
            'strength' => !empty($strength) ? collect($strength) : null,
            'weakness' => !empty($weakness) ? collect($weakness) : null,
        ])->filter();
    }

    /**
     * Helper function to process a review field, decoding JSON and cleaning HTML tags.
     */
    protected static function processReviewStrengthWeaknessField(string $field): array
    {
        try {
            $decoded = json_decode($field, true, 512, JSON_THROW_ON_ERROR);
            $items = is_array($decoded) ? $decoded : [$field];
        } catch (JsonException) {
            $items = [$field];
        }

        return array_map('strip_tags', $items);
    }
}
