<details class="packages list-tab-content">
    <summary class="m-list-tab-head packages-tab" data-tab="packages"><h4>Packages</h4></summary>
    <div class="list-tab-container">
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

            @if(!empty($software['vendor_price_link']) || !empty($software['demo_url']) || !empty($software['trial_page_url']) || (!empty($software['trial']) && $freeVersionAvailable === 0) || !empty($software['pricing_pdf']))
                <div class="pricing-page-trial-wrapper">
                    @if(!empty($software['vendor_price_link']))
                        <a href="{!! makeHttpURL($software['vendor_price_link']) !!}" target="_blank" rel="nofollow"
                           class="inverted-link vendor-pricing-link">Vendor pricing page</a>
                    @endif

                    @if(!empty($software['demo_url']))
                        <a class="visit-demo-website" href="{!! makeHttpURL($software['demo_url']) !!}" target="_blank" rel="nofollow">Try Software Demo</a>
                    @endif

                    @if(!empty($software['trial_page_url']))
                        <a href="{!! makeHttpURL($software['trial_page_url']) !!}" target="_blank" rel="nofollow"
                           class="inverted-link free-trial-link">Get Free Trial</a>
                    @endif

                    @if(!empty($software['pricing_pdf']))
                        <a href="{{ asset_url('software_files/' . $software['_id'] . '/' . $software['pricing_pdf'], true) }}"
                           target="_blank" class="pricing-pdf-document">Download Pricing Document
                        </a>
                    @endif
                </div>
            @endif
        </div>

        @if(isset($software['pricing_plan_package']) && $software['pricing_plan_package'] === 'yes')
            @if(!empty($software['package']))
                @php
                    try {
                        $software['package'] = json_decode(json_encode($software['package'], JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
                        $software['package'] = \Illuminate\Support\Arr::where($software['package'], static function ($package) {
                            return (is_array($package) && (!empty($package['name']) && !empty($package['price'])));
                        });
                    } catch (JsonException) {
                        $software['package'] = [];
                    }
                @endphp

                @if(!empty($software['package']))
                    <div class="plan-package-area-wrapper">
                        <h5 class="heading">Available Packages</h5>
                        <div class="plan-package-area-section">
                            @foreach($software['package'] as $package)
                                <div class="plan-package-area-legends">
                                    <div class="plan-package-legend">
                                        <div class="plan-package-name">{{ $package['name'] }}</div>
                                        <div class="plan-package-price">
                                            ${{ $package['price'] }}
                                            <span
                                                class="plan-package-price-unitby">{{ config('global.SoftwarePriceBy', [])[$package['units']] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        @endif
    </div>
</details>
