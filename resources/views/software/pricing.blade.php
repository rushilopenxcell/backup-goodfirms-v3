@section('pricing')
    <section id="pricing" class="pricing-wrapper">
        <div class="container">
            <h2>{{ $software->name }} Pricing <button type="button" class="collapse"></button></h2>
            <?php
            $showLessPricing = '';
            $free_version_available  =  0;
            if(isset($software['pricing_plan']) && !empty($software['pricing_plan']))
            {
                if($software['pricing_plan'] == 'free')
                    $free_version_available  = 1;
            }
            ?>
            <div class="pricing-area-section">
                <div class="pricing-top-wrapper">
                    <?php
                        if(isset($software['pricing_plan']) && !empty($software['pricing_plan']))
                        {
                            ?>
                            <div class="pricing-type-section pricing-entity">
                                <h3>Pricing Type</h3>
                                <ul><li><div class="title"><?= config('global.pricing_type')[$software['pricing_plan']]; ?></div></li></ul>
                            </div>
                            <?php
                        }
                        if(isset($software['preferred_currency']) && !empty($software['preferred_currency']))
                        {
                            ?>
                            <div class="currency-section pricing-entity">
                                <h3>Preferred Currency</h3>
                                <ul><li><div class="title"><?= config('global.preferred_currency')[$software['preferred_currency']]; ?></div></li></ul>
                            </div>
                            <?php
                        }
                        if(isset($software['free_version']) && !empty($software['free_version']))
                        {
                            if($free_version_available  == 0)
                            {
                            ?>
                            <div class="free-version-section pricing-entity">
                                <h3>Free Version</h3>
                                <ul><li><div class="title"><?= $software['free_version']=='yes'?'Yes':'No'; ?></div></li></ul>
                            </div>
                            <?php
                            }
                        }
                        if(isset($software['Pricing Model']) && !empty($software['Pricing Model']))
                        {
                            $pricing_model = '';
                            foreach ($software['Pricing Model'] as $pm_key => $pm) {
                                if($pm_key > 0)
                                    $pricing_model = $pricing_model.", ";
                                $pricing_model = $pricing_model.$pm;
                            }
                            ?>
                            <div class="payment-frequency-section pricing-entity">
                                <h3>Payment Frequency</h3>
                                <ul>
                                    @foreach ($software['Pricing Model'] as $pm_key => $pm)
                                        <li><div class="title">{{$pm}}</div></li>
                                    @endforeach
                                </ul>
                            </div>
                            <?php
                        }
                    ?>
                </div>
                <?php
                    if(isset($software['pricing_detail']) && !empty($software['pricing_detail']))
                    {
                        $pricing_detail = strip_tags($software['pricing_detail']);
                        $pricing_detail = nl2br($pricing_detail);
                        ?>
                        <div class="pricing-description-wrapper">
                            <h3>Pricing Description</h3>
                            <div class="pricing-description"><?= $pricing_detail; ?></div>
                        </div>
                        <?php
                    }

                    if( (isset($software['vendor_price_link']) && !empty($software['vendor_price_link'])) || (isset($software['trial_page_url']) && !empty($software['trial_page_url'])) || (isset($software['trial']) && !empty($software['trial']) && $free_version_available  == 0) || (isset($software['pricing_pdf']) && $software['pricing_pdf']))
                    {
                        ?>
                        <div class="pricing-page-trial-wrapper">
                            <?php
                                if(isset($software['vendor_price_link']) && !empty($software['vendor_price_link']))
                                {
                                ?>
                                    <a href="<?= $software['vendor_price_link']; ?>" target="_blank" rel="nofollow" class="inverted-link vendor-pricing-link">Vendor pricing page</a>
                                <?php
                                }
                                if(isset($software['trial_page_url']) && !empty($software['trial_page_url']))
                                {
                                    ?>
                                    <a href="<?= $software['trial_page_url']; ?>" target="_blank" rel="nofollow" class="inverted-link free-trial-link">Get Free Trial</a>
                                    <?php
                                }
                                if(isset($software['trial']) && ($software['trial'] == 'yes') && $free_version_available  == 0)
                                {
                                    if(isset($software['trial_period']) && !empty($software['trial_period']))
                                    {
                                        if(!isset(config('global.trial_period_duration')[$software['trial_period']]))
                                        {
                                            if($software['trial_period'] > 30)
                                                $software['trial_period'] = '30plus';
                                            else if($software['trial_period'])
                                                $software['trial_period'] = 'available';
                                        }
                                        ?>
                                        <div class="free-trial-section">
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
                                if(isset($software['pricing_pdf']) && $software['pricing_pdf'])
                                {
                                    ?>
                                        <a  href="<?= asset_url('software_files/' . $software['_id'].'/'.$software['pricing_pdf'], true) ?>" target="_blank" class="pricing_pdf_document"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="25"><path d="M12.169 0l.064.004.04.002L12.169 0c.061 0 .121.006.179.018l.038.009.06.016.047.017a.6.6 0 0 1 .057.023l.036.019c.022.01.043.022.064.035.005.005.011.009.017.012a.82.82 0 0 1 .147.117l6.919 6.922a.91.91 0 0 1 .1.119l.039.06.015.026.036.073.013.032.025.071.009.034.014.061c.01.055.016.112.016.169v13.554a3.05 3.05 0 0 1-3.046 3.046H3.046A3.05 3.05 0 0 1 0 21.388V3.046A3.05 3.05 0 0 1 3.046 0h9.123zm-.915 1.823H3.046c-.675.001-1.222.548-1.222 1.222v18.343c.001.675.548 1.222 1.222 1.222h13.909c.675-.001 1.222-.548 1.222-1.222l-.001-12.643h-3.875a3.05 3.05 0 0 1-3.046-3.046l-.001-3.876zm-1.255 8.388a.91.91 0 0 1 .912.912l-.001 5.639 1.754-1.753a.91.91 0 0 1 1.525.409.91.91 0 0 1-.236.881l-3.31 3.306a.91.91 0 0 1-1.289.003l-3.31-3.309a.91.91 0 0 1 .408-1.526.91.91 0 0 1 .881.236l1.753 1.753v-5.639a.91.91 0 0 1 .912-.912zm3.079-7.099v2.587c.001.675.548 1.222 1.222 1.222l2.586-.001-3.809-3.809z" fill="#3a7af3"/></svg>Download Pricing Document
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
            if(isset($software['pricing_plan_package']) && $software['pricing_plan_package'] == 'yes')
            {
                if(isset($software['package']) && !empty($software['package']))
                {
                    $software['package'] =  json_decode(json_encode($software['package']), true);
                    $software['package'] = \Illuminate\Support\Arr::where($software['package'], function ($package) {
                        return (is_array($package) && (!empty($package['name']) && !empty($package['price'])));
                    });

                    if(isset($software['package']) && !empty($software['package']))
                    {
                        foreach ($software['package'] as $pkg_k => $package)
                        {
                            if(isset($package['features']) && !empty($package['features']))
                            {
                                $showLessPricing = 'showLessPricing';
                                break;
                            }
                        }
                        ?>
                        <div class="plan-package-area-wrapper <?= $showLessPricing; ?>">
                        <h3>Plans & Packages</h3>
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
                                            <?php
                                            if(isset($package['description']) && !empty($package['description']))
                                            {
                                                $pkg_description = strip_tags($package['description']);
                                                $pkg_description = nl2br($pkg_description);
                                                ?>
                                                <div class="plan-package-description"><?= $pkg_description; ?></div>
                                                <?php
                                            }
                                            if(isset($package['features']) && !empty($package['features']) || (isset($package['include_parent_feature']) && $package['include_parent_feature'] == 'yes'))
                                            {
                                                ?>
                                                <div class="plan-package-features">
                                                    <div class="plan-package-feature-title">Features</div>
                                                    <ul class="plan-package-feature-lists">
                                                        <?php
                                                        if(isset($package['include_parent_feature']) && $package['include_parent_feature'] == 'yes')
                                                        {
                                                            $last_pkg = $pkg_k - 1;
                                                            if(isset($software['package'][$last_pkg]) && !empty($software['package'][$last_pkg]['name'])){
                                                                echo '<li>This plan includes all the features from '.$software['package'][$last_pkg]['name'].' plan</li>';
                                                            }
                                                        }
                                                        if(isset($package['features']) && !empty($package['features']))
                                                        {
                                                            foreach ($package['features'] as $features_key => $feature)
                                                            {
                                                                echo '<li>'.$feature.'</li>';
                                                            }
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                        @if( $showLessPricing == 'showLessPricing')
                            <button type="button" class="show-full-price">Check Full Pricing</button>
                            <button type="button" class="show-less-price">Hide Full Pricing</button>
                        @endif
                    </div>
                        <?php
                    }
                }
            }
            ?>

        </div>
    </section>
@endsection
