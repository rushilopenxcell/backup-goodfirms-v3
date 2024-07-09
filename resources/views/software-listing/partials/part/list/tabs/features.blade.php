@if(!empty($categoryFeaturesOptions))
    <div class="features listTabContent mActive active">
        <button class="mListTabHead featuresTab active" data-tab="features">Features</button>
        <div class="listTabContainer">
            <ul class="coreFeatureList">
                @foreach($categoryFeaturesOptions as $service)
                    <li class="listArrow">{{ $service }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
