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
            {!! substr($description, 0, 400) !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }}">read more about {{ $software->name }}</a>
        @else
            {!! $description !!} ... <a target="_blank" class="profile-link" href="{{ route('software.profile', $software->slug) }}">read more about {{ $software->name }}</a>
        @endif
    </p>
</div>
