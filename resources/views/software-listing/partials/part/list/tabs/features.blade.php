@if(!empty($categoryFeaturesOptions))
    <div class="features list-tab-content m-active active">
        <button class="m-list-tab-head features-tab active" data-tab="features">Features</button>
        <div class="list-tab-container">
            <ul class="core-feature-list">
                @foreach($categoryFeaturesOptions as $service)
                    <li class="list-arrow">{{ $service }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
