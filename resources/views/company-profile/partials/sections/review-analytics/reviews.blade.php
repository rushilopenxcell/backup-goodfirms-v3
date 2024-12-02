@section('profile-sections-review-analytics-reviews')
    <div class="profile-review-section-wrap flex-column gap-20">
        <h3 class="profile-review-list-title box-title">Detailed Reviews of {{ $company->company_name }}</h3>
        <div class="profile-reviews-facets d-flex align-items-center justify-content-between">
            <div class="profile-header-review d-flex align-items-center justify-content-start gap-10">
                <div class="entity-review-wrapper d-flex align-items-center gap-10">
                                <span class="review-rating d-flex">
                                    {!! Number::format($company->final_average_rating, 1) !!}
                                </span>
                    <span class="rating-star-container-base">
                                    <span class="rating-star-container" style="width:{{ ($company->final_average_rating * 100) / 5 }}%"></span>
                                </span>
                    <span class="bar"></span>
                    <span class="review-count">
                                    <span itemprop="reviewCount">{{ $company->total_reviews }}</span> {{ Str::plural('Review', $company->total_reviews) }}
                                </span>
                </div>
            </div>
            <div class="profile-reviews-facets-list d-flex gap-30">
                <div class="reviews-filter-input review_filter d-flex flex-center gap-10">
                    <label class="reviews-filter-input-label">Services:</label>
                    <div class="reviews-filter-select" id="servicesSelectBox" data-query="[]">
                        <button type="button" class="filter-selection d-flex align-items-center justify-content-between">
                            <span class="filter-selected">All Services</span>
                        </button>
                        <ul>
                            <li class="checked" disabled="">All Services</li>
                            <li data-filter="1" class="">Mobile App Development</li>
                            <li data-filter="2" class="">Web Development</li>
                            <li data-filter="13" class="">Digital Marketing</li>
                            <li data-filter="3" class="">Software Development</li>
                            <li data-filter="6" class="">E-commerce Development</li>
                            <li data-filter="18" class="">Blockchain Technology</li>
                            <li data-filter="10" class="">IT Services</li>
                            <li data-filter="37" class="">Progressive Web App</li>
                        </ul>
                    </div>
                </div>
                <div class="reviews-filter-input review_sort_by d-flex flex-center gap-10">
                    <label class="reviews-filter-input-label">Sort By:</label>
                    <div class="reviews-filter-select" id="sortSelectBox" data-query="[]">
                        <button type="button" class="filter-selection d-flex align-items-center justify-content-between">
                            <span class="filter-selected">Most Recent</span>
                        </button>
                        <ul>
                            <li data-sort="relevance" id="sortByRelevance" class="">Relevance</li>
                            <li data-sort="most_recent" id="sortByMostRecent" class="checked">Most Recent</li>
                            <li data-sort="rating_desc" id="sortByRatingDesc" class="">Rating: high to low</li>
                            <li data-sort="rating_asc" id="sortByRatingAsc" class="">Rating: low to high</li>
                        </ul>
                    </div>
                </div>
                <a href="http://goodfirms.local/review/75762" class="write-review-btn d-flex flex-center">Write a Review</a>
            </div>
        </div>
        <div class="profile-reviews-list flex-column gap-20">
            <article id="review-56719" class="profile-review border-lite-radius full-review" itemprop="review" itemscope="" itemtype="https://schema.org/Review">
                <div class="profile-review-header flex-column gap-20">
                    <div class="profile-review-reviewer d-flex align-items-center justify-content-between">
                        <div class="profile-review-reviewer-details d-flex gap-20">
                            <div class="reviewer-image d-flex flex-center">
                                <img alt="Anastasia Katsakos" data-src="https://assets.goodfirms.co/profile/thumb/cae4a92277916cfe0b95cd4e02672f70.jpg" class="" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';" src="http://assets.goodfirms.co/profile/thumb/cae4a92277916cfe0b95cd4e02672f70.jpg">
                            </div>
                            <div class="reviewer-info flex-column gap-8" itemprop="author" itemscope="" itemtype="https://schema.org/Person">
                                <div class="reviewer-name" itemprop="name">Xavier Trimmingham, CEO at Springfloor, LLC</div>
                                <div class="review-date">Posted 3 months ago</div>
                                <meta itemprop="datePublished" content="30-07-2024">
                            </div>
                        </div>
                        <button type="button" class="profile-review-share-btn d-flex align-items-center gap-10" data-title="They always had something solid and impressive to show. - Reviewed by Anastasia Katsakos for SDLC Corp" data-url="http://goodfirms.local/company/sdlc-corp#review-56719"></button>
                    </div>
                    <h2 itemprop="name">They always had something solid and impressive to show.</h2>
                </div>
                <div class="review-details">
                    <div class="review-details-info-rating-wrapper d-flex flex-wrap">
                        <div class="review-info-wrapper flex-column gap-20">
                            <div class="review-summary" itemprop="description">
                                Our experience with SDLC Corp has been nothing short of exceptional. From the initial project discussions to the final deployment, their team demonstrated a deep understanding of our needs and delivered a product that exceeded our expectations. The app they developed is intuitive, efficient, and has significantly improved our recruitment process. SDLC Corp's expertise in both staffing and commercial product industries was evident in the custom solutions they provided. They were responsive, adaptable, and committed to delivering a high-quality product on time and within budget. Their post-launch support has also been excellent, ensuring the app runs smoothly and efficiently.
                            </div>
                            <div class="project-all-information gap-20">
                                <div class="project-info flex-column gap-8">
                                    <h3>What was the project name that you have worked with SDLC Corp?</h3>
                                    <p>Custom Software Development for 1datapipe</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What service was provided as part of the project?</h3>
                                    <p>Software Development</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>Describe your project in brief</h3>
                                    <p>we hired SDLC for our Staff Augmentation to help us build our our MVP</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What is it about the company that you appreciate the most?</h3>
                                    <p>The quality of talent and ability their ability to quickly ramp up.</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What was it about the company that you didn't like which they should do better?</h3>
                                    <p>I don't really have any constructive feedback.</p>
                                </div>
                            </div>
                        </div>
                        <div class="review-project-rating flex-column">
                            <div class="rating-breakdown flex-column gap-25">
                                <h3>Rating Breakdown</h3>
                                <ul class="review-rating-breakdown-list flex-column gap-25">
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Quality</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Schedule &amp; Timing</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Communication</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Overall Rating</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="review-project-details gap-25">
                                <h3>Project Detail</h3>
                                <ul class="project-services-list flex-column gap-25">
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Cost</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-cost d-flex align-items-center"></span>
                                        <span>$50001 to $200000</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Status</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-status d-flex align-items-center"></span>
                                        <span>Completed</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Industry</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-industry d-flex align-items-center"></span>
                                        <span>Information Technology</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="review-show-more-verify d-flex flex-center justify-content-between">
                        <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10"></button>
                        <span class="review-verified d-flex flex-center gap-10">
                            <i class="icon-verified"></i><span class="text-verified">Verified via email/call</span>
                        </span>
                    </div>

                    <div class="review-response d-flex flex-column gap-20">
                        <div class="response-label">Company Response</div>
                        <div class="response-company-wrapper d-flex gap-15">
                            <div class="response-company-image d-flex flex-center">
                                <img data-src="http://assets.goodfirms.co/services/general/openxcell.png" class="" alt="OpenXcell" src="http://assets.goodfirms.co/services/general/openxcell.png">
                            </div>
                            <div class="response-company-info-wrapper">
                                <div class="company-name">OpenXcell</div>
                                <p class="company-response">Hey Swagat, Thank you for your review on Goodfirms. It is a privilege working with you and team members of Smytten.</p>
                            </div>
                        </div>
                        <div class="response-date">Posted on Oct 19, 2017</div>
                    </div>
                </div>
            </article>
            <article id="review-56718" class="profile-review border-lite-radius" itemprop="review" itemscope="" itemtype="https://schema.org/Review">
                <div class="profile-review-header flex-column gap-20">
                    <div class="profile-review-reviewer d-flex align-items-center justify-content-between">
                        <div class="profile-review-reviewer-details d-flex gap-20">
                            <div class="reviewer-image d-flex flex-center">
                                <img alt="Anastasia Katsakos" data-src="https://assets.goodfirms.co/profile/thumb/cae4a92277916cfe0b95cd4e02672f70.jpg" class="" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';" src="http://assets.goodfirms.co/profile/thumb/cae4a92277916cfe0b95cd4e02672f70.jpg">
                            </div>
                            <div class="reviewer-info flex-column gap-8" itemprop="author" itemscope="" itemtype="https://schema.org/Person">
                                <div class="reviewer-name" itemprop="name">Anastasia Katsakos</div>
                                <div class="review-date">Posted 3 months ago</div>
                                <meta itemprop="datePublished" content="30-07-2024">
                            </div>
                        </div>
                        <button type="button" class="profile-review-share-btn d-flex align-items-center gap-10" data-title="They always had something solid and impressive to show. - Reviewed by Anastasia Katsakos for SDLC Corp" data-url="http://goodfirms.local/company/sdlc-corp#review-56719"></button>
                    </div>
                    <h2 itemprop="name">They always had something solid and impressive to show.</h2>
                </div>
                <div class="review-details">
                    <div class="review-details-info-rating-wrapper d-flex flex-wrap">
                        <div class="review-info-wrapper flex-column gap-20">
                            <div class="review-summary" itemprop="description">
                                Our experience with SDLC Corp has been nothing short of exceptional. From the initial project discussions to the final deployment, their team demonstrated a deep understanding of our needs and delivered a product that exceeded our expectations. The app they developed is intuitive, efficient, and has significantly improved our recruitment process. SDLC Corp's expertise in both staffing and commercial product industries was evident in the custom solutions they provided. They were responsive, adaptable, and committed to delivering a high-quality product on time and within budget. Their post-launch support has also been excellent, ensuring the app runs smoothly and efficiently.
                            </div>
                            <div class="project-all-information gap-20">
                                <div class="project-info flex-column gap-8">
                                    <h3>What was the project name that you have worked with SDLC Corp?</h3>
                                    <p>Custom Software Development for 1datapipe</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What service was provided as part of the project?</h3>
                                    <p>Software Development</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>Describe your project in brief</h3>
                                    <p>we hired SDLC for our Staff Augmentation to help us build our our MVP</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What is it about the company that you appreciate the most?</h3>
                                    <p>The quality of talent and ability their ability to quickly ramp up.</p>
                                </div>
                                <div class="project-info flex-column gap-8">
                                    <h3>What was it about the company that you didn't like which they should do better?</h3>
                                    <p>I don't really have any constructive feedback.</p>
                                </div>
                            </div>
                        </div>
                        <div class="review-project-rating">
                            <div class="rating-breakdown flex-column gap-25">
                                <h3>Rating Breakdown</h3>
                                <ul class="review-rating-breakdown-list flex-column gap-25">
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Quality</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Schedule &amp; Timing</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Communication</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                    <li class="d-flex align-items-center justify-content-between">
                                        <span>Overall Rating</span>
                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width:100%"></span>
                                                    </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="review-project-details gap-25">
                                <h3>Project Detail</h3>
                                <ul class="project-services-list flex-column gap-25">
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Cost</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-cost d-flex align-items-center"></span>
                                        <span>$50001 to $200000</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Status</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-status d-flex align-items-center"></span>
                                        <span>Completed</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-10 custom_tooltip" data-content="<i>Project Industry</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-industry d-flex align-items-center"></span>
                                        <span>Information Technology</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="review-show-more-verify d-flex flex-center justify-content-between">
                        <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10"></button>
                        <span class="review-verified d-flex flex-center gap-10">
                            <i class="icon-verified"></i><span class="text-verified">Verified via email/call</span>
                        </span>
                    </div>

                </div>
            </article>
        </div>
    </div>
@endsection
