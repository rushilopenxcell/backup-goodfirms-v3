<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\CompanyRecommendation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Validation\ValidationException;

class RecommendationController extends Controller
{
    public function index(): View|Factory|Application
    {
        return view('recommendation.index');
    }

    /**
     * Reset the given user's password.
     *
     * @param Request $request
     * @return RedirectResponse|JsonResponse
     * @throws ValidationException
     */
    public function enquiry(Request $request): JsonResponse|RedirectResponse
    {
        $this->validator($request->all())->validate();
        $this->create($request->all());
        return redirect()->route('companyRecommendationSuccess');
    }

    public function thankYou(): Factory|View|Application
    {
        return view('recommendation.thank-you');
    }

    /**
     * Get a validator for an incoming company recommendation enquiry request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data): \Illuminate\Contracts\Validation\Validator
    {
        return Validator::make($data, $this->rules());
    }

    /**
     * Get the company recommendation enquiry validation rules.
     *
     * @return array
     */
    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_name' => 'max:255',
            'job_title' => 'max:255',
            'email' => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i|max:255',
            'phone_number' => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i|min:5|max:15',
            'category_id' => 'required',
            'budget' => 'required'
        ];
    }

    /**
     * Create a new company recommendation instance after a valid enquiry.
     *
     * @param  array  $data
     * @return Builder|Model
     */
    protected function create(array $data): Builder|Model
    {
        return CompanyRecommendation::create($data);
    }
}
