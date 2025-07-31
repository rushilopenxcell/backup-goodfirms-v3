@section('reviewFilterInput')
    <div class="filter-input review-filter" filter-param="service_reviews">
        <?php
            $counter = 0;
            $selectedReview = \App\Support\ServiceFilters::getOptimizeSelectedFilters('reviews');
            $selectedReview = (!empty($selectedReview)) ? $selectedReview : 'all';
            $reviewList = \App\Support\ServiceFilters::getAllowedServiceFilters('reviews');
            $selectionLabel = $reviewList[$selectedReview];
        ?>
        <button type="button" class="filter-selection {{ ($selectedReview != 'all') ? 'selected' : '' }}">Reviews
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                foreach( $reviewList as $index => $review ) {

                    $checked = ( $index == $selectedReview ) ? 'checked' : '';
                    ?>
                        <li class="radio-group {{ $checked }}">
                            <label class="{{ $checked }}" data-label="reviews-{{ $counter }}">
                                <input lab-index="reviews-{{ $counter }}"
                                       name="reviews"
                                       {{ $checked }}
                                       type="radio"
                                       data_name="{{ $review }}"
                                       value="{{ urlencode( $index ) }}">{{ $review }}
                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
@endsection
