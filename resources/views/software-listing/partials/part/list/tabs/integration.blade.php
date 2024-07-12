@if(!empty($software['integrate_software']))
    <div class="integration list-tab-content">
        <button class="m-list-tab-head integration-tab" data-tab="integration">Integration</button>
        <div class="list-tab-container">
            <h4>INTEGRATED WITH</h4>
            <ul class="core-feature-list">
                @foreach($software['integrate_software'] as $integrateSoftware)
                    <li class="list-arrow">{{ $integrateSoftware }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
