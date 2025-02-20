@section('locationFilterInput')
    @php
        $locationValue = '';
        $locationParentFocusId = $menu['parent_focus_id'];
        if($type === 'country')
            $locationValue = $menu['name'];
        else if($type === 'state')
            $locationValue = $companiesList['state']['state'].", ".$companiesList['state']['country'];
        else if($type === 'city')
            $locationValue = $companiesList['city']['city'].", ".$companiesList['city']['state'].", ".$companiesList['city']['country'];
        else
            $locationParentFocusId = $menu['focus_id'];

        if(request()?->query('location_cid', '') !== '')
        {
            $locationValue = $companiesList['filterLocation']?$companiesList['filterLocation']['city'].", ".$companiesList['filterLocation']['state'].", ".$companiesList['filterLocation']['country']:'';
        }
        else if(request()?->query('location_sid', '') !== '')
        {
            $locationValue = $companiesList['filterLocation']?$companiesList['filterLocation']['state'].", ".$companiesList['filterLocation']['country']:'';
        }
        else if(request()?->query('location', '') !== '')
        {
            $locationValue = $companiesList['filterLocation']?$companiesList['filterLocation']['short_name']:'';
        }
    @endphp
   <div data-category-id="{{$menu['category_id']}}" data-type="{{$type}}" data-id="{{($type==='industry')?$menu['industry_id']:$locationParentFocusId}}" class="find-location-wrapper filter-input location-filter {{ $locationValue?'open':''}}" filter-param="service_locations">
        @php
            if(request()?->query('location_cid', '') !== '')
            {
                echo '<input type="search" autocomplete="off" placeholder="Location" name="query" data-id="'.request()->query('location_cid').'" data-type="city" value="'.$locationValue.'" class="live-location">';
            }
            else if(request()?->query('location_sid', '') !== '')
            {
                echo '<input type="search" autocomplete="off" placeholder="Location" name="query" data-id="'.request()->query('location_sid').'" data-type="state" value="'.$locationValue.'" class="live-location">';
            }
            else if(request()?->query('location', '') !== '')
            {
                echo '<input type="search" autocomplete="off" placeholder="Location" name="query" data-id="'.request()->query('location').'" data-type="country" value="'.$locationValue.'" class="live-location">';
            }
            else
            {
                echo '<input type="search" autocomplete="off" placeholder="Location" name="query" value="'.$locationValue.'" class="live-location">';
            }
        @endphp
       <button type="button" class="location-action {{ $locationValue?'close':''}}" tabindex="-1" aria-label="Reset Location"></button>
       <div class="searched-locations hide">
       </div>
   </div>
    @push('inline_js')
{{--        <script>--}}
        function setLocationSearchURL()
        {
            let dataId = $('.searched-locations .find-location.active').find('.location-page').attr('data-id');
            let dataUrl = $('.searched-locations .find-location.active').find('.location-page').attr('data-url');
            let dataType = $('.searched-locations .find-location.active').find('.location-page').attr('data-type');
            $('.live-location').val($('.searched-locations .find-location.active').find('.searched-item-name').text().trim());
            $('.live-location').attr('data-id', dataId);
            $('.live-location').attr('data-url', dataUrl);
            $('.live-location').attr('data-type', dataType);
            $('.searched-locations').addClass('hide');
            $('.location-action').removeClass('spin');
            generateFilterUrl();
        }
        function categoryResult(content) {
            let html = '';

            for (let i = 0; i < content.data.length; ++i) {
                let hit = content.data[i];
                let highlightResult = hit['_highlightResult'];
                let activeClass = '';
                if (i == 0)
                    activeClass = 'active';

                let lName = hit.location_name;
                let dId= hit.id;
                let dType = 'url';
                if(!lName)
                {
                    if(hit.city)
                    {
                        lName = hit.city+', '+hit.state+', '+hit.country
                        dType = 'city';
                    }
                    else if(hit.state)
                    {
                        lName = hit.state+', '+hit.country
                        dType = 'state';
                    }
                    else
                    {
                        lName = hit.short_name;
                        dId = hit.iso2;
                        dType = 'country';
                    }
                }

                html += "<div class='find-location " + activeClass + " ' >";
                html += "<span class=\"searched-item-name\">" + lName + "</span>";
                html += "<input type='hidden' class='location-page' data-type='"+dType+"' data-id='" + dId + "' data-url='" + $.trim(hit.link) + "' />";
                html += "</div>";
            }
            $('.searched-locations').removeClass('hide');
            $('.searched-locations').html(html);
        }

        $(document).on("click", ".find-location", function () {
            $(this).parents('.searched-locations').find('.find-location').removeClass('active');
            $(this).addClass('active');
            setLocationSearchURL();
        });

        $(document).on("click", ".location-action.close", function () {

            $('.live-location').val('');
            $(this).removeClass('close');
            $('.live-location').removeAttr('data-id');
            $('.live-location').removeAttr('data-url');
            $('.live-location').removeAttr('data-type');
            $('.searched-locations').html('').addClass('hide');
            generateFilterUrl(true);

        });

        /* location Search */
        let inputLocation = $('.live-location');
        let activeLocationSelection = '';
        let ajaxLiveLocationRevReq = 'ToCancelLocationReq';
        $(document).on('keyup', '.live-location', function (e) {
            let term = $(this).val().trim();
            if (e.keyCode == 40) {
                // 38-up, 40-down
                if (activeLocationSelection === "")
                    activeLocationSelection = 0;
                else if ((activeLocationSelection + 1) < $('.searched-locations .find-location').length)
                    activeLocationSelection++;

                $('.searched-locations .find-location').removeClass('active');
                $('.searched-locations .find-location:eq(' + activeLocationSelection + ')').addClass('active');
                return false;
            } else if (e.keyCode == 38) {
                if (activeLocationSelection === "")
                    activeLocationSelection = 0;
                else if (activeLocationSelection > 0)
                    activeLocationSelection--;

                $('.searched-locations .find-location').removeClass('active');
                $('.searched-locations .find-location:eq(' + activeLocationSelection + ')').addClass('active');
                return false;
            } else if (e.keyCode == 27) {
                return false;
            } else if (e.keyCode == 13) {
                if(term.length >= 3)
                {
                    setLocationSearchURL();
                    return false;
                }
            } else {
                activeLocationSelection = 0;
                $('.live-location').removeAttr('data-id');
                $('.live-location').removeAttr('data-url');
                let categoryId = $('.find-location-wrapper').attr('data-category-id');
                let focusId = $('.find-location-wrapper').attr('data-id');
                let type = $('.find-location-wrapper').attr('data-type');
                $('.find-location-wrapper').addClass('open');
                if (term != '' && categoryId && term.length>2) {
                    $('.location-action').addClass('spin').removeClass('close');
                    ajaxLiveLocationRevReq = $.ajax({
                        url: '/search/service-location',
                        type: 'GET',
                        dataType: 'JSON',
                        data: {query: inputLocation.val(), categoryId: categoryId,focusId:focusId,type:type},
                        beforeSend: function () {
                            if (ajaxLiveLocationRevReq != 'ToCancelPrevReq' && ajaxLiveLocationRevReq.readyState < 3)
                                ajaxLiveLocationRevReq.abort();
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            if (thrownError == 'abort' || thrownError == 'undefined')
                                return;

                            ajaxLiveLocationRevReq.abort();
                        },
                        success: function (response) {
                            if (term != $('.live-location').val().trim())
                                return;

                            if (response != 'null' && response != null) {
                                let data = response;
                                $('.location-action').addClass('close').removeClass('spin');
                                $('.searched-locations').removeClass('hide').removeClass('fixWidth');
                                if ((data.category.total_records == 0)) {
                                    $('.searched-locations').html('<label class="no-results">No matching results</label>').addClass('fixWidth');
                                } else {
                                    categoryResult(data.category);
                                }
                            }
                        }
                    });
                } else {
                    if(term != '')
                    {
                        $('.searched-locations').html('<label class="no-results">Minimum 3 characters required</label>').removeClass('hide').addClass('fixWidth');
                    }
                    else
                    {
                        $('.searched-locations').html('').addClass('hide').addClass('fixWidth');
                        $('.location-action').removeClass('close').removeClass('spin');
                    }
                }

            }
        });
        /* End of location Search */
    @endpush
@endsection
