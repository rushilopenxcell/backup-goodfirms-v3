@section('map')
    <section class="world-services">
        <div class="container">
            <div class="world-map-header">
                <h2>Browse services from around the world</h2>
                <p class="shortlist-text">Explore location specific services wherever you are.</p>
            </div>
            <div class="map-section-wrapper">
                <div class="map-section">
                <picture>
                    <source srcset="{{url('/static/img/home/worldmap-large-webp.webp')}}" type="image/webp">
                    <source srcset="{{url('/static/img/home/worldmap-large.jpg')}}" type="image/jpeg">
                    <source media="(min-width:1025px)" srcset="{{url('/static/img/home/worldmap-large-webp.webp')}}" type="image/webp">
                    <source media="(min-width:1025px)" srcset="{{url('/static/img/home/worldmap-large.jpg')}}" type="image/jpeg">
                    <source media="(min-width:768px)" srcset="{{url('/static/img/home/worldmap-tablet-webp.webp')}}" type="image/webp">
                    <source media="(min-width:768px)" srcset="{{url('/static/img/home/worldmap-tablet.jpg')}}" type="image/jpeg">
                    <img src="{{url('/static/img/home/worldmap-large.jpg')}}" alt="Browse services from around the world" style="width:auto;">
                </picture>
                <button type="button" value="India" id="in-country" class="custom_tooltip point map-point india"  data-content="<i>India</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="Untied States" id="us-country" class="custom_tooltip point map-point us open"  data-content="<i>Untied States</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"><div class="custom_tooltip__container "><i>United States</i></div></span></button>
                <button type="button" value="United Kingdom" id="uk-country" class="custom_tooltip point map-point uk"  data-content="<i>United Kingdom</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="Australia" id="au-country" class="custom_tooltip point map-point australia"  data-content="<i>Australia</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="Canada" id="ca-country" class="custom_tooltip point map-point canada"  data-content="<i>Canada</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="UAE" id="ae-country" class="custom_tooltip point map-point uae"  data-content="<i>UAE</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
{{--                <button type="button" value="Singapore" class="custom_tooltip point map-point singapore"  data-content="<i>Singapore</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>--}}
                <button type="button" value="Germany" id="de-country" class="custom_tooltip point map-point germany"  data-content="<i>Germany</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="Saudi Arabia" id="sa-country" class="custom_tooltip point map-point saudi-arabia"  data-content="<i>Saudi Arabia</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="Egypt" id="eg-country" class="custom_tooltip point map-point egypt"  data-content="<i>Egypt</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
                <button type="button" value="France" id="fr-country" class="custom_tooltip point map-point france"  data-content="<i>France</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>
{{--                <button type="button" value="South Africa" class="custom_tooltip point map-point south-africa"  data-content="<i>South Africa</i>" data-tooltip-position=".icon-wrapper"><span class="icon-wrapper"></span></button>--}}
            </div>
                <div class="category-by-country us-country open" dataID="us-country">
                    <div class="country-header">
                        <h3>Untied States</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/platform/app-development">App Developers</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/languages/top-software-development-companies">Software Developers</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/cms/top-website-development-companies">Web Developers</a></li>
                        <li><a class="c-eco" href="https://www.goodfirms.co/ecommerce-development-companies">eCommerce Developers</a></li>
                        <li><a class="c-blo" href="https://www.goodfirms.co/directory/services/list-blockchain-technology-companies">Blockchain Developers</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/platforms/top-web-design-companies">Web Designers</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/marketing-services/top-digital-marketing-companies">Digital Marketing</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies">SEO Experts</a></li>
                        <li><a class="c-ai" href="https://www.goodfirms.co/artificial-intelligence">AI Developers</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality">AR/VR Developers</a></li>
                    </ul>
                </div>

                <div class="category-by-country in-country hide" dataID="in-country">
                    <div class="country-header">
                        <h3>India</h3><a href="http://goodfirms.local/directories">Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/in">App Developers</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/in">Software Developers</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/in">Web Developers</a></li>
                        <li><a class="c-eco" href="https://www.goodfirms.co/ecommerce-development-companies/in">eCommerce Developers</a></li>
                        <li><a class="c-blo" href="https://www.goodfirms.co/directory/country/list-blockchain-technology-companies/india">Blockchain Developers</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/in">Web Designers</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/in">Digital Marketing</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/india">SEO Experts</a></li>
                        <li><a class="c-ai" href="https://www.goodfirms.co/artificial-intelligence/india">AI Developers</a></li>
                        <li><a class="c-big" href="https://www.goodfirms.co/big-data-analytics/india">Big Data Developers</a></li>
                    </ul>
                </div>

                <div class="category-by-country uk-country hide" dataID="uk-country">
                    <div class="country-header">
                        <h3>United Kingdom</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/gb">App Developers</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/gb">Web Designers</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/gb">Web Developers</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/gb">Software Developers</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/gb">Digital Marketing</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/uk">SEO Specialist</a></li>
                        <li><a class="c-blo" href="https://www.goodfirms.co/directory/country/list-blockchain-technology-companies/uk">Blockchain Developers</a></li>
                        <li><a class="c-ai" href="https://www.goodfirms.co/artificial-intelligence/uk">Artificial Intelligence</a></li>
                        <li><a class="c-gam" href="https://www.goodfirms.co/game-development-companies/uk">Game Developers</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/uk">AR/VR Developers</a></li>
                    </ul>
                </div>
                <div class="category-by-country au-country hide" dataID="au-country">
                    <div class="country-header">
                        <h3>Australia</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/au">App Developers</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/au">Web Developers</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/au">Web Designers</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/au">Software Developers</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/australia">SEO Experts</a></li>
                        <li><a class="c-dig" ref="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/au">Digital Marketing</a></li>
                        <li><a class="c-adv" href="https://www.goodfirms.co/advertising-companies/australia">Advertising</a></li>
                        <li><a class="c-dev" href="https://www.goodfirms.co/devops-companies/australia">Devops Developers</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/australia">AR/VR Developers</a></li>
                        <li><a class="c-it" href="https://www.goodfirms.co/it-services/australia">IT Services</a></li>
                    </ul>
                </div>
                <div class="category-by-country ca-country hide" dataID="ca-country">
                    <div class="country-header">
                        <h3>Canada</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/ca">App Developers</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/ca">Web Designers</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/ca">Web Developers</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/ca">Software Developers</a></li>
                        <li><a class="c-blo" href="https://www.goodfirms.co/directory/country/list-blockchain-technology-companies/canada">Blockchain Developers</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/canada">SEO Specialist</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/ca">Digital Marketing</a></li>
                        <li><a class="c-ai" href="https://www.goodfirms.co/artificial-intelligence/canada">AI Developers</a></li>
                        <li><a class="c-dev" href="https://www.goodfirms.co/devops-companies/canada">Devops Developers</a></li>
                        <li><a class="c-clo" href="https://www.goodfirms.co/cloud-computing-companies/canada">Cloud Computing</a></li>
                    </ul>
                </div>
                <div class="category-by-country ae-country hide" dataID="ae-country">
                    <div class="country-header">
                        <h3>UAE</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/ae">Mobile App Development</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/ae">Software Development</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/ae">Web Design</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/ae">Web Development</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/uae">SEO Specialist</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/ae">Digital Marketing</a></li>
                        <li><a class="c-ai" href="https://www.goodfirms.co/artificial-intelligence/uae">Artificial Intelligence</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/uae">AR & VR Development</a></li>
                        <li><a class="c-stest" href="https://www.goodfirms.co/software-testing-companies/uae">Software Testing</a></li>
                        <li><a class="c-iot" href="https://www.goodfirms.co/internet-of-things/uae">IoT Development</a></li>
                    </ul>
                </div>
                <div class="category-by-country de-country hide" dataID="de-country">
                    <div class="country-header">
                        <h3>Germany</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/de">App Development</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/de">Software Development</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/de">web Development</a></li>
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/de">web Design</a></li>
                        <li><a class="c-adv" href="https://www.goodfirms.co/advertising-companies/germany">Advertising</a></li>
                        <li><a class="c-dig" href="https://www.goodfirms.co/directory/country/top-digital-marketing-companies/de">Digital Marketing</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/germany">SEO</a></li>
                        <li><a class="c-stest" href="https://www.goodfirms.co/software-testing-companies/germany">Software Testing</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/germany">AR & VR Development</a></li>
                        <li><a class="c-big" href="https://www.goodfirms.co/big-data-analytics/germany">Big Data</a></li>
                    </ul>
                </div>
                <div class="category-by-country sa-country hide" dataID="sa-country">
                    <div class="country-header">
                        <h3>Saudi Arabia</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/saudi-arabia">App Development</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/saudi-arabia">Web Development</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/saudi-arabia">Software Development</a></li>
                        <li><a class="c-seo" href="https://www.goodfirms.co/seo-agencies/saudi-arabia">SEO</a></li>
                        <li><a class="c-adv" href="https://www.goodfirms.co/advertising-companies/saudi-arabia">Advertising</a></li>
                        <li><a class="c-clo" href="https://www.goodfirms.co/cloud-computing-companies/saudi-arabia">Cloud Computing</a></li>
                        <li><a class="c-sup" href="https://www.goodfirms.co/supply-chain-logistics-companies/saudi-arabia">Supply Chain & Logistics</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/saudi-arabia">AR & VR Development</a></li>
                        <li><a class="c-iot" href="https://www.goodfirms.co/internet-of-things/saudi-arabia">Internet of Things</a></li>
                        <li><a class="c-bpo" href="https://www.goodfirms.co/bpo/saudi-arabia">BPO Services</a></li>
                    </ul>
                </div>
                <div class="category-by-country fr-country hide" dataID="fr-country">
                    <div class="country-header">
                        <h3>France</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-des" href="https://www.goodfirms.co/directory/country/top-web-design-companies/fr">Web Design</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/fr">Web Development</a></li>
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/fr">Software development</a></li>
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/fr">Mobile App Development</a></li>
                        <li><a class="c-gam" href="https://www.goodfirms.co/game-development-companies/france">Game development</a></li>
                        <li><a class="c-it" href="https://www.goodfirms.co/it-services/france">IT Services</a></li>
                        <li><a class="c-bpo" href="https://www.goodfirms.co/bpo/france">BPO Services</a></li>
                        <li><a class="c-big" href="https://www.goodfirms.co/big-data-analytics/france">Big Data</a></li>
                        <li><a class="c-sup" href="https://www.goodfirms.co/supply-chain-logistics-companies/france">Supply Chain & Logistics</a></li>
                        <li><a class="c-tra" href="https://www.goodfirms.co/translation-services-companies/france">Translation services</a></li>
                    </ul>
                </div>
                <div class="category-by-country eg-country hide" dataID="eg-country">
                    <div class="country-header">
                        <h3>Egypt</h3><a href="http://goodfirms.local/directories" >Browse all</a>
                    </div>
                    <ul class="country-list">
                        <li><a class="c-sof" href="https://www.goodfirms.co/directory/country/top-software-development-companies/egypt">Software development</a></li>
                        <li><a class="c-web" href="https://www.goodfirms.co/directory/country/top-website-development-companies/egypt">Web Development</a></li>
                        <li><a class="c-app" href="https://www.goodfirms.co/directory/country/app-development/egypt">Mobile App Development</a></li>
                        <li><a class="c-aug" href="https://www.goodfirms.co/augmented-virtual-reality/egypt">AR & VR Development</a></li>
                        <li><a class="c-it" href="https://www.goodfirms.co/it-services/egypt">IT Service</a></li>
                        <li><a class="c-big" href="https://www.goodfirms.co/big-data-analytics/egypt">Big Data</a></li>
                        <li><a class="c-sup" href="https://www.goodfirms.co/supply-chain-logistics-companies/shipping/egypt">Supply Chain & Logistics</a></li>
                        <li><a class="c-gam" href="https://www.goodfirms.co/game-development-companies/egypt">Game Development</a></li>
                        <li><a class="c-tra" href="https://www.goodfirms.co/translation-services-companies/egypt">Translation services</a></li>
                        <li><a class="c-clo" href="https://www.goodfirms.co/cloud-computing-companies/egypt">Could Computing</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
