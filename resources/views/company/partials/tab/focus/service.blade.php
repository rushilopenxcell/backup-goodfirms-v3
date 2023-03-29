@section('companyFocusService')
    @if(!$serviceFoci->isEmpty())
        <div class="focus-container service-focus-container">
            <h3>Service Focus</h3>
            <div class="entity-chart-container entity-focus-area-section-chart">
                @foreach($serviceFoci as $serviceFocus)
                    <div class="entity-chart-bar custom_tooltip"
                         data-content="<i>{{ $serviceFocus->category->name }}</i>"
                         style="width: {{ $serviceFocus->percentage }}%">
                        {{ $serviceFocus->percentage }}%
                    </div>
                @endforeach
            </div>
            <ul class="focus-area-legend">
                @foreach($serviceFoci->take(5) as $serviceFocus)
                    <li>{{ $serviceFocus->category->name }}</li>
                @endforeach
            </ul>
            <div class="entity-slider-legend-container">
                <div id="carouselServiceFocus_{{$company->id}}"
                     class="carousel slide entity-service-focus-slider" data-ride="carousel"
                     data-interval="false">
                    <div class="carousel-inner" role="listbox">
                        @foreach($serviceFoci as $key => $serviceFocus)
                            <div class="item carousel-item {{ ($loop->first) ? 'active' : '' }}">
                                <div class="entity-focus-slider-legend">
                                    {{ $serviceFocus->category->name }}
                                </div>
                                <div class="entity-focus-slider-percentage">
                                    {{ $serviceFocus->percentage }}%
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev left carousel-control"
                       href="#carouselServiceFocus_{{$company->id}}" role="button" data-slide="prev"></a>
                    <a class="carousel-control-next right carousel-control"
                       href="#carouselServiceFocus_{{$company->id}}" role="button" data-slide="next"></a>
                </div>
            </div>
        </div>
    @endif
@endsection
