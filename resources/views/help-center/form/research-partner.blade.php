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
                <div class="simple-contact-wrapper">
                    <form method="POST" action="{{ route('research.partner') }}" id="research_partner" class="" name="research_partner">
                        @csrf
                        @method('POST')
                        @if (isset($slug))
                            <input name="type" type="hidden" value="{{ $slug }}">
                        @endif
                        @if (isset($redirect))
                            <input name="redirect" type="hidden" value="{{ $redirect }}">
                        @endif
                        <div class="form-group">
                            <label class="required">Is your organization registered on GoodFirms?</label>
                            <div class="registered radioBox">
                                <ul>
                                    <li><label><input name="is_registered" type="radio" id="yes" value=1 checked>Yes</label></li>
                                    <li><label><input name="is_registered" type="radio" id="no" value=0 {{ ( !empty(old('is_registered')) && old('is_registered') == 0 ? 'checked' : '')}}>No</label></li>
                                </ul>
                            </div>
                            @error('is_registered')
                            <label for="is_registered" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group organization_div">
                            <label class="required">Select organization type</label>
                            <div class="organization radioBox">
                                <ul>
                                    <li><label><input name="organization_type" type="radio" id="company" value="company" checked>Services</label></li>
                                    <li><label><input name="organization_type" type="radio" id="software" value="software" {{ ( old('organization_type') == 'software' ? 'checked' : '') }}>Software</label></li>
                                </ul>
                            </div>
                            @error('organization_type')
                            <label for="organization_type" class="error">{{ $message }}</label>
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
                            <label for="name" class="required">Your full name</label>
                            <input type="text" class="form-control" autofocus id="name" maxlength="60" name="name" placeholder="Enter your full name" value="{{ old('name') }}">
                            @error('name')
                            <label for="name" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name" class="required">Designation</label>
                            <input type="text" class="form-control" autofocus id="designation" maxlength="60" name="designation" placeholder="Enter your designation" value="{{ old('designation') }}">
                            @error('name')
                            <label for="name" class="error">{{ $message }}</label>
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
                            <label for="website" class="required">Website</label>
                            <input type="url" class="form-control" autofocus id="website" maxlength="60" name="website" placeholder="Enter website url. e.g. https://www.goodfirms.co" value="{{ old('website') }}">
                            @error('website')
                            <label for="website" class="error">{{ $message }}</label>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alternate_email" >Alternate email address</label>
                            <input type="email" class="form-control" autofocus id="alternate_email" maxlength="60" name="alternate_email" placeholder="Enter your alternate email address" value="{{ old('alternate_email') }}">
                            @error('alternate_email')
                            <label for="alternate_email" class="error">{{ $message }}</label>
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
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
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

        function registeredHideShow(val) {
            if (val == 1)
            {
                $('.organization_div').show();
                organizationHideShow($(".radioBox input[type='radio'][name='organization_type']:checked").val());
            }
            else
            {
                $('.organization_div, .company_profile_div, .software_div').hide();
            }
        }

        function organizationHideShow(type) {

            if (type == 'company') {
                $('.company_profile_div, .sponsorship_category').show();
                $('.software_div, .sponsorship_software_category').hide();
            } else {
                $('.company_profile_div, .sponsorship_category').hide();
                $('.software_div, .sponsorship_software_category').show();
            }
        }

        function formatRepo (repo) {
            if (repo.loading) return repo.text;
            console.log(repo);
            var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__avatar'><img src='" + repo.logo + "' /></div>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'>" + repo.text + "</div></div></div>";
            return markup;
        }

        $(document).ready(function () {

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
                    catch:false
                },
                templateSelection: function(container) {
                    $(container.element).attr('data-slug', container.slug);
                    return container.text;
                },
                minimumInputLength: 3,
                placeholder: 'Select Company',
                allowClear: true,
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
                                    id: item._id,
                                    slug: item.slug,
                                    logo: item.logo,
                                }
                            })
                        };
                    },
                    catch:false
                },
                templateSelection: function(container) {
                    $(container.element).attr('data-slug', container.slug);
                    return container.text;
                },
                minimumInputLength: 3,
                placeholder: 'Select Software',
                allowClear: true,
                templateResult: formatRepo,
                escapeMarkup: function (markup) { return markup; }
            }).on('change', function () {
                $(this).valid();
            });

            $('.software_div, .sponsorship_software_category').hide();

            let registered = '{{ old('is_registered') }}'
            if (registered)
            {
                registeredHideShow(registered);
            }
            let type = '{{ old('organization_type') }}'
            if (type) {

                if (type == 'company')
                    $('#software').attr('checked', false);
                else if (type == 'software')
                    $('#company').attr('checked', false);

                organizationHideShow(type);
            }

            $(".radioBox input[type='radio'][name='is_registered']").on('change', function() {

                registeredHideShow($(this).val());
            });

            $(".radioBox input[type='radio'][name='organization_type']").on('change', function() {
                organizationHideShow($(this).val());
            });

            $.validator.addMethod('regex', function(value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $('#research_partner').validate({
                rules: {
                    /*organization_type: {
                        required: function (element) {
                            if ($('#yes').is(':checked')) {
                                let e = document.getElementById('yes');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },*/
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
                    name: {
                        required: true,
                        regex: /^[a-z ]+$/i
                    },
                    designation: {
                        required: true,
                        regex: /^[a-z ]+$/i
                    },
                    email: {
                        required: true,
                        email: true,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
                    },
                    website: {
                        required: true,
                        url: true
                    },
                    alternate_email: {
                        email: true,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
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
                    name: {
                        required: 'Please enter full name',
                        regex: 'Only characters and spaces allowed'
                    },
                    designation: {
                        required: 'Please enter designation',
                        regex: 'Only characters and spaces allowed'
                    },
                    email: {
                        required: 'Please enter email',
                        email: 'Please enter valid email',
                        regex: 'Please enter valid email'
                    },
                    website: {
                        required: 'Please enter website',
                        url: 'Please enter a valid URL'
                    },
                    alternate_email: {
                        email: 'Please enter valid email',
                        regex: 'Please enter valid email'
                    },
                    hiddenRecaptcha: 'Please confirm that you are not a robot.'
                }
            });
            $('#research_partner').submit(function ()
            {
                if ($(".radioBox input[type='radio'][name='is_registered']:checked").val() == 0)
                    $(".radioBox input[type='radio'][name='organization_type']").val(null);
            });
        });
    </script>
@endsection
