@if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
    <div class="section-description">{{ $company->company_name }} has {{$companyPortfolio->count()}} project submitted.</div>
    <div class="project-time-line-wrapper">
        <div class="project-chart-container">
            <h5>Project Industry</h5>
            <div id="project-industry-chart-container"></div>
            <div class="project-wrapper-description">{{ $projectAnalytics['top_industry'] }}</div>
        </div>
        <div class="project-chart-container">
            <h5>Project Cost</h5>
            <div id="project-cost-chart-container"></div>
            <div class="project-wrapper-description">{{ $projectAnalytics['top_cost'] }}</div>
        </div>
        <div class="project-chart-container">
            <h5>Project Timeline</h5>
            <div id="project-timeline-chart-container"></div>
            <div class="project-wrapper-description">{{ $projectAnalytics['top_timeline'] }}</div>
        </div>
    </div>
    <span class="product-info-note">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none">
                <path d="M.5 7a6.5 6.5 0 1 1 13 0 6.5 6.5 0 1 1-13 0z" stroke="#7f8ba5"/>
                <path d="M7 3.5c.483 0 .875.392.875.875S7.483 5.25 7 5.25s-.875-.391-.875-.875S6.516 3.5 7 3.5zm1.094 7H7 5.906c-.361 0-.656-.293-.656-.656s.294-.656.656-.656h.438v-1.75h-.219c-.362 0-.656-.294-.656-.656a.66.66 0 0 1 .656-.656H7c.362 0 .656.294.656.656v2.406h.438c.362 0 .656.294.656.656s-.293.656-.656.656z" fill="#7f8ba5"/>
            </svg>This information is based on data submitted on Goodfirms.
        </span>
    <script type="text/javascript">
        $(function () {

            function loadProjectAnalyticsChart(projectHeight) {

                @if((isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('industry', $projectAnalytics)))
                    $('#project-industry-chart-container').highcharts({
                        chart: {
                            height: projectHeight + 300,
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
                                data: {!! json_encode( $projectAnalytics['industry'], JSON_NUMERIC_CHECK) !!},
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
                                fontSize: '15px'
                            },
                            symbolHeight: 12,
                            symbolWidth: 12,
                            symbolRadius: 6,
                            maxHeight: 135,
                            itemMarginBottom: 10
                        },
                        credits: {
                            enabled: false
                        },
                        responsive: {
                            rules: [{
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    chart: {
                                        height: 'auto'
                                    }
                                }
                            }]
                        },
                        accessibility: {
                            enabled: false
                        }
                    });
                @endif

                @if((isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('cost', $projectAnalytics)))
                    $('#project-cost-chart-container').highcharts({
                        chart: {
                            height: projectHeight + 300,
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
                                data: {!! json_encode( $projectAnalytics['cost'], JSON_NUMERIC_CHECK) !!},
                                borderWidth: 0,
                                borderRadius: 0,
                                marginBottom: 'auto'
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
                                fontSize: '15px'
                            },
                            symbolHeight: 12,
                            symbolWidth: 12,
                            symbolRadius: 6,
                            maxHeight: 135,
                            itemMarginBottom: 10
                        },
                        credits: {
                            enabled: false
                        },
                        responsive: {
                            rules: [{
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    chart: {
                                        height: 'auto'
                                    }
                                }
                            }]
                        },
                        accessibility: {
                            enabled: false
                        }
                    });
                @endif

                @if((isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('timeline', $projectAnalytics)))
                    $('#project-timeline-chart-container').highcharts({
                        chart: {
                            height: projectHeight + 300,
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
                                data: {!! json_encode( $projectAnalytics['timeline'], JSON_NUMERIC_CHECK) !!},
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
                                fontSize: '15px'
                            },
                            symbolHeight: 12,
                            symbolWidth: 12,
                            symbolRadius: 6,
                            maxHeight: 135,
                            itemMarginBottom: 10
                        },
                        credits: {
                            enabled: false
                        },
                        responsive: {
                            rules: [{
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    chart: {
                                        height: 'auto'
                                    }
                                }
                            }]
                        },
                        accessibility: {
                            enabled: false
                        }
                    });
                @endif
            }

            let projectHeight = 0;
            let projectIndustry = {{ (isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('industry', $projectAnalytics)) ? count($projectAnalytics['industry']) : 0 }};
            let projectIndustryLength = projectIndustry * 30;
            if (projectIndustry > 4)
                projectIndustryLength = 120

            let projectCost = {{ (isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('cost', $projectAnalytics)) ? count($projectAnalytics['cost']) : 0 }};
            let projectCostLength = projectCost * 30;
            if (projectCost > 4)
                projectCostLength = 120

            let projectTimeLine = {{ (isset($projectAnalytics) && is_array($projectAnalytics) && array_key_exists('timeline', $projectAnalytics)) ? count($projectAnalytics['timeline']) : 0 }};
            let projectTimeLineLength = projectTimeLine * 30;
            if (projectTimeLine > 4)
                projectTimeLineLength = 120

            if (projectTimeLineLength === 120 || projectIndustryLength === 120 || projectCostLength === 120)
                projectHeight = 120;
            else if ((projectIndustryLength >= projectCostLength) && (projectIndustryLength >= projectTimeLineLength))
                projectHeight = projectIndustryLength;
            else if ((projectCostLength >= projectIndustryLength) && (projectCostLength >= projectTimeLineLength))
                projectHeight = projectCostLength;
            else if ((projectTimeLineLength >= projectIndustryLength) && (projectTimeLineLength >= projectCostLength))
                projectHeight = projectTimeLineLength;

            if($.isFunction($.fn.highcharts)) {
                loadProjectAnalyticsChart(projectHeight);
            } else {
                $.getScript(STATIC_ASSET_URL + '/assets/js/highcharts.js').done(function() {
                    loadProjectAnalyticsChart(projectHeight);
                });
            }
        });
    </script>
@endif
