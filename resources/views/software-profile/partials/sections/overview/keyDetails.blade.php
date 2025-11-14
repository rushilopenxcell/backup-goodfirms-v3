@section('profile-sections-overview-key-detail')
    <div class="licensing-support-wrapper">
        @if(!empty($software['target_industries']))
            <div class="industries-wrapper licensing-support-container">
                <h5 class="heading">Industries</h5>
                <ul>
                    @foreach($software['target_industries'] as $industry)
                        <li class="{{ ($loop->iteration > 8 && count($software['target_industries']) > 8) ? 'vhide' : '' }}">
                            <div class="title">
                                {{ Str::ucfirst($industry) }}
                                @if($loop->iteration === 8 && count($software['target_industries']) > 8)
                                    @php
                                        $showMoreLabel = '+' . (count($software['target_industries']) - 8) . ' ' . Str::plural('Industry', (count($software['target_industries']) - 8));
                                    @endphp
                                    <button type="button" aria-label="{{ $showMoreLabel }}" class="view-all-industries"
                                            data-view-more="{{ $showMoreLabel }}"></button>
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
                                    @if ($index === 'Web-based')
                                        @if (isset($software['weburl']) && trim($software['weburl']))
                                            @php
                                                $device = '<a  href="' . makeHttpURL($software["weburl"]) . '" target="_blank" rel="nofollow">' . $device . '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"/></svg></a>';
                                            @endphp
                                        @endif
                                    @elseif ($index === 'iPhone/iPad')
                                        @if (isset($software['appstoreurl']) && trim($software['appstoreurl']))
                                            @php
                                                $device = '<a  href="' . makeHttpURL($software["appstoreurl"]) . '" target="_blank" rel="nofollow">' . $device . '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"/></svg></a>';
                                            @endphp
                                        @endif
                                    @elseif ($index === 'Android')
                                        @if(isset($software['androidurl']) && trim($software['androidurl']))
                                            @php
                                                $device = '<a  href="' . makeHttpURL($software["androidurl"]) . '" target="_blank" rel="nofollow">' . $device . '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"/></svg></a>';
                                            @endphp
                                        @endif
                                    @endif
                                    <div class="title">{!! $device !!}</div>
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
                                        <li>
                                            <div class="title">{{ $support }}</div>
                                        </li>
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
                                                <div class="support_day_lists_wrapper popover">
                                                    <div class="popoverContainer">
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
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10"
                                                                 height="10">
                                                                <path
                                                                    d="M5 0a5 5 0 1 1 0 10A5 5 0 1 1 5 0zm.56 4.026H4.431v3.271H5.56V4.026zm-.555-1.773c-.22 0-.386.063-.497.189s-.168.281-.168.464a.65.65 0 0 0 .168.458c.112.122.278.183.497.183s.387-.061.5-.183.171-.275.171-.458-.057-.338-.171-.464-.281-.189-.5-.189z"
                                                                    fill="#7f8ba5"/>
                                                            </svg>
                                                        </div>
                                                        <div class="popup-body view-timing-wrapper">
                                                            <div class="view-days-wrapper">
                                                                <div class="entity-licensing-support-title">Support
                                                                    Days
                                                                </div>
                                                                <ul>
                                                                    @php
                                                                        foreach ($days as $day_key => $day) {
                                                                            if (in_array($day_key, $selected_days, true)) {
                                                                                echo '<li>' . $day . '</li>';
                                                                            }
                                                                        }
                                                                    @endphp
                                                                </ul>
                                                            </div>
                                                            @php
                                                                if (!empty($software['support_time']))
                                                                {
                                                                    $support_time_length = $software['support_time'];
                                                                    $support_time_length = json_decode(json_encode($support_time_length, JSON_THROW_ON_ERROR | true), false, 512, JSON_THROW_ON_ERROR);

                                                                    $time_selection = config('global.time_selection');
                                                                    $time_selection_end = config('global.time_selection_end');
                                                                    @endphp
                                                                    <div class="view-times-wrapper">
                                                                        <div class="entity-licensing-support-title">Support
                                                                            Time
                                                                        </div>
                                                                        <ul>
                                                                            @php
                                                                                foreach ($support_time_length as $key => $support_time) {
                                                                                    $support_time = (array)$support_time;
                                                                                    if ((!empty($support_time['start_time'])) && (!empty($support_time['end_time'])) && (!empty($support_time['timezone']))) {
                                                                                        echo '<li>' . $support_time['start_time'] . ' to ' . $support_time['end_time'] . ' (' . strtoupper($support_time['timezone']) . ')';
                                                                                    }
                                                                                }
                                                                            @endphp
                                                                        </ul>
                                                                    </div>
                                                                    @php
                                                                }
                                                            @endphp
                                                        </div>
                                                    </div>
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
                            @if(!empty($knowledge['url']) && !empty($knowledge['type']))
                                <li>
                                    <div class="title"><a  href="{{ makeHttpURL($knowledge['url']) }}" target="_blank" rel="nofollow">{{$knowledge['type'] }} <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#1B66F3"/></svg></a></div>
                                </li>
                            @elseif(!empty($knowledge['type']))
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
@endsection
