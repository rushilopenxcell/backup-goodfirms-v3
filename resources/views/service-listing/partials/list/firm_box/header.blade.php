<div class="firm-header">
    <meta itemprop="name" content="{{ $company->company_name }}"/>
    <meta itemprop="url" content="{{ $company->profile_url }}"/>
    <div class="firm-header-wrapper">
        <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            @if($loop->iteration <= 1)
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="65px" height="65px"/>
            @else
                <img alt="{{ $company->company_name }}" class="lazy" data-src="{{ $company->company_pic }}" width="65px" height="65px"/>
            @endif
        </a>
        <h3>
            <a class="{{ ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' }}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                {{ $company->company_name }}
            </a>
        </h3>
        <div class="tagline">{{ $company->tagline }}</div>
        @if ($company->total_reviews > 0)
            <div class="review-link-wrapper">
                <a href="{{ $company->profile_url }}#reviews" target="_blank" title="Review count of {{ $company->company_name }}" class="visit-profile">
                    <span class="star-container">
                        <span class="profile-star"></span>
                        <span class="fstar" style="width: {{ ($company->final_average_rating * 100) / 5 }}%"></span>
                    </span>
                    <span class="review-rating">
                        {{ $company->final_average_rating }}
                        <span class="review-count">
                            {{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }}
                        </span>
                    </span>
                </a>
            </div>
        @endif
    </div>
    <a class="visit-website web-url list-blue-link" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->website }}" target="_blank" rel="nofollow">Visit website</a>
    <div class="shortlist-wrapper custom_tooltip" data-content="<i>ShortList</i>" data-container="body">
        <button type="button" class="add-to-shortlists shortlists-button shortlists-{{$company->id}}" onclick="addShortList('{{$company->id}}');"></button>
    </div>
</div>


@section('js')
    <script type="text/javascript">

        $(document).ready(function(){
            shortList();
        });

        function shortList(){
            $.ajax({
                type: "GET",
                url: "{{URL::to('company-shortlist')}}",
                success: function (data) {
                    var totalCount = 0;
                    $.each(JSON.parse(data), function(k, v) {
                        /// do stuff
                        $('.shortlist-wrapper').find('.shortlists-'+v).addClass('active'); // set highlight
                        totalCount++;
                    });
                    //console.log(totalCount);
                    $(".shortlists-link .shortlists-count").text(totalCount); // update count
                },
            });
        }

        function addShortList(id){
            $.ajax({
                type: "GET",
                url: "{{URL::to('company-shortlist')}}/"+ id,
                beforeSend: function(data){
                },
                success: function (data) {
                    $('.shortlists-'+id).removeClass('active');
                    shortList();
                },
                error: function (data) {
                    var responseData = JSON.parse(data.responseText);
                    if (responseData.success == false){

                    }
                }
            });
        }
    </script>
@endsection

