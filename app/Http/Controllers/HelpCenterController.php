<?php

namespace App\Http\Controllers;

use App\Mail\HelpCenter\GeneralContact;
use App\Models\Category;
use App\Models\Country;
use App\Models\RequestClaim;
use App\Models\Software;
use App\Models\HelpCenter;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Mail\SentMessage;
use App\Models\SoftwareCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Validator;
use App\Mail\HelpCenter\ThankYouForReaching;
use App\Mail\HelpCenter\Company\ClaimProfile;
use Illuminate\Contracts\Foundation\Application;
use App\Mail\HelpCenter\Company\ChangeLoginEmail;
use App\Mail\HelpCenter\Reviews\ReviewEditRequest;
use App\Mail\HelpCenter\Company\EditCompanyProfile;
use App\Mail\HelpCenter\Software\EditSoftwareProfile;
use App\Mail\HelpCenter\FeaturedPartners\FeaturedBadge;
use App\Mail\HelpCenter\Reviews\ReviewActivationStatus;
use App\Mail\HelpCenter\Sponsorship\SponsorshipRequest;
use App\Mail\HelpCenter\Company\CompanyActivationStatus;
use App\Mail\HelpCenter\FeaturedPartners\FeaturedGoodbox;
use App\Mail\HelpCenter\Software\SoftwareActivationStatus;
use App\Mail\HelpCenter\Company\ChangeServicesAndOfferings;
use App\Mail\HelpCenter\Sponsorship\UpgradeSponsorshipPlan;
use App\Mail\HelpCenter\FeaturedPartners\RequestCustomBadge;
use App\Mail\HelpCenter\Sponsorship\SponsorshipCancellationRequest;
use App\Mail\HelpCenter\Software\ClaimProfile as ClaimSoftwareProfile;
use App\Mail\HelpCenter\Software\ChangeLoginEmail as ChangeSoftwareLoginEmail;
use App\Mail\HelpCenter\Company\CompanyProfileAccessRequest;
use App\Mail\ThankYouForSponserReaching;

class HelpCenterController extends Controller
{
    public function index(): Factory|View|Application
    {
        $countries = Country::all('iso2', 'short_name')->pluck('short_name', 'iso2')->toArray();
        $country_list = [];

        foreach ($countries as $key => $value) {
            $key = strtolower($key);
            $country_list[$key] = $value;
        }
        return view('help-center.index',compact('country_list'));
    }

    public function view($slug): Factory|View|Application
    {
        $categories = Category::where('is_hide', 0)->pluck('name', 'id')->toArray();
        $softwareCategories = SoftwareCategory::get(array('id', 'name', 'slug'))->pluck('name', 'id')->toArray();

        return view('help-center.form.' . $slug, compact('categories', 'softwareCategories', 'slug'));
    }

