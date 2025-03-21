@extends('layouts.default')
@include('recommendation.banner')

@section('content')
    <main>
        @yield('banner')
        <section class="recommendation-page">
            <div class="container">
                <div class="recommendation-page-container">
                    <div class="recommendation-form">
                        <form method="POST" action="{{ route('companyRecommendationEnquiry') }}" id="service_enquiry" name="service-enquiry">
                            @csrf
                            @method('POST')
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first-name" class="required">First name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Enter your First Name">
                                    @error('first_name')
                                    <label id="first_name-error" class="error" for="first_name">{{ $message }}</label>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="last-name" class="required">Last name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Enter your last name">
                                    @error('last_name')
                                    <label id="last_name-error" class="error" for="last_name">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="company-name" class="required">Company name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" maxlength="75" value="{{ old('company_name') }}" placeholder="Where do you work?">
                                @error('company_name')
                                <label id="company_name-error" class="error" for="company_name">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="job-title" class="required">What is your role?</label>
                                <select class="form-select" name="job_title" id="job_title" data-placeholder="Select your job role">
                                    <option></option>
                                    <option value="Business Owner / CEO" {{ old('job_title') == 'Business Owner / CEO' ? "selected" : "" }}>Business Owner / CEO</option>
                                    <option value="Marketing Director / CMO" {{ old('job_title') == 'Marketing Director / CMO' ? "selected" : "" }}>Marketing Director / CMO</option>
                                    <option value="Marketing Manager or Brand Manager" {{ old('job_title') == 'Marketing Manager or Brand Manager' ? "selected" : "" }}>Marketing Manager or Brand Manager</option>
                                    <option value="Consultant" {{ old('job_title') == 'Consultant' ? "selected" : "" }}>Consultant</option>
                                    <option value="Procurement or Purchasing Manager" {{ old('job_title') == 'Procurement or Purchasing Manager' ? "selected" : "" }}>Procurement or Purchasing Manager</option>
                                    <option value="Marketing Agency" {{ old('job_title') == 'Marketing Agency' ? "selected" : "" }}>Marketing Agency</option>
                                    <option value="Sales Representative or Business Developer" {{ old('job_title') == 'Sales Representative or Business Developer' ? "selected" : "" }}>Sales Representative or Business Developer</option>
                                    <option value="Student" {{ old('job_title') == 'Student' ? "selected" : "" }}>Student</option>
                                </select>
                                @error('job_title')
                                <label id="job_title-error" class="error" for="job_title">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email" class="required">Email address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address">
                                @error('email')
                                <label id="email-error" class="error" for="email">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone-number" class="required">Phone number</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="Enter your phone number. e.g. +1-202-555-0179">
                                @error('phone_number')
                                <label id="phone_number-error" class="error" for="phone_number">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="service-category" class="required">What service do you require?</label>
                                <select class="form-select" name="category_id" id="service_category" data-placeholder="Select service category">
                                    <option></option>
                                    @foreach(\App\Support\ServiceFilters::getAllowedServiceFilters('services') as $categoryId => $category)
                                        <option value="{{ $categoryId }}" {{ old('category_id') == $categoryId ? "selected" : "" }}>{{ $category }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <label id="category_id-error" class="error" for="category_id">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="budget" class="required">Select your estimated budget</label>
                                <select class="form-select" name="budget" id="budget" data-placeholder="Select your estimated budget">
                                    <option></option>
                                    <option value="I am unsure of the budget/ I need budget help" {{ old('budget') == 'I am unsure of the budget/ I need budget help' ? "selected" : "" }}>I am unsure of the budget/ I need budget help</option>
                                    <option value="$1000" {{ old('budget') == '$1000' ? "selected" : "" }}><$1,000</option>
                                    <option value="$1000 - $2500" {{ old('budget') == '$1000 - $2500' ? "selected" : "" }}>$1,000 - $2,500</option>
                                    <option value="$2500 - $5000" {{ old('budget') == '$2500 - $5000' ? "selected" : "" }}>$2,500 - $5,000</option>
                                    <option value="$5000 - $10000" {{ old('budget') == '$5000 - $10000' ? "selected" : "" }}>$5,000 - $10,000</option>
                                    <option value="$10000 - $25000" {{ old('budget') == '$10000 - $25000' ? "selected" : "" }}>$10,000 - $25,000 </option>
                                    <option value="$25000 - $50000" {{ old('budget') == '$25000 - $50000' ? "selected" : "" }}>$25,000 - $50,000</option>
                                    <option value="$50000 - $100000" {{ old('budget') == '$50000 - $100000' ? "selected" : "" }}>$50,000 - $100,000</option>
                                    <option value="$100000 - $200000" {{ old('budget') == '$100000 - $200000' ? "selected" : "" }}>$100,000 - $200,000</option>
                                </select>
                                @error('budget')
                                <label id="budget-error" class="error" for="budget">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project-description" class="required">Could you describe your project in 3 lines?</label>
                                <textarea class="form-control" minlength="200" id="project_description" rows="4" name="project_description" placeholder="Describe your project" value="{{ old('project_description') }}"></textarea>
                                @error('project_description')
                                <label id="project_description-error" class="error" for="project_description">{{ $message }}</label>
                                @enderror
                            </div>
                            <button type="submit" class="submit_btn">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <section class="process-steps">
            <div class="container">
                <div class="how-recommendation-work">
                    <h2>How this works</h2>
                    <p>Our primary goal is to assist you find the best companies to work with for your business.</p>
                    <ul>
                        <li><h3>Tell us about your project.</h3></li>
                        <li><h3>We browse leading agencies that match your requirements.</h3></li>
                        <li><h3>We send a hand-picked list of best-fit companies for your project.</h3></li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="trusted-by-company-wrapper">
            <div class="container">
                <div class="trusted-by-company-container">
                    <h3>Trusted by</h3>
                    <div class="trusted-by-company">
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/adidas.png', true) }}" class="lazy" alt="Adidas" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/total.png', true) }}" class="lazy" alt="Total" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/gillette.png', true) }}" class="lazy" alt="Gillette" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/3m.png', true) }}" class="lazy" alt="3M" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/pepsi.png', true) }}" class="lazy" alt="Pepsi" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/cadbury.png', true) }}" class="lazy" alt="Cadbury" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/levis.png', true) }}" class="lazy" alt="Levis" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="{{ asset_url('images/walmart.png', true) }}" class="lazy" alt="Walmart" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('assets/css/select2.min.css', true) }}" />
    <link rel="stylesheet" href="{{ url('static/css/recommendation.css') }}?v={{filemtime('static/css/recommendation.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('assets/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('assets/js/jquery-validation/jquery.validate.js', true) }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            $('select#job_title, select#budget, select#service_category').select2({}).on("change", function (e) {
                $(this).valid()
            });

            jQuery.validator.methods.matches = function( value, element, params ) {
                let re = new RegExp(params);
                return this.optional( element ) || re.test( value );
            }

            $.validator.addMethod('regex', function (value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $.validator.addMethod("lettersonly", function(value, element) {
                return this.optional(element) || /^[A-Za-z\s]+$/i.test(value);
            }, "Only letters are allowed");

            $.validator.addMethod( 'phone', function( value, element ) {
                return this.optional( element ) || /^[\.+)\-( ]*[0-9]{1,3}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]*$/.test( value );
            }, 'Invalid phone number' );

            $("#service_enquiry").validate({
                rules: {
                    "first_name": {
                        required: true,
                        maxlength: 255,
                        lettersonly: true,
                    },
                    "last_name": {
                        required: true,
                        maxlength: 255,
                        lettersonly: true,
                    },
                    "company_name": {
                        required: true,
                        maxlength: 255,
                        lettersonly: true,
                    },
                    "email": {
                        required: true,
                        email: true,
                        maxlength: 255,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
                    },
                    "phone_number": {
                        required: true,
                        phone: true,
                        minlength: 5,
                        maxlength: 15
                    },
                    "category_id": {
                        required: true
                    },
                    "job_title": {
                        required: true
                    },
                    "budget": {
                        required: true
                    },
                    "project_description":{
                        required: true,
                        minlength: 200,
                    }
                },
                messages: {
                    "phone_number": "Invalid phone number"
                },
                errorPlacement: function(error, element) {
                    let elem = $(element);
                    if (elem.hasClass("select2-hidden-accessible")) {
                        element = $("#select2-" + elem.attr("id") + "-container").parent();
                        error.insertAfter(element);
                    } else
                        error.insertAfter(element);
                },
                // submitHandler: function(form) {
                //     form.find('.submit_btn').attr('disabled', true);
                //     form.submit();
                // }
            });

            $( "form#service_enquiry" ).keypress(function() {
                $('form#service_enquiry').find('.submit_btn').prop('disabled', false);
            });
            $('form#service_enquiry').submit(function(){
                $(this).find('.submit_btn').prop('disabled', true);
            });

        });
    </script>
@endsection


