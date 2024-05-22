<?php
    use App\Support\ServiceFilters;
?>
@section('companyPortfolio')
    <div class="portfolio-list short">
        <div class="portfolio-preview">
            <h3></h3>
            <button type="button" class="closePortfolio"></button>
            <div class="portfolio-images-container"></div>
            <div class="portfolio-meta-container"></div>
        </div>
        <div class="portfolio-cards-section">
            @foreach($companyPortfolio as $key => $portfolio)
                <div class="portfolio-card">
                    <div class="portfolio-image-wrapper">
                        <img alt="{{ $portfolio->title }}"
                             class="lazy"
                             data-src="{{ asset_url($portfolio->company_profile_id . '/thumb/' . $portfolio->thumbnail, true)  }}"/>
                        <div class="portfolio-image-overlay">
                            <span>View Portfolio</span>
                        </div>
                    </div>
                    <div class="portfolio-meta-title">{{ $portfolio->title }}</div>
                    @if(isset($portfolio->portfolio_images) && $portfolio->portfolio_images->isNotEmpty())
                        <div class="portfolio-images-card">
                            <ul>
                                @foreach($portfolio->portfolio_images as $image)
                                    <li>
                                        <img alt="{{ $portfolio->title . ' screenshot ' . $loop->iteration }}"
                                             class="lazy"
                                             data-src="{{ asset_url($portfolio->company_profile_id . '/img/' . $portfolio->id . '/' . $image->image, true) }}"/>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="portfolio-meta-card">
                        <div class="portfolio-meta">
                            @if(!empty($portfolio->cost) || !empty($portfolio->time_line) || !empty($industry = Arr::get(ServiceFilters::getServiceIndustries(), ($portfolio->industry) ? $portfolio->industry : 0, '')))
                                @if(!empty($portfolio->cost))
                                    <div class="portfolio-amount custom_tooltip" data-content="<i>Amount</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text">{{ $portfolio->cost }}</div>
                                    </div>
                                @endif

                                @if(!is_null($portfolio->time_line))
                                    <div class="portfolio-timeline custom_tooltip" data-content="<i>Timeline</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
{{--                                        <div class="meta-text">{{ ($portfolio->time_line == 0)? 'Ongoing' : $portfolio->time_line . ' weeks'}}</div>--}}
                                        <div class="meta-text">
                                            @switch($portfolio->time_line)
                                                @case('Not Disclosed') : {{ $portfolio->time_line }} @break
                                                @case('0') : {{ "Ongoing" }} @break
                                                @case('1') : {{ $portfolio->time_line . " week" }} @break
                                                @default : {{ $portfolio->time_line . " weeks" }} @break
                                            @endswitch
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($industry = Arr::get(ServiceFilters::getServiceIndustries(), ($portfolio->industry) ? $portfolio->industry : 0, '')))
                                    <div class="portfolio-industry custom_tooltip" data-content="<i>Industry</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text">{{ $industry }}</div>
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="portfolio-summary nofollow">{!! $portfolio->detail_description !!}</div>
                        @if($portfolio->links->isNotEmpty())
                            <div class="portfolio-project-link">
                                @foreach($portfolio->links as $index => $link)
                                    <a href="{{ $link->url }}" target="_blank" rel="nofollow" class="{{ $link->class }}">{{ $link->label }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @if($companyPortfolio->count() > 8)
            <button type="button" class="show-all-portfolios">Show all portfolios</button>
            <button type="button" class="show-less-portfolios">Show less portfolios</button>
        @endif
    </div>
@endsection
