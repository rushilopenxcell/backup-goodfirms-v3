<div class="firm-layer">
    <div class="firm-layer-weblinks">
        <button type="button" class="model-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none">
                <path d="M7.477 2.428l-.952-.952-4 4 4 4 .952-.952-3.048-3.048 3.048-3.048z" fill="#000000"/>
            </svg>
            Back to company listing
        </button>
        <div class="firm-layer-header-right">
            <a href="{{ $company->profile }}" class="transBG-link" target="_blank">View Profile</a>
            <a href="{{ $company->website }}" class="visit-website blue-link" target="_blank" rel="nofollow">Visit Website</a>
        </div>
    </div>
    <div class="firm-layer-header">
        <a class="{!! ($company->sponsor_type > 0) ? 'profile-logo visit-website' : 'profile-logo visit-profile' !!}"
           href="{{ $company->visit_website_or_profile }}"
           target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="53" height="53">
        </a>
        <h3 class="{{ ($company->total_reviews > 0) ? 'firm-layer-name' : 'firm-layer-name-center' }}">
            <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}"
               href="{{ $company->visit_website_or_profile }}"
               target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                {{ $company->company_name }}
            </a>
        </h3>

        @if ($company->total_reviews > 0)
            <div class="firm-rating">
                <span class="rating-number">
                    {!! \Illuminate\Support\Number::format($company->final_average_rating, 1) !!}
                </span>
                <span class="rating-star-container-base">
                    <span class="rating-star-container" style="width:{{ ($company->final_average_rating * 100) / 5 }}%"></span>
                </span>
                <a href="{{ $company->profile }}#reviews" target="_blank"
                   title="Review count of {{ $company->company_name }}" class="visit-profile">
                    ({{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }})
                </a>
                @if($company->is_verified)
                    <span class="bar"></span>
                @endif
            </div>
            @if($company->is_verified)
                <span class="verified-tag">Verified</span>
            @endif
        @endif
    </div>
    <div class="firm-layer-tab">
        <div class="firm-layer-nav-tabs-wrapper">
            <button type="button" class="tab-left tab-controls">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none">
                    <path d="M7.922 2.124L6.399.602l-6.4 6.4 6.4 6.4 1.523-1.523-4.877-4.877 4.877-4.877z" fill="#3a7af3"/>
                </svg>
            </button>
            <ul class="firm-layer-nav-tabs">
                <li class="service-tab active tab">
                    <button class="tabLinks" data-tab="service">Services</button>
                </li>
                @if($company->is_review_tab_enable)
                    <li class="reviews-tab tab">
                        <button class="tabLinks" data-tab="reviews">{{ ($company->is_review_tab_enable >= 3) ? 'Review Analytics' : 'Review' }}</button>
                    </li>
                @endif
                @if($company->is_portfolio_tab_enable)
                    <li class="project-tab tab">
                        <button class="tabLinks" data-tab="project">Project Analytics</button>
                    </li>
                    <li class="portfolio-tab tab">
                        <button class="tabLinks" data-tab="portfolio">Portfolios</button>
                    </li>
                @endif
                <li class="overview-tab tab">
                    <button class="tabLinks" data-tab="overview">Overview</button>
                </li>
            </ul>
            <button type="button" class="tab-right tab-controls">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none">
                    <path d="M.078 11.876l1.523 1.523 6.4-6.4-6.4-6.4L.078 2.121l4.877 4.877-4.877 4.877z" fill="#3a7af3"/>
                </svg>
            </button>
        </div>
        <section id="service" class="active firm-layer-section service-wrapper">
            @include('company.modal.tab.services', ['company' => $company])
        </section>
        @if($company->is_review_tab_enable)
            <section id="reviews" class="firm-layer-section all-reviews-wrapper"></section>
        @endif

        @if($company->is_portfolio_tab_enable)
            <section id="project" class="firm-layer-section project-wrapper"></section>
            <section id="portfolio" class="firm-layer-section portfolio-wrapper"></section>
        @endif

        <section id="overview" class="firm-layer-section overview-wrapper"></section>
    </div>
</div>
