@php
    use Illuminate\Support\Arr;
    use App\Support\ArrayUtility;
@endphp
<details class="key-details list-tab-content m-active active" open>
    <summary class="m-list-tab-head key-details-tab active" data-tab="key-details">Services</summary>
    <div class="list-tab-container">
        @if(!empty($services = ArrayUtility::extract($company->service_focus, '{n}.{n}[is_parent=1]')) && !empty($currentService = Arr::first($services, null, [])))
            <div class="services-list-wrap">
                <div class="heading">Service Focus</div>
                <p class="sub-heading">Explore a few core services offered by {{ $company->company_name }} to its clients across the globe</p>
                <div class="firm-services-wrap">
                    <button type="button"
                            class="service-active-btn">{{ (array_key_exists('name', $currentService)) ? $currentService['name'] : '' }}</button>
                    <div class="company-services">
                        <ul>
                            @foreach($services as $service)
                                <li>
                                    <button type="button" data-target="focus-list-{{ $loop->iteration }}"
                                            class="service-tab-btn {{ ($loop->first) ? 'active' : '' }}">
                                        {{ $service['name'] }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @foreach($company->service_focus as $companyServices)
                    @if(!empty($focuses = ArrayUtility::extract($companyServices, '{n}[is_parent!=1]')))
                        <ul class="focus-list-wrap focus-list-{{ $loop->iteration }} {{ ($loop->first) ? 'active' : '' }}">
                            @foreach($focuses as $focus)
                                <li>{{ $focus['name'] }}</li>
                            @endforeach
                        </ul>
                    @elseif(!empty($currentService = Arr::first($companyServices, null, [])))
                        <div class="focus-list-wrap no-focus-data focus-list-{{ $loop->iteration }}">
                            <p>{{ $company->company_name }} exceptional {{ (array_key_exists('name', $currentService)) ? $currentService['name'] : '' }} services give clients a considerable advantage
                                over the competition.</p>
                        </div>
                    @else
                        <div class="focus-list-wrap no-focus-data focus-list-{{ $loop->iteration }}"></div>
                    @endif
                @endforeach
            </div>
        @endif

        @if(!empty($company->tabs['industries']) || !empty($company->tabs['clients']))
            @if(!empty($company->tabs['industries']))
                <div class="industry-list-wrap">
                    <div class="heading">Industry</div>
                    <ul>
                        @foreach($company->tabs['industries'] as $industry)
                            <li class="{{ ($loop->iteration > 8) ? 'hide' : '' }}">
                                <div class="title">
                                    {{ $industry }}
                                    @if($loop->iteration === 8 && $loop->remaining > 0)
                                        <button type="button" aria-label="view-all-industries" class="view-all-industries"
                                                data-view-more="+ {{ $loop->remaining }} {{ Str::plural('Industry', $loop->remaining) }}"></button>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                {{-- <div class="industry-list-wrap">
                        <div class="no-focus-data">
                            <p>NMG Technologies's exceptional IoT Development services give clients a considerable advantage over the competition.</p>
                        </div>
                    </div> --}}
            @endif

            @if(!empty($company->tabs['clients']))
                <div class="client-focus-wrap">
                    <div class="heading">Client Focus</div>
                    <div class="client-focus-details">
                        @foreach($company->tabs['clients'] as $client => $percentage)
                            <div class="item-wrap">
                                <div class="firm-focus-chart">
                                    <span class="firm-focus-item" style="width: {{ $percentage }}%"></span>
                                </div>
                                <div class="focus-percentage">{{ $percentage }}% {{ $client }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- <div class="client-focus-wrap">
                    <div class="no-focus-data">
                        <p>NMG Technologies's exceptional IoT Development services give clients a considerable advantage over
                            the competition.</p>
                    </div>
                </div> --}}
            @endif
        @else
            {{-- <div class="empty-industry-clients no-focus-data">
                <p>{...company name...}, founded in {.year.}, is backed by a professional team of 50 - 249 employees, and has 0 reviews and 0 case studies posted on GoodFirms.</p>
            </div> --}}
        @endif
    </div>
</details>
