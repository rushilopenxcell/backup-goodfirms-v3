@section('profile-sections-focus-service')
    @if($company->service_focus->isNotEmpty())
        <div class="profile-service-focus-wrap flex-column gap-30 box-padding">
            <h2 class="profile-focus-title box-main-title">Service Focus<button type="button" class="collapse" aria-label="Service focus section accordion"></button></h2>
            <div class="profile-service-chart-wrap d-flex align-items-start">
                <div class="profile-services-wrap">
                    <button type="button" class="services-chart-selected-tab justify-content-between align-items-center">{{ array_key_exists('name', $company->service_focus->first()) ? $company->service_focus->first()['name'] : '' }}</button>
                    <div class="scrollable-list">
                        <ul class="services-chart-list flex-column gap-10">
                            @foreach($company->service_focus as $service)
                                <li>
                                    <button type="button" class="{{ ($loop->first) ? 'services-chart-tabs-btn d-flex align-items-center justify-content-between active' : 'services-chart-tabs-btn d-flex align-items-center justify-content-between' }}" aria-label="{{ $service['name'] }}" data-name="{{ $service['name'] }}" data-id="{{ $service['id'] }}"></button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="profile-focus-chart-container">
                    @foreach($company->service_focus as $service)
                        <div class="{{ ($loop->first) ? 'profile-focus-chart-wrap d-flex' : 'profile-focus-chart-wrap d-flex hide' }}" data-id="{{ $service['id'] }}">
                            @if(array_key_exists('foci', $service) && !empty($service['foci']))
                                <div class="pie-chart-wrap d-flex flex-center">
                                    {!! generateFocusChart($service['foci']) !!}
                                    <span class="chart-tooltip"></span>
                                </div>
                                <div class="chart-legend-wrap flex-column gap-15">
                                    <div class="chart-legend-title">Focus of {{ $service['name'] }}</div>
                                    <ul class="chart-legend-list flex-column gap-15">
                                        @foreach($service['foci'] as $key => $focus)
                                            <li class="chart-legend-item d-inline-flex align-items-center justify-content-start gap-10" data-id="{{ $key + 1 }}" style="--fill-color:{{ $focus['color'] }}">
                                                @if(array_key_exists('url', $focus))
                                                    <a href="{{ $focus['url'] }}" class="chart-legend-item-link" target="_blank" aria-label="See More {{ $focus['name'] }} Providers" title="See More {{ $focus['name'] }} Providers">
                                                        <span>{{ $focus['name'] }}</span> - <span>{{ $focus['percentage'] }}%</span>
                                                    </a>
                                                @else
                                                    <span>{{ $focus['name'] }}</span> - <span>{{ $focus['percentage'] }}%</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <div class="no-focus-data flex-column flex-center gap-20">
                                    <p>{{ $company->company_name }}'s exceptional {{ $service['name'] }} services give clients a considerable advantage over the competition.</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
