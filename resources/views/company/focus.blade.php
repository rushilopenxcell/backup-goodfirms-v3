@section('focus')
    <section id="focus" class="focus-wrapper">
        <div class="container">
            <h2>Focus Areas<button type="button" class="collapse"></button></h2>
            @if($serviceFoci)
            <div class="focus-container service-focus-container">
                <h3>Service Focus</h3>
                <ul class="focus-area-legend">
                    @foreach($serviceFoci->slice(0, 5) as $serviceFocus)
                    <li>{{ $serviceFocus->category->name }}</li>
                    @endforeach
                </ul>
                <div class="entity-chart-container entity-focus-area-section-chart">
                    @php $otherServiceFocus = 0 @endphp
                    @foreach($serviceFoci as $serviceFocus)
                        @if($serviceFocus->percentage > 6)
                            <div class="entity-chart-bar custom_tooltip" data-content="<i>{{ $serviceFocus->category->name }}</i>" style="width: {{ $serviceFocus->percentage }}%">{{ $serviceFocus->percentage }}%</div>
                        @else
                            @php $otherServiceFocus += $serviceFocus->percentage; @endphp
                        @endif
                    @endforeach

                    @if($otherServiceFocus)
                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Other<i>" style="width: {{$otherServiceFocus}}%">{{$otherServiceFocus}}%</div>
                    @endif
                </div>
                <div class="entity-slider-legend-container">
                    <div id="carouselServiceFocus{{$company->id}}" class="carousel slide entity-service-focus-slider" data-ride="carousel" data-interval="false">
                        <div class="carousel-inner" role="listbox">

                            @php $otherServiceFocus = 0 @endphp
                            @foreach($serviceFoci as $key => $serviceFocus)
                                @if($serviceFocus->percentage > 6)
                                    <div class="item carousel-item {{ $key == 0 ? "active" : "" }}">
                                        <div class="entity-focus-slider-legend">{{ $serviceFocus->category->name }}</div>
                                        <div class="entity-focus-slider-percentage">{{ $serviceFocus->percentage }}%</div>
                                    </div>
                                @else
                                    @php $otherServiceFocus += $serviceFocus->percentage; @endphp
                                @endif
                            @endforeach

                            @if($otherServiceFocus)
                                <div class="item carousel-item">
                                    <div class="entity-focus-slider-legend">Other</div>
                                    <div class="entity-focus-slider-percentage">{{ $otherServiceFocus }}%</div>
                                </div>
                            @endif
                        </div>
                        <a class="carousel-control-prev left carousel-control" href="#carouselServiceFocus{{$company->id}}" role="button" data-slide="prev"></a>
                        <a class="carousel-control-next right carousel-control" href="#carouselServiceFocus{{$company->id}}" role="button" data-slide="next"></a>
                    </div>
                </div>
            </div>
            @endif

            @if((!empty($clientFocus) && ( $clientFocus->enterprise > 0 || $clientFocus->midmarket > 0 || $clientFocus->small > 0 ) ) || !$industryFoci->isEmpty())
                <div class="client-industry-focus-container">
                    @if(!empty($clientFocus))
                        <div class="client-focus-container">
                            <h3>Client Focus</h3>
                            <ul class="focus-area-legend"><li>Large Business(&gt; $1B)</li><li>Medium Business($10M - $1B)</li><li>Small Business(&lt; $10M)</li></ul>
                            <div class="entity-chart-container entity-focus-area-section-chart">
                                @if($clientFocus->enterprise > 0)
                                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Large Business(> $1B)</i>" style="width: {{ $clientFocus->enterprise }}%">{{ $clientFocus->enterprise }}%</div>
                                @endif
                                @if($clientFocus->midmarket > 0)
                                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Medium Business($10M - $1B)</i>" style="width: {{ $clientFocus->midmarket }}%">{{ $clientFocus->midmarket }}%</div>
                                @endif
                                @if($clientFocus->small > 0)
                                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Small Business(< $10M)</i>" style="width: {{ $clientFocus->small }}%">{{ $clientFocus->small }}%</div>
                                @endif
                            </div>
                            <div class="entity-slider-legend-container">
                                <div id="carouselClientFocus{{$company->id}}" class="carousel slide entity-client-focus-slider" data-ride="carousel" data-interval="false">
                                    <div class="carousel-inner" role="listbox">
                                        @if($clientFocus->enterprise > 0)
                                        <div class="item carousel-item active">
                                            <div class="entity-focus-slider-legend">Large Business(&gt; $1B)</div>
                                            <div class="entity-focus-slider-percentage">{{ $clientFocus->enterprise }}%</div>
                                        </div>
                                        @endif
                                        @if($clientFocus->midmarket > 0)
                                        <div class="item carousel-item">
                                            <div class="entity-focus-slider-legend">Medium Business($10M - $1B)</div>
                                            <div class="entity-focus-slider-percentage">{{ $clientFocus->midmarket }}%</div>
                                        </div>
                                        @endif
                                        @if($clientFocus->small > 0)
                                        <div class="item carousel-item">
                                            <div class="entity-focus-slider-legend">Small Business(&lt; $10M)</div>
                                            <div class="entity-focus-slider-percentage">{{ $clientFocus->small }}%</div>
                                        </div>
                                        @endif
                                    </div>
                                    <a class="carousel-control-prev left carousel-control" href="#carouselClientFocus{{$company->id}}" role="button" data-slide="prev"></a>
                                    <a class="carousel-control-next right carousel-control" href="#carouselClientFocus{{$company->id}}" role="button" data-slide="next"></a>
                                </div>
                            </div>
                        </div>
                    @endif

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
                                        <div class="entity-chart-bar custom_tooltip" data-content="<i>{{ $industryFocus->industry->name }}</i>" style="width: {{ $industryFocus->percentage }}%">
                                            {{ $industryFocus->percentage }}%</div>
                                    @else
                                        @php $otherIndustryFocus += $industryFocus->percentage; @endphp
                                    @endif
                                @endforeach

                                @if($otherIndustryFocus)
                                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Other<i>" style="width: {{$otherIndustryFocus}}%">{{$otherIndustryFocus}}%</div>
                                @endif

                            </div>
                            <div class="entity-slider-legend-container">
                                <div id="carouselIndustriesFocus{{$company->id}}" class="carousel slide entity-industries-focus-slider" data-ride="carousel" data-interval="false">
                                    <div class="carousel-inner" role="listbox">
                                        @php $otherIndustryFocus = 0; @endphp
                                        @foreach($industryFoci as $industryFocus)
                                            @if($industryFocus->percentage > 6)
                                                <div class="item carousel-item {{ ($loop->first) ? 'active' : '' }}">
                                                    <div class="entity-focus-slider-legend">{{ $industryFocus->industry->name }}</div>
                                                    <div class="entity-focus-slider-percentage">{{ $industryFocus->percentage }}%</div>
                                                </div>
                                            @else
                                                @php $otherIndustryFocus += $industryFocus->percentage; @endphp
                                            @endif
                                        @endforeach

                                        @if($otherIndustryFocus)
                                            <div class="item carousel-item">
                                                <div class="entity-focus-slider-legend">Other</div>
                                                <div class="entity-focus-slider-percentage">{{ $otherIndustryFocus }}%</div>
                                            </div>
                                        @endif
                                    </div>
                                    <a class="carousel-control-prev left carousel-control" href="#carouselIndustriesFocus{{$company->id}}" role="button" data-slide="prev"></a>
                                    <a class="carousel-control-next right carousel-control" href="#carouselIndustriesFocus{{$company->id}}" role="button" data-slide="next"></a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
