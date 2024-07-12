<div class="firm-content">
    @if(!in_array($menu['category_id'], [5, 6, 20], true))
        <div class="tagline">{{ $company->tagline }}</div>
    @endif
    <p class="firm-short-description">{!! $company->description !!}</p>
</div>
