@section('testimonial')
    <section class="testimonial-wrapper">
        <div class="container">
            <div class="testimonial-container">
                <div class="testimonial-control">
                    <div class="testimonial-head">
                        <h2>Users call us Responsible…</h2>
                        <p class="gray">Here are a few testimonials to why we are the most admired B2B marketplace.</p>
                    </div>
                    <div id="controls">
                        <button type="button" disabled="disabled" id="prev" aria-label="Previous testimonial"></button><button type="button" id="next" aria-label="Next testimonial"></button>
                    </div>
                </div>
                <div class="testimonial-list" >
                    <div id="testimonialWrap">
                        <div class="single-testimonial">
                            <div class="testimonial-image">
                                <img property="image" alt="Ran Blayer" src="" data-src="https://assets.goodfirms.co/static/img/ran-blayer.png"
                                     loading="lazy" class="lazy" width="348" height="208"/>
                            </div>
                            <figure>
                                <q>
                                    GoodFirms is a great place mainly for agencies to find authentic client reviews and business partners, get targeted traffic and approaches from clients, and support their reputations.
                                </q>
                                <p>
                                    <cite class="author">Ran Blayer</cite><cite class="company">CEO, Percepto</cite>
                                </p>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <div class="testimonial-image">
                                <img property="image" alt="Katya Vakulenko" src="" data-src="https://assets.goodfirms.co/static/img/katya-vakulenko.png"
                                     loading="lazy" class="lazy" width="348" height="208"/>
                            </div>
                            <figure>
                                <q>
                                    GoodFirms provides a valuable channel for business to not only establish a positive image but also connect with potential clients and partners. It is always invaluable to have a reputable online presence to establish credibility.
                                </q>
                                <p>
                                    <cite class="author">Katya Vakulenko</cite><cite class="company">Founder & CEO, Soup Agency</cite>
                                </p>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <div class="testimonial-image">
                                <img property="image" alt="Yashu Kapila" src="" data-src="https://assets.goodfirms.co/static/img/yashu-kapila.png"
                                     loading="lazy" class="lazy" width="348" height="208"/>
                            </div>
                            <figure>
                                <q>
                                    I think GoodFirms has always been a source of trust for any person or organization Fortunately, GoodFirms has always been there to recognize all those efforts and help us take to the masses, bringing us exposure in terms of better business opportunities.
                                </q>
                                <p>
                                    <cite class="author">Yashu Kapila</cite><cite class="company">CEO Bugraptors</cite>
                                </p>
                            </figure>
                        </div>
                        <div class="single-testimonial">
                            <div class="testimonial-image">
                                <img property="image" alt="Michael Atkinson" src="" data-src="https://assets.goodfirms.co/static/img/michael-atkinson.png"
                                     loading="lazy" class="lazy" width="348" height="208"/>
                            </div>
                            <figure>
                                <q>
                                    GoodFirms has been instrumental in helping us clarify our offerings, unique selling propositions, corporate culture, and success stories. The leading IT Review and Rating agency has given our potential prospects a viable platform to connect with us quickly and easily.
                                </q>
                                <p>
                                    <cite class="author">Michael Atkinson</cite><cite class="company">AVP, Aspired</cite>
                                </p>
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

            if (currentIndex < swipeDivs.length - 2) { // Adjusted for showing 2 divs
                currentIndex++;
                updateDivPosition();
                if(currentIndex === 2)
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
