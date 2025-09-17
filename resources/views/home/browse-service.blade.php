@section('browseService')
    <section class="browse-all-services">
        <div class="container">
            <section class="browse-service-segment">
                <div class="service-segment-description">
                    <h2>Find development companies by category</h2>
                    <p>Browse top-rated companies in software, web development, design, and more.</p>
                    <a href="{{route('serviceDirectory')}}" class="view-all-services">Browse all services<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#3a7af3"></rect><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#3a7af3"></path></svg></a>
                </div>
                <div class="service-segment-listing">
                    <div class="service-segment-element software-development open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Software Development" src="" data-src="https://assets.goodfirms.co/static/img/h-software-development.svg" loading="lazy" class="lazy" width="20" height="19"/></span>Software Development</h3>
                        <ul class="navigation-links">
                            <li><a href="{{ url('directory/languages/top-software-development-companies') }}">Software Development Companies</a></li>
                            <li><a href="{{ url('companies/blockchain-development-services') }}">Blockchain Development Companies</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/java') }}">Java Developers</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/php') }}">PHP Development Companies</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/python') }}">Python Developers</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/reactjs') }}">ReactJS Development Companies</a></li>
                            <li><a href="{{ url('directory/languages/top-software-development-companies/angularjs') }}">AngularJS Developers</a></li>
                        </ul>
                    </div>
                    <div class="service-segment-element web-app-development open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Web & App Development" src="" data-src="https://assets.goodfirms.co/static/img/h-web-app-development.svg" loading="lazy" class="lazy" width="20" height="18"/></span>Web & App Development</h3>
                        <ul class="navigation-links">
                            <li><a href="{{url('directory/platform/app-development')}}">Mobile App Development Companies</a></li>
                            <li><a href="{{url('companies/web-development-agency')}}">Web Development Companies</a></li>
                            <li><a href="{{url('ecommerce-development-companies')}}">eCommerce Development Companies</a></li>
                            <li><a href="{{url('directory/platform/app-development/android')}}">Android App Developers</a></li>
                            <li><a href="{{url('directory/platform/app-development/iphone')}}">iPhone App Developers</a></li>
                            <li><a href="{{url('directory/frameworks/app-development/flutter')}}">Flutter Developers</a></li>
                            <li><a href="{{url('companies/web-development-agency/wordpress')}}">WordPress Developers</a></li>
                        </ul>
                    </div>
                    <div class="service-segment-element designing open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Design" src="" data-src="https://assets.goodfirms.co/static/img/h-design.svg" loading="lazy" class="lazy" width="20" height="20"/></span>Design</h3>
                        <ul class="navigation-links">
                            <li><a href="{{url('directory/platforms/top-web-design-companies')}}">Web Design Companies</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/graphic')}}">Graphic Designers</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/user-experience')}}">UX Designers</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/product')}}">Product Designers</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/logo')}}">Logo Designers</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/digital')}}">Digital Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/illustration')}}">Illustrators</a></li>
                        </ul>
                    </div>
                    <div class="service-segment-element marketing open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Marketing & Advertising" src="" data-src="https://assets.goodfirms.co/static/img/h-marketing-advertising.svg" loading="lazy" class="lazy" width="19" height="20"/></span>Marketing & Advertising</h3>
                        <ul class="navigation-links">
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies')}}">Digital Marketing Companies</a></li>
                            <li><a href="{{url('seo-agencies')}}">SEO Companies</a></li>
                            <li><a href="{{url('advertising-companies')}}">Advertising Agencies</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing')}}">Social Media Marketing Companies</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/content-marketing')}}">Content Marketing Agencies</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/advertising-ppc')}}">PPC Agencies</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/branding')}}">Branding Agencies</a></li>
                        </ul>
                    </div>
                    <div class="service-segment-element latest-tech open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Latest Tech" src="" data-src="https://assets.goodfirms.co/static/img/h-latest-tech.svg" loading="lazy" class="lazy" width="20" height="21"/></span>Latest Tech</h3>
                        <ul class="navigation-links">
                            <li><a href="{{url('artificial-intelligence')}}">AI Companies</a></li>
                            <li><a href="{{url('augmented-virtual-reality')}}">AR & Virtual Reality Companies</a></li>
                            <li><a href="{{url('internet-of-things')}}">IoT Companies</a></li>
                            <li><a href="{{url('bot-development')}}">Bot Development Companies</a></li>
                            <li><a href="{{url('devops-companies')}}">DevOps Companies</a></li>
                            <li><a href="{{url('progressive-web-app')}}">Progressive Web App</a></li>
                            <li><a href="{{url('robotic-process-automation')}}">Robotic Process Automation</a></li>
                        </ul>
                    </div>
                    <div class="service-segment-element business-it-service open">
                        <h3 class="segment-title"><span class="segment-img"><img alt="Business & IT Services" src="" data-src="https://assets.goodfirms.co/static/img/h-business-it-services.svg" loading="lazy" class="lazy" width="20" height="20"/></span>Business & IT Services</h3>
                        <ul class="navigation-links">
                            <li><a href="{{url('it-services')}}">IT Service Providers</a></li>
                            <li><a href="{{url('web-hosting-companies')}}">Web Hosting</a></li>
                            <li><a href="{{url('big-data-analytics')}}">Big Data Companies</a></li>
                            <li><a href="{{url('implementation-services')}}">Implementation Services</a></li>
                            <li><a href="{{url('cloud-computing-companies')}}">Cloud Computing Service Providers</a></li>
                            <li><a href="{{url('business-services')}}">Business Services</a></li>
                            <li><a href="{{url('bpo-services')}}">BPO Companies</a></li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </section>
@endsection
