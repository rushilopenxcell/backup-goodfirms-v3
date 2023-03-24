@section('companyFocusIndustry')
    @if(!$industryFoci->isEmpty())
        <div class="industry-focus-container">
            <h3>Industry Focus</h3>
            <ul class="focus-area-legend">
                @foreach($industryFoci->slice(0, 5) as $industryFocus)
                    <li>{{ $industryFocus->industry->name }}</li>
                @endforeach
            </ul>
            <div class="entity-chart-container entity-focus-area-section-chart">
                @php $otherIndustryFocus = 0; @endphp

                @foreach($industryFoci as $industryFocus)
                    @if($industryFocus->percentage > 6)
                        <div class="entity-chart-bar custom_tooltip"
                             data-content="<i>{{ $industryFocus->industry->name }}</i>"
                             style="width: {{ $industryFocus->percentage }}%">
                            {{ $industryFocus->percentage }}%
                        </div>
                    @else
                        @php $otherIndustryFocus += $industryFocus->percentage; @endphp
                    @endif
                @endforeach

                @if($otherIndustryFocus)
                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Other<i>"
                         style="width: {{$otherIndustryFocus}}%">{{$otherIndustryFocus}}%
                    </div>
                @endif

            </div>
            <div class="entity-slider-legend-container">
                <div id="carouselIndustriesFocus{{$company->id}}"
                     class="carousel slide entity-industries-focus-slider" data-ride="carousel"
                     data-interval="false">
                    <div class="carousel-inner" role="listbox">
                        @php $otherIndustryFocus = 0; @endphp
                        @foreach($industryFoci as $industryFocus)
                            @if($industryFocus->percentage > 6)
                                <div
                                    class="item carousel-item {{ ($loop->first) ? 'active' : '' }}">
                                    <div
                                        class="entity-focus-slider-legend">{{ $industryFocus->industry->name }}</div>
                                    <div
                                        class="entity-focus-slider-percentage">{{ $industryFocus->percentage }}
                                        %
                                    </div>
                                </div>
                            @else
                                @php $otherIndustryFocus += $industryFocus->percentage; @endphp
                            @endif
                        @endforeach

                        @if($otherIndustryFocus)
                            <div class="item carousel-item">
                                <div class="entity-focus-slider-legend">Other</div>
                                <div
                                    class="entity-focus-slider-percentage">{{ $otherIndustryFocus }}
                                    %
                                </div>
                            </div>
                        @endif
                    </div>
                    <a class="carousel-control-prev left carousel-control"
                       href="#carouselIndustriesFocus{{$company->id}}" role="button"
                       data-slide="prev"></a>
                    <a class="carousel-control-next right carousel-control"
                       href="#carouselIndustriesFocus{{$company->id}}" role="button"
                       data-slide="next"></a>
                </div>
            </div>
        </div>
    @endif
@endsection
