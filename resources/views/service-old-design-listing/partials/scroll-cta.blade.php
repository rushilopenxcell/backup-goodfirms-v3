@section('scrollCTA')
    <div class="call-to-action-slide" id="listingCta">
        <button type="button" class="close-slide" aria-label="listing cta close button">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <h4>Can't find what you are looking for?</h4>
        <p>Get a personalized list <br>of the best-fit companies <br>that match your requirements.</p>
        <p class="cta-spe-p"></p>
        <a class="cta-link" href="{{ route('companyRecommendation') }}">Get a Personalized Shortlist</a>
        <div class="cta-graphics"></div>
    </div>
@endsection
