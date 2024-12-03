@section('profile-sections-portfolio-analytics-analytics')
    <div class="profile-portfolio-analytics-wrap d-flex gap-20">
        @foreach($projectAnalytics as $projectAnalytic)
            @if(!empty($projectAnalytic))
                <div class="project-chart-container flex-column align-items-center border-lite-radius gap-20">
                    <div class="project-analytics-chart-top  box-padding flex-column align-items-center gap-20">
                        <h5 class="project-analytics-subtitle box-title box-sub-title">Project Industry</h5>
                        <div class="project-chart-wrap flex-column gap-25">
                            <div class="pie-chart-wrap d-flex flex-center">
                                {!! generateFocusChart($projectAnalytic) !!}
                                <span class="chart-tooltip"></span>
                            </div>
                            <ul class="chart-legend-list flex-column gap-15">
                                @foreach($projectAnalytic as $legend)
                                    <li class="chart-legend-item d-inline-flex align-items-center justify-content-start gap-10" data-id="{{ $loop->iteration }}" style="--fill-color:{{ $legend['color'] }}">
                                        <span>{{ $legend['name'] }}</span> - <span>{{ $legend['percentage'] }}%</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="project-chart-overall-wrap gap-20 flex-column">
                        <h4 class="box-title" >Major Industry Focus</h4>
                        <div class="project-chart-overall">Information Technology</div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection
