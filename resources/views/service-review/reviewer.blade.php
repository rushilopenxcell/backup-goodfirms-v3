@extends('layouts.review')
@if(!empty($company))
    @include('service-review.company.header')
    @php
        $action = route('review.submit', $id);
        $backUrl = route('companyRatingForm', ['id' => $id]);
    @endphp
@elseif(!empty($software))
    @include('software-review.partials.header')
    @php
        $action = route('review.submit', $id);
        $backUrl = route('software.review.ratingForm', ['id' => $id]);
    @endphp
@endif

@include('service-review.telephonic-review')
@section('content')
    <main class="review-wrapper">
        @yield('defaultHeader')
        <section class="review-form-section">
            <div class="container">
                <div class="review-form-wrapper">
                    <ul class="review-form-tab">
                        @if(!empty($company))
                            <li><label>Project Details</label></li>
                        @elseif(!empty($software))
                            <li><label>Software Usage</label></li>
                        @endif
                        <li><label>Review & Rating</label></li>
                        <li><label class="active">Reviewer Details</label></li>
                    </ul>
                    <div class="review-form-container">
                        <div class="firm-usage-wrapper">
                            <div class="firm-usage">
                                <form method="POST" action="{{ $action }}" id="review-product" class="" name="company-review-product">
                                    @csrf
                                    @method('POST')
                                    <div class="review-heading-text">
                                        <h2>Reviewer Details</h2>
                                        <p class="form-info">Verify and submit your details.</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="client_name" class="required">Your full name</label>
                                        <input type="text" class="form-control" autofocus id="client_name" maxlength="50" name="client_name" value="{{ ($review->client_name ?? $reviewer->client_name) ?? "" }}" placeholder="Enter your full name">
                                        @error('client_name')
                                        <label for="client_name" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="hidden_identity">How do you like this review to be posted?</label>
                                        <select class="form-select" name="hidden_identity" id="hidden_identity">
                                            @foreach(config('global.hidden_identity')  as $type_id => $type)
                                                <option value="{{$type_id}}" {{ $type_id == $review->hidden_identity? "selected" : "" }}>{{$type}}</option>
                                            @endforeach
                                        </select>
                                        @error('hidden_identity')
                                        <label for="hidden_identity" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="client_company_name" class="required">Company name</label>
                                        <input type="text" class="form-control" id="client_company_name" maxlength="150" name="client_company_name" value="{{ ($review->client_company_name ?? $reviewer->company_name) ?? "" }}" placeholder="Enter your company's name">
                                        <div class="field-info">
                                            <span class="field-info-text hide">
                                                Enter the name of your company or N/A if not applicable.</span>
                                            <div id="svg-div">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"><path d="M6.3 10.5h1.4V6.3H6.3v4.2zM7 0a7 7 0 1 0 0 14A7 7 0 1 0 7 0zm0 12.6A5.61 5.61 0 0 1 1.4 7 5.61 5.61 0 0 1 7 1.4 5.61 5.61 0 0 1 12.6 7 5.61 5.61 0 0 1 7 12.6zm-.7-7.7h1.4V3.5H6.3v1.4z" fill="#7f8ba5"/></svg>
                                            </div>
                                        </div>
                                        @error('client_company_name')
                                        <label for="client_company_name" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="position" class="required">What is your position in your company?</label>
                                        <input type="text" class="form-control" id="position" maxlength="100" name="position" value="{{ ($review->position ?? $reviewer->position) ?? "" }}" placeholder="Enter your job position">
                                        @error('position')
                                        <label for="position" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="location" class="required">Your location</label>
                                        <select class="form-select" name="location" id="location">
                                            <option></option>
                                            @php
                                                if(isset($review->position) && !empty($review->position))
                                                    $iso2Code = strtolower($review->location);
                                                else
                                                    $iso2Code = strtolower($reviewer->country);
                                            @endphp
                                            @foreach($country_list  as $iso2 => $country)
                                                <option value="{{$iso2}}" {{ $iso2 == $iso2Code? "selected" : "" }}>{{$country}}</option>
                                            @endforeach
                                        </select>
                                        @error('location')
                                        <label for="location" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="client_company_website">Your website</label>
                                        <input type="text" class="form-control" id="client_company_website" maxlength="150" value="{{ $review->client_company_website ?? "" }}" name="client_company_website" placeholder="Enter url of your company's website">
                                        @error('client_company_website')
                                        <label for="client_company_website" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                          <label for="client_email" class="required">Your business email address</label>
                                        <input type="text" class="form-control" id="client_email" maxlength="150" name="client_email" value="{{ ($review->client_email ?? $reviewer->email) ?? "" }}" placeholder="Enter your company email address">
                                        @error('client_email')
                                        <label for="client_email" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="client_profile_link">Linkedin Profile</label>
                                        <input type="text" class="form-control" autofocus id="client_profile_link" name="client_profile_link" value="{{ ($review->client_profile_link ?? (str_contains($reviewer->public_url, 'linkedin')? $reviewer->public_url : "")) ?? "" }}" placeholder="Enter your linkedin profile url">
                                        @error('client_profile_link')
                                        <label for="client_profile_link" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>

                                    <div class="rating-button-area">
                                        <a href="{{$backUrl}}" class="back-link">Back</a>
                                        <button type="submit" class="submit-button link-button">Verify & Submit</button>
                                    </div>
                                </form>
                            </div>
                            @yield('telephonicReview')
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
    <link rel="stylesheet" href="{{ url('static/css/review.css') }}?v={{filemtime('static/css/review.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('/static/js/reviewer.js') }}"></script>
@endsection
