@section('profile-sections-price')
    <section id="pricing" class="profile-pricing-section">
        <div class="container">
            <div class="profile-pricing-section-wrap flex-column gap-30 border-lite-radius box-padding">
                <h2 class="profile-portfolio-analytics-title box-main-title accordion-title">{{ $software->name }} Pricing</h2>
                @php
                    $freeVersionAvailable = 0;
                @endphp
                @if(!empty($software['pricing_plan']) && $software['pricing_plan'] === 'free')
                    @php
                        $freeVersionAvailable = 1;
                    @endphp
                @endif
                <div class="pricing-area-section">
                    <div class="pricing-top-wrapper">
                        @if ((!empty($software['pricing_plan'])) || !empty($software['preferred_currency']))
                            <div class="pricing-entity">
                                @if(!empty($software['pricing_plan']))
                                    <div class="pricing-type-section pricing-column">
                                        <h5 class="heading">Pricing Type</h5>
                                        <ul>
                                            <li>
                                                <div class="title">
                                                    {{ config('global.pricing_type')[$software['pricing_plan']] }}
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($software['preferred_currency']))
                                    <div class="currency-section pricing-column">
                                        <h5 class="heading">Preferred Currency</h5>
                                        <ul>
                                            <li>
                                                <div class="title">
                                                    {{ config('global.preferred_currency')[$software['preferred_currency']] }}
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if((!empty($software['free_version']) && $freeVersionAvailable === 0) || (isset($software['trial']) && ($software['trial'] === 'yes') && $freeVersionAvailable === 0))
                            <div class="pricing-entity">
                                @if(!empty($software['free_version']))
                                    @if($freeVersionAvailable === 0)
                                        <div class="free-version-section pricing-column">
                                            <h5 class="heading">Free Version</h5>
                                            <ul>
                                                <li>
                                                    <div class="title">
                                                        {{ $software['free_version'] === 'yes' ? 'Yes' : 'No' }}
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                @endif

                                @if(isset($software['trial']) && ($software['trial'] === 'yes') && $freeVersionAvailable === 0)
                                    @if(!empty($software['trial_period']))
                                        @if(!isset(config('global.trial_period_duration')[$software['trial_period']]))
                                            @if($software['trial_period'] > 30)
                                                @php
                                                    $software['trial_period'] = '30plus';
                                                @endphp
                                            @elseif($software['trial_period'])
                                                @php
                                                    $software['trial_period'] = 'available';
                                                @endphp
                                            @endif
                                        @endif
                                        <div class="free-trial-section pricing-column">
                                            <h5 class="heading">Free Trial</h5>
                                            <ul>
                                                <li>
                                                    <div class="title">
                                                        {{ config('global.trial_period_duration')[$software['trial_period']] }}
                                                        Trial
                                                        @if(isset($software['provide_credit_detail']) && ($software['provide_credit_detail'] === 'yes'))
                                                            <div class="free-trial-credit-card">(Credit card required)</div>
                                                        @endif
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endif

                        @if(!empty($software['Pricing Model']))
                            @php
                                $pricing_model = '';
                            @endphp
                            @foreach($software['Pricing Model'] as $pm_key => $pm)
                                @if($pm_key > 0)
                                    @php
                                        $pricing_model .= ", ";
                                        $pricing_model .= $pm;
                                    @endphp
                                @endif
                            @endforeach
                            <div class="payment-frequency-section pricing-entity">
                                <h5 class="heading">Payment Frequency</h5>
                                <ul>
                                    @foreach ($software['Pricing Model'] as $pm)
                                        <li>
                                            <div class="title">{{ $pm }}</div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    @if (!empty($software['pricing_detail']))
                        @php
                            $pricing_detail = strip_tags($software['pricing_detail']);
                            $pricing_detail = nl2br($pricing_detail);
                        @endphp
                        <div class="pricing-description-wrapper">
                            <h5>Pricing Description</h5>
                            <div class="pricing-description"><?= $pricing_detail; ?></div>
                        </div>
                    @endif
                    @if ((!empty($software['vendor_price_link'])) || (!empty($software['trial_page_url'])) || (!empty($software['trial']) && $freeVersionAvailable === 0) || (isset($software['pricing_pdf']) && $software['pricing_pdf']))
                        <div class="pricing-page-trial-wrapper">
                            @if (!empty($software['vendor_price_link']))
                                <a href="{!! makeHttpURL($software['vendor_price_link']) !!}" target="_blank"
                                   rel="nofollow"
                                   class="inverted-link vendor-pricing-link">Vendor pricing page</a>
                            @endif
                            @if (!empty($software['trial_page_url']))
                                <a href="{!! makeHttpURL($software['trial_page_url']) !!}" target="_blank"
                                   rel="nofollow"
                                   class="inverted-link free-trial-link">Get Free Trial</a>
                            @endif
                            @if (isset($software['pricing_pdf']) && $software['pricing_pdf'])
                                <a href="<?= asset_url('software_files/' . $software['id'].'/'.$software['pricing_pdf'], true) ?>"
                                   target="_blank" class="pricing_pdf_document">
                                    Download Pricing Document
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none"><path d="M11.438 6.845c.149 0 .292.059.398.164s.165.249.165.398v3.454c0 .149-.06.292-.165.398a.56.56 0 0 1-.398.165H.563A.56.56 0 0 1 0 10.861V7.407c0-.149.06-.293.165-.398a.56.56 0 0 1 .397-.164.56.56 0 0 1 .397.164c.105.105.165.249.165.398v2.892h9.75V7.407c0-.149.059-.293.165-.398s.249-.164.398-.164zM6 0a.56.56 0 0 1 .397.165.56.56 0 0 1 .165.397v5.956l1.344-1.345c.105-.105.249-.164.397-.164s.292.059.397.164.165.249.165.397-.06.293-.165.398L6.397 8.274c-.052.052-.114.092-.183.12s-.138.042-.21.043L6 8.439a.58.58 0 0 1-.215-.045.55.55 0 0 1-.221-.177L3.27 5.924c-.052-.052-.093-.115-.121-.183s-.043-.142-.043-.216c0-.149.059-.292.164-.397s.249-.165.398-.165a.56.56 0 0 1 .397.165l1.372 1.371V.563a.56.56 0 0 1 .165-.397A.56.56 0 0 1 6 0z" fill="#1b66f3"/></svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
                @if (isset($software['pricing_plan_package']) && $software['pricing_plan_package'] === 'yes')
                    @if (!empty($software['package']))
                        @php
                            $software['package'] = json_decode(json_encode($software['package'], JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
                            $software['package'] = \Illuminate\Support\Arr::where($software['package'], static function ($package) {
                            return (is_array($package) && (!empty($package['name']) && !empty($package['price'])));
                            });
                        @endphp
                        @if (!empty($software['package']))
                            <div class="plan-package-area-wrapper">
                                <h5>Plans & Packages</h5>
                                <div class="plan-package-area-section">
                                    @php
                                    foreach ($software['package'] as $pkg_k => $package)
                                    {
                                        @endphp
                                        <div class="plan-package-area-legends">
                                            <div class="plan-package-legend">
                                                <div class="plan-package-name"><?= $package['name']; ?></div>
                                                <div class="plan-package-price">
                                                   $<?= $package['price']; ?>
                                                   <span class="plan-package-price-unitby"><?= config('global.SoftwarePriceBy')[$package['units']]; ?></span>
                                               </div>
                                                @php
                                                    if (!empty($package['description']))
                                                    {
                                                        $pkg_description = strip_tags($package['description']);
                                                        $pkg_description = nl2br($pkg_description);
                                                        @endphp
                                                        <div class="plan-package-description"><?= $pkg_description; ?></div>
                                                        @php
                                                    }
                                                @endphp
                                            </div>
                                            @php
                                                if (!empty($package['features']) || (isset($package['include_parent_feature']) && $package['include_parent_feature'] === 'yes'))
                                                {
                                                    @endphp
                                                    <div class="plan-package-features">
                                                       <div class="plan-package-feature-title">Features</div>
                                                       <ul class="plan-package-feature-lists">
                                                           @php
                                                               if (isset($package['include_parent_feature']) && $package['include_parent_feature'] === 'yes') {
                                                                   $last_pkg = $pkg_k - 1;
                                                                   if (isset($software['package'][$last_pkg]) && !empty($software['package'][$last_pkg]['name'])) {
                                                                       echo '<li>This plan includes all the features from ' . $software['package'][$last_pkg]['name'] . ' plan</li>';
                                                                   }
                                                               }
                                                               if (!empty($package['features'])) {
                                                                   foreach ($package['features'] as $features_key => $feature) {
                                                                       echo '<li>' . $feature . '</li>';
                                                                   }
                                                               }
                                                           @endphp
                                                       </ul>
                                                    </div>
                                                    @php
                                                }
                                            @endphp
                                        </div>
                                        @php
                                    }
                                    @endphp
                                </div>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection
