@extends('layouts.review')
@if(!empty($company))
    @include('service-review.company.header')
@elseif(!empty($software))
    @include('software-review.partials.header')
@endif
@php
    $backUrl =  '/review/reviewer/'.$id;
@endphp

@include('service-review.telephonic-review')
@section('content')
    <main class="review-wrapper">
        @yield('defaultHeader')
        <section class="review-form-section">
            <div class="container">
                <div class="review-form-wrapper">
                    <div class="review-form-container">
                        <div class="firm-usage-wrapper">
                            <div class="firm-usage">
                                <div class="review-submitted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="66" height="66"><path d="M33 0c18.225 0 33 14.775 33 33S51.225 66 33 66 0 51.225 0 33 14.775 0 33 0zm0 2C15.879 2 2 15.879 2 33s13.879 31 31 31 31-13.879 31-31S50.121 2 33 2zm-3.234 39.137L21.129 32.5l1.414-1.414 7.223 7.222L42.544 25.53l1.414 1.414-13.637 13.637-.556.556z" fill="#60dc91"/></svg>
                                    <h2>Review submitted</h2>
                                    <p>Your review has been submitted successfully, Our team will verify your review and publish it soon.</p>
                                    <a href="{{ route('home') }}" class="back-link">Back to home</a>
                                </div>
                            </div>
                            @yield('telephonicReview')
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/review.css') }}?v={{filemtime('static/css/review.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        function copy(){
            let Url = document.getElementById("firm-review-link");
            Url.type = 'text';
            Url.select();
            document.getElementById("copy-custom-tooltip").style.display = "inline";
            document.execCommand("copy");
            Url.type = 'hidden';
            setTimeout( function() {
                document.getElementById("copy-custom-tooltip").style.display = "none";
            }, 1000);
        };
    </script>
@endsection