    public function save(Request $request): RedirectResponse
    {
        if (empty($request->get('type', '')))
            return redirect()->back()->withInput($request->input());

        $validator = Validator::make(
            $request->all(),
            config('validation.' . $request->get('type') . '.rules'),
            config('validation.' . $request->get('type') . '.message')
        );

        if ($validator->fails())
            return redirect()->back()->withErrors($validator)->withInput($request->input());

        $partialHelpCenterRequest = $request->only(['organization', 'company_profile_id', 'software_id', 'fullName', 'email', 'website', 'phone', 'message', 'type']);

        if (in_array($request->get('type'), ['sponsorship-become-a-sponsor', 'sponsorship-cancellation-request', 'sponsorship-upgrade-request'])) {
            $helpCenterRequest = array_merge($partialHelpCenterRequest, $request->only(['category_id', 'software_category_id', 'plan']));
        }
        else if (in_array($request->get('type'), ['reviews-activation-status', 'listing-claim-profile', 'software-listing-claim-profile', 'listing-activation-status', 'software-listing-activation-status', 'listing-change-username', 'software-listing-change-username'])) {
            $helpCenterRequest = array_merge($partialHelpCenterRequest, $request->only(['linkedin', 'business_email']));
            if ($request->get('type') === 'listing-claim-profile' || $request->get('type') === 'software-listing-claim-profile') {
                $claim = new RequestClaim();
                $claim->type = 'service';
                if($request->get('type') === 'listing-claim-profile')
                {
                    $claim->request_id = $helpCenterRequest['company_profile_id'];
                }
                else
                {
                    $claim->request_id = $helpCenterRequest['software_id'];
                    $claim->type = 'software';
                }
                $claim->firstname = $helpCenterRequest['fullName'];
                $claim->lastname = "";
                $claim->email = $helpCenterRequest['business_email'];
                $claim->user_address = $request->ip();
                $claim->save();
            }

        }
        else if ($request->get('type') === 'company-profile-access-request') {
            $helpCenterRequest = array_merge($partialHelpCenterRequest, $request->only(['goodfirms_profile_url']));
        }
        else if (in_array($request->get('type'), ['listing-edit-profile', 'software-edit-profile', 'change-company-services'])) {

            $profileChanges = $request->get('profile_changes');
             if (!empty($request->get('other', ''))) {

                $profileChanges = array_merge($profileChanges, [$request->get('other')]);
                $profileChanges = array_flip($profileChanges);
                unset($profileChanges['Other']);
                $profileChanges = array_flip($profileChanges);
            }

            $helpCenterRequest = array_merge($partialHelpCenterRequest, ['profile_changes' => $profileChanges]);
        }
        else if ($request->get('type') === 'general-contact-form') {
                $helpCenterRequest = array_merge($partialHelpCenterRequest, $request->only(['company','country']));
        } else {
            $helpCenterRequest = $partialHelpCenterRequest;
        }

        if ($helpCenter = HelpCenter::create($helpCenterRequest)) {
            $sponsorType = CompanyProfile::where('id', $request->get('company_profile_id'))->where('sponsor_type', '>',0)->first();
            if (!empty($sponsorType)){
                $helpCenter->sponsorType = true;
            }
            $response = $this->sendMail($request->get('type'), $helpCenter);
            if ($response) {
                if (empty($request->get('route', '')))
                    return redirect()->route('help-center')->with('success', trans('messages.THANKS_FOR_SUBMITTING_THE_FORM'));
                else
                    return redirect()->route($request->get('route'))->with('success', trans('messages.THANKS_FOR_SUBMITTING_THE_FORM'));
            }
            else
                return redirect()->route('help-center')->with('error', trans('messages.SOMETHING_WENT_WRONG'));
        } else
            return redirect()->route('help-center')->withInput($request->input())->with('error', trans('messages.SOMETHING_WENT_WRONG'));
    }

    public function findCompany(Request $request): JsonResponse
    {
        $search = $request->query('query', '');
        $type = $request->query('type', '');

        $companyProfiles = CompanyProfile::select(['id', 'company_name', 'slug','company_pic'])
            ->where('is_active', 1)
            ->where('company_name', 'LIKE', "{$search}%");


        if(!empty($type))
        {
            if ($type === 'platform')
                $companyProfiles = $companyProfiles->whereHas('user', function($query) {
//                $query->whereIn('user_address', config('global.LOCAL_IP_ADDRESSES', []));
                    $query->where('is_goodfirms_registered', '=', 1);
                });
            else if ($type === 'company-profile-access-request')
                $companyProfiles = $companyProfiles->whereHas('user', function($query) {
//                $query->whereIn('user_address', config('global.LOCAL_IP_ADDRESSES', []));
                    $query->where('is_goodfirms_registered', '=', 0);
                });

        }


        $data['hits'] = $companyProfiles->orderBy('company_name', 'asc')
            ->limit(5)
            ->get()
            ->toArray();

        return response()->json($data);
    }

    public function findAllCompany(Request $request): JsonResponse
    {
        $search = $request->query('query', '');
        $data['hits'] = CompanyProfile::where('company_name', 'LIKE', "{$search}%")
            ->orderBy('company_name', 'asc')
            ->take(5)
            ->get([
                'id',
                'company_name',
                'slug',
                'company_pic'
            ])
            ->toArray();

        return response()->json($data);
    }

