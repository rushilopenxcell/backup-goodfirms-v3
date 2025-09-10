@section('profile-sections-integration')
    <section id="integration" class="profile-integration-section">
        <div class="container">
            <div class="profile-integration-section-wrap border-lite-radius flex-column gap-30 box-padding">
                <h2 class="profile-integration-title box-main-title accordion-title">{{ $software->name }} Integration</h2>
                <ul class="portfolio-client-list d-flex gap-10">
                    @foreach($software->integration['inHouse'] as $integration)
                        <li class="d-flex flex-center border-radius link"><a href="{{ route('software.profile', $integration->slug) }}" target="_blank">{{ $integration->name }}</a></li>
                    @endforeach
                        @foreach($software->integration['external'] as $integration)
                        <li class="d-flex flex-center border-radius">{{ $integration->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
