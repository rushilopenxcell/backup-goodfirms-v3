<?php
    use App\Support\ServiceFilters;
?>

@section('profile-sections-portfolio-analytics-portfolios')
    <div class="profile-portfolio-section-wrap flex-column gap-20">
        <h3 class="box-title box-sub-title">Portfolios: {{ $company->portfolio->get('companyPortfolio', collect())->count() }}</h3>
        <div class="profile-portfolio-wrap flex-column gap-30">
            <div class="portfolio-preview border-lite-radius gap-30 hide">
                <div class="d-flex align-items-center">
                    <h4 class="portfolio-preview-title"></h4>
                    <button type="button" class="close-portfolio-preview-btn" aria-label="Portfolio Preview Close"></button>
                </div>
                <div class="portfolio-images-wrap border-lite"></div>
                <div class="portfolio-meta-wrap flex-column gap-20"></div>
            </div>
            <div class="profile-portfolio-list d-flex gap-20">
                @foreach($company->portfolio->get('companyPortfolio', collect()) as $portfolio)
                    <div class="portfolio-item d-flex flex-center border-lite">
                        <div class="portfolio-image-wrap">
                            <img alt="{{ $portfolio->title }}" src="" data-src="{{ asset_url($portfolio->company_profile_id . '/thumb/' . $portfolio->thumbnail, true)  }}" class="lazy" loading="lazy" fetchpriority="low">
                            <div class="portfolio-item-overlay d-flex flex-center">
                                <button type="button" class="view-portfolio-preview-btn" aria-label="View Portfolio"></button>
                                <div class="portfolio-preview-details hide">
                                    <h4 class="portfolio-preview-title">{{ $portfolio->title }}</h4>
                                    @if(isset($portfolio->portfolio_images) && $portfolio->portfolio_images->isNotEmpty())
                                        <div class="portfolio-images-wrap border-lite">
                                            <ul class="d-flex gap-20">
                                                @foreach($portfolio->portfolio_images as $image)
                                                    <li class="d-flex flex-center">
                                                        <img
                                                            alt="{{ $portfolio->title . ' screenshot ' . $loop->iteration }}"
                                                            src=""
                                                            data-src="{{ asset_url($portfolio->company_profile_id . '/img/' . $portfolio->id . '/' . $image->image, true) }}"
                                                            class="lazy" loading="lazy" fetchpriority="low">
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="portfolio-meta-wrap flex-column gap-20">

                                        @if(!empty($portfolio->cost) || !empty($portfolio->time_line) || !empty($industry = Arr::get(ServiceFilters::getServiceIndustries(), ($portfolio->industry) ?: 0, '')))
                                            <div class="portfolio-meta d-flex">
                                                @if(!empty($portfolio->cost))
                                                    <div class="portfolio-amount custom_tooltip"
                                                         data-content="<i>Amount</i>"
                                                         data-tooltip-position=".icon-wrapper">
                                                        <span class="icon-wrapper"></span>
                                                        <div class="meta-text">{{ $portfolio->cost }}</div>
                                                    </div>
                                                @endif

                                                @if(!is_null($portfolio->time_line))
                                                    <div class="portfolio-timeline custom_tooltip"
                                                         data-content="<i>Timeline</i>"
                                                         data-tooltip-position=".icon-wrapper">
                                                        <span class="icon-wrapper"></span>
                                                        <div class="meta-text">
                                                            @switch($portfolio->time_line)
                                                                @case('Not Disclosed') {{ $portfolio->time_line }} @break
                                                                @case('0') {{ "Ongoing" }} @break
                                                                @case('1') {{ $portfolio->time_line . " week" }} @break
                                                                @default {{ $portfolio->time_line . " weeks" }} @break
                                                            @endswitch
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($industry = Arr::get(ServiceFilters::getServiceIndustries(), ($portfolio->industry) ?: 0, '')))
                                                    <div class="portfolio-industry custom_tooltip"
                                                         data-content="<i>Industry</i>"
                                                         data-tooltip-position=".icon-wrapper">
                                                        <span class="icon-wrapper"></span>
                                                        <div class="meta-text">{{ $industry }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="portfolio-summary nofollow">
                                            {!! $portfolio->detail_description !!}
                                        </div>

                                        @if($portfolio->links->isNotEmpty())
                                            <div class="portfolio-project-link d-flex gap-20">
                                                @foreach($portfolio->links as $index => $link)
                                                    <a href="{{ $link->url }}" target="_blank" rel="nofollow" class="{{ $link->class }} d-flex flex-center gap-10 border-radius">
                                                        {{ $link->label }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($company->portfolio->get('companyPortfolio', collect())->count() > 10)
                <button type="button" class="profile-portfolio-show-more-btn d-flex flex-center gap-10" aria-label="Show All Portfolios"></button>
            @endif
        </div>
    </div>
@endsection
