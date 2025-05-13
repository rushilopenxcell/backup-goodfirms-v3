<section class="firm-list-tabs-wrapper">
    @php
        $categoryFeaturesOptions = [];
    @endphp

    @if(isset($software['categories']))
        @foreach ($software['categories'] as $val)
            @if(isset($softwareCategory, $val['type'], $val['options']) && ($val['type'] === $softwareCategory->slug))
                @php
                    $categoryFeaturesOptions = $val['options'];
                @endphp
            @endif
        @endforeach
    @endif

    @include('software-listing.partials.part.list.tabs.features')
    @include('software-listing.partials.part.list.tabs.key-details')
    @if(isset($softwareReviews) && ($reviews = $softwareReviews->get($software->id, collect())) && $reviews->count() >= 3)
        @include('software-listing.partials.part.list.tabs.review')
    @endif
    @include('software-listing.partials.part.list.tabs.packages')
    @include('software-listing.partials.part.list.tabs.integration')
</section>
