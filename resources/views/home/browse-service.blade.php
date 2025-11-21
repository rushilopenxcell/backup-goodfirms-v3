@section('browseService')
<section class="browse-all-services">
    <div class="container">
        <section class="browse-service-segment" aria-labelledby="main-category-heading" role="group">
            <div class="service-segment-description">
                <h2 id="main-category-heading">Choose the right development partner for your project</h2>
                <p>Find verified firms specializing in software, web development, UI/UX, mobile apps, and other key services.</p>
            </div>
            <div class="service-segment-listing">
                <section class="service-segment-element mobile-app-development" aria-labelledby="mobile-app-heading">
                    <h3 class="segment-title" id="mobile-app-heading">
                        <img alt="Mobile App Development" src="https://assets.goodfirms.co/static/mobile-app-development-icon.svg" loading="lazy" width="39" height="45"/>
                        <a href="{{url('directory/platform/app-development')}}" title="Explore Mobile App Development Services">Mobile App Development</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="mobile-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="mobile-services">
                            <li><a href="{{url('directory/platform/app-development/iphone')}}" title="iPhone App Development">iPhone</a></li>
                            <li><a href="{{url('directory/platform/app-development/android')}}" title="Android App Development">Android</a></li>
                            <li><a href="{{url('directory/frameworks/app-development/flutter')}}" title="Flutter App Development">Flutter</a></li>
                            <li><a href="{{url('directory/frameworks/app-development/react-native')}}" title="React Native App Development">React Native</a></li>
                            <li><a href="{{url('directory/platform/app-development/hybrid')}}" title="Hybrid App Development">Hybrid</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="mobile-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="mobile-location">
                            <li><a href="{{url('directory/country/app-development/us')}}" title="Mobile App Development Companies in the USA">USA</a></li>
                            <li><a href="{{url('directory/country/app-development/gb')}}" title="Mobile App Development Companies in the UK">UK</a></li>
                            <li><a href="{{url('directory/country/app-development/in')}}" title="Mobile App Development Companies in India">India</a></li>
                            <li><a href="{{url('directory/country/app-development/ca')}}" title="Mobile App Development Companies in Canada">Canada</a></li>
                            <li><a href="{{url('directory/country/app-development/au')}}" title="Mobile App Development Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('directory/platform/app-development')}}" title="Explore Mobile App Development Services">23,000+ Companies</a>
                </section>
                <section class="service-segment-element software-development" aria-labelledby="software-dev-heading">
                    <h3 class="segment-title" id="software-dev-heading">
                        <img alt="Software Development" src="https://assets.goodfirms.co/static/software-development-icon.svg" loading="lazy" width="48" height="45"/>
                        <a href="{{ url('directory/languages/top-software-development-companies') }}" title="Top Software Development Companies">Software Development</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="software-dev-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="software-dev-services">
                            <li><a href="{{ url('directory/languages/top-software-development-companies/python') }}" title="Python Development Companies">Python</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/reactjs') }}" title="ReactJS Development Companies">ReactJS</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/angularjs') }}" title="AngularJS Development Companies">AngularJS</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/java') }}"  title="Java Development Companies">Java</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/php') }}" title="PHP Development Companies">PHP</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="software-dev-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="software-dev-location">
                            <li><a href="{{ url('directory/country/top-software-development-companies/us') }}" title="Software Development Companies in the USA">USA</a></li>
                            <li><a href="{{ url('directory/country/top-software-development-companies/in') }}" title="Software Development Companies in India">India</a></li>
                            <li><a href="{{ url('directory/country/top-software-development-companies/gb') }}" title="Software Development Companies in the UK">UK</a></li>
                            <li><a href="{{ url('directory/country/top-software-development-companies/ca') }}" title="Software Development Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('directory/country/top-software-development-companies/au') }}" title="Software Development Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{ url('directory/languages/top-software-development-companies') }}" title="Top Software Development Companies">20,000+ Companies</a>
                </section>
                <section class="service-segment-element web-development open" aria-labelledby="web-dev-heading">
                    <h3 class="segment-title" id="web-dev-heading">
                        <img alt="Web Development" src="https://assets.goodfirms.co/static/web-development-icon.svg" loading="lazy" width="48" height="45"/>
                        <a href="{{url('companies/web-development-agency')}}" title="Top Web Development Agencies">Web Development</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="web-dev-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="web-dev-services">
                            <li><a href="{{url('companies/web-development-agency/wordpress')}}" title="WordPress Development Companies">WordPress</a></li>
                            <li><a href="{{ url('companies/web-development-agency/asp-net') }}" title="ASP.NET Development Companies">ASP.NET</a></li>
                            <li><a href="{{ url('companies/web-development-agency/vuejs') }}" title="VueJS Development Companies">VueJS</a></li>
                            <li><a href="{{url('directory/frameworks/top-software-development-companies/laravel')}}" title="Laravel Development Companies">Laravel</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/node-js') }}" title="Node.js Development Companies">Node.js</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="web-dev-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="web-dev-location">
                            <li><a href="{{ url('companies/web-development-agency/us') }}" title="Web Development Companies in the USA">USA</a></li>
                            <li><a href="{{ url('companies/web-development-agency/in') }}" title="Web Development Companies in India">India</a></li>
                            <li><a href="{{ url('companies/web-development-agency/gb') }}" title="Web Development Companies in the UK">UK</a></li>
                            <li><a href="{{ url('companies/web-development-agency/ca') }}" title="Web Development Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('companies/web-development-agency/au') }}" title="Web Development Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('companies/web-development-agency')}}" title="Top Web Development Agencies">35,000+ Companies</a>
                </section>
                <section class="service-segment-element designing open" aria-labelledby="web-design-heading">
                    <h3 class="segment-title" id="web-design-heading">
                        <img alt="Web Design" src="https://assets.goodfirms.co/static/web-design-icon.svg" loading="lazy" width="45" height="45"/>
                        <a href="{{url('directory/platforms/top-web-design-companies')}}" title="Top Web Design Companies">Web Design</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="web-design-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="web-design-services">
                            <li><a href="{{url('directory/services/top-web-design-companies/graphic')}}" title="Graphic Web Design Services">Graphic</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/user-experience')}}" title="User Experience (UX) Design Services">UX</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/product')}}" title="Product Design Services">Product</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/logo')}}" title="Logo Design Services">Logo</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/digital')}}" title="Digital Design Services">Digital</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="web-design-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="web-design-location">
                            <li><a href="{{ url('directory/country/top-web-design-companies/us') }}" title="Web Design Companies in the USA">USA</a></li>
                            <li><a href="{{ url('directory/country/top-web-design-companies/in') }}" title="Web Design Companies in India">India</a></li>
                            <li><a href="{{ url('directory/country/top-web-design-companies/gb') }}" title="Web Design Companies in the UK">UK</a></li>
                            <li><a href="{{ url('directory/country/top-web-design-companies/ca') }}" title="Web Design Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('directory/country/top-web-design-companies/au') }}" title="Web Design Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('directory/platforms/top-web-design-companies')}}" title="Top Web Design Companies">31,000+ Companies</a>
                </section>
                <section class="service-segment-element designing open" aria-labelledby="ecommerce-heading">
                    <h3 class="segment-title" id="ecommerce-heading">
                        <img alt="eCommerce Development" src="https://assets.goodfirms.co/static/ecommerce-development-icon.svg" loading="lazy" width="45" height="45"/>
                        <a href="{{url('ecommerce-development-companies')}}" title="eCommerce Development Companies">eCommerce Development</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="ecommerce-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="ecommerce-services">
                            <li><a href="{{url('ecommerce-development-companies/shopify')}}" title="Shopify Development Companies">Shopify</a></li>
                            <li><a href="{{url('ecommerce-development-companies/magento')}}" title="Magento Development Companies">Magento</a></li>
                            <li><a href="{{url('ecommerce-development-companies/woocommerce')}}" title="WooCommerce Development Companies">WooCommerce</a></li>
                            <li><a href="{{url('ecommerce-development-companies/bigcommerce')}}" title="BigCommerce Development Companies">BigCommerce</a></li>
                            <li><a href="{{url('ecommerce-development-companies/volusion')}}" title="Volusion Development Companies">Volusion</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="ecommerce-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="ecommerce-location">
                            <li><a href="{{ url('ecommerce-development-companies/us') }}" title="eCommerce Development Companies in the USA">USA</a></li>
                            <li><a href="{{ url('ecommerce-development-companies/in') }}" title="eCommerce Development Companies in India">India</a></li>
                            <li><a href="{{ url('ecommerce-development-companies/gb') }}" title="eCommerce Development Companies in the UK">UK</a></li>
                            <li><a href="{{ url('ecommerce-development-companies/ca') }}" title="eCommerce Development Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('ecommerce-development-companies/au') }}" title="eCommerce Development Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('ecommerce-development-companies')}}" title="eCommerce Development Companies">15,000+ Companies</a>
                </section>
                <section class="service-segment-element marketing open" aria-labelledby="digital-marketing-heading">
                    <h3 class="segment-title" id="digital-marketing-heading">
                        <img alt="Digital Marketing" src="https://assets.goodfirms.co/static/digital-marketing-icon.svg" loading="lazy" width="41" height="45"/>
                        <a href="{{url('directory/marketing-services/top-digital-marketing-companies')}}" title="Top Digital Marketing Companies">Digital Marketing</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="marketing-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="marketing-services">
                            <li><a href="{{url('seo-agencies')}}" title="SEO Agencies">SEO</a></li>
                            <li><a href="{{url('advertising-companies')}}" title="Advertising Companies">Advertising</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing')}}" title="Social Media Marketing Companies">SMM</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/content-marketing')}}" title="Content Marketing Companies">Content Marketing</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/advertising-ppc')}}" title="PPC Advertising Companies">PPC</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="marketing-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="marketing-location">
                            <li><a href="{{ url('directory/country/top-digital-marketing-companies/us') }}" title="Digital Marketing Companies in the USA">USA</a></li>
                            <li><a href="{{ url('directory/country/top-digital-marketing-companies/in') }}" title="Digital Marketing Companies in India">India</a></li>
                            <li><a href="{{ url('directory/country/top-digital-marketing-companies/gb') }}" title="Digital Marketing Companies in the UK">UK</a></li>
                            <li><a href="{{ url('directory/country/top-digital-marketing-companies/ca') }}" title="Digital Marketing Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('directory/country/top-digital-marketing-companies/au') }}" title="Digital Marketing Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('directory/marketing-services/top-digital-marketing-companies')}}" title="Top Digital Marketing Companies">35,000+ Companies</a>
                </section>
                <section class="service-segment-element latest-tech open" aria-labelledby="ai-dev-heading">
                    <h3 class="segment-title" id="ai-dev-heading">
                        <img alt="AI Development" src="https://assets.goodfirms.co/static/ai-development-icon.svg" loading="lazy" width="38" height="45"/>
                        <a href="{{url('artificial-intelligence')}}" title="AI Development Companies">AI Development</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="ai-dev-services">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="ai-dev-services">
                            <li><a href="{{url('artificial-intelligence/large-language-model-development')}}" title="LLM Development Companies">LLM</a></li>
                            <li><a href="{{url('artificial-intelligence/deep-learning')}}" title="Deep Learning Companies">Deep Learning</a></li>
                            <li><a href="{{url('artificial-intelligence/machine-learning')}}" title="Machine Learning Companies">Machine Learning</a></li>
                            <li><a href="{{url('artificial-intelligence/chatgpt-development')}}" title="ChatGPT Development Companies">ChatGPT</a></li>
                            <li><a href="{{url('artificial-intelligence/generative-ai')}}" title="Generative AI Companies">Generative AI</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="ai-dev-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="ai-dev-location">
                            <li><a href="{{ url('artificial-intelligence/usa') }}" title="AI Development Companies in the USA">USA</a></li>
                            <li><a href="{{ url('artificial-intelligence/india') }}" title="AI Development Companies in Israel">Israel</a></li>
                            <li><a href="{{ url('artificial-intelligence/uk') }}" title="AI Development Companies in the UK">UK</a></li>
                            <li><a href="{{ url('artificial-intelligence/canada') }}" title="AI Development Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('artificial-intelligence/australia') }}" title="AI Development Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('artificial-intelligence')}}" title="AI Development Companies">6,500+ Companies</a>
                </section>
                <section class="service-segment-element business-it-service open" aria-labelledby="it-services-heading">
                    <h3 class="segment-title" id="it-services-heading">
                        <img alt="IT Services" src="https://assets.goodfirms.co/static/it-services-icon.svg" loading="lazy" width="45" height="45"/>
                        <a href="{{url('it-services')}}" title="IT Services Companies">IT Services</a>
                    </h3>
                    <div class="segment-links-division">
                        <h4 id="it-services-categories">Services</h4>
                        <ul class="segment-links" role="list" aria-labelledby="it-services-categories">
                            <li><a href="{{url('it-services/cyber-security')}}" title="Cyber Security Services">CyberSecurity</a></li>
                            <li><a href="{{url('it-services/it-consulting')}}" title="IT Consulting Services">IT Consulting</a></li>
                            <li><a href="{{url('it-services/outsourcing-companies')}}" title="IT Outsourcing Companies">Outsourcing</a></li>
                            <li><a href="{{url('cloud-computing-companies')}}" title="Cloud Computing Service Providers">Cloud Computing</a></li>
                            <li><a href="{{url('business-services')}}" title="Business Services Companies">Business Services</a></li>
                            <li><a href="{{url('bpo-services')}}" title="BPO Companies">BPO</a></li>
                        </ul>
                    </div>
                    <div class="segment-links-division">
                        <h4 id="it-services-location">Locations</h4>
                        <ul class="segment-links" role="list" aria-labelledby="it-services-location">
                            <li><a href="{{ url('it-services/usa') }}" title="IT Services Companies in the USA">USA</a></li>
                            <li><a href="{{ url('it-services/india') }}" title="IT Services Companies in India">India</a></li>
                            <li><a href="{{ url('it-services/uk') }}" title="IT Services Companies in the UK">UK</a></li>
                            <li><a href="{{ url('it-services/canada') }}" title="IT Services Companies in Canada">Canada</a></li>
                            <li><a href="{{ url('it-services/australia') }}" title="IT Services Companies in Australia">Australia</a></li>
                        </ul>
                    </div>
                    <a class="segment-company-count" href="{{url('it-services')}}" title="IT Services Companies">14,500+ Companies</a>
                </section>
            </div>
            <a href="{{route('serviceDirectory')}}" class="view-all-services link-button" title="Explore all services">Explore all services</a>
        </section>
    </div>
</section>
@endsection
