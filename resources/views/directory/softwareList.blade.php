@section('softwareList')
    <section class="software-directory-list">
        <div class="container">
            <div class="software-explore-page">
                <div class="hunt-page">
                    <input type="text" placeholder="Search by country, state, city, platform etc." class="hunt">
                </div>
                <div class="software-explore-list">
                    @php
                        natcasesort($softwareMenu);
                        $nonAlphaSoftware = $newSoftwareMenu = [];
                        foreach ($softwareMenu  as $keySlug => $software) {
                            $string = strtoupper(substr($software, 0, 1));
                            if (!preg_match("/[A-Z]/i", $string))
                                $nonAlphaSoftware[$keySlug] = $software;
                            else {
                                $newSoftwareMenu[$string][$keySlug] = $software;
                            }
                        }
                        natcasesort($nonAlphaSoftware);
                    @endphp

                    <div class="explore-row">
                        <div class="explore-alpha">#</div>
                        <ul id="matchKey">
                            @foreach ($nonAlphaSoftware as $keySlug => $software)
                                <li><a href="{{url($keySlug)}}/">{{$software}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @php $i=1 @endphp
                    @foreach ($newSoftwareMenu as $keySlug => $softwares)
                    <div class="explore-row">
                        <div class="explore-alpha alpha-{{$i}}">{{$keySlug}}</div>
                        <ul id="matchKey" class="matchKey">
                            @foreach ($softwares as $softwareSlug => $software)
                                <li><a href="{{url($softwareSlug)}}/">{{$software}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                        @php $i++ @endphp
                    @endforeach

                    <div class="result-not-found hide">
                        <h3 class="padding-bottom">Your search returned 0 results.</h3>
                        <p>Please check your spelling</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script type="text/javascript">
        $(document).ready(function(){
            $('input.hunt').focus();
            $(document).on("keyup",'.hunt',function(){
                let val = $(this).val().toLowerCase();
                $(".software-explore-list .explore-row").each(function(r, ele) {
                    return $(ele).find("li").each(function(r, ele) {
                        $(ele).text().search(new RegExp(val, "i")) < 0 ? ($(ele).addClass("hide"), $(ele).removeClass("show")) : ($(ele).addClass("show"), $(ele).removeClass("hide"))
                    }),
                        $(ele).find("li.show").length > 0 ? ($(ele).addClass("show"), $(ele).removeClass("hide")) : ($(ele).addClass("hide"), $(ele).removeClass("show"));
                });
                $(".software-explore-list .explore-row").hasClass("show") ? ($(".software-explore-list .result-not-found").removeClass("show"), $(".software-explore-list .result-not-found").addClass("hide")):($(".software-explore-list .result-not-found").removeClass("hide"), $(".software-explore-list .result-not-found").addClass("show"))
            });
        });

    </script>
@endsection
