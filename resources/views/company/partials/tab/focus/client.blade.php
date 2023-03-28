@section('companyFocusClient')
    @if(isset($clientFocus) && $clientFocus->isNotEmpty())
        <div class="client-focus-container">
            <h3>Client Focus</h3>
            <div class="entity-chart-container entity-focus-area-section-chart">
                @foreach($clientFocus as $focus)
                    <div class="entity-chart-bar custom_tooltip {{ ($focus->get('percentage') > 0) ? '' : 'hide' }}"
                         data-content="<i>{!! $focus->get('name') !!}</i>"
                         style="width: {{ ($focus->get('percentage') > 0) ? $focus->get('percentage') . '%' : '0px' }}">
                        {{ ($focus->get('percentage') > 0) ? $focus->get('percentage') . '%' : '' }}
                    </div>
                @endforeach
            </div>
            <ul class="focus-area-legend">
                @foreach($clientFocus as $focus)
                    <li>{!! $focus->get('short_name') !!}</li>
                @endforeach
            </ul>
            <div class="entity-slider-legend-container">
                <div id="carouselClientFocus_{{$company->id}}"
                     class="carousel slide entity-client-focus-slider" data-ride="carousel"
                     data-interval="false">
                    <div class="carousel-inner" role="listbox">
                        @foreach($clientFocus as $focus)
                            <div class="item carousel-item {{ ($loop->first) ? 'active' : '' }}">
                                <div class="entity-focus-slider-legend">{!! $focus->get('name') !!}</div>
                                <div class="entity-focus-slider-percentage">{{ $focus->get('percentage') }}%</div>
                            </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev left carousel-control"
                       href="#carouselClientFocus_{{$company->id}}" role="button"
                       data-slide="prev"></a>
                    <a class="carousel-control-next right carousel-control"
                       href="#carouselClientFocus_{{$company->id}}" role="button"
                       data-slide="next"></a>
                </div>
            </div>
        </div>
    @endif
@endsection
