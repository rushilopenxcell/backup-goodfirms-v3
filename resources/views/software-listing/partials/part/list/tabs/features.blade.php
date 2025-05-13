@if(!empty($categoryFeaturesOptions))
    <details class="features list-tab-content m-active active" open>
        <summary class="m-list-tab-head features-tab active" data-tab="features"><h4>Features</h4></summary>
        <div class="list-tab-container">
            @if(!empty($software->featureDescription))
                <div class="tab-description">{{$software->featureDescription}}</div>
            @endif
            <ul class="core-feature-list">
                @foreach($categoryFeaturesOptions as $service)
                    <li class="list-arrow">{{ $service }}</li>
                @endforeach
            </ul>
        </div>
    </details>
@endif
