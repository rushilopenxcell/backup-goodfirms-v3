@section('portfolios')
    <section id="portfolio" class="portfolio-wrapper">
        <div class="container">
            <h2>Clients & Portfolios<button type="button" class="collapse"></button></h2>
            <div class="key-client-list-section">
                <h4>Key Clients</h4>
                <ul><li>Google India</li><li>Motorola</li><li>Schlumberger</li><li>Unilever</li><li>American Express</li><li>UTV</li><li>Alorica</li><li>IKEA</li><li>Pedigree</li><li>Ajman Bank</li><li>University of Florida</li><li>Kotak Bank</li><li>PUMA</li></ul>
            </div>
            @if( isset( $companyPortfolios ) && !empty( $companyPortfolios ) )
                <div class="portfolio-list short">
                <div class="portfolio-preview">
                    <h3>Hubble - IOT App for Motorola</h3>
                    <button type="button" class="closePortfolio"></button>
                    <div class="portfolio-images-container">
                        <ul>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 1.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 2.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 3.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 4.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 5.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 6.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 7.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 8.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 9.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/M-screenshot 10.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/W-Screenshot 1.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/W-Screenshot 2.png"></li>
                            <li><img src="//assets.goodfirms.co/2813/img/11705/W-Screenshot 3.png"></li>
                        </ul>
                    </div>
                    <div class="portfolio-meta-container">
                        <div class="portfolio-meta">
                            <div class="portfolio-amount custom_tooltip" data-content="<i>Amount</i>" data-tooltip-position=".icon-wrapper">
                                <span class="icon-wrapper"></span>
                                <div class="meta-text">$100001 to $500000</div>
                            </div>
                            <div class="portfolio-timeline custom_tooltip" data-content="<i>Timeline</i>" data-tooltip-position=".icon-wrapper">
                                <span class="icon-wrapper"></span>
                                <div class="meta-text">34 weeks</div>
                            </div>
                            <div class="portfolio-industry custom_tooltip" data-content="<i>Industry</i>" data-tooltip-position=".icon-wrapper">
                                <span class="icon-wrapper"></span>
                                <div class="meta-text">Travel &amp; Lifestyle</div>
                            </div>
                        </div>
                        <div class="portfolio-summary">
                            <p><a href="https://www.openxcell.com/work/hubble-home" target="_blank"><strong>Hubble, the Motorola Monitor app</strong></a>, keeps you connected to your home, baby, and pets from everywhere. All you need to do is connect to your Motorola camera to see the live streaming video.</p>
                        </div>
                        <div class="portfolio-project-link">
                            <a href="https://apps.apple.com/us/app/hubble-for-motorola-monitors/id796352577" target="_blank" rel="nofollow" class="app-store-btn">
                                App Store
                            </a>
                            <a href="https://play.google.com/store/apps/details?id=com.blinkhd&amp;hl=en" target="_blank" rel="nofollow" class="play-store-btn">
                                Play Store
                            </a>
                            <a href="https://hubbleconnected.com/" target="_blank" rel="nofollow" class="web-app-btn">
                                Web App
                            </a>
                        </div>
                    </div>
                </div>
                <div class="portfolio-cards-section">
                    @foreach($companyPortfolios as $key => $portfolio)
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <img  alt="<?= $portfolio['title'] ?>"  src="<?= '//assets.goodfirms.co/'. $portfolio['company_profile_id'] . '/thumb/' . $portfolio['thumbnail'] ?>"  />
                                <div class="portfolio-image-overlay">
                                    <span>View Portfolio</span>
                                </div>
                            </div>
                            <div class="portfolio-meta-title"><?= $portfolio['title'] ?></div>
                            <div class="portfolio-images-card">

                                <ul>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 1.png"></li>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 2.png"></li>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 3.png"></li>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 4.png"></li>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 5.png"></li>
                                    <li><img src="//assets.goodfirms.co/2813/img/11704/W-Screenshot 6.png"></li>
                                </ul>
                            </div>
                            <div class="portfolio-meta-card">
                                <div class="portfolio-meta">
                                    <div class="portfolio-amount custom_tooltip" data-content="<i>Amount</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $portfolio['cost'] ?></div>
                                    </div>
                                    <div class="portfolio-timeline custom_tooltip" data-content="<i>Timeline</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $portfolio['time_line'] ?> weeks</div>
                                    </div>
                                    <div class="portfolio-industry custom_tooltip" data-content="<i>Industry</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $industries[ $portfolio['industry'] ] ?></div>
                                    </div>
                                </div>
                                <div class="portfolio-summary">
                                    <?= $portfolio['description'] ?>
                                </div>
                                <div class="portfolio-project-link">
                                    <?php
                                    $portfolioActionLinks = array_reverse( (array) json_decode( $portfolio['link'] ) );

                                    foreach( $portfolioActionLinks as $index => $actionLink ) {

                                    $linkClass = ( $index == 'Website' ) ? 'web-app-btn' : ( ( $index == 'Android' ) ? 'play-store-btn' : ( ( $index == 'iPhone' ) ? 'app-store-btn' : '' ) );
                                    $linkLabel = ( $index == 'Website' ) ? 'Web App' : ( ( $index == 'Android' ) ? 'Play Store' : ( ( $index == 'iPhone' ) ? 'App Store' : '' ) );

                                    if( !empty( $linkLabel ) ) {
                                    ?>
                                    <a href="<?= $actionLink ?>" target="_blank" rel="nofollow" class="<?= $linkClass ?>"><?= $linkLabel ?>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="show-all-portfolios">Show all portfolios</button>
                <button type="button" class="show-less-portfolios">Show less portfolios</button>
            </div>
            @endif

        </div>
    </section>
@endsection
