@section('profile-sections-overview-summary')
    <div class="profile-details-wrap box-padding">
        <div class="profile-summary-wrap flex-column gap-15">
            <h2 class="profile-summary-tagline">{{ $company->tagline }}</h2>
            <div class="profile-summary-text flex-column align-items-start gap-15">
                {!! $company->company_summary !!}
                @if(($company->is_read_more_summary) || $company->certificates->isNotEmpty())
                    <button type="button" id="read_more" class="read-more" aria-label="Summary Read More"></button>
                @endif
            </div>
            @if($company->certificates->isNotEmpty())
                <div class="profile-certificates-section hide">
                    <h4 class="profile-certificates-title">Certifications</h4>
                    <div class="profile-certificates-wrap d-flex gap-20">
                        @foreach( $company->certificates as $certificate )
                            <div class="profile-certificate d-flex flex-center">
                                <img src="{{ $certificate->image }}" alt="{{ $certificate->name }}" class="profile-certificate-img" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($company->is_pro_member)
                <div class="profile-summary-social-wrap d-flex gap-20">
                    @if($company->linkedin)
                        <a href="{{ $company->linkedin }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-linkedin" title="LinkedIn" aria-label="View LinkedIn"></a>
                    @endif
                    @if($company->facebook)
                        <a href="{{ $company->facebook }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-facebook" title="Facebook" aria-label="View Facebook"></a>
                    @endif
                    @if($company->twitter)
                        <a href="{{ $company->twitter }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-twitter" title="Twitter" aria-label="View Twitter"></a>
                    @endif
                    @if($company->instagram)
                        <a href="{{ $company->instagram }}" rel="nofollow" target="_blank" class="social-media-icon d-flex flex-center icon-instagram" title="Instagram" aria-label="View Instagram"></a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
