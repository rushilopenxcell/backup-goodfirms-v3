@section('companyTabFocus')
    <section id="focus" class="focus-wrapper">
        <div class="container">
            <h2>Focus Areas<button type="button" class="collapse"></button></h2>
            @if(isset($serviceFoci) && $serviceFoci->isNotEmpty())
                @include('company.partials.tab.focus.service')
                @yield('companyFocusService')
            @endif

            @if((isset($clientFocus) && $clientFocus->isNotEmpty()) || (isset($industryFoci) && $industryFoci->isNotEmpty()))
                <div class="client-industry-focus-container">
                    @if(isset($clientFocus) && $clientFocus->isNotEmpty())
                        @include('company.partials.tab.focus.client')
                        @yield('companyFocusClient')
                    @endif

                    @if(isset($industryFoci) && $industryFoci->isNotEmpty())
                        @include('company.partials.tab.focus.industry')
                        @yield('companyFocusIndustry')
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
