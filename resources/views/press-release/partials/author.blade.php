@section('author')
    <section id="article-author-wrapper">
        <div class="container">
            <div class="prNews-author">
                <div class="author-image-name">
                    <div class="author-name">About GoodFirms</div>
                </div>
                <div class="author-information">
                    <div class="author-position">{!! !empty($prNews->about_goodfirms)? $prNews->about_goodfimrs : 'GoodFirms is a B2B reviews and ratings platform that helps buyers make informed decisions by providing detailed insights into IT companies and software solutions. Simultaneously, it assists IT companies and software vendors boost user acquisition, market share, and brand visibility. GoodFirms presently feature '.config("global.company_software_count","").' companies & software, '.config("global.review_count","").' verified client reviews, and 2500+ validated surveys and resources.' !!}</div>
                </div>
            </div>
        </div>
        @if(!empty($prNews->contact))
        <div class="container">
            <div class="prNews-author">
                <div class="author-image-name">
                    <div class="author-name">Contact</div>
                </div>
                <div class="author-information">
                    <div class="author-position">{!! $prNews->contact !!}</div>
                </div>
            </div>
        </div>
        @endif
    </section>
@endsection
