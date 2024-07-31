<details class="project-analytics list-tab-content">
    <summary class="m-list-tab-head project-analytics-tab" data-tab="project-analytics">Project Analytics</summary>
    <div class="list-tab-container">
        @if(!empty($company->tabs['portfolios']['industry']))
            <div class="project-analytics-wrap industry-wrap">
                <div class="heading">Project Industry</div>
                <div class="project-item-wrap">
                    <q class="user-summary">{{ $company->tabs['portfolios']['top_industry'] }}</q>
                    <div class="item-list">
                        @foreach($company->tabs['portfolios']['industry'] as $industry)
                            <div class="item-wrap {{ ($loop->iteration > 5) ? 'hide' : '' }}">
                                <div class="firm-focus-chart">
                                    <span class="firm-focus-item" style="width:{{ $industry['percentage'] }}%"></span>
                                </div>
                                <div class="focus-percentage">
                                    {{ $industry['name'] }}
                                    @if($loop->iteration === 5 && $loop->remaining > 0)
                                        <button type="button" aria-label="all-projects-ind" class="all-project-industries" data-view-more="+{{ $loop->remaining }} more"></button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if(!empty($company->tabs['portfolios']['cost']))
            <div class="project-analytics-wrap cost-wrap">
                <div class="heading">Project Cost</div>
                <div class="project-item-wrap">
                    <q class="user-summary">{{ $company->tabs['portfolios']['top_cost'] }}</q>
                    <div class="item-list">
                        @foreach($company->tabs['portfolios']['cost'] as $cost)
                            <div class="item-wrap">
                                <div class="firm-focus-chart">
                                    <span class="firm-focus-item" style="width:{{ $cost['percentage'] }}%"></span>
                                </div>
                                <div class="focus-percentage">{{ $cost['name'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if(!empty($company->tabs['portfolios']['timeline']))
            <div class="project-analytics-wrap timeline-wrap">
                <div class="heading">Project Timeline</div>
                <div class="project-item-wrap">
                    <q class="user-summary">{{ $company->tabs['portfolios']['top_timeline'] }}</q>
                    <div class="item-list">
                        @foreach($company->tabs['portfolios']['timeline'] as $timeline)
                            <div class="item-wrap">
                                <div class="firm-focus-chart">
                                    <span class="firm-focus-item" style="width:{{ $timeline['percentage'] }}%"></span>
                                </div>
                                <div class="focus-percentage">{{ $timeline['name'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
    <span class="analytics-note">
            This information is based on data submitted on GoodFirms.
        </span>
</details>
