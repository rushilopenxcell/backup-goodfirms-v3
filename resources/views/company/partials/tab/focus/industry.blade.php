@section('companyFocusIndustry')
    @if(!$industryFoci->isEmpty())
        <div class="industry-focus-container">
            <h3>Industry Focus</h3>
            <div class="entity-chart-container entity-focus-area-section-chart">
                @foreach($industryFoci as $industryFocus)
                    <div class="entity-chart-bar custom_tooltip"
                         data-content="<i>{{ $industryFocus->industry->name }}</i>"
                         style="width: {{ $industryFocus->percentage }}%">
                        {{ $industryFocus->percentage }}%
                    </div>
                @endforeach
            </div>
            <ul class="focus-area-legend">
                @foreach($industryFoci->take(3) as $industryFocus)
                    <li>{{ $industryFocus->industry->name }}</li>
                @endforeach
            </ul>
            <div class="entity-slider-legend-container">
                <div id="carouselIndustriesFocus_{{$company->id}}"
                     class="carousel slide entity-industries-focus-slider" data-ride="carousel"
                     data-interval="false">
                    <div class="carousel-inner" role="listbox">
                        @foreach($industryFoci as $industryFocus)
                            <div class="item carousel-item {{ ($loop->first) ? 'active' : '' }}">
                                <div class="entity-focus-slider-legend">{{ $industryFocus->industry->name }}</div>
                                <div class="entity-focus-slider-percentage">{{ $industryFocus->percentage }}%</div>
                            </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev left carousel-control"
                       href="#carouselIndustriesFocus_{{$company->id}}" role="button"
                       data-slide="prev"></a>
                    <a class="carousel-control-next right carousel-control"
                       href="#carouselIndustriesFocus_{{$company->id}}" role="button"
                       data-slide="next"></a>
                </div>
            </div>
        </div>
    @endif
@endsection
