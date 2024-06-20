@extends('layouts.default')
@section('content')
<div class="firm-layer">
    <div class="firm-layer-weblinks">
        <button type="button" class="model-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none">
                <path d="M7.477 2.428l-.952-.952-4 4 4 4 .952-.952-3.048-3.048 3.048-3.048z" fill="#000000"/>
            </svg>
            Back to company listing
        </button>
        <div class="firm-layer-header-right">
            <a href="{{ $company->profile }}" class="transBG-link" target="_blank">View Profile</a>
            <a href="{{ $company->website }}" class="visit-website blue-link" target="_blank" rel="nofollow">Visit Website</a>
        </div>
    </div>
    <div class="firm-layer-header">
        <a class="{!! ($company->sponsor_type > 0) ? 'profile-logo visit-website' : 'profile-logo visit-profile' !!}"
           href="{{ $company->visit_website_or_profile }}"
           target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="53" height="53">
        </a>
        <h3>
            <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
               href="{{ $company->visit_website_or_profile }}"
               target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                {{ $company->company_name }}
            </a>
        </h3>

        @if ($company->total_reviews > 0)
            <div class="firm-rating">
                <span class="rating-number">
                    {!! \Illuminate\Support\Number::format($company->final_average_rating, 1) !!}
                </span>
                <span class="rating-star-container-base">
                    <span class="rating-star-container" style="width:{{ ($company->final_average_rating * 100) / 5 }}%"></span>
                </span>
                <a href="{{ $company->profile }}#reviews" target="_blank"
                   title="Review count of {{ $company->company_name }}" class="visit-profile">
                    ({{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }})
                </a>
                @if($company->is_verified)
                    <span class="bar"></span>
                @endif
            </div>
            @if($company->is_verified)
                <span class="verified-tag">Verified</span>
            @endif
        @endif
    </div>
    <div class="firm-layer-tab">
        <div class="firm-layer-nav-tabs-wrapper">
            <button type="button" class="tab-left tab-controls">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none">
                    <path d="M7.922 2.124L6.399.602l-6.4 6.4 6.4 6.4 1.523-1.523-4.877-4.877 4.877-4.877z" fill="#3a7af3"/>
                </svg>
            </button>
            <ul class="firm-layer-nav-tabs">
                <li class="service-tab active tab">
                    <button class="tabLinks" data-tab="service">Services</button>
                </li>
                @if($company->is_review_tab_enable)
                    <li class="reviews-tab tab">
                        <button class="tabLinks" data-tab="reviews">{{ ($company->is_review_tab_enable >= 3) ? 'Review Analytics' : 'Review' }}</button>
                    </li>
                @endif
                @if($company->is_portfolio_tab_enable)
                    <li class="project-tab tab">
                        <button class="tabLinks" data-tab="project">Project Analytics</button>
                    </li>
                    <li class="portfolio-tab tab">
                        <button class="tabLinks" data-tab="portfolio">Portfolios</button>
                    </li>
                @endif
                <li class="overview-tab tab">
                    <button class="tabLinks" data-tab="overview">Overview</button>
                </li>
            </ul>
            <button type="button" class="tab-right tab-controls">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none">
                    <path d="M.078 11.876l1.523 1.523 6.4-6.4-6.4-6.4L.078 2.121l4.877 4.877-4.877 4.877z" fill="#3a7af3"/>
                </svg>
            </button>
        </div>
        <section id="service" class="active firm-layer-section service-wrapper">
            @if(!is_null($services = $company->getAttribute('services')))
                <div class="section-description">Service Focus of {{ $company->company_name }}</div>
                <div class="service-list-graph-wrapper">
                    <div class="service-list-wrapper">
                        <button type="button" class="service-selection-btn">
                            <span class="selection-label"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none">
                                <path d="M1.928 3.023l-.952.952 4 4 4-4-.952-.952-3.048 3.048-3.048-3.048z" fill="#3a7af3"/>
                            </svg>
                        </button>
                        <div class="services-list-scroll">
                            <ul class="services-list">
                                @foreach($services as $service)
                                    <li>
                                        <button type="button" data-target="categoryChart{{ $service->category->id }}"
                                                class="service-tab-btn {{ $loop->first ? 'active' : '' }}">
                                            {{ $service->category->name }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="focus-list-wrapper">
                        @foreach($services as $service)
                            <div class="focus-graph-wrapper {{ $loop->first ? 'active' : '' }}">
                                <h4>Focus of {{ $service->category->name }}</h4>
                                <div class="focus-graph-container">
                                    <div class="focus-graph" id="categoryChart{{ $service->category->id }}" style="width:455px;margin:0">
                                        <div class="no-focus-data">
                                            <p>{{ $company->company_name }} is specialised in {{ $service->category->name }} services and have proven track record for the same.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @php
                $clients = $company->getAttribute('clients');
                $industries = $company->getAttribute('industries');

                if(is_null($clients)) {
                    $clients = collect();
                }

                if(is_null($industries)) {
                    $industries = collect();
                }
            @endphp

            @if((!is_null($clients) && !$clients->isEmpty()) || (!is_null($industries) && !$industries->isEmpty()))
                @php
                    $bothGraphAvail = '';
                    if((!$clients->isEmpty() && $industries->isEmpty()) || ($clients->isEmpty() && !$industries->isEmpty()))
                        $bothGraphAvail = 'single';
                @endphp

                <div class="industry-client-graph-wrapper {{$bothGraphAvail}}">
                    @if(!$industries->isEmpty())
                        <div class="single-graph-wrapper">
                            <h4>Industry Focus of {{ $company->company_name }}</h4>
                            <div id="industry-focus-chart-container"></div>
                        </div>
                    @endif

                    @if(!$clients->isEmpty())
                        <div class="single-graph-wrapper">
                            <h4>Client Focus of {{ $company->company_name }}</h4>
                            <div id="client-focus-chart-container"></div>
                        </div>
                    @endif

                    @if($bothGraphAvail === 'single')
                        <div class="no-focus-data">
                            <p>{{ $company->company_name }} is specialised in {{ $service->category->name }} services and have proven track record for the same.</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="industry-client-graph-wrapper">
                    <div class="no-focus-data">
                        <p>{{ $company->company_name }} is specialised in {{ $service->category->name }} services and have proven track record for the same.</p>
                    </div>
                </div>
            @endif
        </section>
        @if($company->is_review_tab_enable)
            <section id="reviews" class="firm-layer-section all-reviews-wrapper"></section>
        @endif

        @if($company->is_portfolio_tab_enable)
            <section id="project" class="firm-layer-section project-wrapper"></section>
            <section id="portfolio" class="firm-layer-section portfolio-wrapper"></section>
        @endif

        <section id="overview" class="firm-layer-section overview-wrapper"></section>
    </div>
</div>
@endsection

@section('css')
    <style>
        .firm-layer {
            display: flex;
            flex-direction: column;
            background: var(--white);
            max-width: 1120px;
            align-self: flex-end;
        }
    </style>
    <link rel="stylesheet" href="{{ url('static/css/listingpopup.css') }}?v={{filemtime('static/css/listingpopup.css')}}" >
@endsection

@section('js')
    <script type="text/javascript" src="https://code.highcharts.com/highcharts.js"></script>
    <script type="text/javascript">
        $(function () {
            let allCategoryFoci = [];
            @if(!is_null($categoryFocus = $company->getAttribute('categoryFocus')))
                allCategoryFoci = JSON.parse('{!! $categoryFocus !!}');
            @endif

            if($.isFunction($.fn.highcharts)) {
                function focusChart() {
                    $.each(allCategoryFoci, function (categoryId, categoryFoci) {
                        $('#categoryChart' + categoryId).highcharts({
                            chart: {
                                height: 310,
                                style: {
                                    fontFamily: 'Roboto,sans-serif'
                                }
                            },
                            title: {
                                text: ''
                            },
                            tooltip: {
                                formatter: function () {
                                    return '<b>' + this.point.name + '</b>';
                                }
                            },
                            plotOptions: {
                                pie: {
                                    showInLegend: true,
                                    allowPointSelect: true,
                                    size: 230,
                                    innerSize: '60%',
                                    cursor: 'pointer',
                                    data: categoryFoci,
                                    borderWidth: 0,
                                    borderRadius: 0
                                }
                            },
                            series: [{
                                type: 'pie',
                                dataLabels: {
                                    enabled: false
                                }
                            }],
                            legend: {
                                itemStyle: {
                                    color: '#7F8BA5',
                                    fontWeight: 'normal',
                                    fontSize: '15px',
                                    textOverflow: "unset",
                                    lineHeight: 22
                                },
                                width: 220,
                                x: -15,
                                layout: 'vertical',
                                verticalAlign: 'middle',
                                adjustChartSize: true,
                                align: 'left',
                                backgroundColor: '#fff',
                                itemMarginBottom: 10,
                                symbolHeight: 12,
                                symbolWidth: 12,
                                symbolRadius: 6,
                                maxHeight: 310
                            },
                            credits: {
                                enabled: false
                            },
                            responsive: {
                                rules: [
                                    {
                                        condition: {
                                            maxWidth: 809
                                        },
                                        chartOptions: {
                                            legend: {
                                                x: -15,
                                                layout: 'vertical',
                                                verticalAlign: 'middle',
                                                adjustChartSize: true,
                                                align: 'left',
                                                maxHeight: 310,
                                                width: 300
                                            }
                                        }
                                    },
                                    {
                                        condition: {
                                            maxWidth: 500
                                        },
                                        chartOptions: {
                                            legend: {
                                                width: 250
                                            }
                                        }
                                    },
                                    {
                                        condition: {
                                            maxWidth: 455
                                        },
                                        chartOptions: {
                                            legend: {
                                                width: 200
                                            }
                                        }
                                    },
                                    {
                                        condition: {
                                            maxWidth: 454
                                        },
                                        chartOptions: {
                                            chart: {
                                                height: 380
                                            },
                                            legend: {
                                                align: 'center',
                                                verticalAlign: 'bottom',
                                                layout: 'horizontal',
                                                x: 0,
                                                maxHeight: 110,
                                                width: 300
                                            }
                                        }
                                    },
                                    {
                                        condition: {
                                            maxWidth: 310
                                        },
                                        chartOptions: {
                                            legend: {
                                                maxHeight: 110,
                                                width: 250
                                            }
                                        }
                                    }
                                ]
                            }
                        });
                    });
                }

                focusChart();
                window.addEventListener('resize', function() {
                    focusChart();
                }, true);

                $('#client-focus-chart-container').highcharts({
                    chart: {
                        height: 310,
                        style: {
                            fontFamily: 'Roboto,sans-serif'
                        }
                    },
                    title: {
                        text: ''
                    },
                    tooltip: {
                        formatter: function () {
                            return '<b>' + this.point.name + '</b>';
                        }
                    },
                    plotOptions: {
                        pie: {
                            center: ['50%', '100px'],
                            showInLegend: true,
                            allowPointSelect: true,
                            size: '230',
                            innerSize: '60%',
                            cursor: 'pointer',
                            data: {!! $clients !!},
                            borderWidth: 0,
                            borderRadius: 0
                        }
                    },
                    series: [{
                        type: 'pie',
                        dataLabels: {
                            enabled: false
                        }
                    }],
                    legend: {
                        itemStyle: {
                            color: '#7F8BA5',
                            fontWeight: 'normal',
                            fontSize: '15px',
                            borderRadius: 5,
                            textOverflow: "unset",
                            lineHeight: 22
                        },
                        itemMarginBottom: 10,
                        maxHeight: 110,
                        symbolHeight: 12,
                        symbolWidth: 12,
                        symbolRadius: 6,
                        width: 220
                    },
                    credits: {
                        enabled: false
                    },
                    responsive: {
                        rules: [
                            {
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    legend: {
                                        x: -15,
                                        layout: 'vertical',
                                        verticalAlign: 'middle',
                                        adjustChartSize: true,
                                        align: 'left',
                                        maxHeight: 310,
                                        width: 300
                                    }
                                }
                            },
                            {
                                condition: {
                                    maxWidth: 500
                                },
                                chartOptions: {
                                    chart: {
                                        height: 420
                                    },
                                    legend: {
                                        align: 'center',
                                        verticalAlign: 'bottom',
                                        layout: 'horizontal',
                                        x: 0,
                                        maxHeight: 150,
                                        width: 300
                                    }
                                }
                            },
                            {
                                condition: {
                                    maxWidth: 310
                                },
                                chartOptions: {
                                    legend: {
                                        maxHeight: 110,
                                        width: 250
                                    }
                                }
                            }
                        ]
                    }
                });

                $('#industry-focus-chart-container').highcharts({
                    chart: {
                        height: 310,
                        style: {
                            fontFamily: 'Roboto,sans-serif'
                        }
                    },
                    title: {
                        text: ''
                    },
                    tooltip: {
                        formatter: function () {
                            return '<b>' + this.point.name + '</b>';
                        }
                    },
                    plotOptions: {
                        pie: {
                            center: ['50%', '100px'],
                            showInLegend: true,
                            allowPointSelect: true,
                            size: '230',
                            innerSize: '60%',
                            cursor: 'pointer',
                            data: {!! $industries !!},
                            borderWidth: 0,
                            borderRadius: 0
                        }
                    },
                    series: [{
                        type: 'pie',
                        dataLabels: {
                            enabled: false
                        }
                    }],
                    legend: {
                        itemStyle: {
                            color: '#7F8BA5',
                            fontWeight: 'normal',
                            fontSize: '15px',
                            textOverflow: "unset",
                            lineHeight: 22
                        },
                        symbolHeight: 12,
                        symbolWidth: 12,
                        symbolRadius: 6,
                        maxHeight: 110,
                        itemMarginBottom: 10,
                        width: 220
                    },
                    credits: {
                        enabled: false
                    },
                    responsive: {
                        rules: [
                            {
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    legend: {
                                        x: -15,
                                        layout: 'vertical',
                                        verticalAlign: 'middle',
                                        adjustChartSize: true,
                                        align: 'left',
                                        maxHeight: 310,
                                        width: 300
                                    }
                                }
                            },
                            {
                                condition: {
                                    maxWidth: 500
                                },
                                chartOptions: {
                                    chart: {
                                        height: 420
                                    },
                                    legend: {
                                        align: 'center',
                                        verticalAlign: 'bottom',
                                        layout: 'horizontal',
                                        x: 0,
                                        maxHeight: 150,
                                        width: 300
                                    }
                                }
                            },
                            {
                                condition: {
                                    maxWidth: 310
                                },
                                chartOptions: {
                                    legend: {
                                        maxHeight: 110,
                                        width: 250
                                    }
                                }
                            }
                        ]
                    },
                });
            }
        });
    </script>
@endsection
