<?php

namespace App\Http\Requests;

use App\Rules\ResearchSubscriptionLimit;
use Illuminate\Foundation\Http\FormRequest;

class ResearchDownload extends FormRequest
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
            'file' => [
                'required'
            ],
            'resource_id' => [
                'required'
            ],
            'email' => [
                'required',
                'email'
            ]
        ];
    }
}
