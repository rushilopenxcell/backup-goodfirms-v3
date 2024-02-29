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
                    <form method="POST" action="{{ route('help-center.save', ['contactSlug' => $slug]) }}" id="software_edit_profile" class="software_edit_profile" name="software_edit_profile">
                    @csrf
                    @method('POST')
                    @if (isset($slug))
                        <input name="type" type="hidden" value="{{ $slug }}">
                        <input name="organization" id="software" type="hidden" value="software">
                    @endif

                    <div class="form-group">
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
                        <div class="count-number-wrapper">
                            <input type="email" class="form-control" autofocus id="email" maxlength="60" name="email" placeholder="Enter your email address" value="{{ old('email') }}">
                        </div>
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
                        <label for="phone">Phone number</label>
                        <input type="text" class="form-control" autofocus id="phone" maxlength="60" name="phone" placeholder="Enter your phone number. e.g. +1-202-555-0179" value="{{ old('phone') }}">
                        @error('phone')
                            <label for="phone" class="error">{{ $message }}</label>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="profileChanges" class="required">What changes do you wish to make in your profile?</label>
                        <div class="checkBox profile_changes">
                            <ul>
                                <li>
                                    <label><input name="profile_changes[]" type="checkbox" value="Company Name" class="error">Company Name</label>
                                </li>
                                <li>
                                    <label><input name="profile_changes[]" type="checkbox" value="Website URL">Website URL</label>
                                </li>
                                <li>
                                    <label><input name="profile_changes[]" type="checkbox" value="Focus Values">Focus Values</label>
                                </li>
                                <li>
                                    <label><input name="profile_changes[]" type="checkbox" value="Address">Address</label>
                                </li>
                                <li>
                                    <label><input name="profile_changes[]" type="checkbox" value="Other">Other</label>
                                </li>
                            </ul>
                        </div>
                        @error('profile_changes')
                            <label for="profile_changes" class="error">{{ $message }}</label>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message" class="required">Describe your request in detail</label>
                        <textarea class="form-control" id="details" maxlength="1000" rows="4" name="message" placeholder="Enter request details">{{ old('message') }}</textarea>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?onload=recaptchaOnload&render=explicit"></script>
    <script type="text/javascript">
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

        $(document).ready(function () {

            $(document).on('change', 'input[type=checkbox]', function () {
                if ($(this).is(':checked')) {
                    $(this).parents('label').addClass('checked');
                    if($(this).val() == 'Other')
                        $(this).parents('li').append('<input type="text" class="form-control" id="other" name="other" placeholder="What other thing you wish to change in your profile?">');
                } else {
                    $(this).parents('label').removeClass('checked');
                    if($(this).val() == 'Other')
                        $(this).parents('li').find('input#other').remove();
                }
            });

            function formatRepo (repo) {
                if (repo.loading) return repo.text;
                console.log(repo);
                var markup = "<div class='select2-result-repository clearfix'>" +
                    "<div class='select2-result-repository__avatar'><img src='" + repo.logo + "' /></div>" +
                    "<div class='select2-result-repository__meta'>" +
                    "<div class='select2-result-repository__title'>" + repo.text + "</div></div></div>";
                return markup;
            }

            $('#software_id').select2({
                ajax: {
                    delay: 250,
                    url: '{{ route('help-center.find.all.software') }}',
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
                    catch: false
                },
                templateSelection: function (container) {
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

            $.validator.addMethod('regex', function (value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $('#software_edit_profile').validate({
                rules: {
                    software_id: {
                        required: true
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
                    website: {
                        required: true,
                        url: true
                    },
                    phone: {
                        regex: /^[+1-9]{2,}[0-9-\s]+$/i
                    },
                    'profile_changes[]': {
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
                    else if (element.attr('type') == 'checkbox')
                        element.parents('.checkBox').append(error);
                    else if (element.attr('id') == 'hiddenRecaptcha')
                        element.next().append(error);
                    else
                        error.insertAfter(element);
                },
                messages: {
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
                    website: {
                        required: 'Please enter website',
                        url: 'Please enter a valid URL'
                    },
                    phone: {
                        regex: 'Please enter valid contact no'
                    },
                    'profile_changes[]': {
                        required: 'Please select at least one option.'
                    },
                    message: {
                        required: 'Please enter message'
                    },
                    hiddenRecaptcha: 'Please confirm that you are not a robot.'
                }
            });
        });
    </script>
@endsection
