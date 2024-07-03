<div class="firm-urls">
    <a class="visit-profile transBG-link" href="{{ route('software.profile', $software->slug) }}" target="_blank" title="See {{ $software->name }} Profile">View Profile</a>
    <a class="visit-website web-url list-blue-link" href="{{ !empty($software->landing_page_url[$softwareCategory->_id])? $software->landing_page_url[$softwareCategory->_id] : $software->website }}" target="_blank" rel="nofollow" title="See {{ $software->name }} Website">Visit website</a>
</div>
