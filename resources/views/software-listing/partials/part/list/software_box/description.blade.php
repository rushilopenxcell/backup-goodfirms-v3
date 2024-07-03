<div class="firm-content">
    <p class="firm-short-description">
        @if((isset($software->category_summary) && isset($software->category_summary[$softwareCategory->id])) && !empty($software->category_summary[$softwareCategory->id]))
            @php
                $description = strip_tags($software->category_summary[$softwareCategory->id]);
            @endphp
        @else
            @php
                $description = strip_tags($software->summary);
            @endphp
        @endif

        @if(strlen($description) > 350)
            {!! substr($description, 0, 350) !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }}">read more about {{ $software->name }}</a>
        @else
            {!! $description !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }}">read more about {{ $software->name }}</a>
        @endif
    </p>
</div>
@php
    $review_counter = (isset($software->total_reviews) && !empty($software->total_reviews)) ? $software->total_reviews : 0;
    $average_rating = number_format($software->average, 1, '.', '');
    $fraction = ($average_rating * 100) / 5;
@endphp

@if($review_counter > 0 && isset($software->review['title']))
    <div class="latest-review-highlight">
        <blockquote class="blockquote-review-highlight">"{{$software->review['title']}}"</blockquote><span class="reviewer-info">reviewed by: {{$software->review['client_name']}}{{ !empty($software->review['position']) ? ', ' . $software->review['position'] : '' }}{{ !empty($software->review['client_company_name'])  && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : '' }}<span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></span>
    </div>
@endif
