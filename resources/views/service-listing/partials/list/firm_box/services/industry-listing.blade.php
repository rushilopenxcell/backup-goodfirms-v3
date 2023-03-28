<div class="firm-services">
    <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="price-icon"></i></div>
        <span>{!! ($company['hourly_rate'] != 'NA') ? $company['hourly_rate'] . '/hr' : $company['hourly_rate'] !!}</span>
    </div>
    <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="employee-icon"></i></div>
        <span>{{ $company['total_employees'] }}</span>
    </div>
    @if(!empty($company['founded_year']))
        <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>" data-tooltip-position=".icon-wrapper">
            <div class="icon-wrapper"><i class="founded-icon"></i></div>
            <span>{{ $company['founded_year'] }}</span>
        </div>
    @endif
    <div class="firm-location custom_tooltip" data-content="<i>Location</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="location-icon"></i></div>
        <span>
            <?php
                if( !empty( $companiesLocations[ $company['id'] ] ) ) {

                    $index = 1;

                    foreach( $companiesLocations[ $company['id'] ] as $location ) {

                        if( $location['country_name'] && $index <= 2 ) {

                            if( $index == 2 )
                                echo ",&nbsp;";

                            echo country_code_to_country($location['country_name']);
                            $index++;
                        }
                    }
                }
            ?>
        </span>
    </div>
</div>
