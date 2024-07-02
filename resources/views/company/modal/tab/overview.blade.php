<div class="profile-summary">
    {!! $company->company_summary !!}
    @if($company->is_read_more_summary)
        <a class="profile-link" href="{{ route('company.profile', ['slug' => $company->slug]) }}" target="_blank" title="read more about {{ $company->company_name }}">Read more</a>
    @endif
</div>
<div class="firm-layer-services">
    @if(!empty($company->hourly_rate))
        <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"><path d="M9 0l.28.005A9.01 9.01 0 0 1 18 9a9.01 9.01 0 0 1-9 9 9.01 9.01 0 0 1-9-9 9.01 9.01 0 0 1 2.64-6.36A9.01 9.01 0 0 1 9 0zm0 1.126l-.27.005C4.512 1.272 1.126 4.748 1.126 9a7.89 7.89 0 0 0 7.876 7.876c4.343 0 7.876-3.533 7.876-7.874A7.89 7.89 0 0 0 9 1.126zM8.992 3.6a.4.4 0 0 1 .4.4v.43c1.229.104 2.116.756 2.404 1.716a.48.48 0 0 1-.073.426.48.48 0 0 1-.386.194h-.049c-.217 0-.401-.148-.463-.356-.17-.563-.702-.967-1.433-1.057v2.915l.512.125c1.472.394 2.146 1.121 2.146 2.312 0 1.412-.978 2.306-2.658 2.443v.406a.4.4 0 0 1-.4.4.4.4 0 0 1-.4-.4v-.4c-1.324-.097-2.267-.743-2.568-1.698a.52.52 0 0 1 .494-.674c.228 0 .424.15.496.366.198.593.758.982 1.577 1.081V9.131L8.114 9C6.833 8.66 6.13 7.873 6.13 6.776c0-1.3.942-2.194 2.461-2.342v-.436a.4.4 0 0 1 .4-.4l.001.001zm.4 5.692v2.957c1.037-.054 1.627-.584 1.627-1.46 0-.793-.506-1.258-1.627-1.496zm-.799-3.94c-.834.048-1.436.62-1.436 1.364 0 .703.494 1.18 1.436 1.376V5.352z" fill="#7f8ba5"/></svg>
            <span>{!! ($company->hourly_rate !== 'NA') ? $company->hourly_rate . '/hr' : $company->hourly_rate !!}</span>
        </div>
    @endif
    @if(!empty($company->total_employees))
        <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="15" fill="none"><path d="M9.72 9.175H3.945c-.934.001-1.83.372-2.49 1.033S.423 11.764.422 12.698v1.444c0 .168.067.33.186.449s.281.186.449.186h11.551c.168 0 .33-.067.449-.186s.186-.281.186-.449v-1.444c-.001-.934-.372-1.829-1.033-2.49s-1.556-1.032-2.49-1.033zm0 1.271l.161.005c.568.041 1.099.296 1.487.713s.604.965.604 1.534v.808H1.692v-.808c.001-.597.238-1.169.661-1.591s.995-.66 1.592-.661H9.72zM6.833.512c-.934.001-1.83.372-2.49 1.033S3.311 3.1 3.31 4.034s.372 1.83 1.033 2.49 1.556 1.032 2.49 1.033 1.83-.372 2.49-1.033 1.032-1.556 1.033-2.49-.372-1.83-1.033-2.49S7.767.513 6.833.512zm0 1.271c.597.001 1.169.238 1.592.661s.66.995.661 1.592-.238 1.169-.661 1.592-.995.66-1.592.661-1.169-.238-1.592-.661-.66-.995-.661-1.592.238-1.169.661-1.592.995-.66 1.592-.661zm7.326 7.962c.021-.081.057-.157.107-.223s.113-.123.185-.165.151-.07.234-.082.167-.007.248.014c.756.196 1.425.637 1.903 1.254s.738 1.375.739 2.156v1.444c0 .168-.067.33-.186.449s-.281.186-.449.186-.33-.067-.449-.186-.186-.281-.186-.449v-1.443c-.001-1.026-.696-1.923-1.689-2.179-.081-.021-.157-.057-.223-.108s-.123-.113-.165-.185-.07-.151-.082-.234-.007-.167.014-.248v-.001zm-2.889-8.661c.042-.163.147-.303.292-.389s.318-.11.481-.069c.756.196 1.426.637 1.904 1.255s.737 1.377.737 2.158-.259 1.54-.737 2.158-1.148 1.059-1.904 1.255c-.162.037-.331.009-.473-.077s-.244-.224-.285-.385-.018-.331.065-.474.218-.249.377-.295c.996-.255 1.694-1.153 1.694-2.182a2.25 2.25 0 0 0-1.694-2.182c-.163-.042-.303-.147-.389-.292s-.111-.318-.069-.481v-.001z" fill="#7f8ba5"/></svg>
            <span>{{ $company->total_employees }}</span>
        </div>
    @endif
    @if(!empty($company->founded_year))
        <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none"><path d="M11.25 0a.47.47 0 0 1 .469.469v.938h2.032A1.25 1.25 0 0 1 15 2.656V13.75A1.25 1.25 0 0 1 13.75 15H1.25A1.25 1.25 0 0 1 0 13.75V2.656a1.25 1.25 0 0 1 1.25-1.25h2.031V.469A.47.47 0 0 1 3.75 0a.47.47 0 0 1 .469.469v.938h2.813V.469a.47.47 0 0 1 .137-.331A.47.47 0 0 1 7.5 0a.47.47 0 0 1 .469.469v.938h2.813V.469a.47.47 0 0 1 .137-.331A.47.47 0 0 1 11.25 0zM3.281 2.344H1.25c-.173 0-.313.14-.313.312V13.75c0 .172.14.313.313.313h12.5c.172 0 .312-.14.312-.313V2.656c0-.172-.14-.312-.312-.312h-2.032v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H7.969v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H4.219v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937-.003zm1.875 7.969v1.406H3.281v-1.406h1.875zm3.281 0v1.406H6.563v-1.406h1.874zm3.281 0v1.406H9.844v-1.406h1.874zM5.156 7.969v1.406H3.281V7.969h1.875zm3.281 0v1.406H6.563V7.969h1.874zm3.281 0v1.406H9.844V7.969h1.874zM5.156 5.625v1.406H3.281V5.625h1.875zm3.281 0v1.406H6.563V5.625h1.874zm3.281 0v1.406H9.844V5.625h1.874z" fill="#7f8ba5"/></svg>
            <span>{{ $company->founded_year }}</span>
        </div>
    @endif
