<div class="firm-content">
    @if(!in_array($menu['category_id'], config('global.listing_tagline_categories', []), true))
        <div class="tagline">{{ $company->tagline }}</div>
    @endif
    <p class="firm-short-description">{!! $company->description !!}</p>
</div>
