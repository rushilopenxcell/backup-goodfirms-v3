@php use Illuminate\Support\Str; @endphp
<details class="key-details list-tab-content {{ empty($categoryFeaturesOptions) ? 'm-active active' : '' }}" {{ empty($categoryFeaturesOptions) ? 'open' : '' }}>
    <summary class="m-list-tab-head key-details-tab {{ empty($categoryFeaturesOptions) ? 'active' : '' }}"
            data-tab="key-details"><h4>Key Details</h4></summary>
    <div class="list-tab-container">
        <div class="licensing-support-wrapper">
            @if(!empty($software['target_industries']))
                <div class="industries-wrapper licensing-support-container">
                    <h5 class="heading">Industries</h5>
                    <ul>
                        @foreach($software['target_industries'] as $industry)
                            <li class="{{ ($loop->iteration > 8 && count($software['target_industries']) > 8) ? 'hide' : '' }}">
                                <div class="title">
                                    {{ Str::ucfirst($industry) }}
                                    @if($loop->iteration === 8 && count($software['target_industries']) > 8)
                                        @php
                                            $showMoreLabel = '+' . (count($software['target_industries']) - 8) . ' ' . Str::plural('Industry', (count($software['target_industries']) - 8));
                                        @endphp
                                        <button type="button" aria-label="{{ $showMoreLabel }}" class="view-all-industries" data-view-more="{{ $showMoreLabel }}"></button>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty($software['licensing-model']) || !empty($software['Deployment']) || !empty($software['Devices Supported']))
                <div class="licensing-wrapper licensing-support-container">
                    <h5 class="heading">Licensing & Deployment</h5>
                    <ul>
                        @if(!empty($software['licensing-model']))
                            @if($software['licensing-model'] === 'proprietary')
                                <li>
                                    <div class="title">Proprietary</div>
                                </li>
                            @else
                                <li>
                                    <div class="title">Open Source</div>
                                </li>
                            @endif
                        @endif

                        @if(!empty($software['Deployment']))
                            @foreach(config('global.software-deployment', []) as $index => $deployment)
                                @if(in_array($index, $software['Deployment'], true))
                                    <li>
                                        <div class="title">{{ $deployment }}</div>
                                    </li>
                                @endif
                            @endforeach
                        @endif

                        @if(!empty($software['Devices Supported']))
                            @foreach(config('global.devices-supported', []) as $index => $device)
                                @if(in_array($index, $software['Devices Supported'], true))
                                    <li>
                                        <div class="title">{{ $device }}</div>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </div>
            @endif

            @if(isset($software['Support']) || isset($software['training']))
                @php
                    $wholeDiv = 0;
                    $give_support = 0;
                @endphp

                @if(isset($software['Support']))
                    @php
                        $supports = config('global.supports', []);
                        $selectedSupport = $software['Support'];
                    @endphp

                    @foreach($supports as $index => $support)
                        @if(in_array($index, $selectedSupport, true))
                            @php
                                $give_support = 1;
                                $wholeDiv = 1;
                            @endphp
                        @endif
                    @endforeach

                    @if(isset($software['all_day_support']) && $software['all_day_support'])
                        @php
                            $give_support = 1;
                            $wholeDiv = 1;
                        @endphp
                    @endif
                @endif

                @if(isset($software['training']))
                    @php
                        $wholeDiv = 1;
                    @endphp
                @endif

                @if($wholeDiv === 1)
                    <div class="support-training-wrapper licensing-support-container">
                        @if ($give_support === 1)
                            <div class="only-support-wrapper">
                                <h5 class="heading">Support</h5>
                                <ul>
                                    @foreach($supports as $index => $support)
                                        @if(in_array($index, $selectedSupport, true))
                                            <li><div class="title">{{ $support }}</div></li>
                                        @endif
                                    @endforeach

                                    @if(isset($software['all_day_support']) && $software['all_day_support'])
                                        @if($software['all_day_support'] === 'yes')
                                            <li>
                                                <div class="title">24x7 Support</div>
                                            </li>
                                        @else
                                            @if(isset($software['support_day_lists']))
                                                @php
                                                    $days = config('global.days', []);
                                                    $selected_days = $software['support_day_lists'];
                                                @endphp
                                                <li>
                                                    <div class="title">
                                                        @if(count($selected_days) === 7)
                                                            Everyday
                                                        @else
                                                            @if(count($selected_days) === 5)
                                                                @php
                                                                    $weekdays = ['monday' => 'Monday', 'tuesday' => 'Tuesday', 'wednesday' => 'Wednesday', 'thursday' => 'Thursday', 'friday' => 'Friday'];
                                                                    $newWeekCount = 0;
                                                                @endphp

                                                                @foreach($weekdays as $index => $day)
                                                                    @if(in_array($index, $selected_days, true))
                                                                        @php
                                                                            $newWeekCount++;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach

                                                                @if($newWeekCount === 5)
                                                                    Weekdays
                                                                @else
                                                                    Support Days
                                                                @endif
                                                            @else
                                                                Support Days
                                                            @endif
                                                        @endif
                                                    </div>
                                                </li>
                                            @endif
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        @endif

                        @if (isset($software['training']))
                            @php
                                $trainings = config('global.training');
                                $selected_training = $software['training'];
                            @endphp
                            @if (!empty($selected_training))
                                <div class="training-wrapper">
                                    <h5 class="heading">Training</h5>
                                    <ul>
                                        @foreach($trainings as $training_key => $training)
                                            @if(in_array($training_key, $selected_training, true))
                                                <li>
                                                    <div class="title">{{ $training }}</div>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif
            @endif

            @if(isset($software['knowledge_base']))
                @php
                    $knowledge_bases = $software['knowledge_base'];
                    $showKnowledge = 0;
                @endphp

                @if(!empty($knowledge_bases))
                    @foreach($knowledge_bases as $key => $knowledge)
                        @if(!empty($knowledge['url']) && !empty($knowledge['type']))
                            @php
                                $showKnowledge = 1;
                            @endphp
                        @elseif(!empty($knowledge['type']))
                            @php
                                $showKnowledge = 1;
                            @endphp
                        @endif
                    @endforeach
                @endif

                @if ($showKnowledge === 1)
                    <div class="knowledge-wrapper licensing-support-container">
                        <h5 class="heading">Knowledge Base</h5>
                        <ul>
                            @foreach($knowledge_bases as $key => $knowledge)
                                @if(!empty($knowledge['type']))
                                    <li>
                                        <div class="title">{{ $knowledge['type'] }}</div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
        </div>
    </div>
</details>
