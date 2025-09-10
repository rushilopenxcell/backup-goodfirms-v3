@php
    use Illuminate\Support\Str;
@endphp

@section('profile-navigation')
    <div class="profile-navigation-section">
        <div class="container">
            <div class="profile-navigation-wrap d-flex flex-center">
                <div class="profile-header-logo">
                    <img src="{{ $software->logo }}" alt="{{ $software->name }}" loading="lazy"/>
                </div>
                <nav class="profile-navigation d-flex flex-center" id="profile_navigation">
                    <a class="navigation-item active" href="#overview" title="Navigation Overview">Overview</a>
                    <a class="navigation-item" href="#features" title="Navigation Focus">Features</a>
                    <a class="navigation-item" href="#pricing" title="Navigation Focus">Pricing</a>
                    @if(!empty($software->interview))
                        <a class="navigation-item" href="#interview" title="Navigation Interview">Interview</a>
                    @endif
                    <a class="navigation-item" href="#reviews" title="Navigation Review">{{ ($software->total_reviews) ? Str::plural('Review', $software->total_reviews) : 'Review' }}</a>
                    @if($software->integration && (!empty($software->integration['inHouse']) || !empty($software->resources['external'])))
                        <a class="navigation-item" href="#integration" title="Navigation Interview">Integration</a>
                    @endif
                </nav>
                <div class="profile-navigation-actions">
                    <a href="{{ $software->website }}" class="visit-website-btn d-flex flex-center gap-10"
                       target="_blank" rel="nofollow">Visit website</a>
                </div>
            </div>
        </div>
    </div>
@endsection
