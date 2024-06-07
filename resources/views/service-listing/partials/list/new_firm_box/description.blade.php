<div class="firm-content">
    @if($menu['category_id'] === 5)
        <div class="tagline">{{ $company->tagline }}</div>
    @endif
    <p class="firm-short-description">{!! $company->description !!}</p>
</div>
