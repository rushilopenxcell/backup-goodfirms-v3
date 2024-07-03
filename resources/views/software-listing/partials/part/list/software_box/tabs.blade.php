<div class="firm-list-tabs-wrapper">
    @php
        $categoryFeaturesOptions = [];
        if(isset($software['categories']))
        {
            foreach ($software['categories'] as $sk => $val)
            {
                if ($val['type'] == $softwareCategory->slug)
                {
                    if(isset($val['options']))
                    {
                        $categoryFeaturesOptions = $val['options'];
                    }
                }
            }
        }
    @endphp
    <ul class="firm-list-tabs">
        @if(!empty($categoryFeaturesOptions))
        <li class="featuresTab active">
            <button class="tabLinks" data-tab="features">Features</button>
        </li>
        @endif
        <li class="keyDetailsTab {{empty($categoryFeaturesOptions)?'active':''}}">
            <button class="tabLinks" data-tab="keyDetails">Key Details</button>
        </li>
        <li class="reviewsTab">
            <button class="tabLinks" data-tab="reviewInsights">Reviews</button>
        </li>
        <li class="packagesTab">
            <button class="tabLinks" data-tab="packages">Packages</button>
        </li>
        @if(isset($software['integrate_software']) && !empty($software['integrate_software']))
            <li class="integrationTab">
                <button class="tabLinks" data-tab="integration">Integration</button>
            </li>
        @endif
    </ul>
    @if(!empty($categoryFeaturesOptions))
        <button class="mListTabHead featuresTab active" data-tab="features">Features</button>
        <div class="features listTabContent mActive active">
            <ul class="coreFeatureList">
                <?php
                    foreach( $categoryFeaturesOptions as $service ) :
                    ?>
                        <li class="listArrow"><?= $service ?></li>
                    <?php
                    endforeach;
                ?>
            </ul>
        </div>
    @endif
    <button class="mListTabHead keyDetailsTab {{empty($categoryFeaturesOptions)?'active':''}}" data-tab="keyDetails">Key Details</button>
    <div class="keyDetails listTabContent {{empty($categoryFeaturesOptions)?'mActive active':''}}">
        <div class="licensing-support-wrapper">
            @if( isset($software['target_industries']) && !empty( $software['target_industries'] ) )
                <div class="industries-wrapper licensing-support-container">
                    <h4>INDUSTRIES</h4>
                    <ul>
                        @php
                        $industryCount = 1;
                        @endphp
                        @foreach($software['target_industries'] as $industry)
                            <li class="{{ ($industryCount>8 && sizeof($software['target_industries'])>8)?'hide':''}}">
                                <div class="title">
                                    <?= ucfirst($industry) ?>
                                    @if($industryCount==8 && sizeof($software['target_industries'])>8)
                                        @php
                                        $totalRemainIndustries = sizeof($software['target_industries']) - 8;
                                        @endphp
                                        <button type="button" aria-label="viewAllIndustries" class="viewAllIndustries">+ {{$totalRemainIndustries}}{{ ($totalRemainIndustries>1)?' Industries':'Industry'}}</button>
                                    @endif
                                </div>
                            </li>
                            @php
                                $industryCount++;
                            @endphp
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="licensing-wrapper licensing-support-container">
                <h4>LICENSING & DEPLOYMENT</h4>
                <ul>
                    <?php
                    if(isset($software['licensing-model']))
                    {
                        if($software['licensing-model'] == 'proprietary')
                            echo '<li><div class="title">Proprietary</div></li>';
                        else
                            echo '<li><div class="title">Open Source</div></li>';
                    }

                    if(isset($software['Deployment']))
                    {
                        $selected_deployment = $software['Deployment'];
                        $deployments = config('global.software-deployment');
                        // $deployments = config('global.software-deployment');
                        foreach( $deployments as $size_key => $deployment ) {
                            if( in_array( $size_key, $selected_deployment ) )
                            {
                                echo '<li><div class="title">' . $deployment . '</div></li>';
                            }
                        }
                    }

                    if(isset($software['Devices Supported']))
                    {
                        $selected_device = $software['Devices Supported'];
                        $devices_support = config('global.devices-supported');
                        foreach( $devices_support as $size_key => $device ) {
                            if( in_array( $size_key, $selected_device ) )
                            {
                                echo '<li><div class="title">' . $device . '</div></li>';
                            }
                        }
                    }
                    ?>
                </ul>
            </div>
            @if(isset($software['Support']) || isset($software['training']))
                <?php
                    $wholeDiv = 0;
                    if(isset($software['Support']))
                    {
                        $supports = config('global.supports');
                        $selected_support = $software['Support'];
                        foreach( $supports as $support_key => $support ) {
                            if( in_array( $support_key, $selected_support ) )
                            {
                                $give_support =1;
                                $wholeDiv = 1;
                            }
                        }
                        if(isset($software['all_day_support']) && $software['all_day_support'])
                        {
                            $give_support = 1;
                            $wholeDiv = 1;
                        }
                    }
                    if(isset($software['training']))
                    {
                        $wholeDiv = 1;
                    }
                    ?>
                    @if($wholeDiv == 1)
                        <div class="support-training-wrapper licensing-support-container">
                        <?php
                            if($give_support == 1)
                            {
                                ?>
                                <div class="only-support-wrapper">
                                    <h4>SUPPORT</h4>
                                    <ul>
                                    <?php
                                        foreach( $supports as $support_key => $support ) {
                                            if( in_array( $support_key, $selected_support ) )
                                            {
                                                echo '<li><div class="title">' . $support . '</div></li>';
                                            }
                                        }

                                        if(isset($software['all_day_support']) && $software['all_day_support'])
                                        {
                                            if($software['all_day_support'] == 'yes')
                                            {
                                                echo '<li><div class="title">24x7 Support</div></li>';
                                            }
                                            else
                                            {
                                                if(isset($software['support_day_lists']))
                                                {
                                                    $days = config('global.days');
                                                    $selected_days = $software['support_day_lists'];
                                                    ?>
                                                    <li>
                                                        <div class="title">
                                                            <?php
                                                                if(sizeof($selected_days) == 7)
                                                                {
                                                                    echo 'Everyday';
                                                                }
                                                                else
                                                                {
                                                                    if(sizeof($selected_days) == 5)
                                                                    {
                                                                        $weekdays = array('monday'=>'Monday','tuesday'=>'Tuesday','wednesday'=>'Wednesday','thursday'=>'Thursday','friday'=>'Friday');
                                                                        $newweekcount = 0;
                                                                        foreach( $weekdays as $day_key => $day ) {
                                                                            if( in_array( $day_key, $selected_days ) )
                                                                            {
                                                                                $newweekcount++;
                                                                            }
                                                                        }
                                                                        if($newweekcount == 5)
                                                                        {
                                                                            echo 'Weekdays';
                                                                        }
                                                                        else
                                                                        {
                                                                            echo 'Support Days';
                                                                        }
                                                                    }
                                                                    else
                                                                    {
                                                                        echo 'Support Days';
                                                                    }
                                                                }
                                                            ?>
                                                        </div>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                        }
                                    ?>
                                    </ul>
                                </div>
                              <?php
                            }

                            if(isset($software['training']))
                            {
                                $trainings = config('global.training');
                                $selected_training = $software['training'];
                                if(!empty($selected_training))
                                {
                                    ?>
                                    <div class="training-wrapper">
                                    <h4>Training</h4>
                                    <ul>
                                        <?php
                                            foreach( $trainings as $training_key => $training )
                                            {
                                                if( in_array( $training_key, $selected_training ) )
                                                {
                                                    echo '<li><div class="title">' . $training . '</div></li>';
                                                }
                                            }
                                        ?>
                                    </ul>
                                </div>
                                    <?php
                                }
                            }
                            ?>
                    </div>
                @endif
            @endif
            <?php
                if(isset($software['knowledge_base']))
                {
                    $knowledge_bases = $software['knowledge_base'];
                    $showknowledge = 0;

                    if(!empty($knowledge_bases))
                    {
                        foreach ($knowledge_bases as $key => $knowledge)
                        {
                            if(!empty($knowledge['url']) && !empty($knowledge['type']))
                            {
                                $showknowledge = 1;
                            }
                            else if(!empty($knowledge['type']))
                            {
                                $showknowledge = 1;
                            }
                        }
                    }
                    if($showknowledge == 1)
                    {
                        ?>
                        <div class="knowledge-wrapper licensing-support-container">
                            <h4>Knowledge Base</h4>
                            <ul>
                                <?php
                                    foreach ($knowledge_bases as $key => $knowledge)
                                    {
                                        if(!empty($knowledge['type']))
                                        {
                                            echo '<li><div class="title">'.$knowledge['type'].'</div></li>';
                                        }
                                    }
                                ?>
                            </ul>
                        </div>
                        <?php
                    }
                }
            ?>
        </div>
    </div>
    <button class="mListTabHead reviewInsightsTab" data-tab="reviewInsights">Reviews</button>
    <div class="reviewInsights listTabContent">
        <div class="ratingsBreakdownContainer insightsContainer">
            <h4>Ratings Breakdown</h4>
            <div class="ratingsBreakdownWrapper">
                <div class="qualityRating breakdownWrapper">
                    <div class="ratingTitle">95.0% - Quality</div>
                    <div class="breakdownChart"><span class="breakdownPercentage" style="width:95.0%"></span></div>
                    <p>The challenge was to create an infrastructure of public and dedicated nodes, as well as develop a conductor for the data.</p>
                </div>
                <div class="scheduleRating breakdownWrapper">
                    <div class="ratingTitle">95.6% - Schedule &amp; Timing</div>
                    <div class="breakdownChart"><span class="breakdownPercentage" style="width:95.6%"></span></div>
                    <p>All agreed together with the team. We used Telegram and meetings in Zoom for communication.</p>
                </div>
                <div class="communicationRating breakdownWrapper">
                    <div class="ratingTitle">96.7% - Communication</div>
                    <div class="breakdownChart"><span class="breakdownPercentage" style="width:96.7%"></span></div>
                    <p>The team has excellent knowledge and vast experience in blockchain development, which was a pleasant surprise.</p>
                </div>
                <div class="overallRating breakdownWrapper">
                    <div class="ratingTitle">95.0% - Overall Rating</div>
                    <div class="breakdownChart"><span class="breakdownPercentage" style="width:95.0%"></span></div>
                    <p>The guys are very professional and talented, and every stage of development is thought to the smallest detail.</p>
                </div>
            </div>
        </div>
        <div class="keyInsightsContainer insightsContainer">
            <h4>KEY INSIGHTS</h4>
            <ul class="keyInsightsList">
                <li class="listArrow">
                    Banana Accounting is a flexible and comprehensive solution.
                </li>
                <li class="listArrow">
                    The software includes standard financial reporting features like balance sheets and income statements.
                </li>
                <li class="listArrow">
                    Banana Accounting includes standard financial reporting features like balance sheets and income statements.
                </li>
                <li class="listArrow">
                    A collection of Banana Accounting includes standard financial reporting features like balance sheets and income statements.
                </li>
                <li class="listArrow">
                    Banana Accounting is a flexible and comprehensive solution.
                </li>
            </ul>
        </div>
        <div class="reviewSummaryContainer insightsContainer">
            <h4>REVIEW SUMMARY</h4>
            <p>The software typically includes standard financial reporting features, allowing users to generate balance sheets, income statements, and other financial reports.Some versions of Banana Accounting may offer features for creating invoices and managing billing processes, which can be essential for businesses.</p>
        </div>
    </div>
    <button class="mListTabHead packagesTab active" data-tab="packages">Packages</button>
    <div class="packages listTabContent">
        <?php
        $free_version_available = 0;
        if (isset($software['pricing_plan']) && !empty($software['pricing_plan'])) {
            if ($software['pricing_plan'] == 'free')
                $free_version_available = 1;
        }
        ?>
        <div class="pricing-area-section">
            <div class="pricing-top-wrapper">
                <?php
                    if ((isset($software['pricing_plan']) && !empty($software['pricing_plan'])) || (isset($software['preferred_currency']) && !empty($software['preferred_currency'])))
                    {
                        ?>
                        <div class="pricing-entity">
                            <?php
                                if (isset($software['pricing_plan']) && !empty($software['pricing_plan']))
                                {
                                    ?>
                                    <div class="pricing-type-section pricing-column">
                                        <h4>Pricing Type</h4>
                                        <ul>
                                            <li>
                                                <div
                                                    class="title"><?= config('global.pricing_type')[$software['pricing_plan']]; ?></div>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php
                                }
                                if (isset($software['preferred_currency']) && !empty($software['preferred_currency']))
                                {
                                    ?>
                                    <div class="currency-section pricing-column">
                                        <h4>Preferred Currency</h4>
                                        <ul>
                                            <li>
                                                <div
                                                    class="title"><?= config('global.preferred_currency')[$software['preferred_currency']]; ?></div>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                        <?php
                    }
                    if ((isset($software['free_version']) && !empty($software['free_version']) && $free_version_available == 0) || (isset($software['trial']) && ($software['trial'] == 'yes') && $free_version_available == 0))
                    {
                    ?>
                        <div class="pricing-entity">
                                <?php
                                    if (isset($software['free_version']) && !empty($software['free_version']))
                                    {
                                        if ($free_version_available == 0)
                                        {
                                            ?>
                                            <div class="free-version-section pricing-column">
                                                <h4>Free Version</h4>
                                                <ul>
                                                    <li>
                                                        <div class="title"><?= $software['free_version'] == 'yes' ? 'Yes' : 'No'; ?></div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <?php
                                        }
                                    }
                                    if (isset($software['trial']) && ($software['trial'] == 'yes') && $free_version_available == 0)
                                    {
                                        if (isset($software['trial_period']) && !empty($software['trial_period']))
                                        {
                                            if (!isset(config('global.trial_period_duration')[$software['trial_period']])) {
                                                if ($software['trial_period'] > 30)
                                                    $software['trial_period'] = '30plus';
                                                else if ($software['trial_period'])
                                                    $software['trial_period'] = 'available';
                                            }
                                            ?>
                                            <div class="free-trial-section pricing-column">
                                                <h4>FREE TRIAL</h4>
                                                <ul>
                                                    <li>
                                                        <div class="title">
                                                                <?= config('global.trial_period_duration')[$software['trial_period']]; ?> Trial
                                                            @if(isset($software['provide_credit_detail']) && ($software['provide_credit_detail'] == 'yes'))
                                                                <div class="free-trial-credit-card">(Credit card required)</div>
                                                            @endif
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <?php
                                        }
                                    }
                                ?>
                        </div>
                    <?php
                    }
                    if (isset($software['Pricing Model']) && !empty($software['Pricing Model']))
                    {
                        $pricing_model = '';
                        foreach ($software['Pricing Model'] as $pm_key => $pm) {
                            if ($pm_key > 0)
                                $pricing_model = $pricing_model . ", ";
                            $pricing_model = $pricing_model . $pm;
                        }
                        ?>
                        <div class="payment-frequency-section pricing-entity">
                            <h4>Payment Frequency</h4>
                            <ul>
                                @foreach ($software['Pricing Model'] as $pm_key => $pm)
                                    <li>
                                        <div class="title">{{$pm}}</div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <?php
                    }
                ?>
            </div>
            <?php
                if ((isset($software['vendor_price_link']) && !empty($software['vendor_price_link'])) || (isset($software['demo_url']) && !empty($software['demo_url'])) || (isset($software['trial_page_url']) && !empty($software['trial_page_url'])) || (isset($software['trial']) && !empty($software['trial']) && $free_version_available == 0) || (isset($software['pricing_pdf']) && $software['pricing_pdf']))
                {
                    ?>
                    <div class="pricing-page-trial-wrapper">
                        <?php
                            if (isset($software['vendor_price_link']) && !empty($software['vendor_price_link']))
                            {
                                ?>
                                    <a href="<?= $software['vendor_price_link']; ?>" target="_blank" rel="nofollow"
                                       class="inverted-link vendor-pricing-link">Vendor pricing page</a>
                                <?php
                            }
                            if(isset($software['demo_url']) && !empty($software['demo_url']))
                            {
                                ?>
                                    <a class="visit-demo-website" href="<?= $software['demo_url'];?>" target="_blank" rel="nofollow">Try Software Demo</a>
                                <?php
                            }
                            if (isset($software['trial_page_url']) && !empty($software['trial_page_url']))
                            {
                                ?>
                                    <a href="<?= $software['trial_page_url']; ?>" target="_blank" rel="nofollow" class="inverted-link free-trial-link">Get Free Trial</a>
                                <?php
                            }
                            if (isset($software['pricing_pdf']) && $software['pricing_pdf'])
                            {
                                ?>
                                <a href="<?= asset_url('software_files/' . $software['_id'].'/'.$software['pricing_pdf'], true) ?>"
                                   target="_blank" class="pricing_pdf_document">Download Pricing Document
                                </a>
                                <?php
                            }
                        ?>
                    </div>
                  <?php
                }
            ?>
        </div>
        <?php
            if (isset($software['pricing_plan_package']) && $software['pricing_plan_package'] == 'yes')
            {
                if (isset($software['package']) && !empty($software['package']))
                {
                    $software['package'] = json_decode(json_encode($software['package']), true);
                    $software['package'] = \Illuminate\Support\Arr::where($software['package'], function ($package) {
                        return (is_array($package) && (!empty($package['name']) && !empty($package['price'])));
                    });
                    if (isset($software['package']) && !empty($software['package']))
                    {
                        ?>
                        <div class="plan-package-area-wrapper">
                            <h4>AVAILABLE PACKAGES</h4>
                            <div class="plan-package-area-section">
                                <?php
                                    foreach ($software['package'] as $pkg_k => $package)
                                    {
                                        ?>
                                        <div class="plan-package-area-legends">
                                            <div class="plan-package-legend">
                                                <div class="plan-package-name"><?= $package['name']; ?></div>
                                                <div class="plan-package-price">
                                                    $<?= $package['price']; ?>
                                                    <span class="plan-package-price-unitby"><?= config('global.SoftwarePriceBy')[$package['units']]; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                        <?php
                    }
                }
            }
        ?>
    </div>

    @if(isset($software['integrate_software']) && !empty($software['integrate_software']))
    <button class="mListTabHead integrationTab" data-tab="integration">Integration</button>
    <div class="integration listTabContent">
        <h4>INTEGRATED WITH</h4>
        <ul>
            <?php
                foreach( $software['integrate_software'] as  $integrateSoftware ) {
                    if(is_array($integrateSoftware))
                        echo '<li><div class="integrate-image"><img src="https://goodfirms-prod.s3.amazonaws.com/categories/new-software-add-reivew.svg" alt="Not in System"></div><div class="integrate-name">Not in system</div></li>';
                    else
                        echo '<li><div class="integrate-image"><img src="https://goodfirms-prod.s3.amazonaws.com/categories/new-software-add-reivew.svg" alt="In System"></div><div class="integrate-name">In system</div></li>';

                }
            ?>
        </ul>
    </div>
    @endif
</div>
