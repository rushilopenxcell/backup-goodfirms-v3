<div class="firm-urls {{ in_array($menu['category_id'], config('global.listing_new_design', []), true) ?'full-firm-url':''}}">
    {{-- @if(!in_array($menu['category_id'], config('global.listing_new_design', []), true))
    <a class="visit-profile transBG-link js-no-modal-overlay" href="{{$company->profile_url}}" target="_blank" title="See {{ $company->company_name }} Profile">View Profile</a>
    @endif --}}
    <a class="visit-website web-url list-blue-link js-no-modal-overlay" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->website }}" target="_blank" rel="nofollow" title="See {{ $company->company_name }} Website">Visit Website</a>
</div>
