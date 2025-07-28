@section('topCategories')
    <section id="blog-top-companies">
        <div class="container">
            <div class="top-companies-wrapper">
                <div class="top-companies-head">
                    <h2>Find services for all your business needs</h2>
                    <a href="{{ route('serviceDirectory') }}" class="view-all-services">Browse all services
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17">
                            <path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455l-1.941 1.942c-.229.229-.229.6 0 .828s.6.229.828 0l2.899-2.899c.229-.229.229-.6 0-.828z" fill="#ff7042" fill-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
                <ul class="top-companies-list">
                    <li>
                        <a href="{{ url('directory/platform/app-development') }}">Mobile App Development</a>
                    </li>
                    <li>
                        <a href="{{ url('directory/languages/top-software-development-companies') }}">Software Development</a>
                    </li>
                    <li>
                        <a href="{{url('companies/web-development-agency')}}">Web Development</a>
                    </li>
                    <li>
                        <a href="{{ url('ecommerce-development-companies') }}">E-commerce Development</a>
                    </li>
                    <li>
                        <a href="{{ url('directory/platforms/top-web-design-companies') }}">Web Designing (UI/UX)</a>
                    </li>
                    <li>
                        <a href="{{ url('companies/blockchain-development-services') }}">Blockchain Technology</a>
                    </li>
                    <li>
                        <a href="{{ url('directory/marketing-services/top-digital-marketing-companies') }}">Digital Marketing</a>
                    </li>
                    <li>
                        <a href="{{ url('seo-agencies') }}">SEO Services</a>
                    </li>
                    <li>
                        <a href="{{ url('big-data-analytics') }}">Big Data & BI</a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection
