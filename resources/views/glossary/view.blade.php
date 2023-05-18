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
                        <img alt="{{ $glossaryDetail->title }}" data-src="{{ asset_url('glossary/' . $glossaryDetail->image, true) }}" loading="lazy" class="img-responsive lazy" width="400" height="221">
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
    <link rel="stylesheet" href="{{ url('/static/css/glossary.css') }}">
@endsection
