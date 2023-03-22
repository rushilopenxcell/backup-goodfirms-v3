@extends('layouts.default')

@include('researches.partials.header')
@include('researches.partials.scroll-cta')

@section('content')
    <main class="insights">
        @yield('researchHeader')

        @if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type))

            @if( isset($featuredResearches) && !$featuredResearches->isEmpty())
                @include('researches.partials.featured-research')
                @include('researches.partials.newsletter')
                @yield('featuredResearch')
                @yield('newsletter')
            @endif

            @include('researches.partials.latest-research')
            @yield('latestResearch')
        @endif

        @if($researches->currentPage() > 1 || Route::currentRouteName() == 'research.software.category' || Route::currentRouteName() == 'research.service.category' || isset($type))

            @include('researches.partials.list')
            @yield('researchList')
        @endif

        @yield('scrollCTA')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/blog.css') }}">
@endsection

@section('js')
    @if (config('app.debug'))
        <script type="text/javascript" src="{{ url('static/js/jquery.validate.js') }}"></script>
    @else
        <script type="text/javascript" src="{{ asset('static/js/jquery.validate.js') }}"></script>
    @endif

    <script type="text/javascript">

        @if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type))
            @if( isset($featuredResearches) && !$featuredResearches->isEmpty())
                $.when(
                    $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
                    $.Deferred(function( deferred ){
                        $( deferred.resolve );
                    })
                ).done(function() {
                    {!! JsValidator::formRequest('App\Http\Requests\ResearchSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.research-subscription') !!}
                });
            @endif
        @endif

        $(document).ready(function () {

            $(window).on("scroll.detectScrollToRequiredPosition", (t = .25 * $(document).height(),
                    function () {
                        $(this).scrollTop() >= t && (function () {
                            let t = "slideInResearchCtaSeen";
                            if (!sessionStorage.getItem(t)) {
                                let i = $("#researchCta");
                                i.addClass("show"),
                                    sessionStorage.setItem(t, "true");
                                i.on("click", ".close-slide", (function () {
                                        i.addClass("out"),
                                            setTimeout((function () {
                                                    i.hide()
                                                }
                                            ), 2000)
                                    }
                                ))
                            }
                        }(),
                            $(window).off("scroll.detectScrollToRequiredPosition"))
                    }
            ));

            $('#participate-form').validate({
                rules: {
                    "participate-email": {
                        required: true,
                        minlength: 2,
                        maxlength: 100,
                        email:true,
                        remote: "{{ url('/become-a-partner/check-email') }}"
                    },
                },
                messages: {
                    "participate-email": {
                        required: "Please enter your email address",
                        minlength: "Email is too short",
                        maxlength: "Email is too long",
                        email: "Please enter valid email address",
                        remote: "You have already signed up for Research Partner Program"
                    }
                }
            });

            $("form#participate-form").submit(function (e) {
                    let clickedForm = $(this); // Select Form
                    if (clickedForm.valid()) {
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        $('.participate-action').attr('disabled', true);
                        e.preventDefault();
                        let formData = {
                            email: $('.participate-input').val(),
                        };
                        let type = "POST";
                        let ajaxurl = '{{ route('research.becomeAPartner') }}';
                        $.ajax({
                            type: type,
                            url: ajaxurl,
                            data: formData,
                            dataType: 'json',
                            success: function (data) {
                                if (data.status == 'success')
                                {
                                    sessionStorage.setItem(t, "true");
                                    $(".call-to-action-slide").removeClass("show");
                                    notificationMessage(data.message,'alert-success');
                                }
                                else
                                {
                                    $('.participate-action').attr('disabled', false);
                                    notificationMessage(data.message,'alert-danger');
                                }
                            },
                            error: function (data) {

                            }
                        });
                    }
                });
        });
    </script>
@endsection
