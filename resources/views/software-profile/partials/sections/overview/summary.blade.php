@section('profile-sections-overview-summary')
    @include('software-profile.partials.sections.overview.details')
    <div class="profile-overview-wrap">
        <div class="profile-details-wrap d-flex box-padding">
            <div class="profile-summary-wrap flex-column gap-15">
                <p class="profile-summary-tagline">{{ $software->tagline }}</p>
                <div class="profile-summary-text">
                    {!! nl2br(strip_tags($softwareSummary)) !!}
                </div>
                <div class="profile-summary-social-wrap align-center d-flex gap-20">
                    @if(!empty($software->vendor_name))
                        <div class="profile-vendor d-flex align-items-center justify-content-start custom_tooltip gap-10" data-content="<i>Vendor Name</i>">
                            <span>{{ $software->vendor_name }}</span>
                        </div>
                    @endif
                    <div class="social-demo-wrap align-center d-flex gap-20">
                        @if($software->linkedin)
                            <a href="{{ makeHttpURL($software->linkedin) }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-linkedin" title="LinkedIn" aria-label="View LinkedIn"></a>
                        @endif
                        @if($software->facebook)
                            <a href="{{ makeHttpURL($software->facebook) }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-facebook" title="Facebook" aria-label="View Facebook"></a>
                        @endif
                        @if($software->twitter)
                            <a href="{{ makeHttpURL($software->twitter) }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-twitter" title="Twitter" aria-label="View Twitter"></a>
                        @endif
                        @if(!empty($software->demo_url))
                            <a class="visit-demo-website" href="{!! makeHttpURL($software->demo_url) !!}" target="_blank" rel="nofollow">Try Software Demo</a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        @yield('profile-sections-overview-details')
    </div>
@endsection
