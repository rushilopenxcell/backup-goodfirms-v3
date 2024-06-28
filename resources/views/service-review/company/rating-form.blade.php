@include('service-review.telephonic-review')
@section('ratingForm')
    <section class="review-form-section">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label>Project Details</label></li>
                    <li><label class="active" >Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            <form method="POST" action="{{ route('company.review.rating', $reviewId) }}" id="review-product" class="" name="company-review-product">
                                @csrf
                                @method('POST')
                                <div class="review-heading-text">
                                    <h2>Review</h2>
                                    <p class="form-info">Share with us your overall experiences </p>
                                </div>
                                <div class="form-group">
                                    <label for="category_id" class="required relative">What service was provided as part of the project?<span class="category-limit">Upto 3 categories</span></label>
                                    <select class="form-select" autofocus name="category_id[]" multiple="multiple" id="category_id">
                                        @foreach($categories as $category)
                                            <option value="{{$category['id']}}" {{ in_array($category['id'], $review->categories->pluck('id')->toArray())? "selected": "" }} >{{ $category['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <label for="category_id" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="conclusion" class="required">Describe your experience in one sentence</label>
                                    <div class="count-number-wrapper">
                                        <input type="text" value="{{ old('conclusion', $review->conclusion ?? "") }}" autocomplete="off" maxlength="100" class="form-control"  id="conclusion" name="conclusion" onkeyup="countChar(this,'#conclusion_count',100)" placeholder="Describe your experience in one sentence"><span id="conclusion_count" class="count-number">0</span>
                                    </div>
                                    @error('conclusion')
                                    <label for="conclusion" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="feedback_summary" class="required">Describe your overall experience in details.</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="1000" id="feedback_summary" rows="4" name="feedback_summary" onkeyup="countChar(this,'#feedback_summary_count',1000)" placeholder="Write your detailed review">{{ old('feedback_summary', $review->feedback_summary ?? "") }}</textarea><span id="feedback_summary_count" class="count-number">0</span>
                                    </div>
                                    @error('feedback_summary')
                                    <label for="feedback_summary" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="strength" class="required">What did you like the most about {{ $company->company_name}}?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="strength" rows="4" name="strength" onkeyup="countChar(this,'#strength_count',500)" placeholder="Enter pros about this company">{{ old('strength', $review->strength ?? "") }}</textarea><span id="strength_count" class="count-number">0</span>
                                    </div>
                                    @error('strength')
                                    <label for="strength" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="weakness" class="required">What did you like the least about {{ $company->company_name}}?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="weakness" rows="4" name="weakness" onkeyup="countChar(this,'#weakness_count',500)" placeholder="Enter cons about this company">{{ old('weakness', $review->weakness ?? "") }}</textarea><span id="weakness_count" class="count-number">0</span>
                                    </div>
                                    @error('weakness')
                                    <label for="weakness" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <h2>Ratings</h2>
                                <div class="rating-layout">
                                    <div class="rating-quality rating-wrapper">
                                        <label class="required">How was the quality of {{$company['company_name']}}'s work?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="quality" id="quality" class="rating-input" value="{{ old('quality', $review->quality ?? "0") }}">
                                        @error('quality')
                                        <label for="quality" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-scheduling rating-wrapper">
                                        <label class="required">How was {{$company['company_name']}} in terms of scheduling and timing?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="ability" id="scheduling_timeline" class="rating-input" value="{{ old('ability', $review->ability ?? "0") }}">
                                        @error('ability')
                                        <label for="ability" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-communication rating-wrapper">
                                        <label class="required">How was {{$company['company_name']}} in terms of communication?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="reliability" id="communication" class="rating-input" value="{{ old('reliability', $review->reliability ?? "0") }}">
                                        @error('reliability')
                                        <label for="reliability" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="rating-overall rating-wrapper">
                                        <label class="required">How was your overall experience with {{$company['company_name']}}?</label>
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
                                        <a href="{{route('company.review.add',['companyId'=>$company->id,'id'=>$reviewId])}}" class="back-link">Back</a>
                                    @else
                                        <a href="{{route('company.review.updateForm',['id'=>$reviewId])}}" class="back-link">Back</a>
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
