@if(!is_null($services = $company->getAttribute('services')))
    <div class="section-description">Service Focus of {{ $company->company_name }}</div>
    <div class="service-list-graph-wrapper">
        <div class="service-list-wrapper">
            <button type="button" class="service-selection-btn">
                <span class="selection-label">{{ $services->first()->category->name }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none">
                    <path d="M1.928 3.023l-.952.952 4 4 4-4-.952-.952-3.048 3.048-3.048-3.048z" fill="#C5A063"/>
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
                                <p>{{ $company->company_name }}'s exceptional {{ $service->category->name }} services give clients a considerable advantage over the competition.</p>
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
    $emptyMessage = $company->company_name . ', ' . ((!empty($company->founded_year)) ? 'founded in ' . $company->founded_year . ', ' : '') . 'is backed by a professional team of ' . $company->total_employees . ' employees, ' . (($company->hourly_rate !== 'NA') ? ' offering services at ' . $company->hourly_rate . '/hour,' : '') . ' and has ' . $company->total_reviews . ' ' . \Illuminate\Support\Str::plural('review', $company->total_reviews) . ' and ' . $company->total_portfolio . ' case studies posted on Goodfirms.';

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
                <div id="industry-focus-chart-container">
                    <div class="no-focus-data">
                        <p>{!! $emptyMessage !!}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(!$clients->isEmpty())
            <div class="single-graph-wrapper">
                <h4>Client Focus of {{ $company->company_name }}</h4>
                <div id="client-focus-chart-container">
                    <div class="no-focus-data">
                        <p>{!! $emptyMessage !!}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($bothGraphAvail === 'single')
            <div class="no-focus-data">
                <p>{!! $emptyMessage !!}</p>
            </div>
        @endif
    </div>
@else
    <div class="industry-client-graph-wrapper">
        <div class="no-focus-data">
            <p>{!! $emptyMessage !!}</p>
        </div>
    </div>
@endif

<script type="text/javascript">
    $(function () {
        let allCategoryFoci = [];
        @if(!is_null($categoryFocus = $company->getAttribute('categoryFocus')))
            allCategoryFoci = JSON.parse('{!! $categoryFocus !!}');
        @endif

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
                            color: '#444B55',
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
                    },
                    accessibility: {
                        enabled: false
                    }
                });
            });
        }

        function loadChart() {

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
                        color: '#444B55',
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
                },
                accessibility: {
                    enabled: false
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
                        color: '#444B55',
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
                accessibility: {
                    enabled: false
                }
            });
        }

        if($.isFunction($.fn.highcharts)) {
            loadChart();
        } else {
            $.getScript(STATIC_ASSET_URL + '/assets/js/highcharts.js').done(function() {
                loadChart();
            });
        }
    });
</script>
