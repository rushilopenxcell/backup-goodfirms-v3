@section('profile-sections-features')
    @if (isset($software['categories']))
        <section id="features" class="profile-focus-section">
            <div class="container">
                <div class="profile-focus-wrap border-lite-radius">
                    <div class="profile-service-focus-wrap flex-column gap-30 box-padding">
                        <h2 class="profile-focus-title box-main-title accordion-title">{{ $software->name }} Core Features</h2>
                        <div class="profile-service-chart-wrap d-flex align-items-start">
                            <div class="profile-services-wrap">
                                <button type="button" class="services-chart-selected-tab justify-content-between align-items-center">{{ array_key_exists('category_name', $software['categories'][0]) ? $software['categories'][0]['category_name'] : '' }}</button>
                                <div class="scrollable-list">
                                    <ul class="services-chart-list flex-column gap-10">
                                        @foreach($software['categories'] as $feature)
                                            <li>
                                                <button type="button" class="{{ ($loop->first) ? 'services-chart-tabs-btn d-flex align-items-center justify-content-between active' : 'services-chart-tabs-btn d-flex align-items-center justify-content-between' }}" aria-label="{{ $feature['category_name'] }}" data-name="{{ $feature['category_name'] }}" data-id="{{ $feature['type'] }}"></button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="profile-focus-chart-container">
                                @foreach($software['categories'] as $feature)
                                    <div class="{{ ($loop->first) ? 'profile-focus-chart-wrap flex-column' : 'profile-focus-chart-wrap flex-column hide' }}" data-id="{{ $feature['type'] }}">
                                        @if(array_key_exists('options', $feature) && !empty($feature['options']))
                                            @php
                                                $category_name = str_replace("Software","",$feature['category_name']);
                                            @endphp
                                            <a class="chart-legend-title d-flex align-center gap-10" title="{{ $category_name }}" href="{{url($feature['type'])}}/" target="_blank">Focus of {{ $category_name }} Feature<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"></path></svg></a>
                                            <ul class="feature-legend-list flex-column gap-15">
                                                @foreach($feature['options'] as $key => $focus)
                                                    <li>{{ $focus }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
