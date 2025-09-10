@include('software-profile.partials.sections.overview')
@include('software-profile.partials.sections.features')
@include('software-profile.partials.sections.price')

@section('profile-sections')
    @yield('profile-sections-overview')

    @if(isset($software['video']) && $software['video'])
        @include('software-profile.partials.sections.media')
        @yield('profile-sections-overview-media')
    @endif


    @yield('profile-sections-features')
    @yield('profile-sections-price')

        @if(!empty($software->interview))
            @include('software-profile.partials.sections.interview')
            @yield('profile-sections-interview')
        @endif

    @if($software->total_reviews > 0)
        @include('software-profile.partials.sections.review-analytics')
        @yield('profile-sections-review-analytics')
    @else
        @include('software-profile.partials.sections.review-analytics.review.empty-review')
        @yield('profile-sections-review-empty')
    @endif

    @if($software->integration && (!empty($software->integration['inHouse']) || !empty($software->resources['external'])))
        @include('software-profile.partials.sections.integration')
        @yield('profile-sections-integration')
    @endif

    @if($software->resources->isNotEmpty())
        @include('software-profile.partials.sections.resources')
        @yield('profile-sections-resources')
    @endif

    @if( !isset($software['is_claimed']) || $software['is_claimed'] !== 1 )
        @include('software-profile.partials.sections.not-claimed-profile')
        @yield('software-profile.partials.sections.not-claimed-profile')
    @endif
@endsection
