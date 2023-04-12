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
            if (!empty($companiesLocations[$company['id']])) {

                if (($type == 'country' || $type == 'state' || $type == 'city')) {

                    $loc = '';

                    if (isset($companiesList['state']) && isset($companiesList['state']['state'])) {

                        $loc = $companiesList['state']['state'];
                        if ($companiesList['state']['state'] == 'New Jersey')
                            $loc = 'NJ';
                    }

                    if ($loc == '') {

                        if ((isset($companiesLocations[$company['id']]) && isset($companiesLocations[$company['id']]['city_id'])) && !empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']])) {
                            if (isset($companiesLocations[$company['id']]['country_name']) && !empty($companiesLocations[$company['id']]['country_name']))
                                echo $cities[$companiesLocations[$company['id']]['city_id']] . ",&nbsp;" . country_code_to_country($companiesLocations[$company['id']]['country_name']);
                            else
                                echo $cities[$companiesLocations[$company['id']]['city_id']];
                        } elseif (isset($companiesLocations[$company['id']]) && !empty($companiesLocations[$company['id']]['country_name']))
                            echo country_code_to_country($companiesLocations[$company['id']]['country_name']);
                    } else {
                        if (isset($companiesLocations[$company['id']]) && !empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']]))
                            echo $cities[$companiesLocations[$company['id']]['city_id']] . ",&nbsp;" . $loc;
                        else
                            echo $loc;
                    }

                } else {

                    $tmpcountry = 1;

                    foreach ($companiesLocations[$company['id']] as $lkey => $lvalue) {

                        if ($lvalue['country_name'] && $tmpcountry <= 2) {

                            if ($tmpcountry == 2)
                                echo ",&nbsp;";

                            echo country_code_to_country($lvalue['country_name']);

                            $tmpcountry++;

                            if ($company['id'] == 816)
                                break;
                        }
                    }
                }
            }
            ?>
        </span>
    </div>
</div>
