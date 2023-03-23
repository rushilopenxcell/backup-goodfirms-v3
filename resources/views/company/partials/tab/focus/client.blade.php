@section('companyFocusClient')
    @if(isset($clientFocus) && !empty($clientFocus))
        <div class="client-focus-container">
            <h3>Client Focus</h3>
            <ul class="focus-area-legend">
                <li>Large Business(&gt; $1B)</li>
                <li>Medium Business($10M - $1B)</li>
                <li>Small Business(&lt; $10M)</li>
            </ul>
            <div class="entity-chart-container entity-focus-area-section-chart">
                <div class="entity-chart-bar custom_tooltip {{ ($clientFocus->enterprise > 0) ? '' : 'hide' }}"
                     data-content="<i>Large Business(> $1B)</i>"
                     style="width: {{ ($clientFocus->enterprise > 0) ? $clientFocus->enterprise . '%' : '0px' }}">
                    {{ ($clientFocus->enterprise > 0) ? $clientFocus->enterprise . '%' : '' }}
                </div>
                <div class="entity-chart-bar custom_tooltip {{ ($clientFocus->midmarket > 0) ? '' : 'hide' }}"
                     data-content="<i>Medium Business($10M - $1B)</i>"
                     style="width: {{ ($clientFocus->midmarket > 0) ? $clientFocus->midmarket . '%' : '0px' }}">
                    {{ ($clientFocus->midmarket > 0) ? $clientFocus->midmarket . '%' : '' }}
                </div>
                <div class="entity-chart-bar custom_tooltip {{ ($clientFocus->small > 0) ? '' : 'hide' }}"
                     data-content="<i>Small Business(< $10M)</i>"
                     style="width: {{ ($clientFocus->small > 0) ? $clientFocus->small . '%' : '0px' }}">
                    {{ ($clientFocus->small > 0) ? $clientFocus->small . '%' : '' }}
                </div>
            </div>
            <div class="entity-slider-legend-container">
                <div id="carouselClientFocus_{{$company->id}}"
                     class="carousel slide entity-client-focus-slider" data-ride="carousel"
                     data-interval="false">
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
