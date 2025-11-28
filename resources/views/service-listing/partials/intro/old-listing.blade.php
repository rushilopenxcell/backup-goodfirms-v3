<?php
use Carbon\Carbon;
$total_firms = $companiesList['total'] ?? 0;
$totalFirms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
?>
@section('introduction')
    <div class="page-introduction">
        @if ($menu['heading_description'])
            @php
                $description = strip_tags($menu['heading_description']);
                $description = nl2br($description);
            @endphp
            <div @class(['page-intro-text', 'head-content-more' => (strlen($description) > 650),'m-head-content-more' => (strlen($description) > 145)])>
                @else
                    <div class="page-intro-text">
                        @endif

                        @if( !empty( trim( $menu['heading_text'] ) ))
                            <h1>{{ trim( $menu['heading_text'] ) }}</h1>
                        @endif
                        @php $lastUpdated = $companiesList['last_update'] ?? now(); @endphp
                        @if ($menu['heading_description'])
                            <div @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $menu['heading_description'] !!}</div>
                            @if(strlen($description) > 145)
                                <button type="button" class="read-more-intro" aria-label="Toggle expanded description"
                                        aria-expanded="false">Read more
                                </button>
                            @endif
                        @endif
                        <div class="disclaimer">Goodfirms conducts a thorough review and verification process before including any company in the listings. Some listings may involve fees. <a href="#why-trust">[How Goodfirms ensures trust]</a></div>
                        <div class="firms-navbar  {{(in_array($menu['category_id'],[1,2,3]) && $menu['focus_id'] === 0)?'ai-tab':'' }}">
                            <div class="firms_count_update"><span content="{{$total_firms}}" class="total-firms">{!! $totalFirms !!}</span><span>|</span><span class="last_update">Rankings updated: {{ Carbon::parse($companiesList['last_update'] ?? now())->format('M j, Y') }}</span></div>
                            @if(in_array($menu['category_id'],[1,2,3]) && $menu['focus_id'] === 0)
                                @php
                                    $aiList[1] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development+for+mobile+app+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?num=10&sca_esv=c8d5800589570891&sxsrf=AE3TifNYf1PUUwdqzU6YqZfra1DPO571SQ%3A1762156975402&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwi9komxwtWQAxUipIkEHf0VFgsQoo4PegYIAAgAEAA&mtid=8WEIacD9DYqgptQPxe-E-AY&sei=yWEIaZryCdmrptQPyuWB2Ag&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development+for+mobile+app+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfBt40X9tFyk0T8Tud52y0qFsrrznCJEN0oPyVvrzoTS4sNo_qiMB4lRuuO1r_D7CtXB83r6FmXbBCy3voC816Z3guL2_fOgtK7ar_AzWIF02WsCXgyx41pHxzQnkPvyIlLKjKqUdVQTbTKLjq8q2vShrD_UQ319lxk&csuir=1','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development%20for%20mobile%20app%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-ZIzrS683QvCeTrD2WpdRoA#0'];
                                    $aiList[2] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fcompanies%2Fweb-development-agency+for+web+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?sca_esv=c8d5800589570891&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwjsxeL5wtWQAxW8v4kEHQYbFMcQoo4PegYIAAgAEAA&biw=1600&bih=739&dpr=1&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfByXtC4vLqyrcIJG46hxxYkHY6sC20-VoIlSo6jl3tCMw74u1igb_NM4hMjPcfmcttgY7Mn5Xl-3qShamBWUtCjmd0M4bN7_EZ8a6JMh6z2YHNExnT0Souv7FqyzFDkycy35yUCPdmGghD0RrW-Zw5npK3urWY11jY&csuir=1&mtid=aWIIadLmGaCuptQPrZCpmA4','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fcompanies%2Fweb-development-agency%20for%20web%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-_GgzCzVoR4.pfg5Rc2v.BQ#0'];
                                    $aiList[3] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?num=10&sca_esv=c8d5800589570891&sxsrf=AE3TifNYf1PUUwdqzU6YqZfra1DPO571SQ%3A1762156975402&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwjEqvi4wtWQAxXapIkEHWIBHBMQoo4PegYIAQgAEAA&mtid=IWIIadubAYH_ptQP3-72qA0&sei=yWEIaZryCdmrptQPyuWB2Ag&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfAophylYzYq9A6cZiFXRhzQpZ5Xqd4jKoMrxCPqv5IRUbDcWh0Wqn6QXPBGFal0RRo9ASLYjDynrYX5EX1h2vOz0sGkwqbUR-EJoPHuU6EK_yX7O5fRZkK5UU542_7fyb9eC4v2xy7CRp8GHzRG1RVrV0w_Z2kEzCE&csuir=1','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies%20for%20software%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-v1tykiDeQ0CLjTFgbFIsBw#0'];
                                @endphp
                                <div class="ai-summary">
                                    <h4>Explore AI Summary</h4>
                                    <div class="ai-group">
                                        <a href="{{$aiList[$menu['category_id']][0]}}" target="_blank" rel="nofollow" title="Open AI : {{$menu['name']}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none"><circle cx="15" cy="15" r="15" fill="#dbdbdb"></circle><path d="M22.91 13.335a4.67 4.67 0 0 0-.401-3.837c-1.023-1.781-3.08-2.698-5.088-2.266-.893-1.007-2.177-1.579-3.523-1.571-2.053-.005-3.875 1.317-4.506 3.271-1.319.27-2.457 1.096-3.124 2.266-1.031 1.777-.796 4.016.581 5.54a4.67 4.67 0 0 0 .401 3.837c1.023 1.781 3.08 2.698 5.088 2.266a4.67 4.67 0 0 0 3.523 1.57c2.054.005 3.877-1.318 4.508-3.273 1.319-.27 2.457-1.096 3.124-2.266 1.03-1.777.794-4.014-.582-5.538l-.001.001zm-7.048 9.85c-.822.001-1.618-.287-2.249-.813l.111-.063 3.734-2.156c.191-.108.308-.312.307-.531v-5.264l1.578.911c.017.008.028.025.03.043v4.359a3.52 3.52 0 0 1-3.51 3.514zm-7.549-3.224a3.5 3.5 0 0 1-.419-2.354l.111.066 3.734 2.156a.61.61 0 0 0 .614 0l4.558-2.632v1.822c.001.019-.008.037-.022.049l-3.774 2.179a3.52 3.52 0 0 1-4.8-1.286h-.001zm-.983-8.15a3.5 3.5 0 0 1 1.829-1.54l-.002.129v4.313c-.001.219.116.423.306.531l4.558 2.631-1.578.911c-.016.011-.036.012-.053.005L8.616 16.61a3.52 3.52 0 0 1-1.286-4.798v-.001zm12.964 3.017l-4.558-2.632 1.578-.911c.016-.011.036-.012.053-.005l3.775 2.179c1.68.971 2.256 3.121 1.285 4.801a3.51 3.51 0 0 1-1.828 1.54v-4.442c.002-.219-.115-.422-.305-.531h-.001zm1.57-2.364l-.111-.066-3.734-2.156a.61.61 0 0 0-.614 0l-4.558 2.632v-1.822c-.001-.019.008-.037.022-.049l3.774-2.177c1.681-.97 3.83-.393 4.799 1.289.41.71.558 1.542.419 2.35h.001zm-9.874 3.248l-1.578-.911c-.017-.008-.028-.025-.03-.043v-4.359c.001-1.941 1.576-3.513 3.516-3.512.821 0 1.616.288 2.246.813l-.111.063-3.734 2.156c-.191.108-.308.311-.307.531l-.002 5.261v.001zm.857-1.848l2.03-1.172 2.03 1.172v2.344l-2.03 1.172-2.03-1.172v-2.344z" fill="#171923"></path></svg>
                                        </a>
                                        <a href="{{$aiList[$menu['category_id']][1]}}" target="_blank" rel="nofollow" title="Google AI : {{$menu['name']}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none"><circle cx="15" cy="15" r="15" fill="#dbdbdb"></circle><path fill-rule="evenodd" d="M21.851 14.121c-1.298-.552-2.478-1.348-3.477-2.344-1.391-1.394-2.383-3.134-2.873-5.041-.022-.085-.071-.16-.14-.213s-.154-.083-.241-.083-.172.029-.241.083-.118.129-.14.213a11.04 11.04 0 0 1-2.874 5.041 11.06 11.06 0 0 1-3.477 2.344 10.39 10.39 0 0 1-1.564.53.39.39 0 0 0-.215.139c-.054.069-.084.154-.084.242s.029.173.084.242a.39.39 0 0 0 .215.139c.534.134 1.055.31 1.564.529a11.05 11.05 0 0 1 3.477 2.344c1.391 1.394 2.384 3.134 2.874 5.041.021.085.07.161.139.215s.154.083.242.083.173-.029.242-.083.118-.13.139-.215a10.32 10.32 0 0 1 .529-1.565 11.05 11.05 0 0 1 2.345-3.477c1.394-1.391 3.135-2.383 5.041-2.873.085-.021.16-.071.213-.14s.083-.154.083-.241-.029-.172-.083-.241-.129-.118-.213-.14c-.535-.135-1.058-.312-1.565-.53z" fill="#171923"></path></svg>
                                        </a>
                                        <a href="{{$aiList[$menu['category_id']][2]}}" target="_blank" rel="nofollow" title="Grok AI : {{$menu['name']}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none"><circle cx="15" cy="15" r="15" fill="#dbdbdb"></circle><path fill-rule="evenodd" d="M13.242 17.555l6.233-4.607c.305-.227.742-.138.888.213.766 1.851.423 4.074-1.102 5.601s-3.646 1.861-5.585 1.099l-2.118.982c3.038 2.079 6.727 1.565 9.033-.744a6.98 6.98 0 0 0 1.866-6.578l.005.005c-.768-3.306.189-4.628 2.148-7.33L24.75 6l-2.579 2.582v-.008l-8.931 8.982m-1.284 1.118c-2.181-2.086-1.805-5.313.055-7.175 1.376-1.377 3.631-1.94 5.599-1.113l2.113-.977c-.439-.323-.92-.586-1.429-.781a7.01 7.01 0 0 0-7.619 1.536c-1.979 1.981-2.602 5.028-1.533 7.628.798 1.943-.51 3.317-1.828 4.705L6 24.001l5.953-5.324" fill="#171923"></path></svg>
                                        </a>
                                        <a href="{{$aiList[$menu['category_id']][3]}}" target="_blank" rel="nofollow" title="Perplexity AI : {{$menu['name']}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none"><circle cx="15" cy="15" r="15" fill="#dbdbdb"></circle><path fill-rule="evenodd" d="M20.985 6v5.681h2.121v8.084h-2.293v4.984l-5.498-4.839v4.801h-.852v-4.806L8.96 24.75v-5.051H6.7v-8.084h2.253V6l5.51 5.073V6.148h.851v5.07L20.985 6zm-5.67 7.066v5.718l4.645 4.089v-5.591l-4.645-4.216zm-.859-.062L9.812 17.22v5.652l4.645-4.089v-5.78-.001zm6.356 5.922h1.441v-6.402h-6.21l4.77 4.328v2.074zm-7.017-6.469H7.552v6.402h1.406v-2.012l4.837-4.391h.001zM9.806 7.934v3.68h3.996l-3.996-3.68zm10.327 0l-3.996 3.68h3.996v-3.68z" fill="#171923"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            @if(!empty($menu->tab_url))
                                <div class="listing-tabs">
                                    <a href="{{ url($menu->tab_url) }}">Leaders Matrix</a>
                                </div>
                            @else
                                @if(isset($listingType) && $listingType === 'oldListing')
                                    @include('service-listing.partials.tab.old-tab')
                                    @yield('tab')
                                @elseif(isset($listingType) && $listingType === 'seoListing')
                                    @include('service-listing.partials.tab.seo-tab')
                                    @yield('tab')
                                @elseif(isset($listingType) && $listingType === 'industryListing')
                                @else
                                    @include('service-listing.partials.tab.old-tab')
                                    @yield('tab')
                                @endif
                            @endif
                        </div>
                    </div>
            </div>
@endsection
