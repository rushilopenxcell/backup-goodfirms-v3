@section('testimonial')
    <section class="testimonial-wrapper">
        <div class="container">
            <div class="testimonial-container">
                <div class="testimonial-control">
                    <div class="testimonial-head">
                        <h2>Stories Of Trust & Success</h2>
                        <p class="gray">Here are a few testimonials to why we are the most admired B2B marketplace.</p>
                    </div>
                    <div id="controls">
                        <button type="button" disabled="disabled" id="prev" aria-label="Previous testimonial"></button><button type="button" id="next" aria-label="Next testimonial"></button>
                    </div>
                </div>
                <div class="testimonial-list" >
                    <div id="testimonialWrap">
                        <div class="single-testimonial">
                            <figure>
                                <q>Goodfirms has played a pivotal role in elevating AgileTech Vietnam's visibility in the competitive digital services market. By featuring our company on their respected platform, Goodfirms has helped us reach a wider audience of potential clients who value quality and reliability. The detailed reviews and ratings on Goodfirms provide prospective clients with a transparent view of our capabilities and successes, fostering trust even before the first conversation. This increased exposure has not only brought us more business opportunities but also reinforced our reputation as a leading provider of innovative tech solutions. We appreciate the value Goodfirms adds to our marketing efforts and look forward to continuing our partnership.</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img alt="Nguyen Manh Thang" src="https://assets.goodfirms.co/static/ceo-agiletech-vietnam.jpg" loading="lazy" width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Nguyen Manh Thang</cite><cite class="company">CEO, AgileTech Vietnam</cite></p>
                                </div>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <figure>
                                <q>I’d say Goodfirms has been exceptional in bridging the gap between potential clients and companies like ours. Platforms like such add credibility to a business and provide assurance to the visitor (or a potential client) about the authenticity and capabilities of the service provider. Keep up the good work, guys!</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img alt="Assim Gupta" src="https://assets.goodfirms.co/static/ceo-closeloop-technologies.jpg" loading="lazy" width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Assim Gupta</cite><cite class="company">CEO, Closeloop Technologies</cite></p>
                                </div>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <figure>
                                <q>Goodfirms has been a great inbound lead source for Labrys. We are very happy with our decision to list on Goodfirms.</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img  alt="Lachlan Feeny" src="https://assets.goodfirms.co/static/ceo-labrys.jpg" loading="lazy" width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Lachlan Feeny</cite><cite class="company">CEO, Labrys</cite></p>
                                </div>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <figure>
                                <q>The Goodfirms platform provides us with a reputable space to showcase our services, expertise, and client testimonials, boosting our exposure to prospective clients. In addition, having a detailed portfolio and verified reviews on our profile helps build trust in our capabilities with potential customers even before they contact us.</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img  alt="Dror Har" src="https://assets.goodfirms.co/static/ceo-globaldev.jpg" loading="lazy"  width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Dror Har</cite><cite class="company">CEO, Globaldev</cite></p>
                                </div>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <figure>
                                <q>I believe Goodfirms has performed fairly well. We at TRIARE consider it to be among the leading platforms that feature global software development talent.</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img alt="Boris Abazher" src="https://assets.goodfirms.co/static/ceo-triare.jpg" loading="lazy" width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Boris Abazher</cite><cite class="company">CEO, TRIARE</cite></p>
                                </div>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <figure>
                                <q> Goodfirms provides a valuable channel for business to not only establish a positive image but also connect with potential clients and partners. It is always invaluable to have a reputable online presence to establish credibility.</q>
                                <div class="testimonial-author">
                                    <div class="testimonial-image">
                                        <img alt="Katya Vakulenko" src="https://assets.goodfirms.co/static/ceo-soup-agency.jpg" loading="lazy" width="48" height="48"/>
                                    </div>
                                    <p><cite class="author">Katya Vakulenko</cite><cite class="company">Founder & CEO, Soup Agency</cite></p>
                                </div>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('inline_js')
        const divWrapper = document.getElementById('testimonialWrap');
        const swipeDivs = document.querySelectorAll('.single-testimonial');
        const prevButton = document.getElementById('prev');
        const nextButton = document.getElementById('next');

        let currentIndex = 0;
        let divWidth = swipeDivs[0].offsetWidth + 20; // Get the width of a single div
        if ($(window).width() < 768){
            divWidth = swipeDivs[0].offsetWidth
        }
        $(window).resize(function () {
            divWidth = swipeDivs[0].offsetWidth + 20;
            if ($(window).width() < 768){
                divWidth = swipeDivs[0].offsetWidth
            }
            updateDivPosition();
        });
        function updateDivPosition() {
            divWrapper.style.transform = `translateX(-${currentIndex * divWidth}px)`;
        }
        nextButton.addEventListener('click', () => {
            showDivs = 2;
            if ($(window).width() < 768){
                showDivs = 1;
            }
            if (currentIndex < swipeDivs.length - showDivs) { // Adjusted for showing 2 divs
                currentIndex++;
                updateDivPosition();
                screenBasedIndex = 4;
                if ($(window).width() < 768){
                    screenBasedIndex = 5;
                }

                if(currentIndex === screenBasedIndex)
                    $('button#next').prop('disabled', true);
                else
                    $('button#prev').prop('disabled', false);
            }
            else{
                $('button#next').prop('disabled', true);
            }
        });
        prevButton.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateDivPosition();
                if(currentIndex === 0)
                    $('button#prev').prop('disabled', true);
                else
                    $('button#next').prop('disabled', false);
            }
            else{
                $('button#prev').prop('disabled', true);
            }
        });
    @endpush
@endsection
