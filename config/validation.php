<?php

return [

    /*
   |--------------------------------------------------------------------------
   | General Contact Request
   |--------------------------------------------------------------------------
   */
    'general-contact-form' => [
        'rules' => [
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'company'              => 'required',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[\.+)\-( ]*[0-9]{1,3}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]*$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "company.required"                  => 'Please enter company name',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid phone no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Sponsorship Request
    |--------------------------------------------------------------------------
    */
    'sponsorship-become-a-sponsor' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'category_id'          => 'required_if:organization,==,company',
            'software_category_id' => 'required_if:organization,==,software',
            'plan'                 => 'required',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company',
            "software_id.required_if"           => 'Please select software',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "phone.regex"                       => 'Please enter valid contact no',
            "category_id.required_if"           => 'Please select sponsorship',
            "software_category_id.required_if"  => 'Please select sponsorship',
            "plan.required"                     => 'Please enter monthly budget',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Sponsorship Cancellation Request
    |--------------------------------------------------------------------------
    */
    'sponsorship-cancellation-request' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'category_id'          => 'required_if:organization,==,company',
            'software_category_id' => 'required_if:organization,==,software',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "phone.regex"                       => 'Please enter valid contact no',
            "category_id.required_if"           => 'Please select sponsorship',
            "software_category_id.required_if"  => 'Please select sponsorship',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Upgrade Sponsorship Plan
    |--------------------------------------------------------------------------
    */
    'sponsorship-upgrade-request' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'category_id'          => 'required_if:organization,==,company',
            'software_category_id' => 'required_if:organization,==,software',
            'plan'                 => 'required',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "phone.regex"                       => 'Please enter valid contact no',
            "category_id.required_if"           => 'Please select sponsorship',
            "software_category_id.required_if"  => 'Please select sponsorship',
            "plan.required"                     => 'Please enter monthly budget',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Featured - Badge
    |--------------------------------------------------------------------------
    */
    'featured-badge' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Featured - Goodbox
    |--------------------------------------------------------------------------
    */
    'featured-goodbox' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],


    /*
    |--------------------------------------------------------------------------
    | Request Custom Badge
    |--------------------------------------------------------------------------
    */
    'request-custom-badge' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Review - Activation status
    |--------------------------------------------------------------------------
    */
    'reviews-activation-status' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'linkedin'             => 'nullable|url',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "phone.regex"                       => 'Please enter valid contact no',
            "linkedin.url"                       => 'Please enter a valid URL',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Review - Edit Request
    |--------------------------------------------------------------------------
    */
    'reviews-edit-request' => [
        'rules' => [
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Edit Company Profile
    |--------------------------------------------------------------------------
    */
    'listing-edit-profile' => [
        'rules' => [
            "company_profile_id"   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'profile_changes'      => 'required',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required"       => 'Please select company',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "profile_changes.required"          => 'Please select at least one option',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Edit Software Profile
    |--------------------------------------------------------------------------
    */
    'software-edit-profile' => [
        'rules' => [
            'software_id'          => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'profile_changes'      => 'required',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "software_id.required"              => 'Please select software',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "profile_changes.required"          => 'Please select at least one option.',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Change Services & Offerings
    |--------------------------------------------------------------------------
    */
    'change-company-services' => [
        'rules' => [
            'company_profile_id'   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email',
            'website'              => ['required','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i'],
            'profile_changes'      => 'required',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "company_profile_id.required"       => 'Please select company',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "website.required"                  => 'Please enter website',
            "phone.required"                    => 'Please enter contact no',
            "linkedin.required"                 => 'Please enter email',
            "profile_changes.required"          => 'Please select at least one option.',
            "category_id.required_if"           => 'Please select sponsorship',
            "software_category_id.required_if"  => 'Please select sponsorship',
            "plan.required"                     => 'Please enter monthly budget',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Claim Profile
    |--------------------------------------------------------------------------
    */
    'listing-claim-profile' => [
        'rules' => [
            'company_profile_id'   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'business_email'       => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required"       => 'Please select company',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "business_email.required"           => 'Please enter business email',
            "business_email.email"              => 'Please enter valid  business email',
            "business_email.regex"              => 'Please enter valid  business email',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Claim Unclaimed Profile
    |--------------------------------------------------------------------------
    */
    'company-profile-access-request' => [
        'rules' => [
            'company_profile_id'   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'goodfirms_profile_url'=> 'required|regex:/^(' . preg_quote(env('APP_URL').'/company/', '/') . '.+)$/',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required"       => 'Please select company',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "goodfirms_profile_url.required"    => 'Please enter goodfirms profile url',
            "goodfirms_profile_url.regex"       => 'Please enter valid goodfirms profile url',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Software - Claim Profile
    |--------------------------------------------------------------------------
    */
    'software-listing-claim-profile' => [
        'rules' => [
            'software_id'          => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'business_email'       => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "software_id.required"              => 'Please select software',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "business_email.required"           => 'Please enter business email',
            "business_email.email"              => 'Please enter valid  business email',
            "business_email.regex"              => 'Please enter valid  business email',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Company - Activation status
    |--------------------------------------------------------------------------
    */
    'listing-activation-status' => [
        'rules' => [
            'company_profile_id'   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required"       => 'Please select company',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Software - Activation status
    |--------------------------------------------------------------------------
    */
    'software-listing-activation-status' => [
        'rules' => [
            'software_id'          => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "software_id.required"              => 'Please select software',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Change login email
    |--------------------------------------------------------------------------
    */
    'listing-change-username' => [
        'rules' => [
            'company_profile_id'   => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'business_email'       => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "company_profile_id.required"       => 'Please select company',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "business_email.required"           => 'Please enter business email',
            "business_email.email"              => 'Please enter valid business email',
            "business_email.regex"              => 'Please enter valid business email',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Software - Change login email
    |--------------------------------------------------------------------------
    */
    'software-listing-change-username' => [
        'rules' => [
            'software_id'          => 'required',
            'fullName'             => 'required',
            'email'                => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'business_email'       => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i',
            'message'              => 'required',
            'hiddenRecaptcha'      => 'required'
        ],
        'message' => [
            "software_id.required"              => 'Please select software',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter email',
            "email.email"                       => 'Please enter valid email',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "business_email.required"           => 'Please enter business email',
            "business_email.email"              => 'Please enter valid business email',
            "business_email.regex"              => 'Please enter valid business email',
            "message.required"                  => 'Please enter message',
            "hiddenRecaptcha.required"          => 'Please confirm that you are not a robot.'
        ]
    ]
];


