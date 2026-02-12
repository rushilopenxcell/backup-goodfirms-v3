@extends('layouts.default')

@include('researches.partials.detail-header')
@include('researches.partials.author')

@section('content')
    <div itemscope itemtype="https://schema.org/BlogPosting">
        @yield('researchHeader')
        <div class="schema-meta">
            <div itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                <meta itemprop="url" content="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}">
                <meta itemprop="width" content="700">
                <meta itemprop="height" content="390">
            </div>
            <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                <meta itemprop="name" content="{{ $research->author }}">
                <meta itemprop="url" content="{{ url('/') }}"/>
            </div>
            <div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                <meta itemprop="name" content="Goodfirms">
                <div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                    <meta itemprop="url" content="https://assets.goodfirms.co/images/goodfirms.png">
                    <meta itemprop="width" content="30">
                    <meta itemprop="height" content="150">
                </div>
            </div>
            <meta itemprop="datePublished" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($research->created))  }}"/>
            <meta itemprop="dateModified" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($research->modified_blog))  }}"/>
            <div itemprop="copyrightHolder" itemscope itemtype="https://schema.org/Organization">
                <meta itemprop="name" content="Goodfirms">
            </div>
            <div itemprop="mainEntityOfPage" itemscope itemtype="https://schema.org/WebPage">
                <meta itemprop="url" content="{{url()->current()}}"/>
            </div>
            <meta itemprop="wordCount" content="{{$research->description_count}}"/>
            <meta itemprop="abstract" content="{{ $research->meta_description }}"/>
        </div>
        <main class="article-content-wrapper">
            <div class="outer-container toc-banner-outer-container">
                <div class="container">
                    <div class="article-content nofollow">
                        <div class="nofollow content-container" itemprop="articleBody">
                            {!! $research->detail_description !!}
                            @isset($research->pdf)
                                @include('researches.partials.pdf-download-form')
                                @yield('pdfDownloadForm')
                            @endisset
                            @if($research->popuptitle && $research->popupdesc)
                                <div class="openPopupModal">
                                    <div class="popup-header">{{ $research->popuptitle }}</div>
                                    <div class="popup-body">{!! $research->popupdesc !!}</div>
                                    <div class="popup-arrow"></div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="article-sponsor-banner" id="sidebar-container">
                    <div class="sidebar-content" id="sidebar-element">
                        @if($research->toc)
                            <div class="toc">
                                <div class="nav-menu" id="navMenu">
                                    <h3 id="tocBtn">Table of contents</h3>
                                    <div id="tocDrawer" class="tocInner">
                                        <ul>
                                        @foreach($research->toc as $item)
                                            <li class="toc-{{ $item['level'] }}">
                                                <a href="#{{ $item['id'] }}">
                                                    {{ $item['title'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if(!empty($insightsCompanies))
                            <div class="article-sponsor-companies">
                                <h3>Companies to Consider</h3>
                                <ul class="provider-list">
                                    @foreach ($insightsCompanies as $companyKey => $company)
                                        <li class="firm-provider-section">
                                            @if(!empty($company['company']['sponsor_type']) && $company['company']['sponsor_type']>0)
                                                <a target="_blank" rel="nofollow" title="{{ $company['company']['company_name'] }}" class="research-company-sponsor" href="{{ $company['company']['website'] }}">
                                            @else
                                                <a target="_blank" title="{{ $company['company']['company_name'] }}" class="research-company-profile" href="{{ $company['company']['profile_url'] }}">
                                            @endif
                                                <div class="firm-provider">
                                                    <div class="provider-logo">
                                                        <img property="image" loading="lazy" alt="{{ $company['company']['company_name'] }}" data-src="{{ $company['company']['listing_logo'] }}" class="lazy" width="52" height="52" />
                                                    </div>
                                                    <div class="provider-info">
                                                        <h4>{{ $company['company']['company_name'] }}</h4>
                                                        <div class="review-wrapper">
                                                            <span class="review-rating">{{ number_format($company['company']['final_average_rating'], 1, '.', '') }}</span>
                                                            <span class="review-number">({{$company['company']['total_reviews']}})</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
        @yield('author')
    </div>

    @if(isset($recentResearches) && !$recentResearches->isEmpty())
        @include('researches.partials.similar-researches')
        @yield('similarResearches')
    @endif
    @php
        $structuredData = [
            "@context" => "https://schema.org/",
            "@type" => "Article",
            "url" => url()->current(),
            "headline" => $research->title,
            "image" => asset_url('blog/' . rawurlencode($research->banner), true),
            "abstract" => mb_convert_encoding($research->meta_description, 'UTF-8', 'UTF-8'),
            "datePublished" => date('Y-m-d\TH:i:s\Z', strtotime($research->created)),
            "dateModified" => date('Y-m-d\TH:i:s\Z', strtotime($research->modified_blog)),
            "inLanguage" => "en",
            "author" => [
                "@type" => "Person",
                "name" => !empty($research->author) ? $research->author : 'Goodfirms',
                "url" => url('/')
            ]
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/resources.css') }}?v={{filemtime('static/css/resources.css')}}">
@endsection

@section('js')
    <script type="text/javascript">

        @isset($research->pdf)
        $.when(
            $.getScript("{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}"),
            $.Deferred(function (deferred) {
                $(deferred.resolve);
            })
        ).done(function () {
            {!! JsValidator::formRequest('App\Http\Requests\ResearchDownload', 'form#download-form')->view('vendor.jsvalidation.research-pdf-download') !!}
        });
        @endisset

        $(document).ready(function () {

            // $('.article-content a').each(function () {
            //     if (this.href.indexOf("semrush.sjv.io") >= 0) {
            //         $(this).addClass('banner-event');
            //     }
            // });

            $.post('{{ route('blog.view.log', ['slug' => $research->slug]) }}', {
                _token: $('meta[name="csrf-token"]').attr('content')
            });

            $(document).mouseup(function (e) {
                if (!$('.openPopupModal, .openPopup').is(e.target) && $('.openPopupModal, .openPopup').has(e.target).length === 0)
                    $('.openPopupModal').removeClass('show');
            });

            $('.openPopup').on('click', function (event) {

                event.preventDefault();
                if ($('.openPopupModal').hasClass('show'))
                    $('.openPopupModal').removeClass('show');
                else {

                    let x = $(this).position(),
                        leftPo = $(this).offset().left - $('.article-content').offset().left;

                    $('.openPopupModal').addClass('show');
                    $('.openPopupModal').css('top', x.top - 375);
                    $('.openPopupModal .popup-arrow').css('left', leftPo + 20);
                }
            });

            $('.guruul a[href^="#"], .about-guru a[href^="#"]').on('click', function (e) {
                $('.article-content img').each(function () {
                    this.loading = 'eager';
                });
                e.preventDefault();
                $(document).off("scroll");
                let target = this.hash.substring(1);
                let $target = $('.'+target);
                let scrollUpTo = $target.offset().top-20;

                $('html, body').stop().animate({
                    'scrollTop': scrollUpTo,
                }, 1000, 'swing', function () {
                    $('html,body').scrollTop(scrollUpTo);
                });
            });

            $('#navMenu a[href^="#"]').on('click', function (e) {
                $('.article-content img').each(function () {
                    this.loading = 'eager';
                });
                e.preventDefault();
                $(document).off('scroll');
                $(this).parents('ul').find('li').removeClass('active');
                $(this).parents('li').addClass('active');
                let $target = $('#' + this.hash.substring(1)),
                    scrollUpTo = $target.offset().top - 20;

                $('html, body').stop().animate({
                    'scrollTop': scrollUpTo,
                }, 1000, 'swing', function () {
                    $('html,body').scrollTop(scrollUpTo);
                });
            });

            const sidebar = document.getElementById('sidebar-element');
            const parent = document.getElementById('sidebar-container');
            const container = document.querySelector('.article-content-wrapper');

            let lastScrollY = window.pageYOffset;
            let sidebarTop = 0;

            function updateSidebar() {
                const scrollY = window.pageYOffset;
                const windowHeight = window.innerHeight;
                const sidebarHeight = sidebar.offsetHeight;

                const containerRect = container.getBoundingClientRect();
                const containerTop = containerRect.top + scrollY;
                const containerBottom = containerTop + container.offsetHeight;

                const diff = scrollY - lastScrollY;

                // --- NEW LOGIC FOR SHORT SIDEBARS ---
                if (sidebarHeight + 40 < windowHeight) {
                    // If sidebar is shorter than screen, use standard top-sticking logic
                    if (scrollY > containerTop - 20) {
                        const stopPoint = container.offsetHeight - sidebarHeight - 20;
                        if (scrollY > containerTop + stopPoint) {
                            sidebar.style.position = 'absolute';
                            sidebar.style.top = stopPoint + 'px';
                        } else {
                            sidebar.style.position = 'fixed';
                            sidebar.style.top = '20px';
                            sidebar.style.width = parent.offsetWidth + 'px';
                        }
                    } else {
                        sidebar.style.position = 'absolute';
                        sidebar.style.top = '0px';
                    }
                } else {
                    // --- EXISTING LOGIC FOR TALL SIDEBARS ---
                    sidebarTop -= diff;
                    const topLimit = 20;
                    const bottomLimit = windowHeight - sidebarHeight - 20;

                    if (diff > 0) { // Down
                        if (sidebarTop < bottomLimit) sidebarTop = bottomLimit;
                    } else { // Up
                        if (sidebarTop > topLimit) sidebarTop = topLimit;
                    }

                    const currentSidebarGlobalBottom = scrollY + sidebarTop + sidebarHeight;

                    if (currentSidebarGlobalBottom > containerBottom - 20) {
                        sidebar.style.position = 'absolute';
                        sidebar.style.top = (container.offsetHeight - sidebarHeight - 20) + 'px';
                    } else if (scrollY + sidebarTop < containerTop) {
                        sidebar.style.position = 'absolute';
                        sidebar.style.top = '0px';
                    } else {
                        sidebar.style.position = 'fixed';
                        sidebar.style.top = sidebarTop + 'px';
                        sidebar.style.width = parent.offsetWidth + 'px';
                    }
                }

                lastScrollY = scrollY;
            }

            window.addEventListener('scroll', updateSidebar, { passive: true });
            window.addEventListener('resize', () => {
                sidebar.style.width = parent.offsetWidth + 'px';
                updateSidebar();
            });
            if ($('#tocBtn').length > 0) {
                document.getElementById('tocBtn').addEventListener('click', function () {
                    this.classList.toggle('is-open');
                    document.getElementById('tocDrawer').classList.toggle('is-open');
                });
            }

            let lastId,
                buyerGuidesItems = $('#navMenu').find("ul li a"),
                // Anchors corresponding to menu items
                scrollItems = buyerGuidesItems.map(function(){
                    let item = $($(this).attr("href"));
                    if (item.length) { return item; }
                });
            $(window).scroll(function(){
                if ($(window).width() > 1024) {

                    let fromTop = $(this).scrollTop()+(21);

                    let cur = scrollItems.map(function(){
                        if ($(this).offset().top < fromTop)
                            return this;
                    });

                    cur = cur[cur.length-1];

                    let id = cur && cur.length ? cur[0].id : "";
                    if(!id)
                        id = 'bgtopic0';
                    if (lastId !== id) {
                        lastId = id;

                        let $activeLink = buyerGuidesItems.filter("[href='#" + id + "']");
                        let $activeListItem = $activeLink.parent();
                        let $scrollableContainer = $activeListItem.closest('#navMenu ul'); // Replace with the actual selector of your VERTICALLY scrollable container

                        if ($scrollableContainer.length) {
                            let containerTop = $scrollableContainer.offset().top;
                            let containerBottom = containerTop + $scrollableContainer.height();
                            let itemTop = $activeListItem.offset().top;
                            let itemBottom = itemTop + $activeListItem.outerHeight();

                            if (itemTop < containerTop) {
                                $scrollableContainer.animate({
                                    scrollTop: $scrollableContainer.scrollTop() + (itemTop - containerTop) - 10 // Adjust buffer as needed
                                }, 300); // Add animation
                            } else if (itemBottom > containerBottom) {
                                $scrollableContainer.animate({
                                    scrollTop: $scrollableContainer.scrollTop() + (itemBottom - containerBottom) + 10 // Adjust buffer as needed
                                }, 300); // Add animation
                            }
                        }

                        buyerGuidesItems
                            .parent().removeClass("active")
                            .end().filter("[href='#"+id+"']").parent().addClass("active");
                    }

                }
            });

            function validURL(str) {

                let pattern = new RegExp('^(https?:\\/\\/)?' + // protocol
                    '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // domain name
                    '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR ip (v4) address
                    '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // port and path
                    '(\\?[;&a-z\\d%_.~+=-]*)?' + // query string
                    '(\\#[-a-z\\d_]*)?$', 'i'); // fragment locator
                return !!pattern.test(str);
            }

            $('.nofollow a, .openPopupModal a').each(function () {

                if (validURL($(this).attr('href'))) {
                    let href = $(this).attr('href');

                    try {
                        href = new URL($(this).attr('href')).hostname;
                    } catch (e) {
                    }

                    if (href) {
                        if (href.indexOf('goodfirms.co') < 0)
                            $(this).attr('rel', 'nofollow');
                    }
                }

            });

            $(document).on("click", ".sharing-button", function (e) {
                let title = $('.article-header-info').find('h1').text();
                let url = $(location).attr('href');
                let lnkUrl = 'https://linkedin.com/shareArticle?mini=true&amp;url=' + url + '&amp;title=' + title + '%20%7C%20Goodfirms.co';
                let fbUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + url + '&amp;description=' + title + 's%20%7C%20Goodfirms.co';
                let twUrl = 'https://twitter.com/intent/tweet?text=' + title + 's%20%7C%20Goodfirms.co&amp;url=' + url;
                let mailTo = 'subject=' + title + ' | Goodfirms.co&amp;body=' + url
                let sharePopUp = '<div id="sharingModal" class="share-modal modal"><div class="modal-dialog"><div class="modal-content"><h4 class="modal-heading">Share this article</h4><p class="model-title">' + title + '</p><div class="input-wrapper"><input type="text" value="' + url + '" name="Sharing link" class="sharing-input" readonly="readonly"><button aria-label="Sharing Link Copy" class="sharing-button-copy" type="button">Copy</button></div><div>OR</div><p>Share this research via email or social media</p><div class="sharing-modal-social-buttons"><a href="' + lnkUrl + '" target="_blank" class="sharing-linkedin" title="LinkedIn Sharing"></a><a href="' + fbUrl + '" target="_blank" class="sharing-facebook" title="Facebook Sharing"></a><a href="' + twUrl + '" target="_blank" class="sharing-twitter" title="Twitter Sharing"></a><a href="mailto:?' + mailTo + '" class="sharing-mail" title="Sharing Email"></a></div></div></div></div>';
                //document.body.innerHTML += sharePopUp;
                $(sharePopUp).appendTo('body');
                $('.backdrop-transparent').removeClass('hide');
            });

            $(document).mouseup(function (e) {
                let container = $(".modal-dialog");
                if (!container.is(e.target) && container.has(e.target).length === 0) {
                    if ($('.share-modal').length > 0) {
                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });
            $(document).on('keydown', function (event) {
                if (event.key == "Escape") {
                    if ($('.share-modal').length > 0) {
                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });

            $(document).on('click', '.sharing-button-copy,.sharing-input', function () {
                document.copyButton = true;
                document.execCommand("copy");
            });

            document.addEventListener("copy", function (event) {
                if (document.copyButton) {
                    event.preventDefault();
                    if (event.clipboardData) {
                        event.clipboardData.setData("text/plain", $('.sharing-input').val());
                        $('.sharing-button-copy').text('Copied!');
                        $('.sharing-button-copy').addClass('sharing-button-copied');
                        setTimeout(function () {
                            $('.sharing-button-copy').text('Copy');
                            $('.sharing-button-copy').removeClass('sharing-button-copied')
                        }, 3000);
                    }

                    document.copyButton = false;
                }

            });
        });
    </script>
@endsection
