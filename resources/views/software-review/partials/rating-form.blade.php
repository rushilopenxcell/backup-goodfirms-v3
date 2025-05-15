@include('software-review.partials.telephonic-review')
@section('ratingForm')
    <section class="review-form-section">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label>Software Usage</label></li>
                    <li><label class="active" >Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            <form method="POST" action="{{ route('software.review.rating', $id) }}" id="review-product" class="" name="company-review-product">
                                @csrf
                                @method('POST')
                                <div class="review-heading-text">
                                    <h2>Review</h2>
                                    <p class="form-info">Share with us your overall experiences.</p>
                                </div>

                                <div class="form-group">
                                    <label for="title" class="required">Give a title to your review</label>
                                    <div class="count-number-wrapper">
                                        <input type="text" autocomplete="off" maxlength="200" class="form-control"  id="title" name="title" onkeyup="countChar(this,'#title_count',200)" placeholder="Describe your experience in one sentence" value="{{ old('title', $review->title ?? "") }}"><span id="title_count" class="count-number">0</span>
                                    </div>
                                    @error('title')
                                    <label for="title" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="summary" class="required">Describe your overall experience using {{ $software->name }}.</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="1000" id="summary" rows="4" name="summary" onkeyup="countChar(this,'#summary_count',1000)" placeholder="Write your detailed review">{{ old('summary', $review->summary ?? "") }}</textarea><span id="summary_count" class="count-number">0</span>
                                    </div>
                                    @error('summary')
                                    <label for="summary" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="strength" class="required">What did you like the most about {{ $software->name }}?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="strength" rows="4" name="strength" onkeyup="countChar(this,'#strength_count',500)" placeholder="Enter pros about this company">{{ $review? (is_array($review->strength)? implode(". ", $review->strength) : $review->strength) : "" }}</textarea><span id="strength_count" class="count-number">0</span>
                                    </div>
                                    @error('strength')
                                    <label for="strength" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="weakness" class="required">What did you like the least about {{ $software->name }}?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="weakness" rows="4" name="weakness" onkeyup="countChar(this,'#weakness_count',500)" placeholder="Enter cons about this company">{{ $review? (is_array($review->strength)? implode(". ", $review->strength) : $review->strength) : "" }}</textarea><span id="weakness_count" class="count-number">0</span>
                                    </div>
                                    @error('weakness')
                                    <label for="weakness" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <h2>Ratings</h2>
                                <div class="rating-layout">
                                    <div class="rating-quality rating-wrapper">
                                        <label class="required">Is {{ $software->name }} easy to use?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="ease_of_use" id="ease_of_use" class="rating-input" value="{{ old('ease_of_use', $review->ease_of_use ?? "0") }}">
                                        @error('ease_of_use')
                                        <label for="ease_of_use" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-scheduling rating-wrapper">
                                        <label class="required">How were the features and functionality of {{ $software->name }}?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="features_functionality" id="features_functionality" class="rating-input" value="{{ old('features_functionality', $review->features_functionality ?? "0") }}">
                                        @error('features_functionality')
                                        <label for="features_functionality" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-communication rating-wrapper">
                                        <label class="required">How was the customer support from {{ $software->name }}?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="customer_support" id="customer_support" class="rating-input" value="{{ old('customer_support', $review->customer_support ?? "0") }}">
                                        @error('customer_support')
                                        <label for="customer_support" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-overall rating-wrapper">
                                        <label class="required">How was your overall experience using {{ $software->name }}?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="overall" id="overall" class="rating-input" value="{{ old('overall', $review->overall ?? "0") }}">
                                        @error('overall')
                                        <label for="overall" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <label class="error rating-error"></label>
                                </div>

                                <div class="rating-button-area">
                                    @if(isset($isAddForm) && $isAddForm == true)
                                        <a href="{{ route('software.reviewForm', ['softwareId' => $software->id, 'id' => $id]) }}" class="back-link">Back</a>
                                    @else
                                        <a href="{{route('software.review.updateForm',['id'=>$id])}}" class="back-link">Back</a>
                                    @endif
                                    <button type="submit" class="submit-button link-button">Next</button>
                                </div>
                            </form>
                        </div>
                        @yield('telephonicReview')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
