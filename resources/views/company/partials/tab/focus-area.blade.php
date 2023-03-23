@section('companyTabFocus')
    @if((!$serviceFoci->isEmpty()) || ((!empty($clientFocus) && ( $clientFocus->enterprise > 0 || $clientFocus->midmarket > 0 || $clientFocus->small > 0 ) ) || !$industryFoci->isEmpty()))
        <section id="focus" class="focus-wrapper">
            <div class="container">
                <h2>Focus Areas<button type="button" class="collapse"></button></h2>
                @include('company.partials.tab.focus.service')
                @yield('companyFocusService')

                @if((!empty($clientFocus) && ( $clientFocus->enterprise > 0 || $clientFocus->midmarket > 0 || $clientFocus->small > 0 ) ) || !$industryFoci->isEmpty())
                    <div class="client-industry-focus-container">

                        @include('company.partials.tab.focus.client')
                        @include('company.partials.tab.focus.industry')

                        @yield('companyFocusClient')
                        @yield('companyFocusIndustry')
                    </div>
                @endif
            </div>
        </section>
    @endif
@endsection
