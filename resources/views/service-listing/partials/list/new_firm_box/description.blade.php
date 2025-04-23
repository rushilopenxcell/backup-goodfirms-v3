@if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
    <section class="firm-content">
@else
    <div class="firm-content">
@endif
    @if(!in_array($menu['category_id'], config('global.listing_tagline_categories', []), true) && !in_array($menu['focus_id'], config('global.listing_tagline_focus', []), true) && !in_array($menu['parent_focus_id'], config('global.listing_tagline_focus', []), true))
        <div class="tagline">{{ $company->tagline }}</div>
    @endif
    <p class="firm-short-description">{!! $company->description !!}</p>
@if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
    </section>
@else
    </div>
@endif
