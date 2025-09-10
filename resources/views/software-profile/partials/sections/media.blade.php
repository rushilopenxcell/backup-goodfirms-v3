@section('profile-sections-overview-media')
    <section id="media" class="profile-media-section">
        <div class="container">
            <div class="software-media-wrapper border-lite-radius flex-column gap-20 box-padding">
                <h2 class="profile-media-title box-main-title accordion-title">Media</h2>
                <div id="mediaCarousel">
                    @if(isset($software['video']) && $software['video'])
                        <div class="entity-media player-media">
                           {!! ReturnSoftwareImgVideoUrl($software['video'], $software['id'], $software['name']) !!}
                        </div>
                    @endif

                    @if(!empty($softwareScreenshots))
                        @foreach($softwareScreenshots as $softwareScreenshot)
                            <div class="entity-media">
                                <img alt="{{ $software['name'] }}" loading="lazy" src="" data-src="{{ asset_url('sw_screenshots/' . $softwareScreenshot['software_id'] . '/' . $softwareScreenshot['image'], true) }}" class="lazy"/>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