</div>
@if(isset($locations) && !$locations->isEmpty())
    <div class="firm-location-tab">
        <div class="profile-locations">
            <div class="location-header">
                <div class="location-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15">
                        <path d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z" fill="#ff7042"></path>
                    </svg>
                    Locations
                </div>
            </div>
            <div class="location-section">
                @foreach($locations as $location)
                    <div class="profile-location">
                        <div class="profile-location-country">
                            <img src="https://assets.goodfirms.co/countires/{{ $location->country_name }}.svg" alt="{{ country_code_to_country($location->country_name) }}">{{ country_code_to_country($location->country_name) }}
                        </div>
                        <div class="profile-location-address">
                            <span>{{ $location->street }}</span>,
                            @if(!empty($location->town->city))
                                <span>{{ $location->town->city }}</span>,
                            @endif
                            @if(!empty($location->province->state))
                                <span>{{ $location->province->state }}</span>
                            @endif
                            @if($location->postal_code)
                                <span>{{ $location->postal_code }}</span>
                            @endif
                        </div>
                        @if($location->phone)
                            <div class="entity-telephone">{{ $location->phone }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@if(isset($certificates) && $certificates->isNotEmpty())
    <div class="firm-layer-certificate">
        <h5>Certifications</h5>
        <div class="certifications-section">
            @foreach( $certificates as $certificate )
                <div class="entity-certificate">
                    <img alt="{{ $certificate->name }}" class="entity-certificate-img lazy" data-src="{{ $certificate->image }}">
                </div>
            @endforeach

        </div>
    </div>
@endif

<div class="firm-layer-social-profile">
    @if($company->linkedin)
        <a href="{{ $company->linkedin }}" class="custom_tooltip" data-content="<i>Linkedin</i>" rel="nofollow">

            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M7.195 5.466a1.7 1.7 0 0 0-.486-1.207 1.7 1.7 0 0 0-1.198-.51 1.72 1.72 0 0 0-1.717 1.692 1.71 1.71 0 0 0 1.672 1.71c.964.007 1.723-.733 1.729-1.685zm-.383 6.609l-.001-3.69c0-.368-.138-.503-.508-.505a262.24 262.24 0 0 0-1.621 0c-.35.001-.502.152-.502.497v7.36c0 .35.162.511.514.512h1.562c.421 0 .556-.136.556-.564v-3.612m3.866-3.203c-.017-.04-.026-.052-.026-.064l-.005-.488c-.009-.307-.14-.436-.446-.437H8.482c-.336.001-.473.136-.473.473v7.419c0 .327.15.473.481.474h1.621c.405 0 .527-.12.527-.519l.003-3.788c.003-.482.108-.943.382-1.35.302-.448.734-.618 1.264-.569.547.05.926.339 1.062.859a5.35 5.35 0 0 1 .158 1.249l.006 3.651c0 .323.139.461.465.462h1.758c.331-.001.479-.147.478-.477l-.01-4.1c-.005-.624-.052-1.247-.225-1.853-.298-1.046-.924-1.765-2.026-1.983a4.18 4.18 0 0 0-1.875.049 2.33 2.33 0 0 0-1.291.857l-.109.135zM0 17.656V2.343c.012-.022.031-.042.035-.065C.307.891 1.383.001 2.789 0h14.494a2.71 2.71 0 0 1 1.924.792 2.71 2.71 0 0 1 .796 1.922v14.569c0 1.167-.734 2.19-1.84 2.568-.177.06-.361.099-.542.148H2.383c-.036-.013-.072-.03-.109-.037-1.115-.22-1.834-.881-2.179-1.957L0 17.656z" fill="#0a66c2"/></svg>
        </a>
    @endif
    @if($company->facebook)
        <a href="{{ $company->facebook }}" class="custom_tooltip" data-content="<i>Facebook</i>" rel="nofollow">

            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M0 17.423V2.58c.012-.03.031-.058.036-.089C.278 1.038 1.467.005 2.922.004h14.163a2.91 2.91 0 0 1 2.916 2.916l-.004 14.16c-.003 1.209-.595 2.092-1.671 2.632-.279.14-.6.195-.902.289h-5.079v-7.072h2.966l.587-3.522h-3.542V7.029h3.53V3.525c-1.245 0-2.477-.052-3.704.012-1.962.101-3.347 1.621-3.354 3.586v2.07.229H6.494v3.512H8.83v7.067H2.579c-.029-.012-.058-.03-.088-.036a2.84 2.84 0 0 1-2.217-1.677c-.127-.272-.184-.576-.273-.866" fill="#4267b2"/></svg>
        </a>
    @endif
    @if($company->twitter)
        <a href="{{ $company->twitter }}" class="custom_tooltip" data-content="<i>Twitter</i>" rel="nofollow">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M17 0a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3h14zm-5.858 9.193L15.609 4H14.55l-3.879 4.509L7.573 4H4l4.685 6.818L4 16.264h1.059l4.096-4.762 3.272 4.762H16l-4.859-7.071h.001zm-1.45 1.685l-.475-.679L5.44 4.797h1.626l3.048 4.36.475.679 3.962 5.667h-1.626l-3.233-4.625z" fill="#00174a"/></svg>
        </a>
    @endif
</div>
<style>
    .profile-summary {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .profile-summary * {
        margin: 0;
    }
    .profile-summary ul, .profile-summary ol {
        margin: 0;
        list-style: none !important;
    }
    .profile-summary ul li, .profile-summary ol li {
        position: relative;
        padding-left: 20px;
        margin-bottom: 10px;
        list-style: none;
    }
    .profile-summary ul li:last-child, .profile-summary ol li:last-child {
        margin-bottom: 0;
    }
    .profile-summary ul li::before, .profile-summary ol li::before {
        background: url(https://assets.goodfirms.co/images/firm-icon-bullet.svg) 0 1px no-repeat;
        height: 14px;
        width: 10px;
        position: absolute;
        left: 0;
        content: "";
        top: 5px;
    }
    .profile-summary .profile-link {
        margin-top: 0;
    }
</style>
