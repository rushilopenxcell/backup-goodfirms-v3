@extends('layouts.default')
@section('content')
    <main class="glossary-page">
        <section class="glossaryHeader">
            <div class="container">
                <h1>{{ $glossaryDetail->title }}</h1>
            </div>
        </section>

        <section class="glossaryDetailWrapper">
            <div class="container">
                <div class="breadcrumb">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('glossary') }}">Glossary</a></li>
                        @if(isset($glossaryDetail->category) && !empty($glossaryDetail->category))
                            <li><a href="{{ route('glossary.category', ['categoryName' => $glossaryDetail->category->slug]) }}">{{ $glossaryDetail->category->name }}</a></li>
                        @endif
                        <li>{{ $glossaryDetail->title }}</li>
                    </ul>
                </div>

                <article class="glossary-article">
                    <h2 class="glossary-question">{{ $glossaryDetail->question }}</h2>
                    <p class="glossary-answer">{{ $glossaryDetail->content }}</p>
                    <div class="glossary-image">
                        <img alt="{{ $glossaryDetail->title }}" src="{{ asset_url('glossary/' . $glossaryDetail->image, true) }}" class="img-responsive" width="400" height="221">
                    </div>
                    <div class="glossary-detail">
                        {!! $glossaryDetail->description !!}
                    </div>
                </article>
            </div>
        </section>
    </main>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ url('static/css/glossary.css') }}?v={{filemtime('static/css/glossary.css')}}">
@endsection

@section('js')
    <script type="text/javascript">

        let t = 'slideInProfileCtaSeen';
        if (!sessionStorage.getItem(t)) {
            setTimeout(function () {
                $('main.glossary-page').append('<div class="call-to-action-slide" id="profileCta"><button type="button" class="close-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button><h4>Can\'t find what you are looking for?</h4><p>Get a personalized list <br>of the best-fit companies <br>that match your requirements.</p><p class="cta-spe-p"></p><a class="cta-link" href="' + COMPANY_RECOMMENDATION_ACTION + '">Get a Personalized Shortlist</a><div class="cta-graphics"></div></div>');
                let i = $('#profileCta');
                i.addClass('show'),
                    sessionStorage.setItem(t, 'true');

                i.on('click', '.close-slide', (function () {
                    i.addClass('out'),
                        setTimeout((function () {
                            i.hide()
                        }), 2000)
                }))
            }, 3000);
        }

    </script>
@endsection