    public function findInactiveCompany(Request $request): JsonResponse
    {
        $search = $request->query('query', '');
        $data['hits'] = CompanyProfile::where('company_name', 'LIKE', "{$search}%")
            ->where('is_active', 0)
            ->orderBy('company_name', 'asc')
            ->take(5)
            ->get([
                'id',
                'company_name',
                'slug',
                'company_pic'
            ])
            ->toArray();

        return response()->json($data);
    }
    public function findSoftware(Request $request): JsonResponse
    {
        $search = $request->query('query', '');
        $data['hits'] = Software::where('is_active', true)
            ->where('name', 'LIKE', "{$search}%")
            ->orderBy('name', 'asc')
            ->take(5)
            ->get([
                'name',
                'slug',
                'logo'
            ])
            ->toArray();
        return response()->json($data);
    }

    public function findNoSelfSoftware(Request $request): JsonResponse
    {
        $userIds = User::where('is_goodfirms_registered',  1)
            ->where('type', 'software')
            ->pluck('id');
        $search = $request->query('query', '');
        $data['hits'] = Software::where('is_active', true)
            ->whereIn('user_id', $userIds)
            ->where('name', 'LIKE', "{$search}%")
            ->orderBy('name', 'asc')
            ->take(5)
            ->get([
                'name',
                'slug',
                'logo'
            ])
            ->toArray();
        return response()->json($data);
    }

    public function findAllSoftware(Request $request): JsonResponse
    {
        $search = $request->query('query', '');
        $data['hits'] = Software::where('name', 'LIKE', "{$search}%")
            ->orderBy('name', 'asc')
            ->take(5)
            ->get([
                'name',
                'slug',
                'logo'
            ])
            ->toArray();
        return response()->json($data);
    }

