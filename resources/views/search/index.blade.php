@extends('layouts.default')

@section('content')
    <main class="search-wrapper">
        @if($allCount == 0)
            <div class="no-search-result-text-detail">
                <div class="container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="140" height="144" fill-rule="evenodd">
                        <circle fill="#eef5fc" cx="77.875" cy="62.125" r="62.125"/>
                        <path d="M77.68 12.25c27.239 0 49.321 22.082 49.321 49.321s-22.082 49.321-49.321 49.321c-11.884 0-22.786-4.205-31.301-11.206h0l-3.871 4.334 6.12 6.12-30.203 30.203c-2.103 2.104-4.868 3.155-7.632 3.155s-5.527-1.051-7.63-3.155a10.72 10.72 0 0 1 0-15.263h0l30.202-30.202 6.009 6.007 3.72-4.164c-9.092-8.947-14.734-21.388-14.734-35.152 0-27.239 22.082-49.321 49.321-49.321zm-44.316 88.889L6.292 128.211c-1.202 1.203-1.865 2.801-1.865 4.501a6.33 6.33 0 0 0 1.865 4.502c1.203 1.202 2.801 1.864 4.5 1.864s3.299-.662 4.502-1.864h0l27.073-27.073-9.003-9.002zM77.68 16.377c-24.96 0-45.193 20.235-45.193 45.194s20.234 45.194 45.193 45.194 45.194-20.235 45.194-45.194S102.64 16.377 77.68 16.377zM40.692 72.358c.87-.444 1.94-.034 2.27.884 2.792 7.784 8.293 14.337 15.417 18.602.806.483 1.016 1.555.479 2.325-.486.695-1.431.92-2.16.486-7.792-4.638-13.822-11.779-16.889-20.268-.277-.768.083-1.624.81-1.993h0l.073-.037zm37.613-9.18c4.856 0 10.301 2.979 10.301 9.469a1.66 1.66 0 1 1-3.32 0c0-4.45-4.124-6.149-6.98-6.149-2.785 0-6.979 1.699-6.979 6.149a1.66 1.66 0 1 1-3.32 0c0-6.49 5.301-9.469 10.299-9.469zm-12.71-10.979c2.84 0 5.142 2.303 5.142 5.142s-2.302 5.142-5.142 5.142-5.141-2.303-5.141-5.142 2.302-5.142 5.141-5.142zm24.777.001c2.839 0 5.142 2.302 5.142 5.142s-2.303 5.141-5.142 5.141-5.141-2.302-5.141-5.141 2.302-5.142 5.141-5.142z" fill="#7f8ba5" fill-rule="nonzero"/>
                    </svg>
                    <h1>We couldn’t find any results for “{{ $query }}”</h1>
                    <p>Make sure all words are spelled correctly or Try different keywords.</p>
                </div>
            </div>
        @else
            <div class="search-header">
                <div class="container">
                    <div class="search-query-div"><div class="search-query">Your Search: <b>{{ $query }}</b> returned {{ $allCount }} results</div></div>
                </div>
            </div>
            <div class="search-results-wrapper">
                <div class="container">

                    @if($menuCount > 0  && !empty($menuResult['hits']))
                        <section class="categories-search search-section">
                            <div class="search-container">
                                <h2>Categories ({{ $menuCount }})</h2>
                                @foreach ($menuResult['hits'] as $key => $menu)
                                    @php
                                        $highlightResult = $menu['_highlightResult'];
                                        $title = isset( $highlightResult['full_name'] ) ? $highlightResult['full_name']['value'] : '';
                                    @endphp
                                    @if(isset($title) && !empty($title))
                                        <div class="search-category-wrapper">
                                            <a target="_blank" data-title="{{$menu['full_name']}}" data-type="{{$menu['type']}}" href="{{ $menu['url'] }}">
                                                {!! $title !!}
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            @if($searchIn == 'all' && $menuCount > 5)
                                <div class="view-all-results">
                                    <a target="_blank"
                                       href="{{ url('/search/categories?query=' . $query) }}"
                                       title="view all categories"
                                       class="show-all-results">View all {{ $menuCount }} categories
                                    </a>
                                </div>
                            @endif
                            @if($searchIn != 'all')
                                @include('search.pagination', [ 'nbHits' => $menuResult['nbHits'], 'hitsPerPage' => $menuResult['hitsPerPage'], 'nbPages' => $menuResult['nbPages'] ])
                            @endif
                        </section>
                    @endif

                    @if($companyCount > 0  && !empty($companyResult['hits']))
                        <section class="company-search search-section">
                            <div class="search-container">
                                <h2>Companies ({{ $companyCount }})</h2>
                                @foreach ($companyResult['hits'] as $key => $company)
                                    @php
                                        $review_counter = $company['total_reviews']." Review";

                                        if($company['total_reviews'] > 1)
                                            $review_counter = $company['total_reviews']." Reviews";

                                        $average_rating = number_format($company['final_average_rating'], 1, '.', '');
                                        $highlightResult = $company['_highlightResult'];
                                        $title = $highlightResult['company_name']['value'];
                                    @endphp
                                    <div class="firm-wrapper">
                                        <div class="firm-logo">
                                            <img
                                                alt="{{ $company['company_name'] }}"
                                                class="lazy"
                                                data-src="{{ ( $company['company_pic'] == 'service.png' || $company['company_pic'] == '' ) ? asset_url('services/service.png', true) : asset_url('services/general/' . rawurlencode( $company['company_pic'] ), true) }}"/>
                                        </div>
                                        <div class="firm-information">
                                            <h3>
                                                <a href="{{ route('company.profile', $company['slug']) }}"
                                                   target="_blank"
                                                   title="{{ $company['company_name'] }}">
                                                    {!! $title !!}
                                                </a>
                                            </h3>
                                            <div class="tagline">{{ $company['tagline'] }}</div>
                                            <div class="review-link-wrapper">
                                                <a target="_blank"
                                                   href="{{ route('company.profile', $company['slug']) }}#reviews"
                                                   title="{{ $company['company_name'] }}"
                                                   class="review-visit-profile">
                                                    <span class="star-container">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar"
                                                              style="width:{{ ($average_rating * 100) / 5 }}%"></span>
                                                    </span>
                                                    <span class="review-rating">
                                                        {{ $average_rating }}
                                                        <span class="review-count">{{ $review_counter }}</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($searchIn == 'all' && $companyCount > 5)
                                <div class="view-all-results">
                                    <a target="_blank"
                                       href="{{ url('/search/companies?query=' . $query) }}"
                                       title="view all companies" class="show-all-results">
                                        View all {{ $companyCount }} companies
                                    </a>
                                </div>
                            @endif
                            @if($searchIn != 'all')
                                @include('search.pagination', [ 'nbHits' => $companyResult['nbHits'], 'hitsPerPage' => $companyResult['hitsPerPage'], 'nbPages' => $companyResult['nbPages'] ])
                            @endif
                        </section>
                    @endif

                    @if($softwareCount > 0  && !empty($softwareResult['hits']))
                        <section class="software-search search-section">
                            <div class="search-container">
                                <h2>Software ({{ $softwareCount }})</h2>
                                @foreach ($softwareResult['hits'] as $key => $software)
                                    @php
                                        $review_counter = $software['total_reviews'] . " Review";
                                        if($software['total_reviews'] > 1)
                                            $review_counter = $software['total_reviews']." Reviews";

                                        $average_rating = number_format($software['average'], 1, '.', '');
                                        $highlightResult = $software['_highlightResult'];
                                        $title = $highlightResult['name']['value'];
                                    @endphp
                                    <div class="firm-wrapper">
                                        <div class="firm-logo">
                                            <img
                                                data-src="{{ asset_url('software/general/' . $software['logo'] ?? "software.png", true ) }}"
                                                class="lazy"
                                                alt="{{ $software['name'] }}"/>
                                        </div>
                                        <div class="firm-information">
                                            <h3>
                                                <a href="{{ route('software.profile', $software['slug']) }}"
                                                   target="_blank"
                                                   title="{{ $software['name'] }}">
                                                    {!! $title !!}
                                                </a>
                                            </h3>
                                            <div class="tagline">{{ $software['tagline'] }}</div>
                                            <div class="review-link-wrapper">
                                                <a target="_blank"
                                                   href="{{ route('software.profile', $software['slug']) }}#reviews"
                                                   title="Review count of {{ $software['name'] }}"
                                                   class="review-visit-profile">
                                                    <span class="star-container">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar"
                                                              style="width:{{($average_rating*100)/5}}%"></span>
                                                    </span>
                                                    <span class="review-rating">{{ $average_rating }}
                                                        <span class="review-count">{{ $review_counter }}</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($searchIn == 'all' && $softwareCount > 5)
                                <div class="view-all-results">
                                    <a target="_blank"
                                       href="{{ url('/search/software?query=' . $query) }}"
                                       title="view all software"
                                       class="show-all-results">View all {{ $softwareCount }} software
                                    </a>
                                </div>
                            @endif

                            @if($searchIn != 'all')
                                @include('search.pagination', [ 'nbHits' => $softwareResult['nbHits'], 'hitsPerPage' => $softwareResult['hitsPerPage'], 'nbPages' => $softwareResult['nbPages'] ])
                            @endif
                        </section>
                    @endif

                    @if($blogCount > 0  && !empty($blogResult['hits']))
                        <section class="article-search search-section blog-article-search">
                            <div class="search-container">
                                <h2>Blog ({{ $blogCount }})</h2>
                                @foreach ($blogResult['hits'] as $key => $blog)
                                    @php
                                        if($blog['software_category_id'])
                                            $weburl = $softwareCategorySlugs[$blog['software_category_id']].'/blog/'.$blog['slug'];
                                        else
                                            $weburl = 'blog/'.$blog['slug'];

                                        $description = strip_tags($blog['description'] ?? '');
                                        $highlightResult = $blog['_highlightResult'];
                                        $title = $highlightResult['title']['value'];
                                    @endphp
                                    <div class="search-article-wrapper">
                                        <h3>
                                            <a href="{{ url($weburl) }}"
                                               target="_blank"
                                               title="{{ $blog['title'] }}">
                                                {!! $title !!}
                                            </a>
                                        </h3>
                                        @if(!empty($description))
                                            <p>
                                                {!! (strlen(nl2br(strip_tags($description))) > 250) ? substr($description, 0, 250) . "..." : $description !!}
                                                <a target="_blank"
                                                   class="read_more_article"
                                                   title="{{ $blog['title'] }}"
                                                   href="{{ url($weburl) }}">Read more
                                                </a>
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if($searchIn == 'all' && $blogCount > 5)
                                <div class="view-all-results">
                                    <a target="_blank"
                                       href="{{ url('/search/blog?query=' . $query) }}"
                                       title="view all blogs"
                                       class="show-all-results">View all {{ $blogCount }} blogs
                                    </a>
                                </div>
                            @endif

                            @if($searchIn != 'all')
                                @include('search.pagination', [ 'nbHits' => $blogResult['nbHits'], 'hitsPerPage' => $blogResult['hitsPerPage'], 'nbPages' => $blogResult['nbPages'] ])
                            @endif
                        </section>
                    @endif

                    @if($researchCount > 0  && !empty($researchResult['hits']))
                        <section class="article-search search-section research-article-search">
                            <div class="search-container">
                                <h2>Research ({{ $researchCount }})</h2>
                                @foreach ($researchResult['hits'] as $key => $research)
                                    @php
                                        $weburl = 'resources/'.$research['slug'];
                                        $description = strip_tags($research['description']);
                                        $highlightResult = $research['_highlightResult'];
                                        $title = $highlightResult['title']['value'];
                                    @endphp
                                    <div class="search-article-wrapper">
                                        <h3>
                                            <a href="{{ url($weburl) }}"
                                               target="_blank"
                                               title="{{ $research['title'] }}">
                                                {!! $title !!}
                                            </a>
                                        </h3>
                                        <p>
                                            {!! (strlen(nl2br(strip_tags($description))) > 250) ? substr($description, 0, 250) . "..." : $description !!}
                                            <a target="_blank"
                                               class="read_more_article" title="{{ $research['title'] }}"
                                               href="{{ url($weburl) }}">Read more
                                            </a>
                                        </p>
                                    </div>
                                @endforeach
                            </div>

                            @if($searchIn == 'all' && $researchCount > 5)
                                <div class="view-all-results">
                                    <a target="_blank"
                                       href="{{ url('/search/research?query=' . $query) }}"
                                       title="view all research"
                                       class="show-all-results">View all {{ $researchCount }} research
                                    </a>
                                </div>
                            @endif

                            @if($searchIn != 'all')
                                @include('search.pagination', [ 'nbHits' => $researchResult['nbHits'], 'hitsPerPage' => $researchResult['hitsPerPage'], 'nbPages' => $researchResult['nbPages'] ])
                            @endif
                        </section>
                    @endif
                </div>
            </div>
        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/search.css') }}?v={{filemtime('static/css/search.css')}}">
@endsection
