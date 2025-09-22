@extends('layouts.default')

@section('content')
    <main class="helpCenter">
        <section class="formHeader">
            <div class="container">
                <h1>{{ trans('help-center.' . $slug . '.title') }}</h1>
                <p>{{ trans('help-center.' . $slug . '.description')  }}</p>
            </div>
        </section>
        <section class="contactFormWrapper">
            <div class="container">
                <div class="schedule-contact-wrapper">
                    <form method="POST" action="{{ route('help-center.save', ['contactSlug' => $slug]) }}"
                          id="sponsorship_become_a_sponsor" class="sponsorship_become_a_sponsor"
                          name="sponsorship_become_a_sponsor">
                        @csrf
                        @method('POST')
                        @if (isset($slug))
                            <input name="type" type="hidden" value="{{ $slug }}">
                        @endif
                        <div class="form-group">
                            <label class="required">Select organisation type</label>
                            <div class="radioBox">
                                <ul>
                                    <li>
                                        <label>
                                            <input name="organization" type="radio" id="company" value="company" checked>Services
                                        </label>
                                    </li>
                                    <li>
                                        <label>
                                            <input name="organization" type="radio" id="software" value="software" {{ ( old('organization') == 'software' ? 'checked' : '') }}>Software
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            @error('organization')
                                <label for="organization" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group company_profile_div">
                            <label for="company_profile_id" class="required">Select Company</label>
                            <select name="company_profile_id" id="company_profile_id">
                                <option value="">Select Company</option>
                            </select>
                            @error('company_profile_id')
                                <label for="company_profile_id" class="error company_profile_id_error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group software_div">
                            <label for="software_id" class="required">Select Software</label>
                            <select name="software_id" id="software_id">
                                <option value="">Select Software</option>
                            </select>
                            @error('software_id')
                                <label for="software_id" class="error software_id_error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="fullName" class="required">Your full name</label>
                            <input type="text" class="form-control" autofocus id="fullName" maxlength="60" name="fullName" placeholder="Enter your full name" value="{{ old('fullName') }}">
                            @error('fullName')
                                <label for="fullName" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="required">Email address</label>
                            <input type="email" class="form-control" autofocus id="email" maxlength="60" name="email" placeholder="Enter your email address" value="{{ old('email') }}">
                            @error('email')
                                <label for="email" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone number</label>
                            <input type="text" class="form-control" autofocus id="phone" maxlength="60" name="phone" placeholder="Enter your phone number. e.g. +1-202-555-0179" value="{{ old('phone') }}">
                            @error('phone')
                                <label for="phone" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group sponsorship_category">
                            <label for="category_id" class="required">Current sponsorship category</label>
                            <select class="form-select" autofocus name="category_id[]" multiple="multiple" id="category_id">
                                <option value="">Select category</option>
                                @foreach($categories as $cat_id => $category)
                                    <option {{ old('category_id') == $cat_id ? 'selected' : '' }} value="{{ $cat_id }}">{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <label for="category_id" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group sponsorship_software_category">
                            <label for="software_category_id" class="required">Current sponsorship category</label>
                            <select class="form-select" autofocus name="software_category_id[]" multiple="multiple" id="software_category_id">
                                <option value="">Select category</option>
                                @foreach($softwareCategories as $sof_cat_id => $soft_category)
                                    <option {{ old('software_category_id') == $sof_cat_id ? 'selected' : '' }} value="{{ $sof_cat_id }}">{{ $soft_category }}</option>
                                @endforeach
                            </select>
                            @error('software_category_id')
                                <label for="software_category_id" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="plan" class="required">What is your monthly budget?</label>
                            <select class="form-select" name="plan" id="plan">
                                <option></option>
                                <option {{ old('plan') == '$0 to $1000' ? 'selected' : '' }} value="$0 to $1000"> < $1000</option>
                                <option {{ old('plan') == '$1001 to $5000' ? 'selected' : '' }} value="$1001 to $5000">$1000 to $5000</option>
                                <option {{ old('plan') == '$5001 to $10000' ? 'selected' : '' }} value="$5001 to $10000">$5000 to $10000</option>
                                <option {{ old('plan') == '$10000+' ? 'selected' : '' }} value="$10000+">$10000+</option>
                            </select>
                            @error('plan')
                                <label for="plan" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message" class="required">Describe your request in detail</label>
                            <div class="textarea-count-number-wrapper">
                                <textarea class="form-control" id="message" maxlength="1000" rows="4" name="message" placeholder="Enter request details">{{ old('message') }}</textarea>
                            </div>
                            @error('message')
                                <label for="message" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="submit-button-wrapper">
                            <input id="hiddenRecaptcha" name="hiddenRecaptcha" type="text" style="opacity: 0; position: absolute; top: 0; left: 0; height: 1px; width: 1px;"/>
                            <div id="gc_element" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"></div>
                            <button type="submit" class="submit-button link-button">Submit Request</button>
                        </div>
                        @error('hiddenRecaptcha')
                            <label for="hiddenRecaptcha" class="error">{{ $message }}</label>
                        @enderror
                    </form>
                    <div class="schedule-connect-wrapper">
                        <h3>Connect with us</h3>
                        <p>Let's speak on the phone so that we can briefly explain the advantages of our sponsorship
                            plan to you.</p>
                        <a class="link-button" rel="nofollow" href="https://calendly.com/connect-with-goodfirms-team?utm_source=frontend&utm_medium=sponsor+page">Schedule a Call</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0-rc.2/css/select2.min.css" />--}}
{{--    <link rel="stylesheet" href="http://file.adwitt.com/style/header.css" />--}}
    <link rel="stylesheet" href="{{ url('static/css/contact.css') }}?v={{filemtime('static/css/contact.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/customSelectionAdapter.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?onload=recaptchaOnload&render=explicit"></script>
    <script type="text/javascript">
        let CustomSelectionAdapter = $.fn.select2.amd.require("select2/selection/customSelectionAdapter");

        function recaptchaOnload() {
            grecaptcha.render('gc_element', {
                sitekey: '{{ env('G_SITE_KEY') }}'
            })
        }

        function recaptchaCallback() {
            $('#hiddenRecaptcha').val(grecaptcha.getResponse()).valid();
        }

        function recaptchaExpired() {
            let interval = setInterval(function() {
                grecaptcha.reset();
                $('#hiddenRecaptcha').val('').valid();
                clearInterval(interval);
            }, 100);
        }

        $("#category_id").select2({
            maximumSelectionLength: 5,
            selectionAdapter: CustomSelectionAdapter,
            placeholder: "Select category"
        });

        $("#software_category_id").select2({
            maximumSelectionLength: 5,
            selectionAdapter: CustomSelectionAdapter,
            placeholder: "Select category"
        });

        $('select#plan').select2({
            minimumResultsForSearch: -1,
            placeholder: "Select your budget"
        });

        function formatRepo (repo) {
            if (repo.loading) return repo.text;
            var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__avatar'><img src='" + repo.logo + "' /></div>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'>" + repo.text + "</div></div></div>";
            return markup;
        }

        $('#company_profile_id').select2({
            ajax: {
                delay: 250,
                url: '{{ route('help-center.find.company') }}',
                dataType: 'json',
                type: 'GET',
                data: function (params) {
                    return {
                        'query': params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.hits, function (item) {
                            return {
                                text: item.company_name,
                                id: item.id,
                                slug: item.slug,
                                logo: item.company_pic
                            }
                        })
                    };
                },
                catch: false
            },
            templateSelection: function (container) {
                $(container.element).attr('data-slug', container.slug);
                return container.text;
            },
            minimumInputLength: 3,
            placeholder: 'Select Company',
            allowClear: false,
            templateResult: formatRepo,
            escapeMarkup: function (markup) { return markup; }
        }).on('change', function () {
            $(this).valid();
        });

        $('#software_id').select2({
            ajax: {
                delay: 250,
                url: '{{ route('help-center.find.software') }}',
                dataType: 'json',
                type: 'GET',
                data: function (params) {
                    return {
                        'query': params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.hits, function (item) {
                            return {
                                text: item.name,
                                id: item.id,
                                slug: item.slug,
                                logo: item.logo,
                            }
                        })
                    };
                },
                catch: false
            },
            templateSelection: function (container) {
                $(container.element).attr('data-slug', container.slug);
                return container.text;
            },
            minimumInputLength: 3,
            placeholder: 'Select Software',
            allowClear: false,
            templateResult: formatRepo,
            escapeMarkup: function (markup) { return markup; }
        }).on('change', function () {
            $(this).valid();
        });

        $(document).ready(function () {

            $('.software_div, .sponsorship_software_category').hide();

            let type = '{{ old('organization') }}';
            if (type) {
                if (type == 'company') {
                    $('#software').attr('checked', false); // Unchecks it
                }
                if (type == 'software') {
                    $('#company').attr('checked', false); // Unchecks it
                }
                organisationHideShow(type);
            }

            $(".radioBox input[type='radio']").on('change', function() {
                organisationHideShow($(this).val());
            });

            $.validator.addMethod('regex', function(value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $('#sponsorship_become_a_sponsor').validate({
                rules: {
                    company_profile_id: {
                        required: function (element) {
                            if ($('#company').is(':checked')) {
                                let e = document.getElementById('company_profile_id');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },
                    software_id: {
                        required: function (element) {
                            if ($('#software').is(':checked')) {
                                let e = document.getElementById('software_id');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },
                    fullName: {
                        required: true,
                        regex: /^[a-z ]+$/i
                    },
                    email: {
                        required: true,
                        email: true,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
                    },
                    phone: {
                        regex: /^[+1-9]{2,}[0-9-\s]+$/i
                    },
                    category_id: {
                        required: true
                    },
                    plan: {
                        required: true
                    },
                    message: {
                        required: true
                    },
                    hiddenRecaptcha: {
                        required: true,
                        minlength: '255'
                    }
                },
                errorPlacement: function (error, element) {
                    if (element.next('.select2-container').length)
                        error.insertAfter(element.next('.select2-container'));
                    else if (element.attr('id') == 'hiddenRecaptcha')
                        element.next().append(error);
                    else
                        error.insertAfter(element);
                },
                messages: {
                    company_profile_id: {
                        required: 'Please select company'
                    },
                    software_id: {
                        required: 'Please select software'
                    },
                    fullName: {
                        required: 'Please enter full name',
                        regex: 'Only characters and spaces allowed'
                    },
                    email: {
                        required: 'Please enter email',
                        email: 'Please enter valid email',
                        regex: 'Please enter valid email'
                    },
                    phone: {
                        regex: 'Please enter valid contact no'
                    },
                    category_id: {
                        required: 'Please enter category_id'
                    },
                    plan: {
                        required: 'Please enter monthly budget'
                    },
                    message: {
                        required: 'Please enter message'
                    },
                    hiddenRecaptcha: 'Please confirm that you are not a robot.'
                }
            });
        });

        function organisationHideShow(type) {

            if (type == 'company') {
                $('.company_profile_div').show();
                $('.software_div').hide();

                $('.sponsorship_category').show();
                $('.sponsorship_software_category').hide();
            } else {
                $('.company_profile_div').hide();
                $('.software_div').show();

                $('.sponsorship_category').hide();
                $('.sponsorship_software_category').show();
            }
        }
    </script>
@endsection
