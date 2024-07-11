@if(!empty($software['integrate_software']))
    <div class="integration listTabContent">
        <button class="mListTabHead integrationTab" data-tab="integration">Integration</button>
        <div class="listTabContainer">
            <h4>INTEGRATED WITH</h4>
            <ul class="coreFeatureList">
                @foreach($software['integrate_software'] as $integrateSoftware)
                    <li class="listArrow">{{ $integrateSoftware }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
