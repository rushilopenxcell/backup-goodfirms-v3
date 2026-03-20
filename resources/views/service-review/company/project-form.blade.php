@include('service-review.telephonic-review')
@section('projectForm')
    <section class="review-form-section">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label class="active">Project Details</label></li>
                    <li><label>Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            @php
                                if(isset($isAddForm) && $isAddForm == true)
                                    $actionUrl = route('companyReviewForm', ['companyId' => $companyId, 'id' => $id]);
                                else
                                    $actionUrl = route('company.review.update', ['id' => $id]);
                            @endphp
                            <form method="POST" action="{{ $actionUrl }}"
                                  id="review-product" class="" name="company-review-product">
                                @csrf
                                @method('POST')
                                <div class="review-heading-text">
                                    <h2>Project Details</h2>
                                    <p class="form-info">Provide a brief summary of your project.</p>
                                </div>
                                <div class="form-group">
                                    <label for="project_name" class="required">Project title</label>
                                    <div class="count-number-wrapper">
                                        <input type="text" class="form-control" autocomplete="off" autofocus
                                               id="project_name" maxlength="60" name="project_name"
                                               value="{{ old('project_name', $review->project_name ?? "") }}"
                                               onkeyup="countChar(this,'#project_name_count',60)"
                                               placeholder="Enter the name of your project"><span id="project_name_count"
                                                                                           class="count-number">0</span>
                                    </div>
                                    @error('project_name')
                                    <label for="project_name" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="cost" class="required">What was the cost of your project?</label>
                                    <select class="form-select" name="cost" id="cost"
                                            value="{{ old('cost', $review->cost ?? "") }}">
                                        <option
                                            value="$0 to $10000" {{old('cost', $review->cost ?? "") == "$0 to $10000" ? 'selected' : ''}}>
                                            $0 to $10000
                                        </option>
                                        <option
                                            value="$10001 to $50000" {{ old('cost', $review->cost ?? "") == "$10001 to $50000" ? 'selected' : ''}}>
                                            $10001 to $50000
                                        </option>
                                        <option
                                            value="$50001 to $200000" {{ old('cost', $review->cost ?? "") == "$50001 to $200000" ? 'selected' : ''}}>
                                            $50001 to $200000
                                        </option>
                                        <option
                                            value="$200000+" {{ old('cost', $review->cost ?? "") == "$200000+" ? 'selected' : ''}}>
                                            $200000+
                                        </option>
                                        <option
                                            value="confidential" {{ old('cost', $review->cost ?? "") == "confidential" ? 'selected' : ''}}>
                                            Confidential
                                        </option>
                                    </select>
                                    @error('cost')
                                    <label for="cost" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="industry_id" class="required">Select project industry</label>
                                    <select class="form-select" name="industry_id" id="industry_id">
                                        <option></option>
                                        @foreach($industries as $ind_id => $industry)
                                            <option
                                                value="{{$ind_id}}" {{ old('industry_id', $review->industry_id ?? "") == $ind_id ? 'selected' : '' }}>{{ $industry }}</option>
                                        @endforeach
                                    </select>
                                    @error('industry_id')
                                    <label for="industry_id" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="project_status" class="required">Current project status</label>
                                    <select class="form-select" name="project_status" id="project_status">
                                        <option></option>
                                        <option
                                            value="0" {{ old('project_status', $review->project_status ?? "") == "0" ? 'selected' : '' }}>
                                            In Progress
                                        </option>
                                        <option
                                            value="1" {{ old('project_status', $review->project_status ?? "") == "1" ? 'selected' : '' }}>
                                            Completed
                                        </option>
                                    </select>
                                    @error('project_status')
                                    <label for="project_status" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="project_summary">Describe your project</label>
                                    <div class="textarea-count-number-wrapper">
                                <textarea class="form-control" id="project_summary" maxlength="1000" rows="4"
                                          name="project_summary" onkeyup="countChar(this,'#project_summary_count',1000)"
                                          placeholder="Enter project description">{{ old('project_summary', $review->project_summary ?? "") }}</textarea><span
                                            id="project_summary_count" class="count-number">0</span>
                                    </div>
                                    @error('project_summary')
                                    <label for="project_summary" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                <button type="submit" class="submit-button link-button">Next</button>
                            </form>
                        </div>
                        @yield('telephonicReview')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