    public function sendMail($slug, $helpCenter): string|SentMessage
    {
        $organizationName = '';
        $sponsorshipCategory = '';
        $organizationSlug = '';

        if (isset($helpCenter->company_profile_id) && $helpCenter->organization === 'company') {
            $company = CompanyProfile::where('id', $helpCenter->company_profile_id)->first();
            $organizationName = $company->company_name;
            $organizationSlug = $company->slug;

            if (in_array($helpCenter->type, ['sponsorship-become-a-sponsor', 'sponsorship-cancellation-request', 'sponsorship-upgrade-request'])) {
                $categories = Category::where('is_hide', 0)->whereIn('id', $helpCenter->category_id)->pluck('name', 'id')->toArray();
                $sponsorshipCategory = $categories;
            }
        }
        if (isset($helpCenter->software_id) && $helpCenter->organization === 'software') {
            $software = Software::where('id', $helpCenter->software_id)->first();
            $organizationName = $software->name;
            $organizationSlug = $software->slug;

            if (in_array($helpCenter->type, ['sponsorship-become-a-sponsor', 'sponsorship-cancellation-request', 'sponsorship-upgrade-request'])) {
                $categories = SoftwareCategory::whereIn('id', $helpCenter->software_category_id)->get(array('id', 'name', 'slug'))->pluck('name', 'id')->toArray();
                $sponsorshipCategory = $categories;
            }
        }

        $response = '';
        if ($slug === 'sponsorship-become-a-sponsor') {
            $toMail = config('global.mail_addresses.HelpCenters.SPONSORSHIP-BECOME-A-SPONSOR');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new SponsorshipRequest($helpCenter, $organizationName, $organizationSlug, $sponsorshipCategory));

        } elseif ($slug === 'sponsorship-cancellation-request') {
            $toMail = config('global.mail_addresses.HelpCenters.SPONSORSHIP-CANCELLATION-REQUEST');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new SponsorshipCancellationRequest($helpCenter, $organizationName, $organizationSlug, $sponsorshipCategory));

        } elseif ($slug === 'sponsorship-upgrade-request') {
            $toMail = config('global.mail_addresses.HelpCenters.SPONSORSHIP-UPGRADE-REQUEST');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new UpgradeSponsorshipPlan($helpCenter, $organizationName, $organizationSlug, $sponsorshipCategory));

        } elseif ($slug === 'featured-badge') {
            $toMail = config('global.mail_addresses.HelpCenters.FEATURED-BADGE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new FeaturedBadge($helpCenter, $organizationName, $organizationSlug));

        }elseif ($slug === 'request-custom-badge') {
            $toMail = config('global.mail_addresses.HelpCenters.REQUEST-CUSTOM-BADGE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new RequestCustomBadge($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'featured-goodbox') {
            $toMail = config('global.mail_addresses.HelpCenters.FEATURED-GOODBOX');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new FeaturedGoodbox($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'reviews-activation-status') {
            $toMail = config('global.mail_addresses.HelpCenters.REVIEWS-ACTIVATION-STATUS');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ReviewActivationStatus($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'reviews-edit-request') {
            $toMail = config('global.mail_addresses.HelpCenters.REVIEWS-EDIT-REQUEST');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ReviewEditRequest($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'listing-edit-profile') {
            $toMail = config('global.mail_addresses.HelpCenters.LISTING-EDIT-PROFILE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new EditCompanyProfile($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'software-edit-profile') {
            $toMail = config('global.mail_addresses.HelpCenters.SOFTWARE-EDIT-PROFILE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new EditSoftwareProfile($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'change-company-services') {
            $toMail = config('global.mail_addresses.HelpCenters.CHANGE-COMPANY-SERVICES');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ChangeServicesAndOfferings($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'listing-claim-profile') {
            $toMail = config('global.mail_addresses.HelpCenters.LISTING-CLAIM-PROFILE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ClaimProfile($helpCenter, $organizationName, $organizationSlug));

        }
        elseif ($slug === 'company-profile-access-request') {
            $toMail = config('global.mail_addresses.HelpCenters.COMPANY-PROFILE-ACCESS-REQUEST');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new CompanyProfileAccessRequest($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'software-listing-claim-profile') {
            $toMail = config('global.mail_addresses.HelpCenters.SOFTWARE-LISTING-CLAIM-PROFILE');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ClaimSoftwareProfile($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'listing-activation-status') {
            $toMail = config('global.mail_addresses.HelpCenters.LISTING-ACTIVATION-STATUS');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new CompanyActivationStatus($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'software-listing-activation-status') {
            $toMail = config('global.mail_addresses.HelpCenters.SOFTWARE-LISTING-ACTIVATION-STATUS');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new SoftwareActivationStatus($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'listing-change-username') {
            $toMail = config('global.mail_addresses.HelpCenters.LISTING-CHANGE-USERNAME');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ChangeLoginEmail($helpCenter, $organizationName, $organizationSlug));

        } elseif ($slug === 'software-listing-change-username') {
            $toMail = config('global.mail_addresses.HelpCenters.SOFTWARE-LISTING-CHANGE-USERNAME');
            if (!empty($helpCenter->sponsorType)) {
                $toMail = config('global.mail_addresses.HelpCenters.SPONSOR-EMAIL');
            }
                $response = Mail::to($toMail)
                    ->send(new ChangeSoftwareLoginEmail($helpCenter, $organizationName, $organizationSlug));
        } elseif ($slug === 'general-contact-form') {
            $toMail = config('global.mail_addresses.HelpCenters.GENERAL-CONTACT-FORM');

            $response = Mail::to($toMail)
                ->send(new GeneralContact($helpCenter));
        }

        if (isset($helpCenter->email)) {
            if($slug === 'sponsorship-become-a-sponsor'){
                Mail::to($helpCenter->email)->send(new ThankYouForSponserReaching($helpCenter));
            } else {
                Mail::to($helpCenter->email)->send(new ThankYouForReaching($helpCenter));
            }
            
        }

        return $response;
    }
}
