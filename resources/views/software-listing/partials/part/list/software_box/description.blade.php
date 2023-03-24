<div class="firm-description">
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

        @if(strlen($description) > 400)
            {!! substr($description, 0, 400) !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }} .'">read more about {{ $software->name }}</a>
        @else
            {!! $description !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }}">read more about {{ $software->name }}</a>
        @endif
    </p>
    <div class="firm-top-review">
        @if(isset($software->review) && !empty($software->review))
            <div class="reviewer-image">
                <img property="image" class="lazy" data-src="{{ $software->review['client_img'] }}" alt="{{ $software->review['client_name'] }}">
            </div>
            <div class="review-information">
                <q class="review-conclusion">{{ $software->review['title'] }}</q>
                <div class="reviewer-info">
                    <div class="reviewer-about">{{ $software->review['client_name'] }} {{ !empty($software->position)? ', ' . $software->position . ' at ' . $software->client_company_name : "" }}</div>
                    <span class="custom_tooltip" data-content="<i>Verified</i>" data-container="body">
                        <i class="icon-verified"></i>
                    </span>
                </div>
            </div>
        @else
            <a href="{{ route('software.reviewForm', ['softwareId' => $software->_id]) }}" target="_blank">"Be the first one to review {{ $software->name }}"</a>
        @endif
    </div>
</div>
