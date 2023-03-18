<?php

namespace App\Http\Requests;

use App\Rules\ResearchSubscriptionLimit;
use Illuminate\Foundation\Http\FormRequest;

class ResearchSubscription extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                'unique:research_subscriptions',
                new ResearchSubscriptionLimit()
            ]
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'The :attribute has already been subscribed to.'
        ];
    }
}
