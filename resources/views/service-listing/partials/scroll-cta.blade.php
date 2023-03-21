@section('scrollCTA')
    <div class="call-to-action-slide" id="listingCta">
        <button type="button" class="close-slide">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <h4>Can't find what you are looking for?</h4>
        <p>Get a list of best fit companies <br>handpicked by our experts.</p>
        <p class="cta-spe-p"></p>
        <a class="cta-link" href="{{ route('companyRecommendation') }}">Get a Personalized Shortlist</a>
        <div class="cta-graphics"></div>
    </div>
@endsection
