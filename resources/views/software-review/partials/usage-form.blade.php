@include('software-review.partials.telephonic-review')
@section('usageForm')
    <section class="review-form-section software-review-form">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label class="active">Software Usage</label></li>
                    <li><label>Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            @php
                                if(isset($isAddForm) && $isAddForm == true)
                                    $actionUrl = route('software.review.add', ['softwareId' => $softwareId, 'id' => $id]);
                                else
                                    $actionUrl = route('software.review.update', ['id' => $id]);
                            @endphp
                            <form method="POST" action="{{ $actionUrl }}" id="review-product" class="" name="software-review-product">
                                @csrf
                                @method('POST')
                                <div class="review-heading-text">
                                    <h2>Software Usage</h2>
                                    <p class="form-info">Please provide a few details to give context to your review.</p>
                                </div>
                                <div class="form-group category_id_block">
                                    <label for="category_id" class="required relative">For which software category are you reviewing {{ $software->name }}?</label>
                                    <select class="form-select" name="category_id[]" multiple="multiple" id="category_id">
                                        @foreach($categories as $cat_id => $category)
                                            <option value="{{$cat_id}}" {{ in_array($cat_id, old('category_id', $review->features['category'] ?? []))? 'selected' : '' }}>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <label for="category_id" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group-2-parent">
                                    <label class="required">How long have you been using {{ $software->name }}?</label>
                                    <div class="form-group-2 use_time_format_block">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="use_in_time" name="use_in_time" maxlength="3" placeholder="Enter duration" value="{{ old('use_in_time', $review->use_in_time ?? "") }}">
                                            @error('use_in_time')
                                            <label for="use_in_time" class="error">{{ $message }}</label>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <select class="form-select" name="use_time_format"  id="use_time_format">
                                                <option></option>
                                                @foreach(config('global.use_time_format', []) as $formatKey => $formatValue)
                                                    <option value="{{$formatKey}}" {{ old('use_time_format', $review->use_time_format ?? "") == $formatKey ? 'selected' : '' }}>{{ $formatValue }}</option>
                                                @endforeach
                                            </select>
                                            @error('use_time_format')
                                            <label for="use_time_format" class="error">{{ $message }}</label>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group frequent_use_block">
                                    <label for="frequent_use" class="required">How frequently do you use {{ $software->name }}?</label>
                                    <select class="form-select" name="frequent_use" id="frequent_use">
                                        <option></option>
                                        @foreach(config('global.frequent_use', []) as $frequentKey => $frequent_use)
                                            <option value="{{$frequentKey}}" {{ old('frequent_use', $review->frequent_use ?? "") == $frequentKey ? 'selected' : '' }} >{{ $frequent_use }}</option>
                                        @endforeach
                                    </select>
                                    @error('frequent_use')
                                    <label for="frequent_use" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group review-pricing">
                                    <label for="software_pricing" class="required">How do you the find pricing for {{ $software->name }}?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group {{ old('software_pricing', $review->software_pricing ?? "") == "inexpensive" ? 'checked' : '' }}"><label for="inexpensive"><input id="inexpensive" name="software_pricing"  type="radio" value="inexpensive" {{ old('software_pricing', $review->software_pricing ?? "") == "inexpensive" ? 'checked' : '' }}/>Inexpensive</label></li>
                                            <li class="radio-group {{ old('software_pricing', $review->software_pricing ?? "") == "mid-tier" ? 'checked' : '' }}" ><label for="mid-tier"><input id="mid-tier" name="software_pricing"  type="radio"  value="mid-tier" {{ old('software_pricing', $review->software_pricing ?? "") == "mid-tier" ? 'checked' : '' }}/>Mid Tier</label></li>
                                            <li class="radio-group {{ old('software_pricing', $review->software_pricing ?? "") == "expensive" ? 'checked' : '' }}"><label for="expensive"><input id="expensive" name="software_pricing"  type="radio"  value="expensive" {{ old('software_pricing', $review->software_pricing ?? "") == "expensive" ? 'checked' : '' }} />Expensive</label></li>
                                        </ul>
                                    </div>
                                    @error('software_pricing')
                                    <label for="software_pricing" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group is_integrated_block">
                                    <label for="is_integrated" class="required">Did you integrate any other software with {{ $software->name }}?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group {{ old('is_integrated', $review->is_integrated ?? "") == "yes" ? 'checked' : '' }}"><label for="yes"><input id="yes" name="is_integrated" type="radio" value="yes" {{ old('is_integrated', $review->is_integrated ?? "") == "yes" ? 'checked' : '' }}/>Yes</label></li>
                                            <li class="radio-group {{ old('is_integrated', $review->is_integrated ?? "") == "no" ? 'checked' : '' }}"><label for="no"><input id="no" name="is_integrated" type="radio" value="no" {{ old('is_integrated', $review->is_integrated ?? "") == "no" ? 'checked' : '' }}/>No</label></li>
                                            <li class="radio-group {{ old('is_integrated', $review->is_integrated ?? "") == "other" ? 'checked' : '' }}"><label for="other"><input id="other" name="is_integrated" type="radio" value="other" {{ old('is_integrated', $review->is_integrated ?? "") == "other" ? 'checked' : '' }} />I don’t know</label></li>
                                        </ul>
                                        @error('is_integrated')
                                        <label for="is_integrated" class="error">{{ $message }}</label>
                                        @enderror
                                    </div>
                                    @error('integrate_software')
                                    <label for="integrate_software" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                                @php
                                    $integratedSection = 'hide';
                                    if(!empty($integrate_software_lists) && isset($review->integrate_software) && !empty($review->integrate_software))
                                        $integratedSection = '';
                                @endphp

                                <div class="dynamic-software-section integrated-section {{$integratedSection }}">
                                    <div class="form-group">
                                        <label for="integrate_software" class="required relative">Which software have you integrated with {{ $software->name }}?<span class="category-limit">Upto 10 software</span></label>
                                        <div class="find-software-block"> {{--TODO--}}
                                            @if(!empty($integrate_software_lists) && isset($review->integrate_software) && !empty($review->integrate_software))
                                            <select class="form-select" name="integrate_software[]" multiple  id="integrate_software">
                                                @foreach($integrate_software_lists as $integrate_software)
                                                    <option value="{{$integrate_software->_id}}" selected data-image="{{$integrate_software->logo}}" data-name="{{$integrate_software->name}}"  >{{$integrate_software->name}}</option>
                                                @endforeach
                                            </select>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group switched_from_block">
                                    <label for="switched_from" class="required">Did you switch to {{ $software->name }} from any other Software?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group {{ old('switched_from', $review->switched_from ?? "") == "yes" ? 'checked' : '' }}"><label for="switched_yes"><input id="switched_yes" name="switched_from" type="radio" value="yes" {{ old('switched_from', $review->switched_from ?? "") == "yes" ? 'checked' : '' }}/>Yes</label></li>
                                            <li class="radio-group {{ old('switched_from', $review->switched_from ?? "") == "no" ? 'checked' : '' }}"><label for="switched_no"><input id="switched_no" name="switched_from" type="radio" value="no" {{ old('switched_from', $review->switched_from ?? "") == "no" ? 'checked' : '' }} />No</label></li>
                                            <li class="radio-group {{ old('switched_from', $review->switched_from ?? "") == "other" ? 'checked' : '' }}"><label for="switched_other"><input id="switched_other" name="switched_from" type="radio" value="other" {{ old('switched_from', $review->switched_from ?? "") == "other" ? 'checked' : '' }} />I don’t know</label></li>
                                        </ul>
                                    </div>
                                </div>
                                @error('switched_from')
                                <label for="switched_from" class="error">{{ $message }}</label>
                                @enderror
                                @error('used_software')
                                <label for="used_software" class="error">{{ $message }}</label>
                                @enderror
                                @php
                                    $switcheddSection = 'hide';
                                    if(!empty($used_software_lists) && isset($review->used_software) && !empty($review->used_software))
                                        $switcheddSection = '';
                                @endphp
                                <div class="dynamic-software-section switched-section {{$switcheddSection}}">
                                    <div class="form-group">
                                        <label for="used_software" class="required relative">Which software did you switched from?<span class="category-limit">Upto 5 software</span></label>
                                        <div class="find-software-block">
                                            @if(!empty($used_software_lists) && isset($review->used_software) && !empty($review->used_software))
                                                <select class="form-select" name="used_software[]" multiple  id="used_software">
                                                    @foreach($used_software_lists as $used_software)
                                                        <option value="{{$used_software->_id}}" selected data-image="{{$used_software->logo}}" data-name="{{$used_software->name}}"  >{{$used_software->name}}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </div>
                                    </div>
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
