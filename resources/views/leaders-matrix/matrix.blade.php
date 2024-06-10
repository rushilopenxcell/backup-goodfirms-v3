@include('leaders-matrix.partials.matrix.header')
@section('leadersMatrix')

    @yield('leadersMatrixHeader')

    <section class="leaders-matrix-graph-wrapper">
        <div class="container">
            <div class="leaders-matrix-graph-container">
                <div class="lm-header-wrapper">
                    <h2>GoodFirms Leaders Matrix</h2>
                    <p>Explore our Leaders Matrix below or click a company for more details.</p>
                </div>
                <div class="lm-graph-wrapper">
                    <div class="lm-graph-container" id="lm-graph-container">
                    </div>
                    <div class="lm-companies-list-container">
                        <div class="lm-companies-list-wrapper">
                            <ol class="lm-companies-list"></ol>
                        </div>
                        <div class="lm-companies-detail-wrapper hide">
                            <div class="lm-item-detail"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @isset($industryLeaders)

        <section class="top-industry-leaders-wrapper leaders-matrix-companies-list">
            <div class="container">
                <div class="top-industry-leaders-container">
                    <div class="top-industry-header-wrapper">
                        <h2>Leaders Matrix Companies</h2>
                        <p>Companies shortlisted in our Leaders Matrix have extensive experience in providing
                            exceptional services.</p>
                    </div>
                    <div class="top-industry-leaders-list">

                        @foreach($industryLeaders as $index => $company)
                            @php
                                if(($company->sponsor_type > 0) && (!empty($company->company_profile->website) && empty(parse_url($company->company_profile->website, PHP_URL_QUERY)))) {
                                    $companyWebsiteURL = $company->company_profile->website . '?utm_source=GoodFirms&utm_medium=referral';
                                } else {
                                    $companyWebsiteURL = $company->company_profile->website;
                                }

                                if($company->sponsor_type > 0) {
                                    $companyWebsite = $companyWebsiteURL;
                                } else {
                                    $companyWebsite = route('company.profile', ['slug' => $company['company_profile']['slug']]);
                                }
                            @endphp
                            <div class="leaders-matrix-firm firm-wrapper"
                                 data-item-id="{{ $company['company_profile']['id'] }}">
                                <div class="firm-header">
                                    <div class="firm-header-wrapper">
                                        <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
                                           href="{{ $companyWebsite }}"
                                           target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                                            <img class="lazy"
                                                 data-src="{{ $company['company_profile']['listing_logo'] }}"
                                                 alt="{{ $company['company_profile']['company_name'] }}">
                                        </a>
                                        <h3>
                                            <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
                                               href="{{ $companyWebsite }}"
                                               target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>{{ $company['company_profile']['company_name'] }}</a>
                                        </h3>
                                        <div class="tagline">{{ $company['company_profile']['tagline'] }}</div>
                                        <div class="review-link-wrapper">
                                            <a target="_blank"
                                               href="{{ route('company.profile', ['slug' => $company['company_profile']['slug']]) }}"
                                               title="{{ $company['company_profile']['company_name'] }}"
                                               class="visit-profile"><span class="review-count">Visit Profile</span></a>
                                        </div>
                                    </div>
                                    <a target="_blank" class="visit-website web-url list-blue-link" rel="nofollow"
                                       href="{{ $companyWebsiteURL }}">Visit website</a>
                                    <button type="button" class="lm-item-close-container">
                                        <svg class="lm-item-close" width="25" height="25" viewBox="0 0 25 25"
                                             fill="none">
                                            <rect width="25" height="25" fill="white" fill-opacity="0.01"/>
                                            <path d="M7.25 7.25L17.25 17.25" stroke="#757982" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M7.25 17.25L17.25 7.25" stroke="#757982" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="firm-services-progresses-container">
                                    <div class="firm-services-container">
                                        <div class="firm-pricing">
                                            <span>Hourly Rate:</span>{{ ( $company['company_profile']['hourly_rate'] != 'NA' ) ? $company['company_profile']['hourly_rate'] . '/hr' : $company['company_profile']['hourly_rate'] }}
                                        </div>
                                        <div class="firm-employees">
                                            <span>Employee:</span>{{ $company['company_profile']['total_employees'] }}
                                        </div>
                                        <div class="firm-location"><span>Location:</span>
                                            @if( !empty( $companiesLocations[ $company['company_profile']['id'] ] ) )
                                                @php $tmpcountry = 1; @endphp
                                                @foreach($companiesLocations[ $company['company_profile']['id'] ] as $lkey => $lvalue )
                                                    @php
                                                        if( $lvalue['country_name'] && $tmpcountry <= 2 ) {

                                                            if( $tmpcountry == 2 )
                                                                echo ", ";

                                                            echo country_code_to_country( $lvalue['country_name'] );
                                                            $tmpcountry++;
                                                        }
                                                    @endphp
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                    <div class="firm-progresses-container">
                                        <div class="firm-core-progress-container">
                                            <div class="lm-item-progresses-title">Core Competencies</div>
                                            <div class="lm-item-core-progress-wrapper">
                                                <div class="lm-item-core-progress">
                                                    <div class="lm-item-progress-bar-overlay blue-overlay"
                                                         style="width: {{ $company['service_focus'] }}%"> {{ $company['service_focus'] }}</div>
                                                    <div class="lm-item-progress-bar-overlay dark-blue-overlay"
                                                         style="width: {{ $company['portfolio'] }}%"> {{ $company['portfolio'] }} </div>
                                                </div>
                                                <div class="lm-item-core-type">
                                                    <div class="service-item-core">Service Focus</div>
                                                    <div class="portfolio-core">Portfolio</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="firm-performance-progress-container">
                                            <div class="lm-item-progresses-title">360-Performance View</div>
                                            <div class="lm-item-core-progress-wrapper">
                                                <div class="lm-item-core-progress">
                                                    <div class="lm-item-progress-bar-overlay teal-overlay"
                                                         style="width: {{ $company['client_review'] }}%"> {{ $company['client_review'] }} </div>
                                                    <div class="lm-item-progress-bar-overlay yellow-overlay"
                                                         style="width: {{ $company['market_presence'] }}%"> {{ $company['market_presence'] }} </div>
                                                    <div class="lm-item-progress-bar-overlay red-overlay"
                                                         style="width: {{ $company['goodfirms_score'] }}%"> {{ $company['goodfirms_score'] }} </div>
                                                </div>
                                                <div class="lm-item-core-type">
                                                    <div class="client-review-core">Client Review</div>
                                                    <div class="market-presence-core">Market Presence</div>
                                                    <div class="goodFirms-score-core">GoodFirms Score</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

    @endisset

    @isset($industryContenders)

        <section class="top-industry-leaders-wrapper industry-contenders-wrapper noteworthy-companies">
            <div class="container">
                <div class="industry-contenders-container">
                    <div class="industry-contenders-wrapper">
                        <h2>More Noteworthy Companies</h2>
                    </div>
                    <div class="top-industry-leaders-list">

                        @foreach($industryContenders as $index => $company)
                            @php
                                if(($company->sponsor_type > 0) && (!empty($company->company_profile->website) && empty(parse_url($company->company_profile->website, PHP_URL_QUERY)))) {
                                    $companyWebsiteURL = $company->company_profile->website . '?utm_source=GoodFirms&utm_medium=referral';
                                } else {
                                    $companyWebsiteURL = $company->company_profile->website;
                                }

                                if($company->sponsor_type > 0) {
                                    $companyWebsite = $companyWebsiteURL;
                                } else {
                                    $companyWebsite = route('company.profile', ['slug' => $company['company_profile']['slug']]);
                                }
                            @endphp
                            <div class="leaders-matrix-firm firm-wrapper"
                                 data-item-id="{{ $company['company_profile']['id'] }}">
                                <div class="firm-header">
                                    <div class="firm-header-wrapper">
                                        <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
                                           href="{{ $companyWebsite }}"
                                           target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                                            <img class="lazy"
                                                 data-src="{{ $company['company_profile']['listing_logo'] }}"
                                                 alt="{{ $company['company_profile']['company_name'] }}">
                                        </a>
                                        <h3>
                                            <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
                                               href="{{ $companyWebsite }}"
                                               target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>{{ $company['company_profile']['company_name'] }}</a>
                                        </h3>
                                        <div class="tagline">{{ $company['company_profile']['tagline'] }}</div>
                                        <div class="review-link-wrapper">
                                            <a target="_blank"
                                               href="{{ route('company.profile', ['slug' => $company['company_profile']['slug']]) }}"
                                               title="{{ $company['company_profile']['company_name'] }}"
                                               class="visit-profile"><span class="review-count">Visit Profile</span></a>
                                        </div>
                                    </div>
                                    <a target="_blank" class="visit-website web-url list-blue-link" rel="nofollow"
                                       href="{{ $companyWebsiteURL }}">Visit website</a>
                                    <button type="button" class="lm-item-close-container">
                                        <svg class="lm-item-close" width="25" height="25" viewBox="0 0 25 25"
                                             fill="none">
                                            <rect width="25" height="25" fill="white" fill-opacity="0.01"/>
                                            <path d="M7.25 7.25L17.25 17.25" stroke="#757982" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M7.25 17.25L17.25 7.25" stroke="#757982" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="firm-services-progresses-container">
                                    <div class="firm-services-container">
                                        <div class="firm-pricing">
                                            <span>Hourly Rate:</span> {{ ( $company['company_profile']['hourly_rate'] != 'NA' ) ? $company['company_profile']['hourly_rate'] . '/hr' : $company['company_profile']['hourly_rate'] }}
                                        </div>
                                        <div class="firm-employees">
                                            <span>Employee:</span> {{ $company['company_profile']['total_employees'] }}
                                        </div>
                                        <div class="firm-location"><span>Location:</span>
                                            @php
                                                if( !empty( $companiesLocations[ $company['company_profile']['id'] ] ) ) {

                                                    $index = 1;
                                                    foreach( $companiesLocations[ $company['company_profile']['id'] ] as $location ) {

                                                        if( $location['country_name'] && $index <= 2 ) {

                                                            if( $index == 2 )
                                                                echo ", ";

                                                            echo country_code_to_country( $location['country_name'] );
                                                            $index++;
                                                        }
                                                    }
                                                }
                                            @endphp
                                        </div>
                                    </div>
                                    <div class="firm-progresses-container">
                                        <div class="firm-core-progress-container">
                                            <div class="lm-item-progresses-title">Core Competencies</div>
                                            <div class="lm-item-core-progress-wrapper">
                                                <div class="lm-item-core-progress">
                                                    <div class="lm-item-progress-bar-overlay blue-overlay"
                                                         style="width: {{ $company['service_focus'] }}%"> {{ $company['service_focus'] }}</div>
                                                    <div class="lm-item-progress-bar-overlay dark-blue-overlay"
                                                         style="width: {{ $company['portfolio'] }}%">{{ $company['portfolio'] }}</div>
                                                </div>
                                                <div class="lm-item-core-type">
                                                    <div class="service-item-core">Service Focus</div>
                                                    <div class="portfolio-core">Portfolio</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="firm-performance-progress-container">
                                            <div class="lm-item-progresses-title">360-Performance View</div>
                                            <div class="lm-item-core-progress-wrapper">
                                                <div class="lm-item-core-progress">
                                                    <div class="lm-item-progress-bar-overlay teal-overlay"
                                                         style="width: {{ $company['client_review'] }}%"> {{ $company['client_review'] }} </div>
                                                    <div class="lm-item-progress-bar-overlay yellow-overlay"
                                                         style="width: {{ $company['market_presence'] }}%"> {{ $company['market_presence'] }} </div>
                                                    <div class="lm-item-progress-bar-overlay red-overlay"
                                                         style="width: {{ $company['goodfirms_score'] }}%"> {{ $company['goodfirms_score'] }} </div>
                                                </div>
                                                <div class="lm-item-core-type">
                                                    <div class="client-review-core">Client Review</div>
                                                    <div class="market-presence-core">Market Presence</div>
                                                    <div class="goodFirms-score-core">GoodFirms Score</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

    @endisset

    @section('js')
        @if(isset($chartData))
            @php
                $chartData = mb_convert_encoding($chartData, 'UTF-8', 'UTF-8');
            @endphp
        @endif
        <script src="{{ asset_url('static/js/resource-chart.js') }}"></script>
        <script type="text/javascript">
            var chart = new Highcharts.Chart({
                chart: {
                    renderTo: 'lm-graph-container',
                    defaultSeriesType: 'scatter',
                    backgroundColor: '#ffffff',
                    plotBackgroundColor: '#ffffff',
                    plotBorderColor: '#dce2ee',
                    plotBorderWidth: 1,
                    margin: [1, 35, 45, 1],
                    //height: '100%',
                    style: {
                        fontFamily: 'Roboto'
                    },
                    events: {
                        load: function () {

                            this.__setCustomLegend();

                            this.__enableLegendTooltip();

                            this.__setHeight();

                            this.__resizefn();

                            $(window).resize(this.__setHeight);
                        },
                        resize: function () {
                            this.__resizefn();
                        }
                    }
                },
                title: {
                    text: null
                },
                credits: {
                    enabled: false
                },
                xAxis: {
                    labels: {
                        enabled: false
                    },
                    title: {
                        useHTML: true,
                        enabled: true,
                        text: 'Core Competencies',
                        margin: 0,
                        style: {
                            'background-color': '#E4E8F2',
                            'padding': '0 17px',
                            'height': '30px',
                            'border-radius': '0 0 4px 4px',
                            color: '#00174A',
                            fontSize: '15px',
                            lineHeight: '30px',
                        }
                    },
                    min: 50,
                    max: 110,
                    startOnTick: false,
                    endOnTick: false,
                    tickInterval: 40,
                    minorTickInterval: 10,
                    gridLineWidth: 1,
                    gridLineColor: '#7F8BA5',
                    minorGridLineColor: '#E4E8F2',
                    minorGridLineWidth: 2,
                    lineColor: '#E4E8F2',
                    minorGridLineDashStyle: 'shortdot',
                    lineWidth: 2,
                    borderRadius: 4,
                    minorTickLength: 0,
                    tickLength: 0
                },
                yAxis: {
                    opposite: true,
                    labels: {
                        enabled: false,
                    },
                    title: {
                        useHTML: true,
                        enabled: true,
                        text: '360-Performance View',
                        margin: 5,
                        fillColor: '#000',
                        style: {
                            'background-color': '#E4E8F2',
                            'padding': '0 17px',
                            'height': '30px',
                            'border-radius': '4px 4px 0 0',
                            color: '#00174A',
                            fontSize: '15px',
                            lineHeight: '30px',


                        }
                    },
                    min: 50,
                    max: 110,
                    startOnTick: false,
                    endOnTick: false,
                    tickInterval: 40,
                    minorTickInterval: 10,
                    gridLineWidth: 1,
                    gridLineColor: '#7F8BA5',
                    minorGridLineColor: '#E4E8F2',
                    minorGridLineWidth: 2,
                    lineColor: '#E4E8F2',
                    minorGridLineDashStyle: 'shortdot',
                    lineWidth: 2,
                    borderRadius: 4,
                    minorTickLength: 0,
                    tickLength: 0
                },
                legend: {
                    enabled: false
                },
                tooltip: {
                    hideDelay: 50000,
                    enabled: true,
                    distance: 15,
                    backgroundColor: '#fff',
                    borderColor: '#E4E8F2',
                    borderRadius: 8,
                    borderWidth: 1,
                    shadow: true,
                    padding: 1,
                    useHTML: true,
                    style: {
                        color: '#00174A',
                        textAlign: 'center',
                        fontSize: '12px',
                        fontWeight: 400,
                        lineHeight: 1.42857143
                    },
                    formatter: function () {
                        return this.point.name
                    }
                },
                plotOptions: {
                    series: {
                        allowPointSelect: true,
                        events: {
                            click: function (event) {
                                event.point.select(false);
                                chart.__switchToFullCard(event.point);
                            }
                        },
                        marker: {
                            enabled: true,
                            symbol: 'circle',
                            radius: 9,
                            states: {
                                hover: {
                                    fillColor: '#3a7af3',
                                    radius: 11,
                                    lineColor: '#7F8BA5',
                                    lineWidth: 2,
                                    radiusPlus: 2
                                },
                                select: {
                                    fillColor: '#3a7af3',
                                    radius: 11,
                                    lineColor: '#3a7af3',
                                    lineWidth: 2,
                                    radiusPlus: 2
                                }
                            }
                        },
                        stickyTracking: false,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true,
                            inside: true,
                            shape: 'circle',
                            align: 'center',
                            y: -1,
                            x: -1,
                            verticalAlign: 'middle',
                            formatter: function () {
                                return this.colorIndex;
                            },
                            style: {
                                color: '#FFFFFF',
                                textOutline: 'none',
                                fontSize: '10px',
                                fontWeight: 600,
                                lineHeight: '18px',
                                textAlign: 'center',
                            }
                        },
                        states: {
                            inactive: {
                                opacity: 1
                            }
                        }
                    }
                },
                series: [{
                    data: {!! isset($chartData) ? json_encode($chartData, JSON_THROW_ON_ERROR) : "{}" !!}
                }]
            }, function (chart) {

                chart.__setHeight = function () {
                    chart.setSize($('.lm-graph-container').width(), $('.lm-graph-container').width() + 10);
                    chart.reflow();
                }

                chart.__setCustomLegend = function () {

                    $legend = $('.lm-companies-list');

                    if (chart.series.length) {

                        $.each(chart.series, function (seriesIndex) {

                            if (this.data.length) {

                                $.each(this.data, function (dataIndex) {
                                    $legend.append('<li class="item" data-seriesIndex="' + seriesIndex + '" data-pointIndex="' + dataIndex + '"><span class="symbol highcharts-color-' + this.colorIndex + '">' + this.colorIndex + '</span><span class="company-name"><span>' + this.name + '</span></span></li>');
                                });
                            }
                        });
                    }
                }

                chart.__enableLegendTooltip = function () {

                    $('.lm-companies-list .item').hover(
                        function () {

                            let point = chart.series[$(this).data('seriesindex')].data[$(this).data('pointindex')];
                            point.setState('hover');
                            chart.tooltip.refresh(point);
                        }, function () {

                            let point = chart.series[$(this).data('seriesindex')].data[$(this).data('pointindex')];
                            point.setState('normal');
                            chart.tooltip.hide(0);
                        }
                    );
                }

                chart.__switchToFullCard = function (point) {

                    $('.lm-companies-detail-wrapper .lm-item-detail').html($('.top-industry-leaders-wrapper').find('.leaders-matrix-firm[data-item-id="' + point.pointId + '"] ').html());
                    // $( '.lm-companies-detail-wrapper .lm-item-detail' ).find( '.lm-item-logo-wrapper img' ).attr( 'src', $('.top-industry-leaders-wrapper').find('.leaders-matrix-firm[data-item-id="' + point.pointId + '"] .lm-item-summary .lm-item-logo-wrapper img').attr( 'lsrc' ) );
                    $('.lm-companies-list-wrapper').addClass('hide');
                    $('.lm-companies-detail-wrapper').removeClass('hide');
                    //$('[data-toggle="tooltip"]').tooltip();
                }

                chart.__resizefn = function () {

                    $('#quadrantLabel1, #quadrantLabel2, #quadrantLabel3, #quadrantLabel4').remove();

                    var quadrantLabel1 = chart.renderer.text('Industry Leaders').css({
                        color: '#7F8BA5',
                        fontSize: '11px',
                        lineHeight: 1.88,
                        textTransform: 'uppercase'
                    }).add();

                    var quadrantLabel1Box = quadrantLabel1.getBBox();
                    // var x = chart.plotLeft + ( (chart.plotWidth  * 0.5) + ( (chart.plotWidth  * 0.5) * 0.5 ) ) - (quadrantLabel1Box.width * 0.5);
                    // var y = chart.plotTop  + ( (chart.plotHeight * 0.5) - ( (chart.plotHeight * 0.5) - 50 ) ) - (quadrantLabel1Box.height * 0.5);
                    var x = chart.plotWidth - (quadrantLabel1Box.width + 5);
                    var y = chart.plotTop + 13;
                    quadrantLabel1.attr({x: x, y: y, zIndex: 2, id: 'quadrantLabel1'});

                    var quadrantLabel2 = chart.renderer.text('Industry Contenders').css({
                        color: '#7F8BA5',
                        fontSize: '11px',
                        lineHeight: 1.88,
                        textTransform: 'uppercase'
                    }).add();

                    var quadrantLabel2Box = quadrantLabel2.getBBox();

                    // var x = chart.plotLeft + ( (chart.plotWidth  * 0.5) * 0.5 ) - (quadrantLabel2Box.width * 0.5);
                    // var y = chart.plotTop  + ( (chart.plotHeight * 0.5) - ( (chart.plotHeight * 0.5) - 50 ) ) - (quadrantLabel2Box.height * 0.5);
                    var x = 5;
                    var y = 13;

                    quadrantLabel2.attr({x: x, y: y, zIndex: 2, id: 'quadrantLabel2'});

                    var quadrantLabel3 = chart.renderer.text('Market Influencers').css({
                        color: '#7F8BA5',
                        fontSize: '11px',
                        lineHeight: 1.88,
                        textTransform: 'uppercase'
                    }).add();

                    var quadrantLabel3Box = quadrantLabel3.getBBox();

                    // var x = chart.plotLeft + ( (chart.plotWidth  * 0.5) + ( (chart.plotWidth  * 0.5) * 0.5 ) ) - (quadrantLabel3Box.width * 0.5);
                    // var y = chart.plotTop  + ( (chart.plotHeight * 0.5) + ( (chart.plotHeight * 0.5) - 20 ) ) - (quadrantLabel3Box.height * 0.5);
                    var x = 5;
                    var y = chart.plotHeight - 5;
                    quadrantLabel3.attr({x: x, y: y, zIndex: 2, id: 'quadrantLabel3'});

                    var quadrantLabel4 = chart.renderer.text('Upcoming Achievers').css({
                        color: '#7F8BA5',
                        fontSize: '11px',
                        lineHeight: 1.88,
                        textTransform: 'uppercase'
                    }).add();

                    var quadrantLabel4Box = quadrantLabel4.getBBox();

                    // var x = chart.plotLeft + ( (chart.plotWidth  * 0.5) * 0.5 ) - (quadrantLabel4Box.width * 0.5);
                    // var y = chart.plotTop  + ( (chart.plotHeight * 0.5) + ( (chart.plotHeight * 0.5) - 20 ) ) - (quadrantLabel4Box.height * 0.5);
                    var x = chart.plotWidth - (quadrantLabel4Box.width + 5);
                    var y = chart.plotHeight - 5;

                    quadrantLabel4.attr({x: x, y: y, zIndex: 2, id: 'quadrantLabel4'});
                }

                $(document).on('click', '.lm-companies-list .item', function () {

                    let point = chart.series[$(this).data('seriesindex')].data[$(this).data('pointindex')];
                    point.select(true);
                    chart.__switchToFullCard(point);
                });
            });

            $(document).ready(function () {

                $('.lm-companies-detail-wrapper').on('click', '.lm-item-close-container', function () {

                    if (chart.series.length) {

                        $.each(chart.series, function (seriesIndex) {

                            if (this.data.length) {

                                $.each(this.data, function (dataIndex) {
                                    this.select(false);
                                });
                            }
                        });
                    }

                    $('.lm-companies-list-wrapper').removeClass('hide');
                    $('.lm-companies-detail-wrapper').addClass('hide');
                    $('.lm-companies-detail-wrapper .lm-item-detail').html('');
                });
            });
        </script>
    @endsection
@endsection


