@section('service-menu')
    <div class="allMenu ">
        <ul class="left-submenu category-menu-list" id="service-category-menu">
            <li class="category-menu">
                <button type="button" name="Development" class="service-title">Development</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('directory/platform/app-development')}}">Mobile App Development</a></li>
                        <li><a href="{{url('directory/languages/top-software-development-companies')}}">Software Development</a></li>
                        <li><a href="{{url('directory/cms/top-website-development-companies')}}">Web Development</a></li>
                        <li><a href="{{url('ecommerce-development-companies')}}">E-commerce Development</a></li>
                        <li><a href="{{url('directory/services/list-blockchain-technology-companies')}}">Blockchain Technology</a></li>
                        <li><a href="{{url('directory/platform/app-development')}}">Mobile App Development</a></li>
                        <li><a href="{{url('directory/languages/top-software-development-companies')}}">Software Development</a></li>
                        <li><a href="{{url('directory/cms/top-website-development-companies')}}">Web Development</a></li>
                        <li><a href="{{url('ecommerce-development-companies')}}">E-commerce Development</a></li>
                        <li><a href="{{url('directory/services/list-blockchain-technology-companies')}}">Blockchain Technology</a></li>
                    </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Designing" class="service-title">Designing</button>
                <div class="mega-sub-menu">
                        <ul>
                            <li><a href="{{url('directory/platforms/top-web-design-companies')}}">Web Designing (UI/UX)</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/graphic')}}">Graphic Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/product')}}">Product Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/logo')}}">Logo Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/packaging')}}">Packaging Design</a></li>
                            <li><a href="{{url('directory/platforms/top-web-design-companies')}}">Web Designing (UI/UX)</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/graphic')}}">Graphic Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/product')}}">Product Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/logo')}}">Logo Design</a></li>
                            <li><a href="{{url('directory/services/top-web-design-companies/packaging')}}">Packaging Design</a></li>
                        </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Marketing & Advertising" class="service-title">Marketing & Advertising</button>
                <div class="mega-sub-menu">
                        <ul>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies')}}">Digital Marketing</a></li>
                            <li><a href="{{url('seo-agencies')}}">SEO Services</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/advertising-ppc')}}">Advertising</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing')}}">Social Media Marketing</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/content-marketing')}}">Content Marketing</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies')}}">Digital Marketing</a></li>
                            <li><a href="{{url('seo-agencies')}}">SEO Services</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/advertising-ppc')}}">Advertising</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing')}}">Social Media Marketing</a></li>
                            <li><a href="{{url('directory/marketing-services/top-digital-marketing-companies/content-marketing')}}">Content Marketing</a></li>
                        </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="IT Services" class="service-title">IT Services</button>
                <div class="mega-sub-menu">
                        <ul>
                            <li><a href="{{url('it-services')}}">IT Services</a></li>
                            <li><a href="{{url('it-services/it-consulting')}}">IT Consulting</a></li>
                            <li><a href="{{url('big-data-analytics')}}">Big Data &amp; BI</a></li>
                            <li><a href="{{url('implementation-services')}}">Implementation Services</a></li>
                            <li><a href="{{url('cloud-computing-companies')}}">Cloud Computing Services</a></li>
                        </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Latest Tech" class="service-title">Latest Tech</button>
                <div class="mega-sub-menu">
                        <ul>
                            <li><a href="{{url('augmented-virtual-reality')}}">AR &amp; VR Development</a></li>
                            <li><a href="{{url('internet-of-things')}}">IoT Development</a></li>
                            <li><a href="{{url('robotic-process-automation')}}">Robotic Process Automation</a></li>
                            <li><a href="{{url('artificial-intelligence')}}">Artificial Intelligence</a></li>
                            <li><a href="{{url('bot-development')}}">Bot Development</a></li>
                        </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Business Services" class="service-title">Business Services</button>
                <div class="mega-sub-menu">
                        <ul>
                            <li><a href="{{url('business-services')}}">Business Services</a></li>
                            <li><a href="{{url('animation-multimedia')}}">Animation &amp; Multimedia</a></li>
                            <li><a href="{{url('bpo')}}">BPO Services</a></li>
                            <li><a href="{{url('admin')}}">Admin Services</a></li>
                            <li><a href="{{url('translation-services-companies')}}">Translation Services</a></li>
                        </ul>
                </div>
            </li>

            <li class="menu-browse-all category-menu">
                <a href="{{route('serviceDirectory')}}" class="browse-all-menu-link">Browse all categories</a>
            </li>
        </ul>
    </div>
@endsection
