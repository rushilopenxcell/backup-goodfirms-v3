@if(!empty($software['integrate_software']))
    <details class="integration list-tab-content">
        <summary class="m-list-tab-head integration-tab" data-tab="integration"><h4>Integration</h4></summary>
        <div class="list-tab-container">
            @if(!empty($software->integrationDescription))
                <div class="tab-description">{{$software->integrationDescription}}</div>
            @endif
            <h5 class="heading">Integrated With</h5>
            <ul class="core-feature-list">
                @foreach($software['integrate_software'] as $integrateSoftware)
                    <li class="list-arrow">{{ $integrateSoftware }}</li>
                @endforeach
            </ul>
        </div>
    </details>
@endif
