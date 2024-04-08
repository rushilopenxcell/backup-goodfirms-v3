<div class="firm-services less-space">
<?php /*<div class="firm-services {{ (empty($company->review) || ( !empty($company->review) && empty($company->review['description']))) ? 'less-space' : '' }}"> */ ?>
    @if(!empty($company->hourly_rate))
        <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
            <div class="icon-wrapper"><i class="price-icon"></i></div>
            <span>{!! $company->hourly_rate !!}</span>
        </div>
    @endif
    @if(!empty($company->total_employees))
        <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>" data-tooltip-position=".icon-wrapper">
            <div class="icon-wrapper"><i class="employee-icon"></i></div>
            <span>{{ $company->total_employees }}</span>
        </div>
    @endif
    @if(!empty($company->founded_year))
        <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>" data-tooltip-position=".icon-wrapper">
            <div class="icon-wrapper"><i class="founded-icon"></i></div>
            <span>{{ $company->founded_year }}</span>
        </div>
    @endif
    @if(!empty($company->location))
        <div class="firm-location custom_tooltip" data-content="<i>Location</i>" data-tooltip-position=".icon-wrapper">
            <div class="icon-wrapper"><i class="location-icon"></i></div>
            <span>{{ $company->location }}</span>
        </div>
    @endif
</div>
