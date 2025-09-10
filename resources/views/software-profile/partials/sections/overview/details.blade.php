@section('profile-sections-overview-details')
    <div class="profile-overview-details-wrap flex-column gap-10 box-padding">

        @if(!empty($software->founded))
            <div class="profile-founded d-flex align-items-center justify-content-start custom_tooltip" data-content="<i>Founded</i>">
                <span>{{ $software->founded }}</span>
            </div>
        @endif
        @if(!empty($software->adderss['country_name']))
            <div class="profile-location d-flex align-items-center justify-content-start custom_tooltip" data-content="<i>Location</i>">
                <span>{{ $countries[strtoupper($software->adderss['country_name'])] }}</span>
            </div>
        @endif
        @if(!empty( $software->target_industries ) )
            <div class="software-industries popoverContainer popover  d-flex align-items-center justify-content-start">
                <div class="popup-body">
                    <ul>
                        @foreach($software->target_industries as $industry)
                            <li><?= ucfirst($industry) ?></li>
                        @endforeach
                    </ul>
                </div>
                <span class="set-service-span"><?= count($software->target_industries) ?> @choice('Industry|Industries', $software->target_industries) <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M5 0a5 5 0 1 1 0 10A5 5 0 1 1 5 0zm.56 4.026H4.431v3.271H5.56V4.026zm-.555-1.773c-.22 0-.386.063-.497.189s-.168.281-.168.464a.65.65 0 0 0 .168.458c.112.122.278.183.497.183s.387-.061.5-.183.171-.275.171-.458-.057-.338-.171-.464-.281-.189-.5-.189z" fill="#7f8ba5"></path></svg></span>
            </div>
        @endif

        @if( !empty($software->languages_support) )
            <div class="software-languages popover popoverContainer  d-flex align-items-center justify-content-start ">
                <div class="popup-body">
                    <ul>
                        @foreach($software->languages_support as $language)
                            <li><?= ucfirst($language) ?></li>
                        @endforeach
                    </ul>
                </div>
                <span class="set-service-span" ><?= count($software->languages_support) ?> @choice('Language|Languages', $software->languages_support) <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M5 0a5 5 0 1 1 0 10A5 5 0 1 1 5 0zm.56 4.026H4.431v3.271H5.56V4.026zm-.555-1.773c-.22 0-.386.063-.497.189s-.168.281-.168.464a.65.65 0 0 0 .168.458c.112.122.278.183.497.183s.387-.061.5-.183.171-.275.171-.458-.057-.338-.171-.464-.281-.189-.5-.189z" fill="#7f8ba5"></path></svg></span>
            </div>
        @endif
    </div>
@endsection
