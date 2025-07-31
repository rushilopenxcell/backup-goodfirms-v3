<div class="firm-description">
    <p class="firm-short-description">{!! $company->description !!}</p>
    <div class="firm-top-review">
        @if (!empty($company->review))
            <div class="review-information">
                <div class="review-conclusion">"{{ $company->review['conclusion'] }}"</div>
                <?php
                    /*
                        @if(!empty($company->review['description']))
                            <blockquote class="review-summary">{!! $company->review['description'] !!}</blockquote>
                        @endif
                    */
                ?>
                <div class="reviewer-info">
                    <div class="reviewer-about">{{ $company->review['title'] }}</div>
                    <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span>
                </div>
            </div>
        @else
            <a class="review-write-link js-no-modal-overlay" href="{{ route('company.review.add', ['companyId' => $company->id]) }}" target="_blank">"Be the first one to review {{ $company->company_name }}"</a>
        @endif
    </div>
</div>
