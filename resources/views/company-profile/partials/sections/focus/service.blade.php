@section('profile-sections-focus-service')
    @if($company->service_focus->isNotEmpty())
        <div class="profile-service-focus-wrap flex-column gap-30 box-padding">
            <h2 class="profile-focus-title box-main-title accordion-title">Service Focus</h2>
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
                                    @if(!empty($mainCategoryMenuURL[$service['id']]))
                                    <div class="chart-legend-title d-flex gap-10">Focus of {{ $service['name'] }} <a title="{{ $service['name'] }}" href="{{$mainCategoryMenuURL[$service['id']]}}" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"></path></svg></a></div>
                                    @else
                                        <div class="chart-legend-title">Focus of {{ $service['name'] }}</div>
                                    @endif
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
