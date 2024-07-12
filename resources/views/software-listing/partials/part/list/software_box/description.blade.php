@php
    use App\Models\Software;
    use Illuminate\Support\Str;
    use App\Models\SoftwareCategory;

    /**
    * @var SoftwareCategory $softwareCategory
    * @var Software[] $software
    */
@endphp
<div class="firm-content">
    <p class="firm-short-description">
        @if(isset($software->category_summary[$softwareCategory->id]) && !empty($software->category_summary[$softwareCategory->id]))
            @php
                $description = strip_tags($software->category_summary[$softwareCategory->id]);
            @endphp
        @else
            @php
                $description = strip_tags($software->summary);
            @endphp
        @endif

        @if(Str::wordCount($description) > config('global.new_listing_software_description_length', 32))
            {!! Str::words($description, config('global.new_listing_software_description_length', 32), ' ... <a class="profile-link" href="' . route('software.profile', ['slug' => $software->slug]) . '" target="_blank" title="read more about ' . $software->name . '" aria-label="read more about ' . $software->name . '">read more about ' . $software->name . '</a>') !!}
        @else
            {!! $description !!}
        @endif
    </p>
</div>
@php
    $review_counter = (!empty($software->total_reviews)) ? $software->total_reviews : 0;
    $average_rating = number_format($software->average, 1, '.', '');
    $fraction = ($average_rating * 100) / 5;
@endphp

@if($review_counter > 0 && isset($software->review['title']))
    <div class="latest-review-highlight">
        <q class="blockquote-review-highlight">{{$software->review['title']}}</q>
        <span class="reviewer-info">
            @php
                if(isset($software->review['hidden_identity'])) {
                    $reviewerInfo = match ($software->review['hidden_identity']) {
                        0, 1, '0', '1' => $software->review['client_name'] . ((!empty($software->review['position']) ? ', ' . $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : '')),
                        2, '2' => $software->review['client_name'],
                        3, '3' => (!empty($software->review['position']) ? $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : ''),
                        default => 'Anonymous',
                    };
                } else {
                    $reviewerInfo = $software->review['client_name'] . ((!empty($software->review['position']) ? ', ' . $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : ''));
                }
            @endphp
            reviewed by: {{ $reviewerInfo }}
            <span class="custom_tooltip" data-content="<i>Verified</i>">
                <i class="icon-verified"></i>
            </span>
        </span>
    </div>
@endif
