<?php

namespace App\Rules;

use App\Models\ResearchSubscription;
use Illuminate\Contracts\Validation\Rule;

class ResearchSubscriptionLimit implements Rule
{
    private int $limit = 5;

    /**
     * Create a new rule instance.
     *
     * @param int $limit
     */
    public function __construct($limit = 5)
    {
        $this->limit = $limit;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $total = ResearchSubscription::where('ip_address', request()->ip())->count();

        return ($total >= $this->limit) ? false : true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return trans('validation.research_subscription_limit');
    }
}
