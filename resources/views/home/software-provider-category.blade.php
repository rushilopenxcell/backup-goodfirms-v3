@section('softwareProvider')
    @if(!empty($homeList['categorySoftwareList']))
    <section class="software-provider-category">
        <div class="container">
            <div class="provider-by-category-header">
                <h2>Search software by category</h2>
                <p class="gray">GoodFirms is a trusted B2B marketplace and finding the right software is quick and easy.</p>
                <a href="{{route('softwareDirectory')}}" class="view-all-services">Check the list of all software<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#3a7af3"/><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#3a7af3"/></svg></a>
            </div>
            <div class="software-segment-listing">
                @php
                    $staticSoftwareCategory = config('global.static_software_url');
                @endphp
                @foreach ($staticSoftwareCategory as $categorySlug => $softwareCategory)
                    <div class="software-segment-element">
                        <h3 class="segment-title"><span class="segment-img"><img alt="{{$softwareCategory['name']}}" src="" data-src="https://assets.goodfirms.co/static/img/h-{{$categorySlug}}.svg" loading="lazy" class="lazy" width="20" height="19"/></span>{{$softwareCategory['name']}}<a href="{{ url($categorySlug) }}/" title="{{$softwareCategory['name']}}"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" fill="none"><rect x=".5" y="1.125" width="25" height="25" rx="5.5" stroke="#fff"/><path d="M17.824 14.105c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96l3.394 3.841-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM8.6 12.946c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H8.6v1.358h8.8v-1.358z" fill="#fff"/></svg></a></h3>
                        <ul class="navigation-links">
                            @foreach ($softwareCategory['list'] as $softwareKey => $software)
                                <li><a href="{{ url('software/'. $homeList['categorySoftwareList'][$software]['slug']) }}" class="custom_tooltip" data-content="<i>{{$homeList['categorySoftwareList'][$software]['name']}}</i>"><span class="segment-software-title">{{$homeList['categorySoftwareList'][$software]['name']}}</span><span class="review-highlight"><span class="review-highlight-rating">{{ number_format($homeList['categorySoftwareList'][$software]['average'], 1, '.', '') }}</span><span class="review-count">({{$homeList['categorySoftwareList'][$software]['total_reviews']}})</span></span></a></li>
                           @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
