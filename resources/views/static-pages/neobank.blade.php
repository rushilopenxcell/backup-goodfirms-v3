@extends('layouts.default')
@section('css')
    <link rel="stylesheet" href="{{ url('static/css/neo.css') }}?v={{filemtime('static/css/neo.css')}}">
@endsection
@section('content')
    <main class="goodfirms-sponsorship">
        <section class="banner">
            <div class="container">
                <div class="headline-wrapper">
                    <div class="headline-overview">
                        <div class="headline-head">
                            <h1 class="header-main-title" title="Neobank">Neobank Development <span>Complete Vendor Recipe</span></h1>
                            <div class="sponsorship-information">
                                <p>Bring structure and clarity to your neobank development decisions. Explore organized vendor categories, credible market insights, and real-world evaluations on Goodfirms. We help your businesses navigate complexity, assess options objectively, and move forward with the right development partners.</p>
                            </div>
                        </div>
                        <div class="banner-button">
                            {{-- <a id="types-of-profiles" href="javascript:;" class="link-button primary-link ">Browse Recipe Categories <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="none"><path fill="#171923" d="M2.502 0h5.823c.424 0 .774.317.826.728l.006.104v5.823A.832.832 0 0 1 7.5 6.76l-.007-.105V2.757L1.42 8.83A.832.832 0 0 1 .244 7.653l5.988-5.989h-3.73a.832.832 0 1 1 0-1.664"/></svg></a> --}}
                            <a data-event="schedule_call_sponsors_page" href="{{route('help-center')}}" target="_blank" title="Get Personalized Stack" class="link-button white-link trackProClick get-personalized-tracking">Get Personalized Stack</a>
                        </div>
                    </div>
                    <div class="headline-brand">
                        <div class="brand-logos">
                            <p>We are trusted by businesses worldwide</p>
                            <ul>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:v="https://vecta.io/nano" width="119" height="31" fill="none">
                                        <g clip-path="url(#A)" fill="#fff">
                                            <path d="M79.314 6.266c-2.045 0-3.622.729-5.085 2.25V6.621h-4.016v18.648h4.321V14.453c0-2.476 1.474-4.042 3.712-4.042.407 0 .763.05 1.017.1l2.999-3.942c-1.169-.202-2.185-.303-2.948-.303zm37.264.354h-4.983l-4.6 6.083-4.601-6.084h-4.982l7.029 9.397-7.029 9.252h5.084l4.473-5.9 4.474 5.9h5.135l-7.077-9.237 7.077-9.411zM25.833 2.426c-1.474 1.971-1.831 2.628-3.254 2.628H1.328v25.269h8.338c1.881 0 3.711-.91 4.88-2.426 1.526-2.021 1.728-2.628 3.203-2.628H39.05V0h-8.389a6.06 6.06 0 0 0-4.83 2.426h.001zm6.608 16.324h-8.897c-1.932 0-3.711.808-4.88 2.375-1.526 2.022-1.831 2.629-3.254 2.629H7.886v-12.13h8.897c1.931 0 3.711-.91 4.88-2.426 1.526-1.971 1.932-2.577 3.304-2.577h7.474V18.75zm31.926-6.216c1.882-1.061 3.203-2.932 3.203-5.408C67.57 3.487 64.774 0 60.707 0H48.506v25.269h12.201c4.422 0 7.473-3.134 7.473-7.076 0-2.324-1.067-4.347-3.813-5.66zm-11.54-8.592h7.524c1.881 0 2.999 1.769 2.999 3.335 0 1.921-1.677 3.234-3.253 3.234h-7.27v-6.57zm7.27 17.385h-7.27v-6.874h7.524c1.932 0 3.508 1.668 3.508 3.387 0 1.92-1.982 3.487-3.762 3.487zm32.999-1.617c-.712 1.113-2.085 1.769-3.61 1.769-2.388 0-4.371-1.617-4.371-4.093h12.913c.204-.758.254-1.111.254-1.769 0-5.66-3.508-9.552-8.794-9.552-5.186 0-8.846 3.69-8.846 9.703 0 5.863 3.507 9.653 8.947 9.653 3.813 0 7.168-1.87 8.134-5.711h-4.626zm-3.61-9.703c2.39 0 4.221 1.516 4.169 3.79h-8.49c0-2.223 1.933-3.79 4.321-3.79z"/>
                                        </g>
                                        <defs>
                                            <clipPath id="A">
                                                <path fill="#fff" d="M0 0h118.258v30.323H0z"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="139" height="32" fill="none"><g fill="#fff" clip-path="url(#a)"><path d="M16 0C7.192 0 .024 7.138 0 15.94v.072C0 24.838 7.192 32 16 32c8.833 0 16-7.186 16-15.988C32 7.162 24.833 0 16 0m-4.006 1.52a15.2 15.2 0 0 1 3.813-.555h.386c2.051.072 3.813 1.374 4.561 3.159.17.385.266.771.338 1.205.048.241.048.507.048.772a5.25 5.25 0 0 1-1.013 3.087 8 8 0 0 0-2.196-.917 2.86 2.86 0 0 0 .965-2.17c0-.627-.193-1.206-.555-1.688A2.9 2.9 0 0 0 16 3.207c-1.69 0-3.282.314-4.754.917-.41.168-.796.361-1.183.554a12.9 12.9 0 0 0-5.357 5.354 6.02 6.02 0 0 0-3.186 1.905A15.09 15.09 0 0 1 11.994 1.519m10.112 4.364a11.8 11.8 0 0 1 4.006 4.003h-.218a5.94 5.94 0 0 0-3.62 1.206 7.2 7.2 0 0 0-1.35-1.35 6.1 6.1 0 0 0 1.206-3.618c-.024-.096-.024-.169-.024-.241m5.478 7.765a2.95 2.95 0 0 0-1.69-.555c-.868 0-1.64.362-2.171.965a2.85 2.85 0 0 0-.724 1.929 6.94 6.94 0 0 1-.918 3.448 6 6 0 0 1-.555.82 6.9 6.9 0 0 1-1.255 1.254 5.7 5.7 0 0 0-2.075-1.326 4.6 4.6 0 0 0 1.979-1.978 4.6 4.6 0 0 0 .555-2.218c0-1.326.507-2.532 1.327-3.448a6.5 6.5 0 0 1 .724-.676 5.1 5.1 0 0 1 3.09-1.013c.265 0 .53.025.771.049q.652 1.302.942 2.749m.241 2.243v.192a1.934 1.934 0 0 1-1.93 1.833 1.936 1.936 0 0 1-1.931-1.93c0-1.06.869-1.928 1.93-1.928 1.038 0 1.883.82 1.931 1.833m-6.902 6.366a7.2 7.2 0 0 0 1.352-1.35 6.08 6.08 0 0 0 3.62 1.18h.217a11.8 11.8 0 0 1-4.006 4.004v-.217c0-1.35-.435-2.605-1.183-3.617m-2.992 1.47a2.84 2.84 0 0 0-1.907-.723 6.95 6.95 0 0 1-3.45-.916 6 6 0 0 1-.821-.555 6.4 6.4 0 0 1-1.28-1.278 6.2 6.2 0 0 0 1.352-2.05 4.7 4.7 0 0 0 2.003 2.002 4.6 4.6 0 0 0 2.22.555c1.328 0 2.534.506 3.451 1.326.242.217.459.458.676.723a5.1 5.1 0 0 1 1.014 3.087c0 .265-.025.506-.049.772-.869.41-1.786.723-2.75.916a2.94 2.94 0 0 0 .554-1.688 3.18 3.18 0 0 0-1.013-2.17m0 2.171c0 .989-.748 1.809-1.714 1.905h-.386a1.91 1.91 0 0 1-1.713-1.905c0-1.061.868-1.93 1.93-1.93 1.014 0 1.883.869 1.883 1.93m-8.037.193a11.9 11.9 0 0 1-4.03-4.027h.242A5.95 5.95 0 0 0 9.7 20.883q.616.76 1.376 1.375a6.1 6.1 0 0 0-1.207 3.617c.024.096.024.169.024.217m-3.788-7.234a2.85 2.85 0 0 0 2.147-.965c.025-.024.049-.072.073-.096.048-.073.096-.121.145-.193a.2.2 0 0 0 .048-.097c.024-.024.024-.048.048-.072.024-.048.048-.097.097-.145v-.024c.024-.024.024-.072.048-.096.024-.049.024-.073.048-.121 0-.024.024-.048.024-.072.024-.024.024-.073.024-.097.025-.048.025-.12.049-.169v-.024c0-.024.024-.048.024-.096 0-.024.024-.048.024-.073v-.168c0-.049 0-.097.024-.145v-.217a6.94 6.94 0 0 1 .917-3.448c.17-.29.338-.555.555-.82a6.9 6.9 0 0 1 1.255-1.254 6.1 6.1 0 0 0 2.076 1.35 4.6 4.6 0 0 0-1.98 1.977 4.5 4.5 0 0 0-.554 2.195v.024c0 1.326-.531 2.532-1.352 3.424a4.7 4.7 0 0 1-.724.651c-.869.627-1.906 1.013-3.065 1.013-.265 0-.53-.024-.796-.048a12 12 0 0 1-.917-2.75c.555.363 1.134.556 1.762.556m-1.931-2.87v-.12a1.934 1.934 0 0 1 1.93-1.833c1.062 0 1.931.868 1.931 1.929v.024a1.926 1.926 0 0 1-1.93 1.88c-1.062.025-1.907-.819-1.931-1.88m6.902-6.246A7.7 7.7 0 0 0 9.75 11.07a6.1 6.1 0 0 0-3.644-1.206h-.193a12.1 12.1 0 0 1 3.981-3.979V6.1c0 1.35.435 2.604 1.183 3.641m3.017-1.47a2.85 2.85 0 0 0 1.93.723c1.255 0 2.438.337 3.451.916.29.169.555.338.82.555a6.9 6.9 0 0 1 1.255 1.254 5.7 5.7 0 0 0-1.327 2.073 4.6 4.6 0 0 0-1.979-1.977 4.6 4.6 0 0 0-2.22-.555 5.16 5.16 0 0 1-3.45-1.326 6.5 6.5 0 0 1-.677-.723 5.1 5.1 0 0 1-1.013-3.087c0-.265.024-.53.048-.772.869-.41 1.786-.723 2.751-.916a2.94 2.94 0 0 0-.555 1.688c-.024.844.362 1.616.966 2.146M14.069 6.1c0-1.037.82-1.881 1.834-1.93h.193a1.934 1.934 0 0 1 1.835 1.93c0 1.061-.87 1.93-1.931 1.93a1.936 1.936 0 0 1-1.93-1.93m5.72 9.887A3.78 3.78 0 0 1 16 19.774a3.78 3.78 0 0 1-3.789-3.786v-.024c.024-2.074 1.714-3.762 3.789-3.762s3.789 1.712 3.789 3.786M1.496 19.967a15 15 0 0 1-.53-3.762v-.434a5.16 5.16 0 0 1 3.185-4.534 6.3 6.3 0 0 1 1.206-.337c.242-.049.507-.049.749-.049a5.12 5.12 0 0 1 3.089 1.037 8 8 0 0 0-.917 2.195 2.86 2.86 0 0 0-2.172-.965c-.628 0-1.207.193-1.69.53-.724.531-1.206 1.375-1.206 2.316v.048c0 1.664.313 3.255.893 4.702.168.41.337.796.555 1.182a12.78 12.78 0 0 0 5.381 5.402 6.05 6.05 0 0 0 1.93 3.183c-5.067-1.399-9.073-5.426-10.473-10.514M20.03 30.48c-1.207.337-2.486.53-3.813.53h-.386c-2.051-.072-3.813-1.374-4.561-3.159a5 5 0 0 1-.338-1.205c-.048-.242-.048-.507-.048-.772 0-1.158.386-2.219 1.013-3.087.676.41 1.424.724 2.197.917a2.86 2.86 0 0 0-.966 2.17c0 .627.193 1.206.555 1.688a2.87 2.87 0 0 0 2.1 1.206h.482a12.8 12.8 0 0 0 4.513-.917c.41-.169.797-.337 1.183-.554a12.86 12.86 0 0 0 5.381-5.378 5.9 5.9 0 0 0 3.162-1.929 15.05 15.05 0 0 1-10.474 10.49m11.005-14.493v.193c-.073 2.05-1.376 3.786-3.162 4.533a5 5 0 0 1-1.206.338c-.242.048-.507.048-.773.048a5.13 5.13 0 0 1-3.064-1.013c.41-.675.724-1.422.917-2.194.53.603 1.303.965 2.172.965.627 0 1.206-.218 1.689-.555a2.9 2.9 0 0 0 1.206-2.34c0-1.663-.313-3.279-.917-4.75-.168-.41-.362-.795-.555-1.181a12.86 12.86 0 0 0-5.381-5.378 6.05 6.05 0 0 0-1.93-3.183 15.06 15.06 0 0 1 10.473 10.466c.338 1.205.53 2.484.53 3.81z"/><path fill-rule="evenodd" d="M44.25 10.17h3.152l2.944 8.049h.048l2.912-8.048h3.168v11.328h-2v-9.104h-.032l-3.44 9.104h-1.408l-3.392-9.104h-.032v9.104h-1.92zm17.742 0h7.504v1.76h-5.488v2.88h5.2v1.697h-5.2v3.2h5.776v1.792h-7.792zm16.446 4.88q.432 0 .864-.063.432-.064.776-.24.346-.176.568-.504.225-.328.224-.84 0-.465-.208-.76a1.55 1.55 0 0 0-.528-.472 2.2 2.2 0 0 0-.728-.24 5 5 0 0 0-.792-.064H76.79v3.184zm-3.664-4.88h3.936q.8 0 1.552.169a4 4 0 0 1 1.336.552q.585.384.936 1.008t.352 1.52q0 1.231-.696 2.008t-1.896 1.048l3.024 5.024h-2.432l-2.624-4.8H76.79v4.8h-2.016zm21.263 2.657a2.6 2.6 0 0 0-1.168-.888 3.9 3.9 0 0 0-1.408-.28q-.88 0-1.6.32a3.75 3.75 0 0 0-1.24.88q-.52.56-.8 1.312a4.6 4.6 0 0 0-.28 1.632q0 .928.272 1.696t.776 1.32 1.208.856 1.584.304q.912 0 1.616-.36t1.136-.952l1.616 1.136a5.2 5.2 0 0 1-1.84 1.464q-1.089.52-2.544.52-1.329 0-2.44-.44a5.6 5.6 0 0 1-1.912-1.232 5.6 5.6 0 0 1-1.248-1.888q-.448-1.096-.448-2.424 0-1.36.472-2.456a5.5 5.5 0 0 1 1.296-1.864 5.8 5.8 0 0 1 1.944-1.184 6.93 6.93 0 0 1 3.568-.312q.591.105 1.136.32.543.216 1.024.536.48.32.816.768zm15.006 4.512q0 1.024-.352 1.848a4.15 4.15 0 0 1-.96 1.4q-.608.576-1.44.888a5.1 5.1 0 0 1-1.808.312 5.1 5.1 0 0 1-1.808-.312 4.3 4.3 0 0 1-1.448-.888 4 4 0 0 1-.96-1.4q-.344-.825-.344-1.848V10.17h2.016v7.088q0 .496.128.984t.424.872.784.624 1.208.24 1.208-.24.784-.624.424-.872.128-.984V10.17h2.016zm9.086-2.288q.432 0 .864-.064t.776-.24.568-.504.224-.84q0-.465-.208-.76a1.56 1.56 0 0 0-.528-.472 2.2 2.2 0 0 0-.728-.24 5 5 0 0 0-.792-.064h-1.824v3.184zm-3.664-4.88h3.936q.8 0 1.552.168t1.336.552.936 1.008.352 1.52q0 1.231-.696 2.008t-1.896 1.048l3.024 5.024h-2.432l-2.624-4.8h-1.472v4.8h-2.016zm15.71 6.416-4.256-6.416h2.464l2.848 4.768 2.88-4.768h2.336l-4.256 6.416v4.912h-2.016z" clip-rule="evenodd"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h139v32H0z"/></clipPath></defs></svg>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="107" height="31" fill="none">
                                        <path fill="#fff" d="M7.73 10.213c-2.68 0-3.996 2.38-3.996 5.562v7.97h-3.78V6.924h3.714v4.364h.063c.795-2.683 2.373-4.852 4.813-4.852 1.716 0 2.436.605 2.436.605l-1.706 3.465s-.542-.294-1.543-.294m45.695 2.31v11.221h-3.68V13.89c0-2.827-.88-4.325-3.13-4.325s-3.457 1.896-3.457 5.53v8.65h-3.65V13.89c0-2.72-.87-4.325-3.097-4.325-2.54 0-3.519 2.244-3.519 5.53v8.65h-3.714V6.926h3.714v3.808h.034c.576-2.633 2.159-4.262 4.824-4.262s4.364 1.43 5.019 3.973c.621-2.446 2.28-3.973 4.824-3.973 3.55 0 5.832 2.243 5.832 6.05M18.41 6.442c-3.419 0-5.652 1.618-6.671 4.538l3.144 1.155c.574-1.762 1.77-2.764 3.594-2.764 2.054 0 3.258.913 3.258 2.31s-.96 1.728-3.13 2.082c-2.41.392-8.149.522-8.149 5.398 0 2.86 2.368 5.01 5.93 5.01 2.676 0 4.503-1.105 5.346-3.157h.033v2.735h3.681V13.406c0-4.528-2.26-6.96-7.04-6.96zm3.422 9.385c0 3.53-1.732 5.795-4.497 5.795-1.956 0-3.13-1.107-3.13-2.702 0-1.498 1.206-2.534 3.52-2.963 2.365-.44 3.557-.98 4.104-2.276v2.15zm44.695-9.355c-2.815 0-4.678 1.562-5.473 3.904v-3.45h-3.91v23.29h3.877V20.29h.033c.863 2.541 2.66 3.94 5.473 3.94 4.464 0 7.657-3.708 7.657-8.946 0-5.202-3.193-8.812-7.657-8.812m-.964 14.639c-3.093 0-4.806-2.262-4.806-5.777 0-3.511 1.92-5.773 4.806-5.773 2.885 0 4.806 2.37 4.806 5.775s-1.92 5.775-4.806 5.775m40.611 2.559v.106H91.038v-.106c2.181-1.243 3.687-2.508 5.044-3.83h6.216zm-3.749-19.877L98.591 0h-.112s.063 7.071-6.376 13.503c-6.3 6.292-13.715 6.307-13.715 6.307v.112l3.91 3.86s7.305.076 13.757-6.307c6.428-6.36 6.375-13.679 6.375-13.679z"/>
                                    </svg>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="138" height="31" fill="none">
                                        <path fill="#fff" fill-rule="evenodd" d="M94.12 0h5.44v30.09h-5.44zm43.848 12.689V8.024h-5.581V1.959h-5.44v22.16q0 3.078 1.548 4.618c1.031 1.026 2.579 1.539 4.689 1.539h4.784V25.61h-3.517c-.751 0-1.314-.187-1.642-.513-.281-.28-.469-1.073-.469-1.913V12.69zM57.307 24.21l5.58-16.234h5.675l-8.066 22.066H54.07l-8.066-22.02h5.674zm60.824-5.178c0 1.4-.235 2.613-.61 3.592-.422.98-1.032 1.773-1.782 2.286s-1.688.747-2.767.747c-1.547 0-2.72-.514-3.47-1.493-.75-1.026-1.172-2.52-1.172-4.525V7.977h-5.44V20.2c0 1.912.234 3.545.703 4.805.469 1.306 1.126 2.332 1.923 3.125a6.67 6.67 0 0 0 2.814 1.68c1.031.326 2.157.513 3.329.513 1.688 0 3.095-.327 4.174-.887a10.3 10.3 0 0 0 2.438-1.912l.469 2.565h4.737V8.024h-5.44v11.01zM85.82 9.143c-1.689-.933-3.752-1.4-6.003-1.4s-4.268.467-6.003 1.4a9.98 9.98 0 0 0-4.033 3.966c-.938 1.68-1.407 3.685-1.407 5.924q0 3.36 1.407 5.878a9.98 9.98 0 0 0 4.033 3.965c1.735.933 3.752 1.4 6.003 1.4 2.298 0 4.314-.467 6.003-1.4a10.15 10.15 0 0 0 3.986-3.965c.938-1.68 1.407-3.685 1.407-5.878 0-2.239-.47-4.245-1.407-5.924-.891-1.68-2.251-2.986-3.986-3.966m-2.861 15.768c-.891.56-1.923.84-3.142.84-1.22 0-2.251-.28-3.142-.84a5.4 5.4 0 0 1-2.064-2.379 8.3 8.3 0 0 1-.75-3.499c0-1.353.234-2.519.75-3.499.47-.98 1.173-1.819 2.064-2.379.89-.56 1.922-.886 3.142-.886s2.298.28 3.142.886c.89.56 1.547 1.4 2.063 2.38.47.98.75 2.192.75 3.498s-.234 2.473-.75 3.499a5.4 5.4 0 0 1-2.063 2.38M5.628 7.417H0v22.626h5.628zm17.68 1.307c0-4.805-3.94-8.724-8.77-8.724H0v4.852h13.834c2.204 0 3.986 1.726 4.033 3.825 0 1.073-.375 2.053-1.125 2.799-.75.7-1.735 1.12-2.767 1.12H8.582a.32.32 0 0 0-.328.326v4.339c0 .093 0 .14.047.186l9.144 12.596h6.706L14.96 17.4c4.596-.187 8.347-4.06 8.347-8.677m17.304.326c-1.642-.84-3.564-1.306-5.721-1.306s-4.127.466-5.769 1.4c-1.688.932-2.954 2.285-3.892 3.965s-1.36 3.685-1.36 5.97q0 3.36 1.407 5.879c.938 1.68 2.298 3.032 3.986 3.918 1.735.933 3.799 1.4 6.143 1.4 1.876 0 3.518-.327 4.971-1.026s2.627-1.633 3.47-2.8a9.1 9.1 0 0 0 1.689-3.685l.047-.14h-5.487l-.047.094a4.24 4.24 0 0 1-1.688 2.379c-.891.606-2.017.933-3.283.933-1.079 0-2.063-.233-2.907-.7a5.16 5.16 0 0 1-1.97-1.913c-.469-.84-.704-1.819-.797-2.939v-.186h16.273V20.2c.047-.327.093-.654.093-.933v-.933q-.07-3.219-1.407-5.598c-.844-1.633-2.157-2.846-3.751-3.686m-1.97 4.152c.938.793 1.5 1.866 1.735 3.266H29.638c.14-.887.422-1.68.891-2.333a4.9 4.9 0 0 1 1.923-1.586 5.55 5.55 0 0 1 2.485-.56c1.501 0 2.72.42 3.705 1.213" clip-rule="evenodd"/>
                                    </svg>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="59" height="32" fill="none"><path fill="#fff" d="M38.274.715v8.969c0 4.109.044 7.688.088 9.102.177 6.232 3.94 10.165 9.695 10.165-1.86 1.9-4.339 3.049-7.216 3.049-5.622 0-9.34-4.065-10.092-10.163-.266-2.165-.222-5.347-.222-9.015V.715zM10.575 3.059C8.85 4.872 7.918 7.124 7.786 10.482c-.044.752 0 4.243 0 8.175v12.638H.04V17.508c0-1.414-.089-2.872 0-4.33.088-1.591.354-3.138 1.106-4.596 1.727-3.358 5.269-5.523 9.03-5.523zM17.778 0c5.622 0 9.34 4.065 10.093 10.163.266 2.165.22 5.347.22 9.015v12.11h-7.745v-8.972c0-.028-.045-7.69-.09-9.102-.176-6.232-3.938-10.165-9.692-10.165C12.422 1.149 14.901 0 17.778 0m40.819 14.502c0 1.414.088 2.872 0 4.33-.09 1.59-.355 3.137-1.152 4.64-1.726 3.358-5.268 5.523-9.03 5.523h-.398c1.77-1.857 2.701-4.065 2.834-7.468.044-.751 0-4.242 0-8.175V.715h7.746z"/></svg>
                                </li>
                            </ul>
                        </div>


                        <div class="banner-tag">
                            <span>100+ Verified Vendors</span>
                            <span>10+ Categories</span>
                            <span>50+ Regions</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="neobank-categories">
            <div class="container">
                <div class="neobank-categories-wrapper">
                    <div class="neobank-head gl-header">
                        <h2>Neobank Tech Stack Categories</h2>
                        <p>Browse 14 essential categories with top-rated vendors. Each category includes curated providers validated by real reviews and technical assessments.</p>
                    </div>

                    <div class="neobank-categories-list">
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" fill="none"><rect width="44" height="44" fill="#444B55" rx="6"/><path fill="#fff" d="m31.947 22.469-3-7.5a.75.75 0 0 0-.86-.45l-5.837 1.293V13.75a.75.75 0 1 0-1.5 0v2.398l-6.162 1.372a.75.75 0 0 0-.534.449l-3 7.5a.7.7 0 0 0-.054.281c0 2.185 2.3 3 3.75 3s3.75-.815 3.75-3a.7.7 0 0 0-.053-.281l-2.673-6.678 4.976-1.104V29.5h-1.5a.75.75 0 1 0 0 1.5h4.5a.75.75 0 1 0 0-1.5h-1.5V17.352l4.781-1.061-2.477 6.178a.7.7 0 0 0-.054.281c0 2.185 2.3 3 3.75 3s3.75-.815 3.75-3a.7.7 0 0 0-.053-.281m-15 3.281h-4.389l2.192-5.48zm9.116-3 2.187-5.48 2.192 5.48z"/></svg>
                                    <span class="phase">Phase 1</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Licensing & Regulatory Advisory</h3>
                                    <p>Connect with companies to get licensed & meet banking regulations across your target markets.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 18 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.2</span></div>
                            </div>
                            <a href="{{url('/business-services/regulatory-compliance')}}" target="_blank" class="neobank-brs-provider" title="Licensing & Regulatory Advisory">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/mbanq.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.mbanq.com/regulatory-as-a-service/" target="_blank" rel="nofollow" title="Mbanq" class="company-name">Mbanq</a>
                                            <div class="rating">
                                                <span>4.0</span>
                                                <span class="count">(4)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/deloittle.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.deloitte.com/global/en/services/consulting-risk/services/financial-risk.html" target="_blank" rel="nofollow" title="Deloitte" class="company-name">Deloitte</a>
                                            <div class="rating">
                                                <span>3.4</span>
                                                <span class="count">(80)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/kroll.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.kroll.com/en/services/financial-services-compliance-and-regulation" target="_blank" rel="nofollow" title="Kroll" class="company-name">Kroll</a>
                                            <div class="rating">
                                                <span>2.8</span>
                                                <span class="count">(29)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path d="M15.285 20.3472C15.1655 20.2277 15.0706 20.0858 15.0059 19.9296C14.9412 19.7734 14.9079 19.6059 14.9079 19.4368C14.9079 19.2678 14.9412 19.1003 15.0059 18.9441C15.0706 18.7879 15.1655 18.646 15.285 18.5265L20.4344 13.3771C20.6758 13.1356 21.0033 13 21.3448 13C21.6862 13 22.0137 13.1356 22.2552 13.3771C22.4966 13.6185 22.6323 13.946 22.6323 14.2875C22.6323 14.6289 22.4966 14.9564 22.2552 15.1979L17.1058 20.3472C16.9863 20.4668 16.8444 20.5617 16.6881 20.6264C16.5319 20.6911 16.3645 20.7244 16.1954 20.7244C16.0264 20.7244 15.8589 20.6911 15.7027 20.6264C15.5465 20.5617 15.4046 20.4668 15.285 20.3472ZM30.6228 21.7448C30.5033 21.6252 30.3614 21.5304 30.2052 21.4657C30.049 21.401 29.8815 21.3676 29.7125 21.3676C29.5434 21.3676 29.376 21.401 29.2197 21.4657C29.0635 21.5304 28.9216 21.6252 28.8021 21.7448L23.6527 26.8942C23.5332 27.0137 23.4383 27.1556 23.3736 27.3118C23.3089 27.468 23.2756 27.6355 23.2756 27.8046C23.2756 27.9736 23.3089 28.1411 23.3736 28.2973C23.4383 28.4535 23.5332 28.5954 23.6527 28.7149C23.7723 28.8345 23.9142 28.9294 24.0704 28.9941C24.2266 29.0588 24.394 29.0921 24.5631 29.0921C24.7322 29.0921 24.8996 29.0588 25.0558 28.9941C25.212 28.9294 25.354 28.8345 25.4735 28.7149L30.6228 23.5656C30.7424 23.446 30.8373 23.3041 30.902 23.1479C30.9667 22.9917 31 22.8243 31 22.6552C31 22.4861 30.9667 22.3187 30.902 22.1625C30.8373 22.0063 30.7424 21.8643 30.6228 21.7448ZM27.7979 20.4736L23.5264 16.202C23.4965 16.1721 23.461 16.1483 23.422 16.1321C23.3829 16.1159 23.341 16.1076 23.2987 16.1076C23.2564 16.1076 23.2145 16.1159 23.1755 16.1321C23.1364 16.1483 23.1009 16.1721 23.071 16.202L18.1099 21.1631C18.08 21.193 18.0563 21.2285 18.0401 21.2675C18.0239 21.3066 18.0156 21.3485 18.0156 21.3908C18.0156 21.4331 18.0239 21.475 18.0401 21.514C18.0563 21.5531 18.08 21.5886 18.1099 21.6185L19.3329 22.8439L13.354 28.826C13.1228 29.0694 12.9958 29.3935 13.0001 29.7291C13.0044 30.0648 13.1397 30.3856 13.3771 30.6229C13.6144 30.8603 13.9352 30.9956 14.2709 30.9999C14.6065 31.0042 14.9306 30.8772 15.174 30.646L21.1561 24.6671L22.3815 25.8925C22.4114 25.9224 22.4469 25.9461 22.4859 25.9623C22.525 25.9785 22.5669 25.9868 22.6092 25.9868C22.6515 25.9868 22.6934 25.9785 22.7324 25.9623C22.7715 25.9461 22.807 25.9224 22.8369 25.8925L27.7979 20.9314C27.8282 20.9014 27.8523 20.8658 27.8687 20.8265C27.8851 20.7872 27.8936 20.745 27.8936 20.7025C27.8936 20.6599 27.8851 20.6177 27.8687 20.5784C27.8523 20.5391 27.8282 20.5035 27.7979 20.4736Z" fill="white"/></svg>
                                    <span class="phase">Phase 1</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>BIN Sponsor Partners</h3>
                                    <p>Partner with established banks to enable FDIC insurance and banking infrastructure.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 14 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.2</span></div>
                            </div>
                            <a href="{{url('/business-services/bin-sponsors')}}" target="_blank" title="BIN Sponsor Partners" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/leadbank.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.lead.bank/" class="company-name" target="_blank" rel="nofollow" title="Leadbank">Leadbank</a>
                                            <div class="rating">
                                                <span>4.2</span>
                                                <span class="count">(75)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/cross-river-bank.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.crossriver.com/" class="company-name" target="_blank" rel="nofollow" title="Cross River Bank">Cross River Bank</a>
                                            <div class="rating">
                                                <span>2.8</span>
                                                <span class="count">(93)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/pathward.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.pathward.com/" class="company-name" target="_blank" rel="nofollow" title="Pathward">Pathward</a>
                                            <div class="rating">
                                                <span>1.6</span>
                                                <span class="count">(21)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path d="M18.415 17.9258C19.4054 17.9257 20.3964 18.2545 21.209 18.9121L18.8838 21.2373C18.0236 22.0976 18.0236 23.4971 18.8838 24.3574C19.7462 25.2199 21.1417 25.2196 22.0039 24.3574L24.3467 22.0156L29.0811 26.749C29.5225 27.1905 29.515 27.9117 29.0586 28.3438C28.6199 28.759 27.9247 28.7335 27.4961 28.3086C27.4884 28.3009 27.3792 28.1916 26.7227 27.5352C27.1528 27.9653 27.1564 28.6607 26.7344 29.0957C26.2949 29.5485 25.5751 29.5284 25.1377 29.0947C25.0996 29.0567 25.338 29.2948 24.3643 28.3213C24.8077 28.7647 24.7958 29.4862 24.3418 29.916C23.9031 30.3309 23.2078 30.3055 22.7793 29.8809C22.7741 29.8756 22.6882 29.7896 22.0059 29.1074C22.436 29.5375 22.4396 30.2329 22.0176 30.668C21.5765 31.1222 20.8547 31.0998 20.418 30.6631C20.1939 30.4389 15.5489 25.794 15.2715 25.5166C14.6663 24.9114 14.2722 24.1754 14.0889 23.3994H12.6953V17.9258H18.415ZM31.3047 17.9258V23.3994H29.9121C29.7629 24.0309 29.4735 24.6363 29.0449 25.166L24.3467 20.4668C24.0216 20.7918 21.5268 23.2867 21.2295 23.584C20.7954 24.0179 20.0913 24.0181 19.6572 23.584C19.2232 23.1499 19.2233 22.4459 19.6572 22.0117L22.4404 19.2285C23.3087 18.3602 24.4469 17.9257 25.585 17.9258H31.3047ZM25.7734 14.1758L24.8232 15.9912L23.8525 15.4834L24.8037 13.668L25.7734 14.1758ZM20.1523 15.4805L19.1816 15.9883L18.2314 14.1729L19.2012 13.665L20.1523 15.4805ZM22.5479 15.1895H21.4531V13H22.5479V15.1895Z" fill="white"/></svg>
                                    <span class="phase">Phase 1</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>BaaS Platform Providers</h3>
                                    <p>Find an all-in-one banking infrastructure platform offering compliance, ledger, and API layers.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 26 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.9</span></div>
                            </div>
                            <a href="{{url('/it-services/banking-as-a-service')}}" target="_blank" title="BaaS Platform Provider" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/mambu.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://mambu.com/en" class="company-name" target="_blank" rel="nofollow" title="Mambu">Mambu</a>
                                            <div class="rating">
                                                <span>4.9</span>
                                                <span class="count">(12)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/marqeta.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.marqeta.com/" class="company-name" target="_blank" rel="nofollow" title="Marqeta">Marqeta</a>
                                            <div class="rating">
                                                <span>4.5</span>
                                                <span class="count">(2)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/solaris-se.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.solarisgroup.com/en/" class="company-name" target="_blank" rel="nofollow" title="Solaris SE">Solaris SE</a>
                                            <div class="rating">
                                                <span>2.0</span>
                                                <span class="count">(191)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <path d="M31.5391 13H16.3122C15.1105 13 14.1189 13.9748 14.0938 15.1765H27.6904C29.8416 15.1765 31.5895 16.9328 31.5895 19.084V27.1428C32.7912 27.1176 33.766 26.126 33.766 24.9159V15.2269C33.766 14 32.766 13 31.5391 13Z" fill="white"/>
                                        <path d="M27.6881 16.8569H12.4613C11.2344 16.8569 10.2344 17.8569 10.2344 19.0838V20.6636H29.9066V19.0838C29.9066 17.8569 28.9066 16.8569 27.6881 16.8569Z" fill="white"/>
                                        <path d="M10.2344 28.7733C10.2344 30.0002 11.2344 31.0002 12.4613 31.0002H27.6881C28.9066 31.0002 29.9066 30.0002 29.9066 28.7733V22.3447H10.2344V28.7733ZM23.6041 25.9582H26.1251C26.5873 25.9582 26.9654 26.3279 26.9654 26.7985C26.9654 27.2607 26.5873 27.6388 26.1251 27.6388H23.6041C23.1419 27.6388 22.7637 27.2607 22.7637 26.7985C22.7637 26.3279 23.1419 25.9582 23.6041 25.9582Z" fill="white"/>
                                    </svg>
                                    <span class="phase">Phase 2</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Card Issuing Platforms</h3>
                                    <p>Find the right partner that supports debit and credit cards issuance through licensed BIN sponsorship programs.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 18 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.6</span></div>
                            </div>
                            <a href="{{url('/card-issuing-platforms')}}" target="_blank" title="Card Issuing Platforms" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/galileo.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.galileo-ft.com/" class="company-name" target="_blank" rel="nofollow" title="Galileo">Galileo</a>
                                            <div class="rating">
                                                <span>4.6</span>
                                                <span class="count">(15)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/marqeta.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.marqeta.com/" class="company-name" target="_blank" rel="nofollow" title="Marqeta">Marqeta</a>
                                            <div class="rating">
                                                <span>4.5</span>
                                                <span class="count">(2)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/paymentology.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.paymentology.com/" class="company-name" target="_blank" rel="nofollow" title="Paymentology">Paymentology</a>
                                            <div class="rating">
                                                <span>4.0</span>
                                                <span class="count">(4)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <path d="M21.823 23.7142C21.6864 23.5142 21.6238 23.2727 21.6463 23.0315C21.6687 22.7902 21.7747 22.5644 21.9459 22.393L22.4917 21.8473C22.6631 21.676 22.8889 21.57 23.1302 21.5475C23.3714 21.5251 23.6129 21.5878 23.8129 21.7246L24.3722 22.1071C24.3785 22.0788 24.3873 22.051 24.3984 22.0242C24.473 21.8681 24.8242 21.0853 24.8856 20.9852C24.9782 20.8338 25.1081 20.7088 25.2629 20.6221C25.4176 20.5353 25.5921 20.4897 25.7695 20.4896H26.5412C26.5969 20.49 26.6525 20.4949 26.7074 20.5043C26.7146 20.468 26.7183 20.4311 26.7184 20.3941V19.3244C26.7184 19.1885 26.6708 19.0568 26.584 18.9522C26.4971 18.8475 26.3765 18.7765 26.2428 18.7515L25.0032 18.5189C24.9121 18.5026 24.8268 18.4627 24.7559 18.4031C24.685 18.3436 24.6309 18.2665 24.5991 18.1796C24.5406 18.0145 24.4736 17.8525 24.3984 17.6943C24.3598 17.6103 24.3437 17.5177 24.3519 17.4255C24.3601 17.3334 24.3922 17.245 24.445 17.1691L25.1566 16.1286C25.2332 16.0163 25.2683 15.8808 25.2557 15.7455C25.2431 15.6101 25.1837 15.4834 25.0877 15.3871L24.3313 14.6309C24.2351 14.5348 24.1084 14.4753 23.973 14.4627C23.8376 14.4501 23.7021 14.4851 23.5898 14.5618L22.5493 15.2737C22.4734 15.3266 22.385 15.3587 22.2928 15.3668C22.2007 15.3749 22.108 15.3587 22.024 15.3199C21.8658 15.2447 21.7037 15.1778 21.5385 15.1195C21.4516 15.0875 21.3745 15.0334 21.3151 14.9624C21.2556 14.8914 21.2157 14.8061 21.1994 14.715L20.9668 13.4756C20.9419 13.3419 20.871 13.2212 20.7664 13.1344C20.6618 13.0475 20.5301 13 20.3942 13H19.3244C19.1885 13.0001 19.0568 13.0476 18.9522 13.1344C18.8476 13.2212 18.7766 13.3419 18.7515 13.4755L18.5189 14.715C18.5026 14.8061 18.4627 14.8914 18.4031 14.9624C18.3436 15.0333 18.2666 15.0875 18.1797 15.1194C18.0145 15.1777 17.8526 15.2446 17.6945 15.3198C17.6105 15.3586 17.5178 15.3747 17.4256 15.3666C17.3334 15.3585 17.2449 15.3264 17.169 15.2736L16.1285 14.5617C16.0162 14.4851 15.8807 14.4501 15.7453 14.4627C15.6099 14.4753 15.4832 14.5347 15.387 14.6308L14.6309 15.3871C14.5348 15.4834 14.4753 15.6101 14.4627 15.7454C14.4501 15.8808 14.4851 16.0163 14.5617 16.1286L15.2736 17.1691C15.3264 17.245 15.3585 17.3335 15.3666 17.4256C15.3747 17.5178 15.3586 17.6105 15.3198 17.6945C15.2445 17.8527 15.1775 18.0147 15.1191 18.1798C15.0873 18.2667 15.0332 18.3438 14.9623 18.4032C14.8913 18.4627 14.8061 18.5026 14.715 18.5189L13.4756 18.7515C13.342 18.7765 13.2213 18.8475 13.1344 18.9521C13.0476 19.0568 13 19.1884 13 19.3244V20.3941C13 20.5301 13.0476 20.6618 13.1344 20.7664C13.2213 20.8711 13.342 20.942 13.4756 20.9671L14.7147 21.1996C14.8059 21.2158 14.8913 21.2558 14.9622 21.3154C15.0332 21.3749 15.0873 21.4521 15.1192 21.5391C15.1776 21.7042 15.2446 21.8661 15.3198 22.0241C15.3586 22.1082 15.3747 22.2008 15.3666 22.293C15.3585 22.3852 15.3264 22.4736 15.2736 22.5496L14.5617 23.5901C14.4851 23.7023 14.45 23.8378 14.4626 23.9732C14.4753 24.1085 14.5348 24.2352 14.6309 24.3314L15.387 25.0878C15.4832 25.1839 15.61 25.2434 15.7454 25.256C15.8807 25.2685 16.0163 25.2334 16.1285 25.1567L17.169 24.445C17.245 24.3923 17.3335 24.3603 17.4256 24.3521C17.5178 24.344 17.6105 24.3601 17.6946 24.3987C17.8526 24.4741 18.0146 24.5411 18.1797 24.5993C18.2667 24.6312 18.3437 24.6854 18.4033 24.7563C18.4628 24.8273 18.5027 24.9126 18.519 25.0038L18.7516 26.2433C18.7767 26.3769 18.8477 26.4975 18.9524 26.5843C19.057 26.6711 19.1886 26.7187 19.3246 26.7187H20.3943C20.4709 26.7183 20.5467 26.7027 20.6172 26.6728C20.5989 26.5975 20.5893 26.5203 20.5883 26.4428V25.6711C20.5884 25.4973 20.632 25.3262 20.7153 25.1736C20.7986 25.0209 20.9188 24.8916 21.065 24.7975C21.4526 24.622 21.8519 24.4736 22.26 24.3531L21.823 23.7142ZM19.8592 22.0581C19.4243 22.0581 18.9992 21.9292 18.6376 21.6875C18.276 21.4459 17.9941 21.1025 17.8277 20.7007C17.6613 20.2989 17.6177 19.8568 17.7026 19.4303C17.7874 19.0037 17.9968 18.6119 18.3044 18.3044C18.6119 17.9969 19.0037 17.7875 19.4302 17.7027C19.8568 17.6178 20.2989 17.6614 20.7007 17.8278C21.1025 17.9942 21.4459 18.2761 21.6875 18.6377C21.9291 18.9993 22.058 19.4244 22.058 19.8593C22.058 20.4425 21.8263 21.0017 21.414 21.4141C21.0016 21.8264 20.4424 22.0581 19.8592 22.0581Z" fill="white"/>
                                        <path d="M30.7438 25.3601L29.8495 25.1925C29.7657 25.1774 29.6874 25.1406 29.6223 25.0858C29.5572 25.0309 29.5077 24.9599 29.4786 24.8799C29.4378 24.7642 29.391 24.6507 29.3382 24.5399C29.3023 24.4629 29.2873 24.3777 29.2945 24.2931C29.3018 24.2084 29.3311 24.1271 29.3796 24.0572L29.8932 23.3066C29.9348 23.2457 29.9539 23.1721 29.9471 23.0987C29.9402 23.0252 29.9079 22.9564 29.8558 22.9043L29.31 22.3586C29.2579 22.3064 29.1891 22.2741 29.1156 22.2673C29.0422 22.2604 28.9687 22.2795 28.9078 22.3212L28.1571 22.8346C28.0872 22.8831 28.0059 22.9125 27.9212 22.9198C27.8365 22.927 27.7514 22.912 27.6744 22.8761C27.5636 22.8234 27.4501 22.7765 27.3344 22.7357C27.2544 22.7066 27.1834 22.6571 27.1285 22.592C27.0737 22.5269 27.0369 22.4486 27.0218 22.3648L26.854 21.4704C26.8404 21.3979 26.8019 21.3325 26.7451 21.2853C26.6883 21.2382 26.6169 21.2124 26.5431 21.2124H25.7713C25.6975 21.2124 25.6261 21.2382 25.5693 21.2853C25.5126 21.3325 25.474 21.3979 25.4604 21.4704L25.2926 22.3648C25.2775 22.4485 25.2407 22.5269 25.1859 22.592C25.1311 22.6571 25.0601 22.7066 24.9801 22.7357C24.8644 22.7765 24.7509 22.8234 24.64 22.8761C24.563 22.912 24.4779 22.927 24.3932 22.9198C24.3085 22.9125 24.2272 22.8831 24.1574 22.8346L23.4067 22.3212C23.3458 22.2795 23.2723 22.2604 23.1988 22.2673C23.1253 22.2741 23.0566 22.3064 23.0044 22.3586L22.4587 22.9042C22.4065 22.9564 22.3742 23.0251 22.3674 23.0986C22.3606 23.172 22.3796 23.2456 22.4213 23.3065L22.9348 24.0571C22.9833 24.1269 23.0127 24.2083 23.0199 24.2929C23.0272 24.3776 23.0121 24.4628 22.9762 24.5398C22.9235 24.6506 22.8766 24.7641 22.8358 24.8798C22.8068 24.9598 22.7572 25.0308 22.6921 25.0857C22.627 25.1405 22.5487 25.1773 22.4649 25.1924L21.5706 25.36C21.498 25.3736 21.4326 25.4122 21.3854 25.469C21.3383 25.5257 21.3125 25.5972 21.3125 25.671V26.4427C21.3125 26.5165 21.3383 26.5879 21.3854 26.6447C21.4326 26.7015 21.498 26.74 21.5706 26.7536L22.4649 26.9213C22.5486 26.9363 22.627 26.9732 22.6921 27.028C22.7572 27.0829 22.8067 27.1539 22.8357 27.2339C22.8765 27.3496 22.9234 27.4631 22.9762 27.5738C23.0121 27.6509 23.0271 27.736 23.0199 27.8207C23.0126 27.9054 22.9832 27.9867 22.9347 28.0565L22.4212 28.8072C22.3795 28.8681 22.3605 28.9416 22.3673 29.0151C22.3741 29.0886 22.4064 29.1573 22.4586 29.2095L23.0043 29.7552C23.0565 29.8074 23.1253 29.8397 23.1988 29.8465C23.2722 29.8534 23.3458 29.8343 23.4067 29.7926L24.1573 29.2792C24.2271 29.2306 24.3084 29.2013 24.3931 29.194C24.4778 29.1868 24.5629 29.2018 24.64 29.2377C24.7508 29.2904 24.8643 29.3373 24.98 29.3781C25.06 29.4072 25.131 29.4567 25.1858 29.5218C25.2407 29.5869 25.2775 29.6653 25.2926 29.749L25.4604 30.6433C25.474 30.7158 25.5125 30.7813 25.5693 30.8284C25.626 30.8755 25.6975 30.9013 25.7713 30.9013H26.543C26.6167 30.9013 26.6882 30.8755 26.745 30.8284C26.8017 30.7813 26.8403 30.7159 26.8539 30.6434L27.0217 29.749C27.0367 29.6652 27.0735 29.5869 27.1284 29.5218C27.1832 29.4567 27.2542 29.4072 27.3342 29.3781C27.4499 29.3373 27.5634 29.2904 27.6742 29.2377C27.7513 29.2018 27.8364 29.1868 27.9211 29.194C28.0058 29.2013 28.0871 29.2306 28.1569 29.2792L28.9077 29.7928C28.9686 29.8345 29.0422 29.8535 29.1156 29.8467C29.1891 29.8399 29.2579 29.8076 29.31 29.7554L29.8558 29.2097C29.9079 29.1575 29.9402 29.0887 29.9471 29.0153C29.9539 28.9418 29.9348 28.8683 29.8932 28.8074L29.3796 28.0567C29.3311 27.9869 29.3018 27.9056 29.2945 27.8209C29.2873 27.7362 29.3024 27.6511 29.3383 27.574C29.391 27.4632 29.4378 27.3498 29.4786 27.234C29.5077 27.1541 29.5572 27.0831 29.6223 27.0283C29.6874 26.9734 29.7657 26.9366 29.8495 26.9215L30.7438 26.7539C30.8163 26.7403 30.8818 26.7018 30.9289 26.645C30.9761 26.5882 31.0018 26.5168 31.0018 26.443V25.6713C31.0019 25.5975 30.9761 25.5259 30.929 25.4691C30.8819 25.4123 30.8164 25.3738 30.7438 25.3601ZM26.1572 27.8526C25.8021 27.8525 25.4549 27.7472 25.1597 27.5499C24.8644 27.3526 24.6343 27.0722 24.4984 26.7441C24.3625 26.416 24.3269 26.055 24.3962 25.7067C24.4655 25.3584 24.6365 25.0384 24.8876 24.7873C25.1387 24.5362 25.4586 24.3652 25.807 24.2959C26.1553 24.2266 26.5163 24.2622 26.8444 24.3981C27.1725 24.534 27.4529 24.7641 27.6502 25.0594C27.8475 25.3547 27.9528 25.7018 27.9528 26.057C27.9528 26.5332 27.7636 26.9899 27.4269 27.3266C27.0902 27.6634 26.6334 27.8526 26.1572 27.8526Z" fill="white"/>
                                    </svg>
                                    <span class="phase">Phase 2</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Card Processing Partners</h3>
                                    <p>Browse providers to handle transaction authorization, clearing, and settlement for card programs.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 21 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.5</span></div>
                            </div>
                            <a href="{{url('/business-services/card-processing-companies')}}" target="_blank" title="Card Processing Partners" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/worldpay.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.worldpay.com/en" class="company-name" target="_blank" rel="nofollow" title="WorldPay">WorldPay</a>
                                            <div class="rating">
                                                <span>4.3</span>
                                                <span class="count">(5)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/adyen.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.adyen.com/" class="company-name" target="_blank" rel="nofollow" title="Adyen">Adyen</a>
                                            <div class="rating">
                                                <span>3.2</span>
                                                <span class="count">(71)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/fiserv.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.fiserv.com/en-in/who-we-serve/financial-institutions.html" class="company-name" target="_blank" rel="nofollow" title="Fiserv">Fiserv</a>
                                            <div class="rating">
                                                <span>2.1</span>
                                                <span class="count">(68)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <g clip-path="url(#clip0_3469_3808)">
                                            <path d="M30.6218 28.7087L26.8091 24.896C26.2827 25.6344 25.637 26.2801 24.8984 26.8065L28.7112 30.6193C29.2472 31.1384 30.1027 31.1248 30.6218 30.5887C31.1293 30.0648 31.1293 29.2326 30.6218 28.7087Z" fill="white"/>
                                            <path d="M20.2061 13C24.1858 13.0001 27.4122 16.2263 27.4121 20.2061C27.4077 24.0595 24.3826 27.2052 20.5771 27.4023L20.2061 27.4121C16.2264 27.412 13 24.1857 13 20.2061C13.0001 16.2264 16.2264 13.0001 20.2061 13ZM23.6289 20.1289C23.4431 20.3222 23.2115 20.462 22.9502 20.5381C20.5162 21.2467 20.5476 21.2617 20.2314 21.2617C19.9174 21.2617 19.992 21.2599 17.5127 20.5381C17.2514 20.462 17.0197 20.3222 16.834 20.1289V22.1992C16.834 22.5721 17.1369 22.8758 17.5098 22.876H22.9521C23.3252 22.876 23.6289 22.5722 23.6289 22.1992V20.1289ZM19.4834 16.9639C19.2028 16.9641 18.9748 17.192 18.9746 17.4727V18.0635H17.5098C17.137 18.0637 16.8341 18.3665 16.834 18.7393C16.834 19.078 16.799 19.3825 17.0557 19.7246C17.2009 19.9181 17.4005 20.0563 17.6328 20.124L19.8896 20.7812C20.1131 20.8463 20.3498 20.8463 20.5732 20.7812L22.8301 20.124C23.0623 20.0563 23.262 19.9181 23.4072 19.7246C23.6649 19.381 23.6289 19.0733 23.6289 18.7393C23.6288 18.3664 23.3251 18.0635 22.9521 18.0635H21.4883V17.4727C21.4881 17.1919 21.2593 16.9639 20.9785 16.9639H19.4834ZM20.9785 17.3955C21.0214 17.3955 21.0565 17.4298 21.0566 17.4727V18.0635H19.4062V17.4727C19.4064 17.43 19.4408 17.3958 19.4834 17.3955H20.9785Z" fill="white"/>
                                        </g>
                                        <defs>
                                        <clipPath id="clip0_3469_3808">
                                            <rect width="18" height="18" fill="white" transform="translate(13 13)"/>
                                        </clipPath>
                                        </defs>
                                    </svg>
                                    <span class="phase">Phase 2</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>KYC/ KYB Platforms</h3>
                                    <p>Discover providers offering KYC and KYB verification for customers and businesses.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span>56 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.3</span></div>
                            </div>
                            <a href="{{url('/kyc-software/'). '/'}}" target="_blank" title="KYC/ KYB Platforms" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/jumio.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.jumio.com/" class="company-name" target="_blank" rel="nofollow" title="Jumio">Jumio</a>
                                            <div class="rating">
                                                <span>4.3</span>
                                                <span class="count">(10)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/trulioo.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.trulioo.com/" class="company-name" target="_blank" rel="nofollow" title="Trulioo">Trulioo</a>
                                            <div class="rating">
                                                <span>4.3</span>
                                                <span class="count">(16)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/sumsub.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://sumsub.com/" class="company-name" target="_blank" rel="nofollow" title="Sumsub">Sumsub</a>
                                            <div class="rating">
                                                <span>3.4</span>
                                                <span class="count">(10)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" fill="none"><rect width="44" height="44" fill="#444B55" rx="6"/><path fill="#fff" d="M22 27.146c-4.865 0-8.682-4.491-8.832-4.716a.79.79 0 0 1 0-.973c.15-.224 3.967-4.715 8.832-4.715s8.607 4.49 8.832 4.715c.224.3.224.674 0 .973-.225.225-3.967 4.715-8.832 4.715m0-8.757c-1.946 0-3.593 1.646-3.593 3.592A3.593 3.593 0 0 0 22 25.574c2.02 0 3.593-1.572 3.593-3.593A3.593 3.593 0 0 0 22 18.39"/><path fill="#fff" d="M21.998 23.703h-.075c.075-.15.075-.375.075-.524 0-.898-.748-1.647-1.646-1.722.224-.748.973-1.197 1.646-1.197.973 0 1.721.748 1.721 1.721s-.748 1.722-1.72 1.722M13.764 17.79c-.449 0-.748-.3-.748-.748v-3.294c0-.449.299-.748.748-.748h3.293c.45 0 .749.3.749.748 0 .45-.3.749-.749.749h-2.544v2.545c0 .449-.3.748-.749.748M13.764 26.172c.45 0 .749.3.749.749v2.544h2.544c.45 0 .749.3.749.749s-.3.748-.749.748h-3.293c-.449 0-.748-.299-.748-.748v-3.293c0-.45.299-.749.748-.749M30.23 26.172c.448 0 .747.3.747.749v3.293c0 .449-.299.748-.748.748h-3.293c-.45 0-.748-.299-.748-.748 0-.45.299-.748.748-.748h2.545V26.92c0-.45.299-.749.748-.749M30.23 13c.448 0 .747.3.747.748v3.294c0 .449-.299.748-.748.748s-.748-.3-.748-.748v-2.545h-2.545c-.45 0-.748-.3-.748-.749s.299-.748.748-.748z"/></svg>
                                    <span class="phase">Phase 2</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>AML Screening & Transaction Monitoring</h3>
                                    <p>Find companies delivering AML screening and transaction monitoring solutions.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 23 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.4</span></div>
                            </div>
                            <a href="{{url('/aml-software/'). '/'}}" target="_blank" title="AML Screening & Transaction Monitoring" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/nice-actimize.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.niceactimize.com/" class="company-name" target="_blank" rel="nofollow" title="Nice Actimize">Nice Actimize</a>
                                            <div class="rating">
                                                <span>4.4</span>
                                                <span class="count">(27)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/unit21.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.unit21.ai/" class="company-name" target="_blank" rel="nofollow" title="Unit21">Unit21</a>
                                            <div class="rating">
                                                <span>4.3</span>
                                                <span class="count">(6)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/seon.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://seon.io/" class="company-name" target="_blank" rel="nofollow" title="Seon">Seon</a>
                                            <div class="rating">
                                                <span>4.0</span>
                                                <span class="count">(9)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path fill-rule="evenodd" clip-rule="evenodd" d="M18.4616 24.1347L16.5439 27.4244L15.8889 26.7758L16.5087 25.3937C15.9862 24.623 15.6111 23.746 15.424 22.8022L14 22.2594V20.5769L15.4236 20.0342C15.6108 19.0902 15.9858 18.2129 16.5085 17.4421L15.8889 16.0605L17.0902 14.8708L18.4857 15.4846C19.264 14.9672 20.1494 14.5957 21.1024 14.4103L21.6506 13H23.3494L23.8976 14.4103C24.8506 14.5956 25.7361 14.9671 26.5143 15.4845L27.9098 14.8707L29.1111 16.0605L28.4914 17.4424C29.0139 18.2131 29.389 19.0902 29.5761 20.0341L31 20.5768V22.2593L29.5763 22.8021C29.3891 23.746 29.0142 24.6233 28.4915 25.3942L29.1111 26.7758L28.4561 27.4244L26.5384 24.1347C27.0705 23.3604 27.3816 22.4253 27.3816 21.4181C27.3816 18.7481 25.196 16.5835 22.5 16.5835C19.804 16.5835 17.6184 18.7481 17.6184 21.4181C17.6184 22.4253 17.9295 23.3604 18.4616 24.1347ZM21.407 20.9128L16.6195 29.1251C16.391 29.5171 16.391 29.983 16.6195 30.375C16.8481 30.7671 17.2554 31 17.7125 31H27.2875C27.7446 31 28.1519 30.767 28.3805 30.375C28.609 29.983 28.609 29.5171 28.3805 29.1251L23.593 20.9128C23.3645 20.5208 22.9571 20.2879 22.5 20.2879C22.043 20.2879 21.6355 20.5208 21.407 20.9128ZM22.5 28.5429C22.8476 28.5429 23.1295 28.822 23.1295 29.1663C23.1295 29.5106 22.8477 29.7897 22.5 29.7897C22.1523 29.7897 21.8705 29.5106 21.8705 29.1663C21.8705 28.822 22.1524 28.5429 22.5 28.5429ZM22.5 27.4301C22.7644 27.4301 22.9815 27.2227 22.991 26.961L23.1153 23.5546C23.1203 23.4176 23.074 23.2979 22.9779 23.1992C22.8818 23.1005 22.7627 23.0504 22.6242 23.0504H22.3758C22.2374 23.0504 22.1183 23.1006 22.0222 23.1992C21.9261 23.2979 21.8798 23.4176 21.8848 23.5546L22.009 26.961C22.0185 27.2227 22.2356 27.4301 22.5 27.4301Z" fill="white"/></svg>
                                    <span class="phase">Phase 2</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Fraud & Risk Management</h3>
                                    <p>Connect with providers offering fraud detection for account takeover, card fraud, and payment risks.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 61 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.2</span></div>
                            </div>
                            <a href="{{url('/fraud-detection-software/'). '/'}}" target="_blank" title="Fraud & Risk Management" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/sardine.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.sardine.ai/" class="company-name" target="_blank" rel="nofollow" title="Sardine">Sardine</a>
                                            <div class="rating">
                                                <span>4.4</span>
                                                <span class="count">(27)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/feedzai.jpg" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.feedzai.com/" class="company-name" target="_blank" rel="nofollow" title="Feedzai">Feedzai</a>
                                            <div class="rating">
                                                <span>4.7</span>
                                                <span class="count">(3)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/seon.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://seon.io/" class="company-name" target="_blank" rel="nofollow" title="Seon">Seon</a>
                                            <div class="rating">
                                                <span>4.0</span>
                                                <span class="count">(9)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path d="M23.6738 13C24.7521 13.0001 25.6384 13.8839 25.6377 14.9629V16.1084H24.5107V15.208H16.126V27.2373H24.5127V27.2168H25.6377V29.0361C25.6377 30.1167 24.7521 30.9999 23.6738 31H16.9639C15.884 31 15 30.1168 15 29.0361V14.9629C15 13.8838 15.884 13 16.9639 13H23.6738ZM20.3174 28.2188C19.8201 28.2188 19.4181 28.6201 19.418 29.1182C19.418 29.6148 19.82 30.0175 20.3174 30.0176C20.8156 30.0176 21.2178 29.6148 21.2178 29.1182C21.2177 28.6208 20.8155 28.2188 20.3174 28.2188ZM25.8174 17.0244V18.3027C26.2808 18.3923 26.7133 18.5698 27.0879 18.8262L27.9883 17.9248L28.9102 18.8438L28.0078 19.7461C28.2626 20.1222 28.4424 20.5527 28.5312 21.0176H29.8115V22.3203H28.5342C28.4446 22.7845 28.2646 23.2157 28.0098 23.5918L28.9121 24.4932L27.9912 25.4111L27.0898 24.5107C26.7122 24.7655 26.2827 24.9454 25.8193 25.0342V26.3115H24.5156V25.0352C24.0514 24.9448 23.6211 24.7662 23.2441 24.5098L22.3428 25.4102L21.4209 24.4932L22.3232 23.5918C22.0692 23.2142 21.8887 22.7838 21.7998 22.3213H20.5234V21.0176H21.7998C21.8887 20.5534 22.0682 20.1232 22.3223 19.7471L21.4209 18.8438L22.3428 17.9248L23.2422 18.8262C23.6206 18.5706 24.0495 18.3923 24.5137 18.3027V17.0244H25.8174ZM19.6025 25.9873H17.0869V24.4541H19.6025V25.9873ZM25.167 20.248C24.383 20.248 23.7461 20.885 23.7461 21.6689C23.7461 22.4537 24.383 23.0869 25.167 23.0869C25.9502 23.0869 26.585 22.4545 26.585 21.6689C26.5849 20.8842 25.9517 20.2481 25.167 20.248ZM19.6025 21.8779H17.0869V20.3438H19.6025V21.8779ZM19.6025 17.9502H17.0869V16.416H19.6025V17.9502Z" fill="white"/></svg>
                                    <span class="phase">Phase 3</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Neobank/Fintech App Development</h3>
                                    <p>Find fintech app development companies specializing in financial services and banking UX.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 72 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.2</span></div>
                            </div>
                            <a href="{{url('/app-development/neobank')}}" target="_blank" title="Neobank/Fintech App Development" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/appmakers-usa.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://appmakersla.com/contact-us/?utmsource=Goodfirms&utmmedium=referral" class="company-name" target="_blank" rel="nofollow" title="AppMakers USA">AppMakers USA</a>
                                            <div class="rating">
                                                <span>5.0</span>
                                                <span class="count">(75)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/utility.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://utility.agency/?utm_source=gf&utm_medium=lst&utm_campaign=dev" class="company-name" target="_blank" rel="nofollow" title="Utility">Utility</a>
                                            <div class="rating">
                                                <span>4.6</span>
                                                <span class="count">(10)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/sdlc-corp.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://sdlccorp.com/?utm_source=good-firms&utm_medium=listing&utm_campaign=software-development" class="company-name" target="_blank" rel="nofollow" title="SDLC Corp">SDLC Corp</a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <span class="count">(40)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <path d="M19.0317 20.937C18.7385 20.937 18.5 21.1755 18.5 21.4687V22.0022H19.5635V21.4687C19.5635 21.1755 19.3249 20.937 19.0317 20.937Z" fill="white"/>
                                        <path d="M23.0621 20.937H22.5312V22.0022H23.0621C23.3558 22.0022 23.5947 21.7633 23.5947 21.4697C23.5947 21.176 23.3558 20.937 23.0621 20.937Z" fill="white"/>
                                        <path d="M25.861 16.3062L26.5424 15.1138H27.9176C28.1355 15.73 28.7236 16.1729 29.4136 16.1729C30.2883 16.1729 31 15.4612 31 14.5864C31 13.7117 30.2883 13 29.4136 13C28.7237 13 28.1355 13.4428 27.9176 14.0591H25.9303L24.946 15.7815C24.5154 15.5767 24.0603 15.4153 23.5864 15.3031V13H22.5317V15.1386C22.3562 15.1251 22.1789 15.1182 22 15.1182C21.8211 15.1182 21.6438 15.1251 21.4683 15.1386V13H20.4136V15.3031C19.9397 15.4153 19.4846 15.5767 19.054 15.7815L18.0697 14.0591H16.0824C15.8645 13.4428 15.2763 13 14.5864 13C13.7117 13 13 13.7117 13 14.5864C13 15.4612 13.7117 16.1729 14.5864 16.1729C15.2763 16.1729 15.8645 15.73 16.0824 15.1138H17.4576L18.139 16.3062C17.3671 16.8312 16.7071 17.5088 16.2026 18.2954H13V19.3501H15.6491C15.3719 20.0119 15.1951 20.7257 15.1382 21.4727H13V22.5273H15.1382C15.1951 23.2743 15.3719 23.9881 15.6491 24.6499H13V25.7046H16.2026C16.7071 26.4912 17.3672 27.1688 18.139 27.6938L17.4576 28.8862H16.0824C15.8645 28.27 15.2764 27.8271 14.5864 27.8271C13.7117 27.8271 13 28.5388 13 29.4136C13 30.2883 13.7117 31 14.5864 31C15.2763 31 15.8645 30.5572 16.0824 29.9409H18.0697L19.054 28.2185C19.4846 28.4233 19.9397 28.5847 20.4136 28.6969V31H21.4683V28.8614C21.6438 28.8749 21.8211 28.8818 22 28.8818C22.1789 28.8818 22.3562 28.8749 22.5317 28.8614V31H23.5864V28.6969C24.0603 28.5847 24.5154 28.4233 24.946 28.2185L25.9303 29.9409H27.9176C28.1355 30.5572 28.7237 31 29.4136 31C30.2883 31 31 30.2883 31 29.4136C31 28.5388 30.2883 27.8271 29.4136 27.8271C28.7237 27.8271 28.1355 28.27 27.9176 28.8862H26.5424L25.861 27.6938C26.6329 27.1688 27.2929 26.4912 27.7974 25.7046H31V24.6499H28.3509C28.6281 23.9881 28.8049 23.2743 28.8618 22.5273H31V21.4727H28.8618C28.8049 20.7257 28.6281 20.0119 28.3509 19.3501H31V18.2954H27.7974C27.2929 17.5088 26.6328 16.8312 25.861 16.3062ZM20.6201 24.1182H19.5654V23.0567H18.502V24.118H17.4473V21.4685C17.4473 20.5938 18.1589 19.8821 19.0337 19.8821C19.9084 19.8821 20.6201 20.5938 20.6201 21.4685V24.1182ZM23.0582 23.0567H22.5273V24.118H21.4727V19.8821H23.0582C23.9335 19.8821 24.6455 20.5941 24.6455 21.4694C24.6455 22.3446 23.9334 23.0567 23.0582 23.0567ZM26.3896 24.1182H25.3349V19.8818H26.3896V24.1182Z" fill="white"/>
                                    </svg>
                                    <span class="phase">Phase 3</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Backend/API + Integrations</h3>
                                    <p>Explore providers building core banking backends, APIs, and integrations.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 1153 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.6</span></div>
                            </div>
                            <a href="{{url('/directory/focus/top-software-development-companies/api')}}" target="_blank" title="Backend/API + Integrations" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/virtusa.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.virtusa.com/services/engineer-automate/application-engineering/api-microservices" class="company-name" target="_blank" rel="nofollow" title="Virtusa">Virtusa</a>
                                            <div class="rating">
                                                <span>3.6</span>
                                                <span class="count">(9)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/aspire-systems.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.aspiresys.com/banking-financial-services/digital-solutions" class="company-name" target="_blank" rel="nofollow" title="Aspire Systems">Aspire Systems</a>
                                            <div class="rating">
                                                <span>4.2</span>
                                                <span class="count">(633)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/praxent.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://info.praxent.com/fintech" class="company-name" target="_blank" rel="nofollow" title="Praxent">Praxent</a>
                                            <div class="rating">
                                                <span>5.0</span>
                                                <span class="count">(5)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path d="M31 24.3813V25.2563C30.9993 25.5995 30.8628 25.9287 30.6201 26.1714C30.3774 26.4141 30.0483 26.5505 29.7051 26.5513H23.4883C23.649 27.9913 25.6357 29.4219 25.6582 29.438C25.7121 29.4784 25.7519 29.535 25.7725 29.5991C25.793 29.6633 25.7929 29.7322 25.7725 29.7964C25.752 29.8607 25.7121 29.917 25.6582 29.9575C25.6043 29.998 25.5391 30.0212 25.4717 30.0229H18.5283C18.4612 30.0232 18.3955 30.0023 18.3408 29.9634C18.2862 29.9244 18.2453 29.8687 18.2236 29.8052C18.2021 29.7417 18.2012 29.673 18.2207 29.6089C18.2402 29.5449 18.2789 29.4885 18.332 29.4478C19.3477 28.6603 20.6272 27.3163 20.5918 26.5513H14.2949C13.9517 26.5505 13.6226 26.4141 13.3799 26.1714C13.1372 25.9287 13.0007 25.5996 13 25.2563V24.3813H31ZM21.1904 24.7319C21.1061 24.7332 21.025 24.7676 20.9658 24.8276C20.9067 24.8877 20.8731 24.9689 20.873 25.0532C20.873 25.1376 20.9067 25.2187 20.9658 25.2788C21.025 25.3389 21.106 25.3732 21.1904 25.3745H22.7139C22.7982 25.3732 22.8783 25.3389 22.9375 25.2788C22.9968 25.2187 23.0303 25.1377 23.0303 25.0532C23.0302 24.9689 22.9967 24.8877 22.9375 24.8276C22.8783 24.7677 22.7981 24.7333 22.7139 24.7319H21.1904ZM29.7051 13.9771C30.0483 13.9778 30.3774 14.1143 30.6201 14.3569C30.8628 14.5996 30.9993 14.9288 31 15.272V23.7388H13V15.272C13.0007 14.9288 13.1372 14.5996 13.3799 14.3569C13.6226 14.1142 13.9517 13.9778 14.2949 13.9771H29.7051ZM24.1318 16.603C24.056 16.5671 23.9691 16.5613 23.8896 16.5884C23.8104 16.6155 23.745 16.6729 23.707 16.7476L21.3535 21.6753C21.3188 21.752 21.3159 21.8394 21.3447 21.9185C21.3737 21.9976 21.4327 22.0629 21.5088 22.0991C21.585 22.1353 21.6732 22.1404 21.7529 22.1128C21.8326 22.0852 21.898 22.0271 21.9355 21.9517L24.2881 17.0239C24.3221 16.9472 24.3251 16.8605 24.2959 16.7817C24.2667 16.703 24.2077 16.6391 24.1318 16.603ZM17.7734 17.5034C17.6882 17.5034 17.6062 17.5369 17.5459 17.5972C17.4856 17.6574 17.4521 17.7395 17.4521 17.8247V19.8813C17.4555 20.7242 16.0544 20.7272 16.0566 19.8853V17.8345C16.055 17.7503 16.0201 17.6697 15.96 17.6108C15.8999 17.5521 15.8193 17.519 15.7354 17.519C15.6514 17.519 15.5708 17.5521 15.5107 17.6108C15.4506 17.6697 15.4157 17.7503 15.4141 17.8345V19.8853C15.4449 21.5817 18.0645 21.5747 18.0947 19.8813V17.8247C18.0947 17.7395 18.0603 17.6574 18 17.5972C17.9398 17.5371 17.8585 17.5035 17.7734 17.5034ZM18.8721 17.5073C18.7882 17.4916 18.7014 17.5101 18.6309 17.5581C18.5605 17.6061 18.5113 17.6795 18.4951 17.7632C18.479 17.8469 18.4973 17.9336 18.5449 18.0044L19.4736 19.3735L18.5508 20.6431C18.5257 20.6771 18.5081 20.7163 18.498 20.7573C18.488 20.7985 18.4856 20.8414 18.4922 20.8833C18.4988 20.9252 18.5139 20.9654 18.5361 21.0015C18.5583 21.0375 18.5877 21.0685 18.6221 21.0933C18.6912 21.1432 18.7771 21.1641 18.8613 21.1509C18.9455 21.1377 19.0208 21.0915 19.0713 21.0229L19.8564 19.9399L20.582 21.0132C20.6305 21.0819 20.7044 21.1288 20.7871 21.144C20.8699 21.1592 20.9556 21.1413 21.0254 21.0942C21.0952 21.0472 21.1442 20.9746 21.1611 20.8921C21.178 20.8097 21.1618 20.7236 21.1162 20.6528L20.2578 19.3862L21.2539 18.0112C21.3015 17.9421 21.3209 17.8567 21.3066 17.7739C21.2923 17.6912 21.2458 17.617 21.1777 17.5679C21.1098 17.5189 21.0252 17.4989 20.9424 17.5112C20.8593 17.5237 20.7841 17.5683 20.7334 17.6353L19.875 18.8179L19.0781 17.6411C19.0298 17.5711 18.9557 17.523 18.8721 17.5073ZM27.0332 17.5034C26.9482 17.5035 26.8668 17.5371 26.8066 17.5972C26.7464 17.6574 26.7119 17.7395 26.7119 17.8247V19.8813C26.715 20.7238 25.3175 20.7273 25.3174 19.8853V17.8345C25.3157 17.7503 25.2808 17.6697 25.2207 17.6108C25.1607 17.5521 25.08 17.5191 24.9961 17.519C24.912 17.519 24.8306 17.552 24.7705 17.6108C24.7104 17.6697 24.6755 17.7503 24.6738 17.8345V19.8853C24.7047 21.5818 27.3243 21.5747 27.3545 19.8813V17.8247C27.3545 17.7395 27.321 17.6574 27.2607 17.5972C27.2005 17.5369 27.1184 17.5034 27.0332 17.5034ZM28.2646 17.5093C28.1804 17.5093 28.0992 17.5421 28.0391 17.6011C27.9791 17.6601 27.9449 17.7406 27.9434 17.8247V20.8335C27.9447 20.9177 27.9791 20.998 28.0391 21.0571C28.0992 21.1164 28.1802 21.1499 28.2646 21.1499C28.3491 21.1499 28.4301 21.1164 28.4902 21.0571C28.5502 20.998 28.5846 20.9177 28.5859 20.8335V17.8247C28.5844 17.7406 28.5502 17.6601 28.4902 17.6011C28.4301 17.5421 28.3489 17.5093 28.2646 17.5093Z" fill="white"/></svg>
                                    <span class="phase">Phase 3</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Fintech UI/UX Design</h3>
                                    <p>Find teams offering UI/UX design and product strategy for banking applications.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 8084 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 5.0</span></div>
                            </div>
                            <a href="{{url('/top-web-design-companies/fintech')}}" target="_blank" title="Fintech UI/UX Design" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/uxda.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.theuxda.com/" class="company-name" target="_blank" rel="nofollow" title="UXDA">UXDA</a>
                                            <div class="rating">
                                                <span>5.0</span>
                                                <span class="count">(20)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/qubstudio.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://qubstudio.com/?utm_source=goodfirms&utm_medium=directory&utm_campaign=uiux" class="company-name" target="_blank" rel="nofollow" title="Qubstudio">Qubstudio</a>
                                            <div class="rating">
                                                <span>4.9</span>
                                                <span class="count">(40)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/clay.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://clay.global/fintech" class="company-name" target="_blank" rel="nofollow" title="Clay">Clay</a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <span class="count">(23)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <path d="M21.664 18.5708C19.7729 18.5708 18.2344 20.1093 18.2344 22.0003C18.2344 23.8915 19.7729 25.43 21.664 25.43C23.555 25.43 25.0935 23.8915 25.0935 22.0003C25.0935 20.1093 23.555 18.5708 21.664 18.5708ZM23.7002 21.3545L21.2433 23.8114C21.1401 23.9145 21.0048 23.9662 20.8697 23.9662C20.7346 23.9662 20.5995 23.9147 20.4963 23.8114L19.5574 22.8725C19.3511 22.6664 19.3511 22.332 19.5574 22.1257C19.7635 21.9194 20.0979 21.9194 20.3042 22.1257L20.8697 22.6912L22.9534 20.6077C23.1595 20.4014 23.4939 20.4014 23.7002 20.6077C23.9065 20.8138 23.9065 21.1482 23.7002 21.3545Z" fill="white"/>
                                        <path d="M29.3101 17.8839L29.3096 17.8699C29.3017 17.697 29.2965 17.514 29.2933 17.3105C29.2787 16.318 28.4897 15.4971 27.4971 15.4416C25.4275 15.3261 23.8266 14.6513 22.4586 13.318L22.447 13.3068C22.0008 12.8977 21.3277 12.8977 20.8814 13.3068L20.8697 13.318C19.5018 14.6513 17.9008 15.3261 15.8313 15.4417C14.8388 15.4971 14.0497 16.318 14.035 17.3106C14.032 17.5128 14.0266 17.6957 14.0188 17.8699L14.018 17.9024C13.9777 20.0127 13.9278 22.6391 14.8064 25.023C15.2895 26.334 16.0212 27.4735 16.981 28.4103C18.0741 29.477 19.5059 30.3239 21.2365 30.9274C21.2928 30.947 21.3513 30.9629 21.4109 30.9749C21.495 30.9916 21.5796 31 21.6642 31C21.7488 31 21.8335 30.9916 21.9174 30.9749C21.977 30.9629 22.0359 30.9469 22.0925 30.9271C23.8211 30.3226 25.2513 29.4752 26.3435 28.4086C27.3029 27.4716 28.0346 26.3318 28.5181 25.0206C29.4 22.6295 29.3502 19.9982 29.3101 17.8839ZM21.6639 26.4861C19.1903 26.4861 17.1781 24.4739 17.1781 22.0003C17.1781 19.5267 19.1903 17.5144 21.6639 17.5144C24.1373 17.5144 26.1498 19.5267 26.1498 22.0003C26.1498 24.4739 24.1373 26.4861 21.6639 26.4861Z" fill="white"/>
                                    </svg>
                                    <span class="phase">Phase 3</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Fintech CyberSecurity</h3>
                                    <p>Browse providers offering end-to-end testing and security audits for banking applications.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 68 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.6</span></div>
                            </div>
                            <a href="{{url('/it-services/fintech')}}" target="_blank" title="Fintech CyberSecurity" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/palo-alto-networks.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.paloaltonetworks.com/industry/financial-services" class="company-name" target="_blank" rel="nofollow" title="Palo Alto Networks">Palo Alto Networks</a>
                                            <div class="rating">
                                                <span>4.6</span>
                                                <span class="count">(78)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/crowdstrike.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.crowdstrike.com/en-us/solutions/financial-services/" class="company-name" target="_blank" rel="nofollow" title="Crowdstrike">Crowdstrike</a>
                                            <div class="rating">
                                                <span>4.0</span>
                                                <span class="count">(4)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/fortinet.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.fortinet.com/uk/solutions/industries/financial-services" class="company-name" target="_blank" rel="nofollow" title="Fortinet">Fortinet</a>
                                            <div class="rating">
                                                <span>4.3</span>
                                                <span class="count">(27)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                                        <rect width="44" height="44" rx="6" fill="#444B55"/>
                                        <path d="M14.582 23.2285H13.5273C13.2361 23.2285 13 22.9924 13 22.7012V19.0098C13 18.7185 13.2361 18.4824 13.5273 18.4824H14.582V23.2285Z" fill="white"/>
                                        <path d="M18.2734 29.1172H16.6914C16.4002 29.1172 16.1641 28.8811 16.1641 28.5898V25.25H18.8008V28.5898C18.8008 28.8811 18.5647 29.1172 18.2734 29.1172Z" fill="white"/>
                                        <path d="M18.8047 17.5156H16.168C15.8767 17.5156 15.6406 17.7517 15.6406 18.043V23.668C15.6406 23.9592 15.8767 24.1953 16.168 24.1953H18.8047V17.5156Z" fill="white"/>
                                        <path d="M28.6714 14.0965C28.4669 13.9532 28.1978 13.9731 28.0177 14.1325C25.7628 16.1279 22.8665 17.3204 19.8594 17.4925V24.2185C22.8665 24.3906 25.7628 25.583 28.0177 27.5785C28.1161 27.6655 28.2409 27.711 28.3673 27.711C28.4615 27.711 28.5565 27.6857 28.642 27.6338C28.8023 27.5363 28.8945 27.3569 28.8945 27.1693V14.5401C28.8945 14.3653 28.8146 14.1968 28.6714 14.0965Z" fill="white"/>
                                        <path d="M29.9453 18.748V22.9639C30.5853 22.4824 31 21.7168 31 20.856C31 19.9953 30.5853 19.2296 29.9453 18.748Z" fill="white"/>
                                    </svg>
                                    <span class="phase">Phase 4</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Digital Marketing + Advertising</h3>
                                    <p>Explore agencies offering growth marketing and advertising for fintech brands.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 8084 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 5.0</span></div>
                            </div>
                            <a href="{{url('/digital-marketing-companies/fintech')}}" target="_blank" title="Digital Marketing + Advertising" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/fintech-digital.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.fintechdigital.com/" class="company-name" target="_blank" rel="nofollow" title="Fintech Digital">Fintech Digital</a>
                                            <div class="rating">
                                                <span>5.0</span>
                                                <span class="count">(12)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/nogood.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://nogood.io/fintech-marketing-agency/" class="company-name" target="_blank" rel="nofollow" title="NoGood">NoGood</a>
                                            <div class="rating">
                                                <span>4.6</span>
                                                <span class="count">(9)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/growth-gorilla.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.growthgorilla.co.uk/" class="company-name" target="_blank" rel="nofollow" title="Growth Gorilla">Growth Gorilla</a>
                                            <div class="rating">
                                                <span>4.5</span>
                                                <span class="count">(8)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="neobank-category">
                            <div class="category-head">
                                <div class="head-top">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none"><rect width="44" height="44" rx="6" fill="#444B55"/><path fill-rule="evenodd" clip-rule="evenodd" d="M27.7394 26.8811L25.3372 25.4943C24.8705 25.2248 24.2682 25.3854 23.9988 25.8526L23.9041 26.017C23.664 26.4334 23.2948 26.6987 22.8241 26.7951C22.3553 26.8912 21.9081 26.7906 21.5253 26.5035C20.7397 25.9141 19.9975 25.2632 19.3031 24.5688C18.6088 23.8746 17.958 23.1325 17.3687 22.3469C17.0815 21.964 16.9807 21.5168 17.0767 21.0478C17.1731 20.5772 17.439 20.2085 17.8551 19.9684L18.0194 19.8736C18.2472 19.7421 18.4067 19.5318 18.4749 19.2779C18.5427 19.0251 18.509 18.7619 18.3781 18.5352L16.9912 16.1331C16.7449 15.7066 16.2368 15.5373 15.7796 15.7128L15.7497 15.7242C15.2785 15.905 13.9797 16.3794 13.6307 16.7284C12.5985 17.7606 13.0401 19.6279 13.5006 20.8161C14.3071 22.8972 15.8368 24.9002 17.4045 26.4677C18.972 28.035 20.9749 29.5652 23.0557 30.3716C23.7777 30.6514 24.5901 30.8722 25.3695 30.8722C26.0218 30.8722 26.671 30.7143 27.1438 30.2415C27.4765 29.9088 27.97 28.5694 28.1508 28.1145L28.1625 28.0852C28.343 27.6312 28.1612 27.1246 27.7394 26.8811ZM26.9995 17.458C27.2266 17.5394 27.378 17.7548 27.378 17.996V20.7312H27.4845C27.7999 20.7312 28.056 20.9873 28.056 21.3027C28.056 21.6184 27.8002 21.8742 27.4845 21.8742H27.378V22.5068C27.378 22.8226 27.1219 23.0782 26.8065 23.0782C26.491 23.0782 26.2352 22.8226 26.2352 22.5068V21.8742H24.0851C23.8641 21.8742 23.6627 21.7466 23.5684 21.547C23.474 21.347 23.5033 21.1106 23.6437 20.9399L26.3651 17.6327C26.5182 17.4466 26.7723 17.3766 26.9995 17.458ZM26.2352 20.7312H25.2957L26.2352 19.5897V20.7312ZM22.3619 19.6028C22.4668 19.2182 22.4052 18.9317 22.1775 18.7516C21.9128 18.5424 21.4721 18.5053 21.1739 18.6677C20.9592 18.7846 20.8684 18.9818 20.8958 19.2707C20.9263 19.5849 20.6962 19.8643 20.382 19.8943C20.0676 19.9248 19.7887 19.6943 19.7584 19.3804C19.6861 18.6295 20.0027 18.0037 20.6269 17.6637C21.3307 17.2809 22.2601 17.3594 22.8868 17.8556C23.4809 18.3255 23.6915 19.0724 23.4644 19.9039C23.3098 20.4705 22.7746 20.8877 22.2087 21.3298C21.9671 21.5181 21.7103 21.7185 21.4775 21.9353H23.1381C23.4537 21.9353 23.7094 22.1914 23.7094 22.5068C23.7094 22.8226 23.4537 23.0782 23.1381 23.0782H20.3141C20.1173 23.0782 19.9341 22.9771 19.8297 22.8103C19.7251 22.6436 19.7141 22.4346 19.7999 22.2575C20.1887 21.4563 20.9188 20.8865 21.5053 20.4287C21.8625 20.1498 22.3071 19.8028 22.3619 19.6028ZM31 20.4431C31 22.4311 30.2256 24.2999 28.82 25.7058C28.7082 25.8171 28.5622 25.8732 28.4158 25.8732C28.2697 25.8732 28.1231 25.8171 28.0117 25.7058C27.7885 25.4825 27.7885 25.1206 28.0117 24.8974C29.2014 23.7077 29.857 22.1256 29.857 20.4431C29.857 16.969 27.031 14.143 23.5569 14.143C21.8742 14.143 20.2923 14.7984 19.1025 15.9881C18.8792 16.2113 18.5175 16.2113 18.2942 15.9881C18.071 15.7649 18.071 15.4031 18.2942 15.1799C19.7001 13.7744 21.5689 13 23.5569 13C27.6609 13 31 16.3389 31 20.4431Z" fill="white"/></svg>
                                    <span class="phase">Phase 4</span>
                                </div>
                                <div class="head-bottom">
                                    <h3>Customer Support</h3>
                                    <p>Find providers delivering customer support and BPO services for digital banking.</p>
                                </div>
                            </div>
                            <div class="neobank-provider-review">
                                <div class="provider-neobank-category"><span> 1225 Providers</span></div>
                                <div class="review-neobank-category"><span>Avg 4.9</span></div>
                            </div>
                            <a href="{{url('/bpo-services/fintech')}}" target="_blank" title="Customer Support" class="neobank-brs-provider">Browse Providers</a>
                            <div class="neobank-provider-list">
                                <h4>Top Providers</h4>
                                <div class="provider-main-list">
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/first-source.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.firstsource.com/industries/bfs" class="company-name" target="_blank" rel="nofollow" title="FirstSource">FirstSource</a>
                                            <div class="rating">
                                                <span>3.9</span>
                                                <span class="count">(949)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/wns.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.wns.com/industries/banking-and-financial-services/fintech-services" class="company-name" target="_blank" rel="nofollow" title="WNS">WNS</a>
                                            <div class="rating">
                                                <span>3.9</span>
                                                <span class="count">(1110)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="provider">
                                        <div class="logo-details">
                                            <img src="https://assets.goodfirms.co/static/img/payreto.png" class="logo" alt="Join Goodfirms sponsor" loading="lazy" width="52" height="52"/>
                                        </div>
                                        <div class="provider-details">
                                            <a href="https://www.payreto.com/industries/neobanks/#" class="company-name" target="_blank" rel="nofollow" title="Payreto">Payreto</a>
                                            <div class="rating">
                                                <span>5.0</span>
                                                <span class="count">(11)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="neobank-help-stack">
                        <div class="neobank-help-text">
                            <h3>Get expert help with your neobank stack</h3>
                            <p>Receive a tailored shortlist of vendors aligned with your requirements, budget, and development timeline.</p>
                        </div>
                        <a class="link-button footer-get-personalized-tracking" href="{{route('help-center')}}" target="_blank" title="Get Personalized Stack" >Get Personalized Stack</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="recipe-work">
            <div class="container">
                <div class="recipe-work-wrapper">
                    <div class="head-title-step">
                        <div class="recipe-head gl-header">
                            <h2>How the Neobank Recipe Works</h2>
                            <p>Understand the dependencies and relationships between categories to avoid compliance delays, rework, and integration issues.</p>
                        </div>
                        <div class="recipe-work-overview-grid">
                            <div class="main-overview-step">
                                <div class="overview-step">
                                    <div class="step-number">
                                        <span class="step">1</span>
                                    </div>
                                    <div class="step-details">
                                        <div class="step-intro">
                                            <h3>Foundation Layer</h3>
                                            <p>Early infrastructure decisions shape your neobank. Sponsor banks, licensing models, and BaaS choices influence which vendors you can work with.</p>
                                        </div>
                                        <ul class="check-list">
                                            <li>
                                                <div class="text">
                                                    <strong>Licensing & Regulatory Strategy</strong>
                                                    <p>Determine your path (bank charter vs sponsorship).</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>Sponsor Bank Selection</strong>
                                                    <p>Select a bank partner with the right capabilities.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>BaaS Platform Decision</strong>
                                                    <p>Integrated platform vs best-of-breed approach.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-overview-step">
                                <div class="overview-step">
                                    <div class="step-number">
                                        <span class="step">2</span>
                                    </div>
                                    <div class="step-details">
                                        <div class="step-intro">
                                            <h3>Compliance & Risk Infrastructure</h3>
                                            <p>Establish compliance and risk controls before launch to meet regulatory expectations and protect users from fraud.</p>
                                        </div>
                                        <ul class="check-list">
                                            <li>
                                                <div class="text">
                                                    <strong>Card Issuing / BIN Sponsor</strong>
                                                    <p>Enable licensed debit & credit card issuance.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>Card Processor</strong>
                                                    <p>Handle authorization & settlement flows.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>KYC / KYB Verification</strong>
                                                    <p>Verify customer & business identity.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>AML Screening</strong>
                                                    <p>Monitor transactions for compliance risk.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>Fraud & Risk Management</strong>
                                                    <p>Detect fraud across accounts & cards.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-overview-step">
                                <div class="overview-step">
                                    <div class="step-number">
                                        <span class="step">3</span>
                                    </div>
                                    <div class="step-details">
                                        <div class="step-intro">
                                            <h3>Product & Technical Build</h3>
                                            <p>Build customer-facing products & core systems that align with your selected infrastructure, compliance requirements, and operational model.</p>
                                        </div>
                                        <ul class="check-list">
                                            <li>
                                                <div class="text">
                                                    <strong>Mobile & Web Development</strong>
                                                    <p>Build customer-facing banking applications.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>Backend / API Integrations</strong>
                                                    <p>Develop core systems & integrations.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>UI / UX & Product Design</strong>
                                                    <p>Design compliant banking experiences.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>QA & Security Testing</strong>
                                                    <p>Test systems & validate security.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-overview-step">
                                <div class="overview-step">
                                    <div class="step-number">
                                        <span class="step">4</span>
                                    </div>
                                    <div class="step-details">
                                        <div class="step-intro">
                                            <h3>Launch, Growth & Operations</h3>
                                            <p>Stabilize and scale the business through disciplined marketing execution and structured customer support operations.</p>
                                        </div>
                                        <ul class="check-list">
                                            <li>
                                                <div class="text">
                                                    <strong>Digital Marketing</strong>
                                                    <p>Drive growth and user acquisition.</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="text">
                                                    <strong>Customer Support / BPO</strong>
                                                    <p>Provide support and back-office ops.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dependency-recipe">
                        <div class="recipe-bottom">
                            <div class="header-title">
                                <h3>Key Dependencies to Understand</h3>
                            </div>
                            <ul class="key-dependencies-list">
                                <li>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <rect width="32" height="32" rx="6" fill="#D9D9D9"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M23.8203 22.8905C23.9743 22.8905 24.1208 22.9582 24.2207 23.0751C24.3768 23.2564 24.7613 23.7386 24.9668 24.288C25.0274 24.4501 25.0041 24.6313 24.9053 24.7733C24.8069 24.9148 24.6456 24.9999 24.4727 24.9999H7.52735C7.35443 24.9999 7.19309 24.9148 7.09473 24.7733C6.99595 24.6313 6.97264 24.4501 7.03321 24.288C7.23865 23.7386 7.62318 23.2565 7.7793 23.0751C7.87921 22.9582 8.02571 22.8905 8.17969 22.8905H23.8203ZM12.3125 21.8358H9.11328V15.4726H12.3125V21.8358ZM17.5781 21.8358H14.4141V15.4726H17.5781V21.8358ZM22.8906 21.8358H19.6914V15.4726H22.8906V21.8358ZM25 12.3085C24.7678 13.3202 23.9657 14.1553 23.8584 14.2626C23.7594 14.3619 23.6216 14.4179 23.4854 14.4179H8.51465L8.41309 14.4071C8.31212 14.3868 8.21593 14.3372 8.1416 14.2626C8.03431 14.1553 7.23217 13.3202 7 12.3085H25ZM15.7637 7.05557C15.912 6.98145 16.0871 6.9815 16.2354 7.05557L24.6641 11.2538H7.33496L15.7637 7.05557Z" fill="#444B55"/>
                                        </svg>
                                    </div>
                                    <div class="depend-title-desc">
                                        <h4>Sponsor Bank → Compliance Vendors</h4>
                                        <p>Sponsor banks maintain approved KYC and AML vendor lists. Selecting your sponsor bank early simplifies compliance and onboarding.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <rect width="32" height="32" rx="6" fill="#D9D9D9"/>
                                            <rect width="32" height="32" rx="6" fill="#D9D9D9"/>
                                            <path d="M23.92 9.87988H8.08C7.48456 9.87988 7 10.3644 7 10.9599V12.7599H25V10.9599C25 10.3644 24.5154 9.87988 23.92 9.87988Z" fill="#444B55"/>
                                            <path d="M7 21.0399C7 21.6354 7.48456 22.1199 8.08 22.1199H23.92C24.5154 22.1199 25 21.6354 25 21.0399V14.9199H7V21.0399ZM10.24 17.0799H16.72C16.9187 17.0799 17.08 17.2412 17.08 17.4399C17.08 17.6386 16.9187 17.7999 16.72 17.7999H10.24C10.0413 17.7999 9.88 17.6386 9.88 17.4399C9.88 17.2412 10.0413 17.0799 10.24 17.0799ZM10.24 18.5199H13.84C14.0387 18.5199 14.2 18.6812 14.2 18.8799C14.2 19.0786 14.0387 19.2399 13.84 19.2399H10.24C10.0413 19.2399 9.88 19.0786 9.88 18.8799C9.88 18.6812 10.0413 18.5199 10.24 18.5199Z" fill="#444B55"/>
                                        </svg>
                                    </div>
                                    <div class="depend-title-desc">
                                        <h4>Card Issuing → Processing Partner</h4>
                                        <p>Card issuers such as Marqeta or Lithic often determine which processing partners you can use, due to exclusive or preferred integrations..</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <rect width="32" height="32" rx="6" fill="#D9D9D9"/>
                                            <path d="M21.1328 21.9766C20.5438 21.9766 20.0386 22.3406 19.8295 22.8555H18.6016V23.9102H19.8295C20.0386 24.425 20.5438 24.7891 21.1328 24.7891C21.9082 24.7891 22.5391 24.1582 22.5391 23.3828C22.5391 22.6074 21.9082 21.9766 21.1328 21.9766Z" fill="#444B55"/>
                                            <path d="M23.5938 18.9883C23.3626 18.9883 23.1445 19.0447 22.9519 19.1439L21.6462 18.0558C21.5514 17.9768 21.432 17.9336 21.3086 17.9336H18.6016V18.9883H21.1177L22.2625 19.9424C22.2141 20.0843 22.1875 20.2363 22.1875 20.3945C22.1875 21.1699 22.8183 21.8008 23.5938 21.8008C24.3692 21.8008 25 21.1699 25 20.3945C25 19.6191 24.3692 18.9883 23.5938 18.9883Z" fill="#444B55"/>
                                            <path d="M23.5938 14.5938C23.0048 14.5938 22.4995 14.9578 22.2905 15.4727H18.6016V16.5273H22.2905C22.4995 17.0422 23.0048 17.4062 23.5938 17.4062C24.3692 17.4062 25 16.7754 25 16C25 15.2246 24.3692 14.5938 23.5938 14.5938Z" fill="#444B55"/>
                                            <path d="M21.6462 13.9442L22.9519 12.856C23.1445 12.9553 23.3626 13.0117 23.5938 13.0117C24.3692 13.0117 25 12.3809 25 11.6055C25 10.8301 24.3692 10.1992 23.5938 10.1992C22.8183 10.1992 22.1875 10.8301 22.1875 11.6055C22.1875 11.7637 22.2141 11.9157 22.2625 12.0576L21.1177 13.0117H18.6016V14.0664H21.3086C21.432 14.0664 21.5514 14.0232 21.6462 13.9442Z" fill="#444B55"/>
                                            <path d="M21.1328 10.0234C21.9082 10.0234 22.5391 9.39259 22.5391 8.61719C22.5391 7.84178 21.9082 7.21094 21.1328 7.21094C20.5438 7.21094 20.0386 7.57502 19.8295 8.08984H18.6016V9.14453H19.8295C20.0386 9.65936 20.5438 10.0234 21.1328 10.0234Z" fill="#444B55"/>
                                            <path d="M12.2734 16C12.2734 18.0354 13.9294 19.6914 15.9648 19.6914C16.5307 19.6914 17.0671 19.5633 17.5469 19.3347V12.6653C17.0671 12.4367 16.5307 12.3086 15.9648 12.3086C13.9294 12.3086 12.2734 13.9646 12.2734 16Z" fill="#444B55"/>
                                            <path d="M17.0195 7.03516H14.9102C14.6189 7.03516 14.3828 7.27127 14.3828 7.5625V8.24893C13.3933 8.45051 12.4463 8.84282 11.6028 9.40061L11.1173 8.91514C10.9113 8.70919 10.5775 8.70919 10.3715 8.91514L8.87998 10.4067C8.67404 10.6126 8.67404 10.9465 8.87998 11.1524L9.36545 11.638C8.80766 12.4815 8.41536 13.4284 8.21377 14.418H7.52734C7.23611 14.418 7 14.6541 7 14.9453V17.0547C7 17.3459 7.23611 17.582 7.52734 17.582H8.21377C8.41536 18.5716 8.80766 19.5185 9.36545 20.3621L8.87995 20.8476C8.78105 20.9465 8.7255 21.0806 8.7255 21.2205C8.7255 21.3603 8.78105 21.4944 8.87995 21.5933L10.3715 23.0849C10.5775 23.2908 10.9113 23.2908 11.1173 23.0849L11.6028 22.5994C12.4463 23.1572 13.3933 23.5495 14.3828 23.7511V24.4375C14.3828 24.7287 14.6189 24.9648 14.9102 24.9648H17.0195C17.3108 24.9648 17.5469 24.7287 17.5469 24.4375V20.4746C17.0518 20.6502 16.5194 20.7461 15.9648 20.7461C13.3478 20.7461 11.2188 18.617 11.2188 16C11.2188 13.383 13.3478 11.2539 15.9648 11.2539C16.5194 11.2539 17.0518 11.3498 17.5469 11.5254V7.5625C17.5469 7.27127 17.3108 7.03516 17.0195 7.03516Z" fill="#444B55"/>
                                        </svg>
                                    </div>
                                    <div class="depend-title-desc">
                                        <h4>BaaS Platform → Integration Scope</h4>
                                        <p>Full BaaS platforms like Unit and Synapse include ledger, compliance, and card issuing capabilities. Choosing one can significantly reduce the number of separate integrations required.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <rect width="32" height="32" rx="6" fill="#D9D9D9"/>
                                            <path d="M24.5 16.3C24.4989 18.607 23.603 20.8193 22.0092 22.4506C20.4154 24.0819 18.254 24.9989 15.9999 25C14.3908 25.0007 12.8145 24.5336 11.4546 23.6532C10.0946 22.7727 9.00692 21.5151 8.31801 20.0267C7.62911 18.5382 7.36733 16.8801 7.56315 15.2454C7.75896 13.6106 8.40432 12.0663 9.42412 10.7923C10.2189 9.79273 11.2217 8.98741 12.3594 8.43512C13.497 7.88284 14.7408 7.59752 15.9999 7.6C16.3528 7.60154 16.7052 7.62538 17.0551 7.6714C16.8006 8.01766 16.6044 8.40498 16.4745 8.8174C16.3162 8.8072 16.1585 8.8 15.9999 8.8C14.9711 8.79823 13.9536 9.01945 13.0143 9.44908C12.075 9.87871 11.2352 10.507 10.5502 11.2927C11.3325 11.8759 12.9305 13.3078 12.4627 14.9842C12.3972 15.1791 12.3718 15.3857 12.388 15.5911C12.4043 15.7966 12.4618 15.9963 12.5571 16.1779C12.9475 16.8733 13.8784 17.1226 13.8878 17.125C13.9605 17.149 15.1734 17.575 15.4395 18.5611C15.5952 19.1377 15.3988 19.7578 14.8565 20.4046C14.3347 21.0606 13.6445 21.5547 12.8634 21.8314C12.4167 22.0093 12.1635 22.1116 12.016 22.5916C13.5591 23.618 15.4233 24.0116 17.2372 23.694C19.0511 23.3764 20.6814 22.371 21.8034 20.878C21.8386 20.8312 21.8688 20.782 21.9028 20.7346C21.695 19.5046 21.3195 19.3546 20.8922 19.1866C20.6189 19.0978 20.3685 18.9475 20.1594 18.7468C19.9107 18.4668 19.6952 18.1578 19.5172 17.8261C19.12 17.1559 18.6698 16.3957 17.6413 15.8692L17.4271 15.76C15.91 14.9899 14.9943 14.5249 15.859 11.8762C15.9781 11.5048 16.1619 11.1585 16.4015 10.8541C16.6609 11.9806 17.391 13.4248 18.5857 15.1663C18.7569 15.4153 18.9841 15.6185 19.2482 15.7588C19.5122 15.8991 19.8053 15.9724 20.1028 15.9724C20.4003 15.9724 20.6935 15.8991 20.9575 15.7588C21.2215 15.6185 21.4487 15.4153 21.6199 15.1663C22.3155 14.187 22.9144 13.1395 23.4079 12.0391C24.1237 13.3397 24.4999 14.8072 24.5 16.3ZM19.3059 14.65C18.438 13.3843 17.1724 11.3143 17.1724 10C17.1724 9.20435 17.4812 8.44129 18.0308 7.87868C18.5805 7.31607 19.3261 7 20.1034 7C20.8808 7 21.6263 7.31607 22.176 7.87868C22.7257 8.44129 23.0345 9.20435 23.0345 10C23.0345 11.3143 21.7688 13.3843 20.901 14.65C20.8109 14.7809 20.6915 14.8876 20.5527 14.9614C20.4139 15.0351 20.2598 15.0735 20.1034 15.0735C19.947 15.0735 19.793 15.0351 19.6542 14.9614C19.5154 14.8876 19.3959 14.7809 19.3059 14.65ZM20.1034 11.5C20.3933 11.5 20.6766 11.412 20.9176 11.2472C21.1586 11.0824 21.3465 10.8481 21.4574 10.574C21.5683 10.2999 21.5973 9.99834 21.5408 9.70736C21.4842 9.41639 21.3447 9.14912 21.1397 8.93934C20.9347 8.72956 20.6736 8.5867 20.3893 8.52882C20.105 8.47094 19.8104 8.50065 19.5426 8.61418C19.2748 8.72771 19.0459 8.91997 18.8849 9.16664C18.7238 9.41332 18.6379 9.70333 18.6379 10C18.6379 10.3978 18.7923 10.7794 19.0671 11.0607C19.342 11.342 19.7147 11.5 20.1034 11.5Z" fill="#444B55"/>
                                        </svg>
                                    </div>
                                    <div class="depend-title-desc">
                                        <h4>Region → Regulatory Requirements</h4>
                                        <p>Licensing and compliance requirements vary across the US, EU, and APAC. Your target region determines which regulatory advisors and compliance vendors are needed.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="timeline-phase">
            <div class="container">
                <div class="timeline-phase-wrapper">
                    <div class="timline-header">
                        <div class="timeline-head gl-header">
                            <h2>Typical Timeline & Phases</h2>
                            <p>Understand how long each phase of neobank development typically takes, including regulatory approvals, build, and launch.</p>
                        </div>
                        <div class="timelie-overview">
                            <div class="timeline-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53" fill="none">
                                    <rect width="53" height="53" rx="26.5" fill="#1F2335"/>
                                    <path d="M38.511 16.7145V32.1626C38.5102 32.3093 38.479 32.454 38.4194 32.5872C38.3599 32.7204 38.2734 32.839 38.1657 32.935C36.2535 34.6382 34.4253 35.2523 32.6821 35.2523C30.3157 35.2523 28.1057 34.1271 26.0497 33.0831C22.7273 31.3902 19.8391 29.924 16.4866 32.648V38.3419C16.4866 38.615 16.3811 38.877 16.1934 39.0701C16.0056 39.2633 15.751 39.3718 15.4855 39.3718C15.22 39.3718 14.9653 39.2633 14.7776 39.0701C14.5898 38.877 14.4844 38.615 14.4844 38.3419V16.7145C14.4853 16.5678 14.5168 16.423 14.5765 16.2898C14.6363 16.1566 14.7231 16.038 14.831 15.9421C19.336 11.9282 23.3792 13.9841 26.9432 15.7979C30.377 17.5462 33.3541 19.0575 36.8542 15.9421C36.9989 15.8131 37.1765 15.7295 37.3659 15.7012C37.5554 15.6728 37.7488 15.701 37.9232 15.7823C38.0976 15.8636 38.2456 15.9946 38.3498 16.1598C38.454 16.3251 38.51 16.5176 38.511 16.7145Z" fill="#E7E8EF"/>
                                </svg>
                            </div>
                            <div class="timeline-sect">
                                <div class="timeline">
                                    <div class="timeline-wrapper">
                                        <div class="timeline-head-desc">
                                            <div class="title">
                                                <h4>Phase 1: Foundation</h4>
                                                <span>3-6 months</span>
                                            </div>
                                            <p class="timeline-card-desc">Set up the compliance framework and core banking structure.</p>
                                        </div>
                                        <div class="timeline-steps-desc">
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Regulatory Alignment (Month 1-2)</strong>
                                                    <p class="sub-menu-desc">Define your operating model and confirm compliance requirements with your sponsor bank.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                 <div class="paragraph-title-timeline">
                                                    <strong>Sponsor Bank Onboarding (Month 2-4)</strong>
                                                    <p class="sub-menu-desc">Complete due diligence, negotiate terms, and finalize sponsor bank agreements.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Infrastructure Finalization (Month 3-5)</strong>
                                                    <p class="sub-menu-desc">Evaluate BaaS providers or modular vendors and confirm the infrastructure model.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="milestone">
                                    <div class="milestone-wrapper">
                                        <div class="header-title">
                                            <h4>Key Milestones</h4>
                                        </div>
                                        <ul class="milstone-list">
                                            <li class="milestone-item">
                                                <span class="list-title">Regulatory approval received</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Sponsor bank contract signed</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">BaaS platform integration started</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Compliance vendors approved</span>
                                            </li>
                                        </ul>
                                        <div class="delay-box-milestone">
                                            <div class="vector-icon-title">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20" viewBox="0 0 22 20" fill="none"><path d="M21.6857 16.4089L13.0973 1.22205C12.8826 0.849982 12.5763 0.541479 12.2085 0.327123C11.8407 0.112767 11.4243 0 11.0005 0C10.5767 0 10.1603 0.112767 9.79251 0.327123C9.42472 0.541479 9.11834 0.849982 8.90372 1.22205L0.315323 16.4089C0.108824 16.7688 0 17.1781 0 17.5949C0 18.0117 0.108824 18.421 0.315323 18.7809C0.52719 19.1552 0.833053 19.4654 1.20153 19.6796C1.57 19.8938 1.98781 20.0044 2.41209 19.9999H19.5889C20.0128 20.004 20.4302 19.8933 20.7983 19.6791C21.1664 19.4649 21.472 19.1549 21.6837 18.7809C21.8905 18.4212 21.9997 18.012 22 17.5952C22.0003 17.1784 21.8919 16.769 21.6857 16.4089ZM10.2148 7.99999C10.2148 7.78782 10.2976 7.58433 10.4449 7.43431C10.5923 7.28428 10.7921 7.2 11.0005 7.2C11.2089 7.2 11.4087 7.28428 11.556 7.43431C11.7034 7.58433 11.7862 7.78782 11.7862 7.99999V11.9999C11.7862 12.2121 11.7034 12.4156 11.556 12.5656C11.4087 12.7157 11.2089 12.7999 11.0005 12.7999C10.7921 12.7999 10.5923 12.7157 10.4449 12.5656C10.2976 12.4156 10.2148 12.2121 10.2148 11.9999V7.99999ZM11.0005 16.7999C10.7674 16.7999 10.5395 16.7295 10.3457 16.5977C10.1519 16.4658 10.0009 16.2784 9.91169 16.0591C9.82249 15.8399 9.79915 15.5986 9.84462 15.3658C9.8901 15.133 10.0023 14.9192 10.1672 14.7514C10.332 14.5836 10.542 14.4693 10.7706 14.423C10.9992 14.3767 11.2361 14.4004 11.4515 14.4913C11.6668 14.5821 11.8509 14.7359 11.9804 14.9332C12.1099 15.1306 12.179 15.3626 12.179 15.5999C12.179 15.9182 12.0548 16.2234 11.8338 16.4484C11.6128 16.6735 11.3131 16.7999 11.0005 16.7999Z" fill="#E7E8EF"/></svg>
                                                <strong>Common Delays</strong>
                                            </div>
                                            <ul>
                                                <li>Regulatory approval timelines (2-4 months)</li>
                                                <li>Sponsor bank due diligence (6-8 weeks)</li>
                                                <li>Compliance vendor approval process</li>
                                                <li>Legal contract negotiations</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timelie-overview">
                            <div class="timeline-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" fill="none"><rect width="53" height="53" fill="#1F2335" rx="26.5"/><path fill="#fff" d="M24.608 27.476c0-.938.508-1.778 1.33-2.192L28.1 24.17a2.45 2.45 0 0 1 1.103-.262h2.973V19c0-1.658-1.33-3-2.973-3h-9.73c-1.643 0-2.973 1.342-2.973 3v14.182c0 1.658 1.33 3 2.973 3h7.416a8.65 8.65 0 0 1-2.28-5.858zm-5.135-8.203h7.568c.447 0 .81.366.81.818a.815.815 0 0 1-.81.818h-7.568a.815.815 0 0 1-.81-.818c0-.452.362-.818.81-.818m3.243 8.182h-3.243a.815.815 0 0 1-.81-.819c0-.451.362-.818.81-.818h3.243c.448 0 .811.367.811.818a.815.815 0 0 1-.81.819m1.081-3.273h-4.324a.815.815 0 0 1-.81-.818c0-.452.362-.819.81-.819h4.324c.448 0 .811.367.811.819a.815.815 0 0 1-.81.818m12.26 2.56-2.162-1.108a.8.8 0 0 0-.368-.088h-4.324a.8.8 0 0 0-.368.088l-2.162 1.107a.82.82 0 0 0-.443.73v2.856c0 2.898 1.794 5.53 4.469 6.55a1.86 1.86 0 0 0 1.335 0c2.671-1.02 4.466-3.652 4.466-6.55V27.47a.82.82 0 0 0-.443-.73m-2.465 3.427-1.946 2.198a.81.81 0 0 1-1.21 0L29.137 30.9a.824.824 0 0 1 .065-1.155.807.807 0 0 1 1.146.065l.693.782 1.34-1.515a.81.81 0 0 1 1.146-.066.824.824 0 0 1 .065 1.156z"/></svg>
                            </div>
                            <div class="timeline-sect">
                                <div class="timeline">
                                    <div class="timeline-wrapper">
                                        <div class="timeline-head-desc">
                                            <div class="title">
                                                <h4>Phase 2: Compliance & Risk Setup</h4>
                                                <span>4-8 months</span>
                                            </div>
                                            <p class="timeline-card-desc">Implement onboarding, monitoring, and fraud control systems.</p>
                                        </div>
                                        <div class="timeline-steps-desc">
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Card Program Structuring (Month 1-3)</strong>
                                                    <p class="sub-menu-desc">Finalize BIN sponsorship and configure debit & credit card issuance.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                 <div class="paragraph-title-timeline">
                                                    <strong>Processing Integration (Month 2-4)</strong>
                                                    <p class="sub-menu-desc">Integrate authorization, clearing, and settlement systems for card transactions.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Identity Verification Implementation (Month 1-3)</strong>
                                                    <p class="sub-menu-desc">Deploy customer and business identity verification workflows.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Transaction Monitoring Setup (Month 2-4)</strong>
                                                    <p class="sub-menu-desc">Implement AML screening and regulatory reporting systems.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Fraud Control Deployment (Month 2-4)</strong>
                                                    <p class="sub-menu-desc">Configure real-time fraud detection for accounts, cards, and payments.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="milestone">
                                    <div class="milestone-wrapper">
                                        <div class="header-title">
                                            <h4>Key Milestones</h4>
                                        </div>
                                        <ul class="milstone-list">
                                            <li class="milestone-item">
                                                <span class="list-title">Card program configured</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Processing integration completed</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">KYC and AML systems live</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Fraud monitoring active</span>
                                            </li>
                                        </ul>
                                        <div class="delay-box-milestone">
                                            <div class="vector-icon-title">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20" viewBox="0 0 22 20" fill="none"><path d="M21.6857 16.4089L13.0973 1.22205C12.8826 0.849982 12.5763 0.541479 12.2085 0.327123C11.8407 0.112767 11.4243 0 11.0005 0C10.5767 0 10.1603 0.112767 9.79251 0.327123C9.42472 0.541479 9.11834 0.849982 8.90372 1.22205L0.315323 16.4089C0.108824 16.7688 0 17.1781 0 17.5949C0 18.0117 0.108824 18.421 0.315323 18.7809C0.52719 19.1552 0.833053 19.4654 1.20153 19.6796C1.57 19.8938 1.98781 20.0044 2.41209 19.9999H19.5889C20.0128 20.004 20.4302 19.8933 20.7983 19.6791C21.1664 19.4649 21.472 19.1549 21.6837 18.7809C21.8905 18.4212 21.9997 18.012 22 17.5952C22.0003 17.1784 21.8919 16.769 21.6857 16.4089ZM10.2148 7.99999C10.2148 7.78782 10.2976 7.58433 10.4449 7.43431C10.5923 7.28428 10.7921 7.2 11.0005 7.2C11.2089 7.2 11.4087 7.28428 11.556 7.43431C11.7034 7.58433 11.7862 7.78782 11.7862 7.99999V11.9999C11.7862 12.2121 11.7034 12.4156 11.556 12.5656C11.4087 12.7157 11.2089 12.7999 11.0005 12.7999C10.7921 12.7999 10.5923 12.7157 10.4449 12.5656C10.2976 12.4156 10.2148 12.2121 10.2148 11.9999V7.99999ZM11.0005 16.7999C10.7674 16.7999 10.5395 16.7295 10.3457 16.5977C10.1519 16.4658 10.0009 16.2784 9.91169 16.0591C9.82249 15.8399 9.79915 15.5986 9.84462 15.3658C9.8901 15.133 10.0023 14.9192 10.1672 14.7514C10.332 14.5836 10.542 14.4693 10.7706 14.423C10.9992 14.3767 11.2361 14.4004 11.4515 14.4913C11.6668 14.5821 11.8509 14.7359 11.9804 14.9332C12.1099 15.1306 12.179 15.3626 12.179 15.5999C12.179 15.9182 12.0548 16.2234 11.8338 16.4484C11.6128 16.6735 11.3131 16.7999 11.0005 16.7999Z" fill="#E7E8EF"/></svg>
                                                <strong>Common Delays</strong>
                                            </div>
                                            <ul>
                                                <li>Processor and BIN approval timelines</li>
                                                <li>Integration complexity between vendors</li>
                                                <li>High false positives during testing</li>
                                                <li>Compliance review iterations</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timelie-overview">
                            <div class="timeline-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53" fill="none">
                                    <rect width="53" height="53" rx="26.5" fill="#1F2335"/>
                                    <path d="M21.2199 23.6146L17.7568 26.5002L21.2199 29.3859C21.3348 29.48 21.4299 29.5959 21.4997 29.727C21.5695 29.858 21.6127 30.0016 21.6268 30.1494C21.6409 30.2973 21.6255 30.4464 21.5817 30.5883C21.5378 30.7301 21.4663 30.8619 21.3713 30.976C21.2762 31.0901 21.1595 31.1843 21.0279 31.253C20.8963 31.3218 20.7524 31.3639 20.6045 31.3768C20.4565 31.3896 20.3075 31.3731 20.166 31.3281C20.0245 31.2831 19.8933 31.2106 19.7799 31.1146L15.2799 27.3646C15.1532 27.259 15.0512 27.1269 14.9813 26.9775C14.9113 26.8281 14.875 26.6652 14.875 26.5002C14.875 26.3353 14.9113 26.1724 14.9813 26.023C15.0512 25.8736 15.1532 25.7414 15.2799 25.6359L19.7799 21.8859C20.0095 21.6977 20.3041 21.6079 20.5996 21.6361C20.8951 21.6642 21.1675 21.8079 21.3574 22.036C21.5474 22.264 21.6395 22.5579 21.6138 22.8536C21.588 23.1493 21.4465 23.4228 21.2199 23.6146ZM37.7199 25.6359L33.2199 21.8859C33.1066 21.7899 32.9754 21.7174 32.8339 21.6724C32.6924 21.6274 32.5434 21.6108 32.3954 21.6237C32.2475 21.6366 32.1036 21.6787 31.972 21.7474C31.8404 21.8162 31.7237 21.9104 31.6286 22.0245C31.5336 22.1386 31.4621 22.2703 31.4182 22.4122C31.3744 22.5541 31.359 22.7032 31.3731 22.8511C31.3872 22.9989 31.4304 23.1425 31.5002 23.2735C31.57 23.4046 31.6651 23.5205 31.7799 23.6146L35.2431 26.5002L31.7799 29.3859C31.6651 29.48 31.57 29.5959 31.5002 29.727C31.4304 29.858 31.3872 30.0016 31.3731 30.1494C31.359 30.2973 31.3744 30.4464 31.4182 30.5883C31.4621 30.7301 31.5336 30.8619 31.6286 30.976C31.7237 31.0901 31.8404 31.1843 31.972 31.253C32.1036 31.3218 32.2475 31.3639 32.3954 31.3768C32.5434 31.3896 32.6924 31.3731 32.8339 31.3281C32.9754 31.2831 33.1066 31.2106 33.2199 31.1146L37.7199 27.3646C37.8467 27.259 37.9487 27.1269 38.0186 26.9775C38.0886 26.8281 38.1249 26.6652 38.1249 26.5002C38.1249 26.3353 38.0886 26.1724 38.0186 26.023C37.9487 25.8736 37.8467 25.7414 37.7199 25.6359ZM29.8843 17.1927C29.7455 17.1422 29.598 17.1196 29.4504 17.1261C29.3027 17.1326 29.1578 17.1681 29.0239 17.2306C28.89 17.2931 28.7698 17.3814 28.67 17.4904C28.5702 17.5994 28.4929 17.727 28.4424 17.8659L22.4424 34.3659C22.3407 34.6462 22.3545 34.9555 22.4807 35.2257C22.607 35.4959 22.8353 35.7049 23.1156 35.8068C23.2386 35.8522 23.3688 35.8754 23.4999 35.8752C23.7309 35.8753 23.9563 35.8042 24.1455 35.6717C24.3347 35.5392 24.4785 35.3517 24.5574 35.1346L30.5574 18.6346C30.6079 18.4957 30.6306 18.3483 30.6241 18.2007C30.6176 18.053 30.5821 17.9081 30.5196 17.7742C30.4571 17.6403 30.3688 17.5201 30.2598 17.4203C30.1508 17.3205 30.0232 17.2432 29.8843 17.1927Z" fill="#E7E8EF"/>
                                </svg>
                            </div>
                            <div class="timeline-sect">
                                <div class="timeline">
                                    <div class="timeline-wrapper">
                                        <div class="timeline-head-desc">
                                            <div class="title">
                                                <h4>Phase 3: Product & Technical Build</h4>
                                                <span>4-8 months</span>
                                            </div>
                                            <p class="timeline-card-desc">Develop customer-facing applications and core systems.</p>
                                        </div>
                                        <div class="timeline-steps-desc">
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Backend Development (Month 1-5)</strong>
                                                    <p class="sub-menu-desc">Build core banking systems, integrate BaaS APIs, and establish ledger infrastructure.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                 <div class="paragraph-title-timeline">
                                                    <strong>Mobile App Development (Month 2-6)</strong>
                                                    <p class="sub-menu-desc">Develop iOS & Android applications with secure authentication and UX design.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Product & Experience Design (Month 1-4)</strong>
                                                    <p class="sub-menu-desc">Define user journeys and finalize compliant product workflows.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Security & QA Testing (Month 5-8)</strong>
                                                    <p class="sub-menu-desc">Conduct penetration testing, compliance validation, and end-to-end system testing.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="milestone">
                                    <div class="milestone-wrapper">
                                        <div class="header-title">
                                            <h4>Key Milestones</h4>
                                        </div>
                                        <ul class="milstone-list">
                                            <li class="milestone-item">
                                                <span class="list-title">API integrations completed</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Mobile apps submitted to stores</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Security audits passed</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Production-ready build finalized</span>
                                            </li>
                                        </ul>
                                        <div class="delay-box-milestone">
                                            <div class="vector-icon-title">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20" viewBox="0 0 22 20" fill="none"><path d="M21.6857 16.4089L13.0973 1.22205C12.8826 0.849982 12.5763 0.541479 12.2085 0.327123C11.8407 0.112767 11.4243 0 11.0005 0C10.5767 0 10.1603 0.112767 9.79251 0.327123C9.42472 0.541479 9.11834 0.849982 8.90372 1.22205L0.315323 16.4089C0.108824 16.7688 0 17.1781 0 17.5949C0 18.0117 0.108824 18.421 0.315323 18.7809C0.52719 19.1552 0.833053 19.4654 1.20153 19.6796C1.57 19.8938 1.98781 20.0044 2.41209 19.9999H19.5889C20.0128 20.004 20.4302 19.8933 20.7983 19.6791C21.1664 19.4649 21.472 19.1549 21.6837 18.7809C21.8905 18.4212 21.9997 18.012 22 17.5952C22.0003 17.1784 21.8919 16.769 21.6857 16.4089ZM10.2148 7.99999C10.2148 7.78782 10.2976 7.58433 10.4449 7.43431C10.5923 7.28428 10.7921 7.2 11.0005 7.2C11.2089 7.2 11.4087 7.28428 11.556 7.43431C11.7034 7.58433 11.7862 7.78782 11.7862 7.99999V11.9999C11.7862 12.2121 11.7034 12.4156 11.556 12.5656C11.4087 12.7157 11.2089 12.7999 11.0005 12.7999C10.7921 12.7999 10.5923 12.7157 10.4449 12.5656C10.2976 12.4156 10.2148 12.2121 10.2148 11.9999V7.99999ZM11.0005 16.7999C10.7674 16.7999 10.5395 16.7295 10.3457 16.5977C10.1519 16.4658 10.0009 16.2784 9.91169 16.0591C9.82249 15.8399 9.79915 15.5986 9.84462 15.3658C9.8901 15.133 10.0023 14.9192 10.1672 14.7514C10.332 14.5836 10.542 14.4693 10.7706 14.423C10.9992 14.3767 11.2361 14.4004 11.4515 14.4913C11.6668 14.5821 11.8509 14.7359 11.9804 14.9332C12.1099 15.1306 12.179 15.3626 12.179 15.5999C12.179 15.9182 12.0548 16.2234 11.8338 16.4484C11.6128 16.6735 11.3131 16.7999 11.0005 16.7999Z" fill="#E7E8EF"/></svg>
                                                <strong>Common Delays</strong>
                                            </div>
                                            <ul>
                                                <li>Processor and BIN approval timelines</li>
                                                <li>Integration complexity between vendors</li>
                                                <li>High false positives during testing</li>
                                                <li>Compliance review iterations</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timelie-overview">
                            <div class="timeline-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53" fill="none">
                                    <rect width="53" height="53" rx="26.5" fill="#1F2335"/>
                                    <path d="M24.4225 32.046C23.9997 32.9704 22.5888 35.1267 18.6241 35.1267C18.4252 35.1267 18.2344 35.0477 18.0937 34.907C17.9531 34.7664 17.8741 34.5756 17.8741 34.3767C17.8741 30.412 20.0303 29.001 20.9547 28.5782C21.0443 28.5374 21.1411 28.5145 21.2396 28.5111C21.338 28.5076 21.4362 28.5236 21.5285 28.558C21.6207 28.5925 21.7053 28.6448 21.7774 28.712C21.8494 28.7792 21.9076 28.8599 21.9485 28.9495C21.9893 29.0391 22.0121 29.1359 22.0156 29.2344C22.0191 29.3328 22.0031 29.431 21.9686 29.5233C21.9342 29.6155 21.8819 29.7001 21.8147 29.7722C21.7475 29.8442 21.6668 29.9024 21.5772 29.9432C20.9744 30.2179 19.6441 31.102 19.4097 33.591C21.8988 33.3567 22.7847 32.0264 23.0575 31.4235C23.0984 31.3339 23.1565 31.2532 23.2286 31.1861C23.3006 31.1189 23.3852 31.0666 23.4775 31.0321C23.5698 30.9976 23.6679 30.9817 23.7664 30.9851C23.8648 30.9886 23.9616 31.0114 24.0513 31.0523C24.1409 31.0932 24.2216 31.1513 24.2888 31.2234C24.3559 31.2954 24.4082 31.38 24.4427 31.4723C24.4772 31.5646 24.4931 31.6627 24.4897 31.7612C24.4862 31.8596 24.4634 31.9564 24.4225 32.046ZM35.86 18.546C35.8378 18.1804 35.6825 17.8354 35.4234 17.5764C35.1644 17.3173 34.8195 17.162 34.4538 17.1398C33.2744 17.0695 30.2603 17.1773 27.76 19.6776L23.1241 24.3173C23.0545 24.387 22.9718 24.4424 22.8808 24.4802C22.7898 24.518 22.6922 24.5375 22.5936 24.5376C22.3946 24.5377 22.2037 24.4588 22.0628 24.3182C21.922 24.1776 21.8427 23.9868 21.8426 23.7878C21.8424 23.5888 21.9213 23.3978 22.0619 23.257L24.5519 20.766C24.604 20.7136 24.6395 20.6469 24.6538 20.5744C24.6682 20.5019 24.6607 20.4267 24.6325 20.3584C24.6042 20.2901 24.5564 20.2316 24.495 20.1904C24.4336 20.1491 24.3615 20.127 24.2875 20.1267H21.8444C21.6468 20.1256 21.451 20.1639 21.2683 20.2392C21.0856 20.3145 20.9198 20.4254 20.7803 20.5654L17.5647 23.7829C17.3675 23.98 17.2291 24.2281 17.1651 24.4995C17.1011 24.7708 17.1139 25.0546 17.2022 25.3191C17.2905 25.5835 17.4508 25.8181 17.665 25.9965C17.8793 26.175 18.139 26.2901 18.415 26.3292L22.0216 26.8326L26.1663 30.9773L26.6697 34.5857C26.7084 34.8618 26.8236 35.1215 27.0022 35.3356C27.1808 35.5496 27.4157 35.7094 27.6803 35.797C27.8345 35.8485 27.9959 35.8748 28.1585 35.8748C28.3552 35.8752 28.5502 35.8366 28.732 35.7613C28.9138 35.686 29.0789 35.5755 29.2178 35.4361L32.4353 32.2204C32.5749 32.0807 32.6855 31.9148 32.7608 31.7321C32.8361 31.5495 32.8746 31.3539 32.8741 31.1564V28.7132C32.8739 28.6391 32.8519 28.5667 32.8106 28.5051C32.7693 28.4435 32.7107 28.3956 32.6422 28.3673C32.5737 28.339 32.4983 28.3316 32.4256 28.3461C32.3529 28.3607 32.2862 28.3964 32.2338 28.4489L29.7428 30.9389C29.67 31.0118 29.5829 31.0689 29.4869 31.1067C29.391 31.1444 29.2884 31.162 29.1853 31.1583C29.0823 31.1546 28.9812 31.1297 28.8882 31.0852C28.7952 31.0407 28.7125 30.9774 28.645 30.8995C28.522 30.7507 28.4595 30.561 28.4699 30.3682C28.4803 30.1754 28.5629 29.9936 28.7013 29.8589L33.3203 25.2398C35.8225 22.7385 35.9303 19.7245 35.86 18.5442V18.546Z" fill="#E7E8EF"/>
                                </svg>
                            </div>
                            <div class="timeline-sect">
                                <div class="timeline">
                                    <div class="timeline-wrapper">
                                        <div class="timeline-head-desc">
                                            <div class="title">
                                                <h4> Phase 4: Growth & Operations</h4>
                                                <span>Ongoing</span>
                                            </div>
                                            <p class="timeline-card-desc">Scale marketing efforts and strengthen customer support operations.</p>
                                        </div>
                                        <div class="timeline-steps-desc">
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Marketing Execution (Month 1 onward)</strong>
                                                    <p class="sub-menu-desc">Launch acquisition campaigns and optimize performance marketing initiatives.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                 <div class="paragraph-title-timeline">
                                                    <strong>Customer Support Activation (Month 1 onward)</strong>
                                                    <p class="sub-menu-desc">Establish support operations and enable chat, phone, and email channels.</p>
                                                </div>
                                            </div>
                                            <div class="step-describe">
                                                <div class="paragraph-title-timeline">
                                                    <strong>Operational Scaling (Month 3 onward)</strong>
                                                    <p class="sub-menu-desc">Expand support capacity and refine fraud & compliance workflows.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="milestone">
                                    <div class="milestone-wrapper">
                                        <div class="header-title">
                                            <h4>Key Milestones</h4>
                                        </div>
                                        <ul class="milstone-list">
                                            <li class="milestone-item">
                                                <span class="list-title">Public launch completed</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">First 1,000 customers acquired</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Support operations fully active</span>
                                            </li>
                                            <li class="milestone-item">
                                                <span class="list-title">Stable growth metrics established</span>
                                            </li>
                                        </ul>
                                        <div class="delay-box-milestone">
                                            <div class="vector-icon-title">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20" viewBox="0 0 22 20" fill="none"><path d="M21.6857 16.4089L13.0973 1.22205C12.8826 0.849982 12.5763 0.541479 12.2085 0.327123C11.8407 0.112767 11.4243 0 11.0005 0C10.5767 0 10.1603 0.112767 9.79251 0.327123C9.42472 0.541479 9.11834 0.849982 8.90372 1.22205L0.315323 16.4089C0.108824 16.7688 0 17.1781 0 17.5949C0 18.0117 0.108824 18.421 0.315323 18.7809C0.52719 19.1552 0.833053 19.4654 1.20153 19.6796C1.57 19.8938 1.98781 20.0044 2.41209 19.9999H19.5889C20.0128 20.004 20.4302 19.8933 20.7983 19.6791C21.1664 19.4649 21.472 19.1549 21.6837 18.7809C21.8905 18.4212 21.9997 18.012 22 17.5952C22.0003 17.1784 21.8919 16.769 21.6857 16.4089ZM10.2148 7.99999C10.2148 7.78782 10.2976 7.58433 10.4449 7.43431C10.5923 7.28428 10.7921 7.2 11.0005 7.2C11.2089 7.2 11.4087 7.28428 11.556 7.43431C11.7034 7.58433 11.7862 7.78782 11.7862 7.99999V11.9999C11.7862 12.2121 11.7034 12.4156 11.556 12.5656C11.4087 12.7157 11.2089 12.7999 11.0005 12.7999C10.7921 12.7999 10.5923 12.7157 10.4449 12.5656C10.2976 12.4156 10.2148 12.2121 10.2148 11.9999V7.99999ZM11.0005 16.7999C10.7674 16.7999 10.5395 16.7295 10.3457 16.5977C10.1519 16.4658 10.0009 16.2784 9.91169 16.0591C9.82249 15.8399 9.79915 15.5986 9.84462 15.3658C9.8901 15.133 10.0023 14.9192 10.1672 14.7514C10.332 14.5836 10.542 14.4693 10.7706 14.423C10.9992 14.3767 11.2361 14.4004 11.4515 14.4913C11.6668 14.5821 11.8509 14.7359 11.9804 14.9332C12.1099 15.1306 12.179 15.3626 12.179 15.5999C12.179 15.9182 12.0548 16.2234 11.8338 16.4484C11.6128 16.6735 11.3131 16.7999 11.0005 16.7999Z" fill="#E7E8EF"/></svg>
                                                <strong>Common Delays</strong>
                                            </div>
                                            <ul>
                                                <li>Marketing ramp-up slower than forecast</li>
                                                <li>Customer support backlog</li>
                                                <li>Fraud spikes post-launch</li>
                                                <li>Operational bottlenecks during scaling</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-footer">
                        <strong>Total Time to Launch: 7-14 Months</strong>
                        <p>Timelines vary based on regulatory complexity, technical scope, and available resources. Using a BaaS platform can reduce launch time by 2-4 months compared to building from scratch.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="vendor-checklist">
            <div class="container">
                <div class="vendor-cheklist-wrapper">
                    <div class="title-tab-content">
                        <div class="vendor-head">
                            <h2 class="section-title">Vendor Selection Checklists</h2>
                            <p>Critical questions to ask and red flags to watch for when evaluating vendors in each category.</p>
                        </div>
                        <div class="vendor-dropdown">
                            <div class="vendor-selected">
                                Sponsor Bank Selection
                            </div>
                            <ul class="vendor-tabing">
                                <li class="tab active" data-tab="bank">Sponsor Bank Selection</li>
                                <li class="tab" data-tab="baas">BaaS Platform</li>
                                <li class="tab" data-tab="kyc">KYC/KYB Provider</li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content vendor-tabing-content">
                        <div class="content active" data-tab="bank">
                            <div class="accordion-header active">
                                <h3>Sponsor Bank Selection</h3>
                                <span class="arrow"></span>
                            </div>
                            <div class="cards active">
                                <div class="card">
                                    <div class="card-head"><h3>Questions to Ask</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What is your approved vendor list for KYC/AML/fraud prevention?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>How long does your due diligence and approval process take?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What are your program fees and revenue share requirements?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>Do you have experience with similar fintech programs?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What are your monitoring and reporting requirements?</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>Red Flags</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Unclear or frequently changing compliance requirements</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>No prior experience with fintech or neobank partnerships</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Excessive revenue share expectations (above 20%)</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Highly restrictive approved vendor lists that limit flexibility</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>What Good Looks Like</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Established fintech program with 10+ active partnerships</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Clear and well-documented compliance requirements</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Reasonable and transparent fee structure (5-15% revenue share)</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Approved vendor list with preferred vendor choices</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content" data-tab="baas">
                            <div class="accordion-header">
                                <h3>BaaS Platform</h3>
                                <span class="arrow"></span>
                            </div>
                            <div class="cards">
                                <div class="card">
                                    <div class="card-head"><h3>Questions to Ask</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>Which services are included, and which require separate vendors?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What is your API uptime SLA and historical performance?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>How long does integration typically take for programs similar to ours?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What are your pricing tiers and transaction costs?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>Do you provide a sandbox environment and developer support?</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>Red Flags</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Poor API documentation and limited developer resources</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>History of extended outages or reliability issues</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Opaque pricing model with hidden fees and charges</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Limited customization requiring workarounds for basic features</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>What Good Looks Like</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>API uptime SLA of 99.9%  or higher</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Comprehensive API documentation</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Active developer community</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Transparent pricing</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>proven integration timeline of 8-12 weeks for similar programs</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content" data-tab="kyc">
                            <div class="accordion-header">
                                <h3>KYC/KYB Provider</h3>
                                <span class="arrow"></span>
                            </div>
                            <div class="cards">
                                <div class="card">
                                    <div class="card-head"><h3>Questions to Ask</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What is your Verification Pass Rate (VPR) & average completion time?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>Which countries and document types do you support?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>How are failed verifications and manual reviews handled?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>What is your pricing per verification check?</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-question">
                                                <div class="question">
                                                    <p>Do you provide ongoing monitoring and re-verification?</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>Red Flags</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Low pass rates (<80%) indicating overly strict verification</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Slow verification times (>5 minutes for automated checks)</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Heavy reliance on manual reviews, leading to onboarding delays</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-flag">
                                                <div class="flag-desc">
                                                    <p>Lack of certifications or compliance with regional regulatory standards</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-head"><h3>What Good Looks Like</h3></div>
                                    <div class="list-section-main">
                                        <div class="list-section-child">
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Consistently high pass rates with low false positives</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Automated verification completed in under two minutes</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Broad geographic and document coverage</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Transparent, predictable pricing</p>
                                                </div>
                                            </div>
                                            <div class="list-item list-good">
                                                <div class="good-desc">
                                                    <p>Support for ongoing monitoring and periodic re-verification</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="faq-section-main">
            <div class="container">
                <div class="faq-wrapper">
                   <div class="faq-head">
                        <h2 class="section-title">Frequently asked questions</h2>
                    </div>
                    <div class="faq-questions-group">
                        <div class="faq-question">
                            <details class="faq-expandable-details" open>
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What is neobank development?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Neobank development is to create a digital-only banking platform that operates fully online via mobile apps and web platforms. Businesses partner with neobank development companies to build secure, scalable mobile and web apps that support a range of banking functions, including payment processing, customer onboarding, card management, and financial service integrations.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">How do companies build a neobank platform?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Companies build a neobank platform using a structured approach that includes target identification, licensing decision, core banking integration, UI/UX design, app and web development, testing, and deployment. Many fintech startups partner with neobank platform development companies to avail complete neobank development services and digital banking platform solutions.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">How can a startup launch a digital bank?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">To launch a digital bank, a fintech startup must first have a clear understanding of its business model. As in whether they’ll deliver financial services through an app/web, the required licensing model, APIs, and the revenue model. Plus, they need to obtain regulatory approvals and partner with licensed banks or Banking-as-a-Service providers to offer banking solutions. Many fintech startups rely on neobank solution providers or digital bank development services to build scalable and compliant digital banking platforms.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What technologies are used in the neobank technology stack?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">A neobank technology stack comprises 14 different vendor categories, starting with Licensing & Regulatory Advisory, BIN Sponsor Partners, BaaS Platform Providers, Card Issuing Platforms, Card Processing Partners, KYC/ KYB Platforms, AML Screening & Transaction Monitoring, Fraud & Risk Management, Neobank App Development, Backend/API + Integrations, UI/UX Design, and CyberSecurity. Businesses partner with neobank development service providers or white-label neobank solution providers who will bundle all 14 services into a single integrated stack to help you develop and deploy a fail-safe digital banking infrastructure. </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What features should a modern neobank platform include?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Modern neobanks help users open accounts quickly and make payments instantly. They provide tools for card management and money tracking, and even set up alerts for every transaction. Features like two-factor authentication and secure logins are requisite. Backed by AI, many neobanks also offer personalized financial insights, giving users budgeting suggestions based on their spending habits.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">How long does it take to build a neobank platform?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">If you are planning to launch an MVP, it can take 7-14 months of development, provided you are working with experienced neobank platform development vendors or end-to-end neobank development service providers. The timeline mainly depends on three key factors: product complexity, compliance requirements, and integrations. The more complex they are, the more time will be required to build. </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What compliance requirements must a neobank meet?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Neonbanks must comply with a range of financial regulations, from KYC (Know Your Customer), AML (Anti-Money Laundering), payment security standards, to data protection laws. Licensed banks and experienced neobank solution providers help fintech startups ensure regulatory compliance across markets.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What are the key challenges in building a neobank?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Key challenges in building a neobank include regulatory compliance, fraud prevention, API integrations, and scalability. Businesses rely on experienced neobank development companies and digital banking solution providers to mitigate these challenges and deliver secure neobanks.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">What services do neobank development companies provide?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Neobank development companies offer a range of digital bank development services, including fintech consulting,  licensing, compliance implementation, UI/UX design, app development, core banking integration, API development, and post-launch support. Digital bank providers also offer white label neobank solutions, helping businesses launch faster.</div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <h3 class="faq-questions-title">How can businesses find the best neobank development companies?</h3>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right"d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description">
                                    <div class="faq-answer">Businesses can narrow down the best neobank development company by thoroughly evaluating these four parameters: fintech expertise, technology capabilities, digital banking experience, and, more than anything, verified client reviews on Goodfirms. Goodfirms can help you zero in on trusted neobank platform development vendor and digital banking solution providers based on their experience, hourly rates, industry, and location.</div>
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script data-cfasync="false" async type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "swnytijz0j");
    </script>
    
    <script type="application/ld+json">
        @php
            $faqArray = [];
            $faqs = [
                [
                    "question" => "What is neobank development?",
                    "answer" => "Neobank development is to create a digital-only banking platform that operates fully online via mobile apps and web platforms. Businesses partner with neobank development companies to build secure, scalable mobile and web apps that support a range of banking functions, including payment processing, customer onboarding, card management, and financial service integrations."
                ],
                [
                    "question" => "How do companies build a neobank platform?",
                    "answer" => "Companies build a neobank platform using a structured approach that includes target identification, licensing decision, core banking integration, UI/UX design, app and web development, testing, and deployment. Many fintech startups partner with neobank platform development companies to avail complete neobank development services and digital banking platform solutions."
                ],
                [
                    "question" => "How can a startup launch a digital bank?",
                    "answer" => "To launch a digital bank, a fintech startup must first have a clear understanding of its business model. As in whether they’ll deliver financial services through an app/web, the required licensing model, APIs, and the revenue model. Plus, they need to obtain regulatory approvals and partner with licensed banks or Banking-as-a-Service providers to offer banking solutions. Many fintech startups rely on neobank solution providers or digital bank development services to build scalable and compliant digital banking platforms."
                ],
                [
                    "question" => "What technologies are used in the neobank technology stack?",
                    "answer" => "A neobank technology stack comprises 14 different vendor categories, starting with Licensing & Regulatory Advisory, BIN Sponsor Partners, BaaS Platform Providers, Card Issuing Platforms, Card Processing Partners, KYC/ KYB Platforms, AML Screening & Transaction Monitoring, Fraud & Risk Management, Neobank App Development, Backend/API + Integrations, UI/UX Design, and CyberSecurity. Businesses partner with neobank development service providers or white-label neobank solution providers who will bundle all 14 services into a single integrated stack to help you develop and deploy a fail-safe digital banking infrastructure."
                ],
                [
                    "question" => "What features should a modern neobank platform include?",
                    "answer" => "Modern neobanks help users open accounts quickly and make payments instantly. They provide tools for card management and money tracking, and even set up alerts for every transaction. Features like two-factor authentication and secure logins are requisite. Backed by AI, many neobanks also offer personalized financial insights, giving users budgeting suggestions based on their spending habits."
                ],
                [
                    "question" => "How long does it take to build a neobank platform?",
                    "answer" => "If you are planning to launch an MVP, it can take 7-14 months of development, provided you are working with experienced neobank platform development vendors or end-to-end neobank development service providers. The timeline mainly depends on three key factors: product complexity, compliance requirements, and integrations. The more complex they are, the more time will be required to build."
                ],
                [
                    "question" => "What compliance requirements must a neobank meet?",
                    "answer" => "Neonbanks must comply with a range of financial regulations, from KYC (Know Your Customer), AML (Anti-Money Laundering), payment security standards, to data protection laws. Licensed banks and experienced neobank solution providers help fintech startups ensure regulatory compliance across markets."
                ],
                [
                    "question" => "What are the key challenges in building a neobank?",
                    "answer" => "Key challenges in building a neobank include regulatory compliance, fraud prevention, API integrations, and scalability. Businesses rely on experienced neobank development companies and digital banking solution providers to mitigate these challenges and deliver secure neobanks."
                ],
                [
                    "question" => "What services do neobank development companies provide?",
                    "answer" => "Neobank development companies offer a range of digital bank development services, including fintech consulting, licensing, compliance implementation, UI/UX design, app development, core banking integration, API development, and post-launch support. Digital bank providers also offer white label neobank solutions, helping businesses launch faster."
                ],
                [
                    "question" => "How can businesses find the best neobank development companies?",
                    "answer" => "Businesses can narrow down the best neobank development company by thoroughly evaluating these four parameters: fintech expertise, technology capabilities, digital banking experience, and, more than anything, verified client reviews on Goodfirms. Goodfirms can help you zero in on trusted neobank platform development vendor and digital banking solution providers based on their experience, hourly rates, industry, and location."
                ]
            ];
            foreach ($faqs as $faq) {
                $faqArray[] = [
                    "@type" => "Question",
                    "name" => $faq["question"],
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => strip_tags($faq["answer"])
                    ]
                ];
            }
            $jsonLd = [
                "@context" => "https://schema.org",
                "@type" => "FAQPage",
                "mainEntity" => $faqArray
            ];
        @endphp
        {!! json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        @php
            $webPageArr = [
                "@context" => "https://schema.org",
                "@type"=>"WebPage",
                "name"=>"Neobank Development: Vendors Directory & Tech Stack Guide",
                "description"=> "Find trusted neobank development vendors by phase—licensing, BaaS, KYC, card issuing, apps, and compliance. Build your fintech stack with confidence.",
                "url"=> "https://www.goodfirms.co/solutions/neobank-development",
                "inLanguage" => "en-US",
                "isPartOf" => [
                    "@type" => "WebSite",
                    "name" => "GoodFirms",
                    "url" => "https://www.goodfirms.co"
                ],
                "publisher" => [
                    "@type" => "Organization",
                    "name" => "GoodFirms",
                    "url" => "https://www.goodfirms.co",
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" =>"https://assets.goodfirms.co/static/goodfirms.svg"
                    ]
                ]
            ];
        @endphp
        {!! json_encode($webPageArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        @php
            $categoryArr = [
                "@context" => "https://schema.org",
                "@type" => "ItemList",
                "name" => "Neobank Tech Stack Categories",
                "description" => "14 essential neobank tech stack categories with top-rated vendors curated by GoodFirms.",
                "url" => "https://www.goodfirms.co/solutions/neobank-development",
                "numberOfItems" => 14,
                "itemListElement" => [
                    [
                        "@type" => "ListItem",
                        "position" => 1,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Licensing & Regulatory Advisory",
                            "description" => "Connect with companies to get licensed & meet banking regulations across your target markets.",
                            "url" => "https://www.goodfirms.co/business-services/regulatory-compliance",
                            "provider" => [
                                 [
                                    "@type" => "Organization",
                                    "name" => "Mbanq",
                                    "url" => "https://www.mbanq.com/regulatory-as-a-service/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.0",
                                        "reviewCount" => "4"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Deloitte",
                                    "url" => "https://www.deloitte.com/global/en/services/consulting-risk/services/financial-risk.html",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.4",
                                        "reviewCount" => "80"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Kroll",
                                    "url" => "https://www.kroll.com/en/services/financial-services-compliance-and-regulation",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "2.8",
                                        "reviewCount" => "29"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 2,
                        "item" => [
                            "@type" => "Service",
                            "name" => "BIN Sponsor Partners",
                            "description" => "Partner with established banks to enable FDIC insurance and banking infrastructure.",
                            "url" => "https://www.goodfirms.co/business-services/bin-sponsors",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Leadbank",
                                    "url" => "https://www.lead.bank/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.2",
                                        "reviewCount" => "75"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Cross River Bank",
                                    "url" => "https://www.crossriver.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "2.8",
                                        "reviewCount" => "93"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Pathward",
                                    "url" => "https://www.pathward.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "1.6",
                                        "reviewCount" => "21"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 3,
                        "item" => [
                            "@type" => "Service",
                            "name" => "BaaS Platform Providers",
                            "description" => "Find an all-in-one banking infrastructure platform offering compliance, ledger, and API layers.",
                            "url" => "https://www.goodfirms.co/it-services/banking-as-a-service",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Mambu",
                                    "url" => "https://mambu.com/en",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.9",
                                        "reviewCount" => "12"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Marqeta",
                                    "url" => "https://www.marqeta.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.5",
                                        "reviewCount" => "2"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Solaris SE",
                                    "url" => "https://www.solarisgroup.com/en/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "2.0",
                                        "reviewCount" => "191"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 4,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Card Issuing Platforms",
                            "description" => "Find the right partner that supports debit and credit cards issuance through licensed BIN sponsorship programs.",
                            "url" => "https://www.goodfirms.co/card-issuing-platforms",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Galileo",
                                    "url" => "https://www.galileo-ft.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.6",
                                        "reviewCount" => "15"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Marqeta",
                                    "url" => "https://www.marqeta.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.5",
                                        "reviewCount" => "2"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Paymentology",
                                    "url" => "https://www.paymentology.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.0",
                                        "reviewCount" => "4"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 5,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Card Processing Partners",
                            "description" => "Browse providers to handle transaction authorization, clearing, and settlement for card programs.",
                            "url" => "https://www.goodfirms.co/business-services/card-processing-companies",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "WorldPay",
                                    "url" => "https://www.worldpay.com/en",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.3",
                                        "reviewCount" => "5"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Adyen",
                                    "url" => "https://www.adyen.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.2",
                                        "reviewCount" => "71"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Fiserv",
                                    "url" => "https://www.fiserv.com/en-in/who-we-serve/financial-institutions.html",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "2.1",
                                        "reviewCount" => "68"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 6,
                        "item" => [
                            "@type" => "Service",
                            "name" => "KYC/KYB Platforms",
                            "description" => "Discover providers offering KYC and KYB verification for customers and businesses.",
                            "url" => "https://www.goodfirms.co/kyc-software/",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Jumio",
                                    "url" => "https://www.jumio.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.3",
                                        "reviewCount" => "10"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Trulioo",
                                    "url" => "https://www.trulioo.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.3",
                                        "reviewCount" => "16"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Sumsub",
                                    "url" => "https://sumsub.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.4",
                                        "reviewCount" => "10"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 7,
                        "item" => [
                            "@type" => "Service",
                            "name" => "AML Screening & Transaction Monitoring",
                            "description" => "Find companies delivering AML screening and transaction monitoring solutions.",
                            "url" => "https://www.goodfirms.co/aml-software/",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Nice Actimize",
                                    "url" => "https://www.niceactimize.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.4",
                                        "reviewCount" => "27"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Unit21",
                                    "url" => "https://www.unit21.ai/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.3",
                                        "reviewCount" => "6"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Seon",
                                    "url" => "https://seon.io/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.0",
                                        "reviewCount" => "9"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 8,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Fraud & Risk Management",
                            "description" => "Connect with providers offering fraud detection for account takeover, card fraud, and payment risks.",
                            "url" => "https://www.goodfirms.co/fraud-detection-software/",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Sardine",
                                    "url" => "https://www.sardine.ai/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.4",
                                        "reviewCount" => "27"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Feedzai",
                                    "url" => "https://www.feedzai.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.7",
                                        "reviewCount" => "3"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Seon",
                                    "url" => "https://seon.io/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.0",
                                        "reviewCount" => "9"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 9,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Neobank/Fintech App Development",
                            "description" => "Find fintech app development companies specializing in financial services and banking UX.",
                            "url" => "https://www.goodfirms.co/app-development/neobank",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "AppMakers USA",
                                    "url" => "https://appmakersla.com/contact-us/?utmsource=Goodfirms&utmmedium=referral",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "5.0",
                                        "reviewCount" => "75"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Utility",
                                    "url" => "https://utility.agency/?utm_source=gf&utm_medium=lst&utm_campaign=dev",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.6",
                                        "reviewCount" => "10"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "SDLC Corp",
                                    "url" => "https://sdlccorp.com/?utm_source=good-firms&utm_medium=listing&utm_campaign=software-development",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.8",
                                        "reviewCount" => "40"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 10,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Backend/API + Integrations",
                            "description" => "Explore providers building core banking backends, APIs, and integrations.",
                            "url" => "https://www.goodfirms.co/directory/focus/top-software-development-companies/api",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Virtusa",
                                    "url" => "https://www.virtusa.com/services/engineer-automate/application-engineering/api-microservices",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.6",
                                        "reviewCount" => "9"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Aspire Systems",
                                    "url" => "https://www.aspiresys.com/banking-financial-services/digital-solutions",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.2",
                                        "reviewCount" => "633"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Praxent",
                                    "url" => "https://info.praxent.com/fintech",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "5.0",
                                        "reviewCount" => "5"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 11,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Fintech UI/UX Design",
                            "description" => "Find teams offering UI/UX design and product strategy for banking applications.",
                            "url" => "https://www.goodfirms.co/top-web-design-companies/fintech",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "UXDA",
                                    "url" => "https://www.theuxda.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "5.0",
                                        "reviewCount" => "20"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Qubstudio",
                                    "url" => "https://qubstudio.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.9",
                                        "reviewCount" => "40"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Clay",
                                    "url" => "https://clay.global/fintech",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.8",
                                        "reviewCount" => "23"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 12,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Fintech CyberSecurity",
                            "description" => "Browse providers offering end-to-end testing and security audits for banking applications.",
                            "url" => "https://www.goodfirms.co/it-services/fintech",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Palo Alto Networks",
                                    "url" => "https://www.paloaltonetworks.com/industry/financial-services",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.6",
                                        "reviewCount" => "78"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Crowdstrike",
                                    "url" => "https://www.crowdstrike.com/en-us/solutions/financial-services/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.0",
                                        "reviewCount" => "4"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Fortinet",
                                    "url" => "https://www.fortinet.com/uk/solutions/industries/financial-services",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.3",
                                        "reviewCount" => "27"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 13,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Digital Marketing + Advertising",
                            "description" => "Explore agencies offering growth marketing and advertising for fintech brands.",
                            "url" => "https://www.goodfirms.co/digital-marketing-companies/fintech",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "Fintech Digital",
                                    "url" => "https://www.fintechdigital.com/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "5.0",
                                        "reviewCount" => "12"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "NoGood",
                                    "url" => "https://nogood.io/fintech-marketing-agency/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.6",
                                        "reviewCount" => "9"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Growth Gorilla",
                                    "url" => "https://www.growthgorilla.co.uk/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "4.5",
                                        "reviewCount" => "8"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 14,
                        "item" => [
                            "@type" => "Service",
                            "name" => "Customer Support",
                            "description" => "Find providers delivering customer support and BPO services for digital banking.",
                            "url" => "https://www.goodfirms.co/bpo-services/fintech",
                            "provider" => [
                                [
                                    "@type" => "Organization",
                                    "name" => "FirstSource",
                                    "url" => "https://www.firstsource.com/industries/bfs",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.9",
                                        "reviewCount" => "949"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "WNS",
                                    "url" => "https://www.wns.com/industries/banking-and-financial-services/fintech-services",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "3.9",
                                        "reviewCount" => "1110"
                                    ]
                                ],
                                [
                                    "@type" => "Organization",
                                    "name" => "Payreto",
                                    "url" => "https://www.payreto.com/industries/neobanks/",
                                    "aggregateRating" => [
                                        "@type" => "AggregateRating",
                                        "ratingValue" => "5.0",
                                        "reviewCount" => "11"
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        @endphp
        {!! json_encode($categoryArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        @php
            $organizationArr = [
                "@context" => "https://schema.org",
                "@type" => "Organization",
                "name" => "Goodfirms",
                "legalName" => "ALPHAZERO TECHNOLOGIES INC",
                "url" => "https://www.goodfirms.co",
                "logo" => "https://assets.goodfirms.co/static/goodfirms.svg",
                "address" => [
                    "@type" => "PostalAddress",
                    "streetAddress" => "205 E Harmon Ave APT 904",
                    "addressLocality" => "Las Vegas",
                    "addressRegion" => "NV",
                    "postalCode" => "89169",
                    "addressCountry" => "US"
                ],
                "sameAs" => [
                        "https://www.linkedin.com/company/goodfirms",
                        "https://www.facebook.com/goodfirms",
                        "https://x.com/Goodfirms",
                        "https://www.instagram.com/goodfirms_/",
                        "https://www.youtube.com/@Goodfirms"
                ]
            ];
        @endphp
        {!! json_encode($organizationArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endsection
@section('js')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".vendor-tabing .tab");
    const contents = document.querySelectorAll(".vendor-tabing-content .content");
    const headers = document.querySelectorAll(".accordion-header");
    tabs.forEach(tab => {
        tab.addEventListener("click", function () {

            if (window.innerWidth > 1024) {

                const target = this.dataset.tab;

                tabs.forEach(t => t.classList.remove("active"));
                contents.forEach(c => c.classList.remove("active"));

                this.classList.add("active");
                document.querySelector('.content[data-tab="'+target+'"]').classList.add("active");
            }

        });
    });
    headers.forEach(header => {
        header.addEventListener("click", function () {

            if (window.innerWidth <= 1024) {

                const content = this.closest(".content");
                const cards = content.querySelector(".cards");

                const isOpen = cards.classList.contains("active");

                // Close all cards + arrows
                document.querySelectorAll(".vendor-tabing-content .cards")
                    .forEach(c => c.classList.remove("active"));

                document.querySelectorAll(".accordion-header")
                    .forEach(h => h.classList.remove("active"));

                // If it was NOT open, open it
                if (!isOpen) {
                    cards.classList.add("active");
                    this.classList.add("active");
                }
            }
        });
    });
});
</script>
@endsection
