<div class="firm-description">
    <p class="firm-short-description">{!! listing_company_description($directoryContent, $company) !!}</p>
    <div class="firm-top-review">
        <?php
            if( (isset($companyReviews) && isset($companyReviews[$company['id']])) && !empty($companyReviews[$company['id']]) ) {
                $companyReview = $companyReviews[$company['id']];
                ?>
                    <div class="reviewer-image">
                        <img alt="{{ $companyReview['client_name'] }}" class="lazy" data-src="{{ $companyReview['client_img'] }}" width="32px" height="32px">
                    </div>
                    <div class="review-information">
                        <div class="review-conclusion">"<?= $companyReview['conclusion'] ?>"</div>
                        <?php
                            $reviewerInfo = $companyReview['client_name'];

                            if ($companyReview['position'])
                                $reviewerInfo .= ', ' . $companyReview['position'] . ' at ' . $companyReview['client_company_name'];
                        ?>
                        <div class="reviewer-info">
                            <div class="reviewer-about">{{ $reviewerInfo }}</div>
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span>
                        </div>
                    </div>
                <?php
            } else {
                ?><a href="{{ route('company.review.add', ['companyId' => $company['id']]) }}" target="_blank">"Be the first one to review {{ $company['company_name'] }}"</a><?php
            }
        ?>
    </div>
</div>
