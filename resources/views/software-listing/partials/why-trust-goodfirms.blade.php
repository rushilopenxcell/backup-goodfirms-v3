@section('whyTrust')
    <div class="why-trust-goodfirms-wrapper" id="why-trust">
        <div class="trust-overview">
            <h2>Why Trust Goodfirms</h2>
            <p>Goodfirms is the world’s leading reviews and ratings company featuring {{config("global.company_count","")}} tech companies from across the globe, complete with {{config("global.review_count","")}} humanly vetted client reviews, detailed portfolios, hourly rates, employee strength, and more to help you choose your perfect tech partner.</p>
        </div>
        <div class="trust-detail-wrap">
            <div class="trust-detail">
                <h3>Humanly-Vetted Client Reviews</h3>
                <p>Our researchers have personally vouched for the authenticity of {{config("global.review_count","")}} client reviews by speaking directly with clients, cross-checking project details, timelines, and results to ensure 100% credibility.</p>
            </div>
            <div class="trust-detail">
                <h3>Data-driven Rankings</h3>
                <p>Data powers our company listings. Every company listed is evaluated based on its expertise, experience, market presence, reviews, and client satisfaction rate, which helps buyers confidently choose the right tech partner.</p>
            </div>
            <div class="trust-detail">
                <h3>Global Trust & Recognition</h3>
                <p>Goodfirms is trusted by {{config("global.company_count","")}} businesses in 160+ countries to connect with reliable tech partners. Our reputation is built on {{config("global.review_count","")}} verified reviews and rankings you can trust.</p>
            </div>
            <div class="trust-detail">
                <h3>Transparency In Detail</h3>
                <p>From verified client reviews and portfolio highlights to service focus and pricing, Goodfirms provides a 360-degree view of every company, helping 2+ million monthly users find the perfect tech partner.</p>
            </div>
        </div>
    </div>
@endsection
