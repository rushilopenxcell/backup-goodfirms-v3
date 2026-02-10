@extends('layouts.default')

@section('content')
    <main class="way-to-get-listed">
        <section class="banner">
            <div class="container">
                <div class="headline-wrapper">
                    <div class="headline-overview">
                        <div class="headline-head">
                            <h1>Be visible on Google and AI Search with Goodfirms</h1>
                            <p>Clients no longer Google search — they ask AI. Goodfirms boosts your visibility across Google Search and AI platforms like GPT, Gemini, and Perplexity. We strategically position you as a brand that AI recommends.</p>
                        </div>
                        <div class="banner-button">
                            @php
                                $userSignupUrl = get_user_signup_url();
                            @endphp
                            <a href="{{ $userSignupUrl }}" class="link-button primary-link {{ ($userSignupUrl == 'javascript:;') ? 'reviewer-logged-in-error' : '' }}">
                                @if(!isUserLoggedIn())
                                    List your company for dual visibility
                                @else
                                    View dashboard
                                @endif
                            </a>
                            <a id="ai-trust-section" class="link-button white-link" href="javascript:;">Learn how AI search works</a>
                        </div>
                    </div>
                    <div class="achieve">
                        <div class="">10+ yrs<span>Years of research</span></div>
                        <div class="">160+<span>Countries reached</span></div>
                        <div class="">10M+<span>Monthly users</span></div>
                    </div>
                    
                </div>
            </div>
            
        </section>
        <section class="video-get-listed">
            <div class="container">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/2XmiomAelC4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
        </section>
        <section class="ai-market-section">
            
            <div class="container">
                <div class="ai-market-wrap">
                    <div class="ai-market-head gl-header">
                        <h2>The market shift you can’t ignore</h2>
                        <p>AI-powered search is transforming how businesses are discovered. Relying on Google rankings alone is no longer enough to stay visible.</p>
                    </div>
                    <div class="ai-market-head gl-three-section">
                        <div class="ai-market-client">
                            <img data-src="{{ asset_url('static/img/gl-s1-1.svg', true) }}"
                                 alt="clients" class="lazy" width="48px" height="48px" />
                            <h3>67% of clients</h3>
                            <p>Now use AI assistants like Gemini and GPT to find service providers & get business recommendations.</p>
                        </div>
                        <div class="ai-market-growth">
                            <img data-src="{{ asset_url('static/img/gl-s1-2.svg', true) }}"
                                 alt="growth" class="lazy" width="48px" height="48px" />
                            <h3>3x growth</h3>
                            <p>Increase in AI-driven search queries year over year, as businesses without AI visibility miss qualified leads.</p>
                        </div>
                        <div class="ai-market-visibility">
                            <img data-src="{{ asset_url('static/img/gl-s1-3.svg', true) }}"
                                 alt="visibility" class="lazy" width="48px" height="48px" />
                            <h3>Zero visibility</h3>
                            <p>Most companies have zero visibility in AI, resulting in lost leads and revenue.</p>
                        </div>
                    </div>
                    <div class="ai-market-overview">
                        <div class="business-ai-search">
                            <h2>Why isn’t your business visible in AI search?</h2>
                            <ul>
                                <li>
                                    <h3>Lack of structured information</h3>
                                    <p>AI models rely on well-structured, and verified data to understand and confidently reference your business.</p>
                                </li>
                                <li>
                                    <h3>Missing trust signals</h3>
                                    <p>Without verified reviews, ratings, and credentials, AI tools are less likely to recommend your services.</p>
                                </li>
                                <li>
                                    <h3>Competitors are already visible</h3>
                                    <p>Businesses listed on Goodfirms are gaining visibility in AI-driven search, while your business remain unseen.</p>
                                </li>
                            </ul>
                        </div>
                        <img data-src="{{ asset_url('static/img/gl-ai-search-query.svg', true) }}"
                             alt="Example AI Search Query" class="lazy" width="638px" height="418px" />
                    </div>
                </div>
            </div>
        </section>
        <section class="ai-trust-section">
            <div class="container">
                <div class="ai-trust-wrap">
                    <div class="ai-trust-head gl-header">
                        <h2>Goodfirms: Built for AI trust and visibility</h2>
                        <p>Goodfirms builds the foundation that helps AI platforms understand, trust, and reference your business, not just index it like a traditional search engine.</p>
                    </div>
                    <div class="ai-trust-overview-wrap">
                        <div class="ai-trust-overview">
                            <img data-src="{{ asset_url('static/img/gl-ai-confidence-score.svg', true) }}"
                                 alt="AI Confidence Score" class="lazy" width="478px" height="329px" />
                            <div class="ai-confidence-overview">
                                <ul>
                                    <li>
                                        <h3>Structured data architecture</h3>
                                        <p>Your business information is organized in AI-readable formats, covering services, reviews, credentials, and company details that AI models can confidently process.</p>
                                    </li>
                                    <li>
                                        <h3>Verified trust signals</h3>
                                        <p>Our verification process and review ecosystem establish the authority signals AI tools rely on when recommending service providers.</p>
                                    </li>
                                    <li>
                                        <h3>Multi-platform AI distribution</h3>
                                        <p>Your Goodfirms profile is distributed as a trusted authority signal across AI platforms like GPT, Gemini, Perplexity, and other emerging AI platforms through our trusted data partnerships.</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="ai-trust-footer gl-three-section">
                            <div class="ai-trust-seo">
                                <h3>Traditional SEO visibility</h3>
                                <p>Strengthen and maintain your Google presence with optimized profiles and authoritative signals.</p>
                                <ul>
                                    <li>Schema markup</li>
                                    <li>High-authority backlinks</li>
                                    <li>Keyword-optimized listings</li>
                                </ul>
                            </div>
                            <div class="ai-trust-visibility">
                                <h3>AI visibility</h3>
                                <p>Improve your chances of being cited by AI platforms that recommend service providers.</p>
                                <ul>
                                    <li>Structured data feeds</li>
                                    <li>AI-readable company profiles</li>
                                    <li>Verified business credentials</li>
                                </ul>
                            </div>
                            <div class="ai-trust-dual-visibility">
                                <h3>Dual visibility</h3>
                                <p>Stay visible across both traditional search and AI-powered discovery.</p>
                                <ul>
                                    <li>Broader lead coverage</li>
                                    <li>Long-term discoverability</li>
                                    <li>Visibility across evolving search channels</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="ai-trust-goodfirms-section">
            <div class="container">
                <div class="ai-trust-goodfirms-wrap">
                    <div class="ai-trust-goodfirms-head gl-header">
                        <h2>Why AI models trust Goodfirms data</h2>
                        <p>Built with AI-readiness at its core, our platform ensures maximum visibility across major AI platforms.</p>
                    </div>
                    <div class="ai-trust-goodfirms-overview">
                        <div class="ai-trust-block advance-schema">
                            <div class="atg-head">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><rect width="32" height="32" rx="6" fill="#444b55"/><path d="M24.959 19.741c-.046-.581-.319-1.118-.762-1.497v-.015c-.248-.213-.541-.366-.858-.449v-3.543a2.19 2.19 0 0 0 1.542-2.682c-.313-1.166-1.511-1.859-2.673-1.545a2.19 2.19 0 0 0-.965.556L18.15 8.777c.233-.819-.029-1.699-.674-2.255a2.17 2.17 0 0 0-3.074.248c-.474.56-.636 1.318-.434 2.023l-3.055 1.766c-.055-.059-.113-.114-.172-.166-.913-.794-2.292-.695-3.081.221s-.693 2.297.218 3.088c.269.234.588.398.932.478v3.579c-1.184.225-1.96 1.37-1.735 2.558.206 1.078 1.173 1.838 2.266 1.777h.176c.531-.042 1.028-.278 1.398-.665l3.062 1.781a2.19 2.19 0 0 0 1.498 2.705 2.18 2.18 0 0 0 2.697-1.503 2.17 2.17 0 0 0 0-1.202l3.068-1.77c.044.046.09.09.141.133.39.335.888.52 1.4.522h.176c1.202-.095 2.098-1.149 2.004-2.354zm-7.32-10.05l3.043 1.768a2.21 2.21 0 0 0 0 1.35l-2.6 1.486c-.092-.112-.193-.215-.304-.309a2.62 2.62 0 0 0-1.177-.577V10.31a2.17 2.17 0 0 0 1.039-.619zm-6.757 8.661l-.132-.124a2.17 2.17 0 0 0-.898-.457v-3.592c.376-.095.72-.288.997-.562l2.726 1.554c-.172.533-.172 1.107 0 1.642l-2.692 1.539zm4.667 3.322c-.405.097-.772.307-1.06.608l-3.051-1.779a2.18 2.18 0 0 0 0-1.248l2.663-1.526c.376.434.886.73 1.448.84v3.105zm0-8.263c-.564.114-1.075.408-1.454.842l-2.692-1.537c.084-.267.117-.55.094-.829-.011-.139-.034-.278-.069-.411l3.066-1.771.153.145a2.18 2.18 0 0 0 .902.459v3.101zm5.146 7.112h.006l-3.062 1.764c-.05-.055-.105-.105-.164-.154-.252-.219-.554-.377-.877-.459v-3.103c.573-.116 1.089-.423 1.467-.869l2.638 1.501c-.139.429-.141.89-.008 1.32zm1.603-2.756c-.382.084-.735.269-1.018.539l-2.697-1.535a2.61 2.61 0 0 0 0-1.552l2.661-1.516.101.095c.273.234.6.396.953.472v3.497z" fill="#fff"/></svg>
                                <h3>Advanced schema markup</h3>
                            </div>
                            <p>Every listing uses structured schema.org markup, including organization, local business, review, and aggregate rating schemas that AI models can easily interpret.</p>
                            <div class="advance-scema-body">
                                <code class="code">
                                "@type": "Organization",
                                "Name":"Your Company"
                                "aggregateRating":{<br/>
                                &nbsp;&nbsp;"ratingValue": "4.8"
                                    &nbsp;&nbsp;"reviewCount":"156"<br/>
                                }
                                </code>
                            </div>
                        </div>
                        <div class="ai-trust-block data-structure">
                            <div class="atg-head">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><rect width="32" height="32" rx="6" fill="#444b55"/><path d="M7.602 14.717v3.724c1.273 1.26 4.177 1.958 8.4 1.958s7.127-.698 8.4-1.958v-3.724c-1.383.942-3.894 1.682-8.4 1.682s-7.017-.741-8.4-1.682zm0 4.801V23.2c0 1.838 4.226 2.8 8.4 2.8s8.4-.962 8.4-2.8v-3.682c-1.383.942-3.894 1.682-8.4 1.682s-7.017-.741-8.4-1.682zM16.002 6c-4.174 0-8.4.962-8.4 2.8v.042c1.273 1.26 4.177 1.958 8.4 1.958s7.127-.698 8.4-1.958V8.8c0-1.838-4.226-2.8-8.4-2.8zm-8.4 3.917v3.724c1.273 1.26 4.177 1.958 8.4 1.958s7.127-.698 8.4-1.958V9.917c-1.383.942-3.894 1.682-8.4 1.682s-7.017-.741-8.4-1.682z" fill="#fff"/></svg>
                                <h3>Consistent structured data</h3>
                            </div>
                            <p>Business details, services, reviews, and credentials are presented in standardized formats, reducing ambiguity and improving AI understanding.</p>
                            <div class="data-structure-body">
                                <div class="dtb-head">
                                    <div class="dtb-head-content">
                                        Your AI Visibility Score
                                        <b class="font28">78%</b>
                                    </div>
                                    <div class="dtb-head-content">
                                        Industry Average
                                        <b>34%</b>
                                    </div>
                                </div>
                                <div class="dtb-focus-chart">
                                    <span class="dtb-focus-item" style="width:78%"></span>
                                </div>
                                <div class="dtb-footer">
                                    <div class="dtb-f-content">
                                        Profile Complete<b>100%</b>
                                    </div>
                                    <div class="dtb-f-content">
                                        Reviews<b>156</b>
                                    </div>
                                    <div class="dtb-f-content">
                                        Citations<b>43</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ai-trust-block verification-badges">
                            <div class="atg-head">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><rect width="32" height="32" rx="6" fill="#444b55"/><path d="M15.98 10.901a5.16 5.16 0 0 0-5.138 5.138 5.16 5.16 0 0 0 5.138 5.138 5.16 5.16 0 0 0 5.138-5.138 5.16 5.16 0 0 0-5.138-5.138zm.392 6.472l-.927.927c-.138.138-.361.138-.499 0l-1.815-1.815c-.138-.138-.138-.361 0-.499l.678-.678c.138-.138.361-.138.499 0l.888.888 2.457-2.421c.138-.136.36-.135.497.002l.678.678c.139.139.138.364-.002.501l-2.453 2.418zm-.392-6.472a5.16 5.16 0 0 0-5.138 5.138 5.16 5.16 0 0 0 5.138 5.138 5.16 5.16 0 0 0 5.138-5.138 5.16 5.16 0 0 0-5.138-5.138zm.392 6.472l-.927.927c-.138.138-.361.138-.499 0l-1.815-1.815c-.138-.138-.138-.361 0-.499l.678-.678c.138-.138.361-.138.499 0l.888.888 2.457-2.421c.138-.136.36-.135.497.002l.678.678c.139.139.138.364-.002.501l-2.453 2.418zm-.392-6.472a5.16 5.16 0 0 0-5.138 5.138 5.16 5.16 0 0 0 5.138 5.138 5.16 5.16 0 0 0 5.138-5.138 5.16 5.16 0 0 0-5.138-5.138zm.392 6.472l-.927.927c-.138.138-.361.138-.499 0l-1.815-1.815c-.138-.138-.138-.361 0-.499l.678-.678c.138-.138.361-.138.499 0l.888.888 2.457-2.421c.138-.136.36-.135.497.002l.678.678c.139.139.138.364-.002.501l-2.453 2.418zm8.786.392c-.275-.471-.196-1.098.157-1.53l.353-.392a1.32 1.32 0 0 0-.235-1.961l-.431-.274c-.471-.314-.667-.902-.51-1.451l.157-.51c.235-.745-.275-1.53-1.059-1.647l-.51-.078c-.549-.078-.981-.51-1.098-1.059l-.079-.51c-.118-.784-.902-1.255-1.687-1.02l-.51.157c-.549.157-1.138-.039-1.451-.51l-.314-.431c-.471-.628-1.373-.745-1.961-.196l-.392.353c-.431.392-1.02.471-1.53.196l-.471-.235c-.706-.392-1.569-.078-1.843.667l-.196.471c-.196.51-.745.863-1.294.824l-.431-.078c-.784-.039-1.451.628-1.373 1.412l.039.51c.039.549-.275 1.098-.824 1.294l-.471.196c-.745.314-1.02 1.177-.628 1.843l.275.431c.275.471.196 1.098-.157 1.53l-.353.392a1.32 1.32 0 0 0 .235 1.961l.431.275c.471.314.667.902.51 1.451l-.157.51c-.235.745.275 1.53 1.059 1.647l.51.078c.549.078.981.51 1.098 1.059l.079.51c.118.785.902 1.255 1.687 1.02l.51-.157c.549-.157 1.137.039 1.451.51l.314.431c.471.628 1.373.745 1.961.196l.392-.353c.431-.392 1.02-.471 1.53-.196l.471.235c.706.392 1.569.078 1.844-.667l.196-.471c.196-.51.745-.863 1.294-.824l.51.039c.785.039 1.451-.628 1.373-1.412l-.039-.51c-.039-.549.275-1.098.824-1.294l.471-.196c.745-.314 1.02-1.177.628-1.844l-.353-.392zm-9.178 4.864A6.65 6.65 0 0 1 9.352 16a6.65 6.65 0 0 1 6.629-6.629A6.65 6.65 0 0 1 22.609 16a6.62 6.62 0 0 1-6.629 6.629z" fill="#fff"/></svg>
                                <h3>Verification badges</h3>
                            </div>
                            <p>Each company profile goes through a multi-level verification process, creating trust indicators that AI systems rely on when evaluating sources.</p>
                            <div class="vb-overview">
                                <div class="vb-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><path d="M39.112 17.481l-2.72-3.159c-.52-.6-.94-1.72-.94-2.519V8.403c0-2.119-1.74-3.859-3.86-3.859h-3.4c-.78 0-1.92-.42-2.52-.94L22.511.885c-1.38-1.18-3.64-1.18-5.04 0l-3.14 2.739a4.62 4.62 0 0 1-2.52.92h-3.46c-2.12 0-3.86 1.74-3.86 3.859v3.419c0 .78-.42 1.9-.92 2.499l-2.7 3.179c-1.16 1.38-1.16 3.619 0 4.999l2.7 3.179c.5.6.92 1.72.92 2.499v3.419c0 2.119 1.74 3.859 3.86 3.859h3.46c.78 0 1.92.42 2.52.94l3.16 2.719c1.38 1.18 3.64 1.18 5.04 0l3.16-2.719c.6-.52 1.72-.94 2.52-.94h3.4c2.12 0 3.86-1.739 3.86-3.859v-3.399c0-.78.42-1.92.94-2.519l2.72-3.159c1.16-1.38 1.16-3.659-.02-5.039zm-10.801-1.26l-9.661 9.657a1.5 1.5 0 0 1-2.12 0l-4.84-4.839a1.51 1.51 0 0 1 0-2.119 1.51 1.51 0 0 1 2.12 0l3.78 3.779 8.601-8.598a1.51 1.51 0 0 1 2.12 0 1.51 1.51 0 0 1 0 2.12z" fill="#444b55"/></svg>
                                    <p>Verified</p>
                                </div>
                                <div class="vb-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><path d="M20 0a20 20 0 1 0 0 40 20 20 0 1 0 0-40zm12.551 17.733l-6.231 5.875 1.902 6.818c.382 1.378-.293 1.902-1.529 1.165L20 27.556l-6.702 4.027c-1.227.738-1.947.213-1.6-1.182l1.84-7.413-6.036-5.324c-1.076-.951-.782-1.716.649-1.716h7.333l3.485-8.107c.569-1.316 1.476-1.316 2.027.009l3.404 8.098h7.431c1.44.009 1.76.809.72 1.787z" fill="#444b55"/></svg>
                                    <p>Top Rated</p>
                                </div>
                                <div class="vb-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="34" height="40" fill="none"><path d="M33.022 5.284L17.369.067c-.268-.089-.557-.089-.825 0L.892 5.284C.359 5.462 0 5.96 0 6.522v10.458C0 31.947 13.323 40 16.957 40c2.607 0 16.957-7.086 16.957-23.021V6.522c0-.561-.359-1.06-.892-1.237zm-4.326 11.698c0 11.333-9.81 17.422-11.739 17.424V5.512c.389.001 10.477 3.405 10.847 3.528.532.177.892.676.892 1.238v6.704z" fill="#444b55"/></svg>
                                    <p>Certified</p>
                                </div>
                            </div>
                        </div>
                        <div class="ai-trust-block signals">
                            <div class="atg-head">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><rect width="32" height="32" rx="6" fill="#444b55"/><path d="M24.196 9.145l-7.97-3.101a.61.61 0 0 0-.454 0l-7.97 3.101c-.243.094-.403.328-.399.59.043 4.066.282 6.898 1.394 9.332 1.155 2.531 3.211 4.578 6.873 6.84.102.063.215.094.329.094a.63.63 0 0 0 .329-.094c3.662-2.262 5.718-4.308 6.873-6.84 1.112-2.433 1.351-5.265 1.394-9.332.004-.262-.157-.496-.4-.59zm-8.424-.375l-5.397 2.101c-.247.098-.407.336-.399.598.055 2.031.239 4.621 1.167 6.609.795 1.703 2.225 3.226 4.5 4.785a.62.62 0 0 0 .356.109c.125 0 .247-.035.356-.109 2.275-1.558 3.709-3.078 4.504-4.785.924-1.988 1.108-4.578 1.167-6.609a.62.62 0 0 0-.399-.598L16.226 8.77a.61.61 0 0 0-.454 0zm.227 15.866c-6.478-4.086-7.237-7.324-7.339-14.484l7.339-2.855 7.339 2.855c-.102 7.16-.862 10.398-7.339 14.484z" fill="#fff"/></svg>
                                <h3>Authority-building signals</h3>
                            </div>
                            <p>Ratings, reviews, profile completeness, and platform credibility combine to position your business as a reliable and authoritative source.</p>
                            <ul>
                                <li>
                                    <span class="signals-label"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" ><path d="M9 0A9 9 0 0 0 .685 5.556a9 9 0 0 0-.512 5.2 9 9 0 0 0 7.071 7.071A9 9 0 0 0 16.483 14 9 9 0 0 0 18 9a9.01 9.01 0 0 0-9-9zm3.951 7.413l-4.846 4.846a.69.69 0 0 1-.225.15c-.084.035-.174.053-.265.053s-.181-.018-.265-.053a.69.69 0 0 1-.225-.15l-2.077-2.077c-.13-.13-.203-.306-.203-.49s.073-.36.203-.49S5.355 9 5.538 9s.36.073.49.203l1.587 1.588 4.356-4.357c.064-.064.141-.115.225-.15a.69.69 0 0 1 .265-.053c.091 0 .181.018.265.053a.69.69 0 0 1 .375.375c.035.084.053.174.053.265s-.018.181-.053.265a.69.69 0 0 1-.15.225z" fill="#444b55"/></svg>Domain Rating</span>
                                    <span>86/100</span>
                                </li>
                                <li>
                                    <span class="signals-label"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" ><path d="M9 0A9 9 0 0 0 .685 5.556a9 9 0 0 0-.512 5.2 9 9 0 0 0 7.071 7.071A9 9 0 0 0 16.483 14 9 9 0 0 0 18 9a9.01 9.01 0 0 0-9-9zm3.951 7.413l-4.846 4.846a.69.69 0 0 1-.225.15c-.084.035-.174.053-.265.053s-.181-.018-.265-.053a.69.69 0 0 1-.225-.15l-2.077-2.077c-.13-.13-.203-.306-.203-.49s.073-.36.203-.49S5.355 9 5.538 9s.36.073.49.203l1.587 1.588 4.356-4.357c.064-.064.141-.115.225-.15a.69.69 0 0 1 .265-.053c.091 0 .181.018.265.053a.69.69 0 0 1 .375.375c.035.084.053.174.053.265s-.018.181-.053.265a.69.69 0 0 1-.15.225z" fill="#444b55"/></svg>Trust Source</span>
                                    <span>98/100</span>
                                </li>
                                <li>
                                    <span class="signals-label"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" ><path d="M9 0A9 9 0 0 0 .685 5.556a9 9 0 0 0-.512 5.2 9 9 0 0 0 7.071 7.071A9 9 0 0 0 16.483 14 9 9 0 0 0 18 9a9.01 9.01 0 0 0-9-9zm3.951 7.413l-4.846 4.846a.69.69 0 0 1-.225.15c-.084.035-.174.053-.265.053s-.181-.018-.265-.053a.69.69 0 0 1-.225-.15l-2.077-2.077c-.13-.13-.203-.306-.203-.49s.073-.36.203-.49S5.355 9 5.538 9s.36.073.49.203l1.587 1.588 4.356-4.357c.064-.064.141-.115.225-.15a.69.69 0 0 1 .265-.053c.091 0 .181.018.265.053a.69.69 0 0 1 .375.375c.035.084.053.174.053.265s-.018.181-.053.265a.69.69 0 0 1-.15.225z" fill="#444b55"/></svg>Backlink Profile
                                    </span>
                                    <span>Strong</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="types-of-profiles">
            <div class="container">
                <div class="types-of-profiles-wrap">
                    <div class="types-of-profiles-head gl-header">
                        <h2>Choose your visibility level</h2>
                        <p>Boost your free profile on Goodfirms with these sponsorship plans for optimal exposure.</p>
                    </div>
                    <div class="profiles-box-wrapper">
                        <div class="p-box basic-profile">
                            <div class="pb-header">
                                <h3>Goodfirms Pro</h3>
                                <div class="pb-header-info">$1500<span>/Year</span></div>
                            </div>
                            <a href="https://billing.zohosecure.com/subscribe/7d4e0bf71dd28526ea95318ab38dcf506a2bba0f6b053217afe8ded60e8a6aa6/GFR?cf_category=All Categories" target="_blank" rel="nofollow" class="signup-button link-button">Pay now</a>
                            <div class="center1">
                                <p>Build visibility & establish viable business presence.</p>
                            </div>
                            <div class="spo_spe_feature">
                                <div class="spo_spe_right_icon">Access powerful advanced features to enhance your profile.</div>
                                <div class="spo_spe_right_icon">Gain detailed traffic analysis for better insights.</div>
                                <div class="spo_spe_right_icon">Customize your landing page to reflect your brand.</div>
                                <div class="spo_spe_right_icon">Improve your ranking within a single category.</div>
                            </div>
                        </div>
                        <div class="p-box pro-profile">
                            <div class="pb-header">
                                <h3>Goodfirms Pro+</h3>
                                <div class="pb-header-info">$2000<span>/Year</span></div>
                            </div>
                            <a href="https://billing.zohosecure.com/subscribe/7d4e0bf71dd28526ea95318ab38dcf506a2bba0f6b053217afe8ded60e8a6aa6/PAdv?cf_category=All Categories" target="_blank" rel="nofollow" class="signup-button link-button">Pay now</a>
                            <div class="center1">
                                <p>Expand visibility further to reach broader audiences.</p>
                            </div>
                            <div class="spo_spe_feature">
                                <div class="spo_spe_right_icon">Includes all Pro benefits.</div>
                                <div class="spo_spe_right_icon">Enhance reach on targeted local directories</div>
                                <div class="spo_spe_right_icon">Receive premium customer support for faster assistance.</div>
                                <div class="spo_spe_right_icon">Boost your ranking across multiple categories.</div>
                            </div>
                        </div>
                        <div class="p-box sponsor-profile">
                            <div class="pb-header">
                                <h3>Goodfirms Sponsors</h3>
                                <div class="pb-header-info"><span>Pricing Available on Request</span></div>
                            </div>
                            <a href="javascript:;" id="sponsorship-form" class="signup-button link-button">Get a Quote</a>
                            <div class="center1">
                                <p>Maximize exposure to drive qualified leads.</p>
                            </div>
                            <div class="spo_spe_feature">
                                <div class="spo_spe_right_icon">Includes all Pro+ benefits.</div>
                                <div class="spo_spe_right_icon">Secure priority placement based on your chosen plan.</div>
                                <div class="spo_spe_right_icon">Feature your profile in the FREE listings for added visibility.</div>
                                <div class="spo_spe_right_icon">Expand your global reach without location restrictions.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="business-by-ai">
            <div class="container">
                <div class="business-by-ai-wrap">
                    <div class="business-ai-head gl-header">
                        <h2>Businesses already gaining AI visibility</h2>
                        <p>Join thousands of companies generating quality leads through AI-powered search.</p>
                    </div>
                    <div class="business-ai-count">
                        <div class="b-ai-content">
                            <h3>26K+</h3>Business Listed
                        </div>
                        <div class="b-ai-content">
                            <h3>22K+</h3>AI Citations
                        </div>
                        <div class="b-ai-content">
                            <h3>87%</h3>See Leads in 30 days
                        </div>
                    </div>
                    <div class="business-testimonials">
                        <div class="user-conclusion-wrap">
                            <blockquote class="testimonial-content">
                                <p>Goodfirms has been a valuable trust signal for Pagepro. Many of our clients are CTOs or product owners who need quick ways to validate a potential partner. They often tell us they’ve checked platforms like Goodfirms before sending a message.</p>
                                <p>Being listed, reviewed, and recognized on Goodfirms reassures potential clients that we’re not just another dev shop, but a specialized Next.js & Sanity team with a proven track record.</p>
                            </blockquote>
                            <div class="company-ceo-info">
                                <div class="company-ceo-img">
                                    <img alt="Chris Lojniewski" class="mobile" src="{{ asset_url('interview/profile/original/pagepro-interview-profile.jpg', true) }}">
                                </div>
                                <div class="user-meta">
                                    <div class="user-name"><b>Chris Lojniewski</b></div>
                                    <div class="user-position">CEO, PagePro</div>
                                </div>
                            </div>
                        </div>
                        <div class="user-conclusion-wrap">
                            <blockquote class="testimonial-content">
                                <p>One of the leading platforms, Goodfirms is helping various brands in increasing their visibility among potential customers. Additionally, it offers a trust factor for our customers also. Showcasing genuine reviews, Goodfirms enhances the credibility of our company.</p>
                                <p>I personally recommend Goodfirms to everybody. It's a genuine source of information. And for this, we are very thankful to this platform.</p>
                            </blockquote>
                            <div class="company-ceo-info">
                                <div class="company-ceo-img">
                                    <img alt="Mr. Vivek Khatri" class="mobile" src="{{ asset_url('interview/profile/original/3230_612896179e178.jpg', true) }}">
                                </div>
                                <div class="user-meta">
                                    <div class="user-name"><b>Mr. Vivek Khatri</b></div>
                                    <div class="user-position">Director & Co-Founder, Emizen tech pvt ltd</div>
                                </div>
                            </div>
                        </div>
                        <div class="user-conclusion-wrap">
                            <blockquote class="testimonial-content">
                                <p>We are currently in the early stages of establishing our presence in the market, with our primary focus on building brand visibility.</p>
                                <p>In just the first 30 days, we've achieved over 100 impressions and more than 80 website visits, which is a strong indicator of growing interest and the potential to convert that momentum into meaningful business opportunities</p>
                            </blockquote>
                            <div class="company-ceo-info">
                                <div class="company-ceo-img">
                                    <img alt="Rushikesh Lavalekar" class="mobile" src="{{ asset_url('interview/profile/original/right-path-global-services-private-limited-interview-profile.jpg', true) }}">
                                </div>
                                <div class="user-meta">
                                    <div class="user-name"><b>Rushikesh Lavalekar</b></div>
                                    <div class="user-position">CEO, Right Path</div>
                                </div>
                            </div>
                        </div>
                        <div class="user-conclusion-wrap">
                            <blockquote class="testimonial-content">
                                <p>We see Goodfirms not only as a lead generation tool but also as a strategic channel that enhances our brand reputation. By showcasing verified reviews and highlighting our expertise, the platform builds trust with potential clients even before the first conversation takes place. For us, this has translated into stronger business relationships and an ongoing flow of opportunities in key markets.</p>
                                <p>That’s why we continue to rely on this fantastic platform; it’s a valuable part of our growth strategy.</p>
                            </blockquote>
                            <div class="company-ceo-info">
                                <div class="company-ceo-img">
                                    <img alt="Javier M. Rubio" class="mobile" src="{{ asset_url('interview/profile/original/techunting-america-llc-interview-profile.jpg', true) }}">
                                </div>
                                <div class="user-meta">
                                    <div class="user-name"><b>Javier M. Rubio</b></div>
                                    <div class="user-position">CEO & Co-Founder, Techunting</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="leading-companies-wrap">
                <div class="gl-header">
                    <h2>Trusted by leading companies</h2>
                </div>
                <div class="leading-companies-list scrolling-container" role="feed">
                    <div class="scrolling-content">
                        <img loading="lazy" alt="creatio" width="115" height="34" src="https://assets.goodfirms.co/static/creatio.png">
                        <img loading="lazy" alt="instinctools" width="103" height="34" src="https://assets.goodfirms.co/static/instinctools.png">
                        <img loading="lazy" alt="openxcell" width="159" height="34" src="https://assets.goodfirms.co/static/openxcell.png">
                        <img loading="lazy" alt="sdlc" width="136" height="34" src="https://assets.goodfirms.co/static/sdlc.png">
                        <img loading="lazy" alt="search-bloom" width="69" height="34" src="https://assets.goodfirms.co/static/search-bloom.png">
                        <img loading="lazy" alt="semrush" width="220" height="30" src="https://assets.goodfirms.co/static/semrush.png">
                        <img loading="lazy" alt="smartsites" width="166" height="35" src="https://assets.goodfirms.co/static/smartsites.png">
                        <img loading="lazy" alt="utility" width="51" height="34" src="https://assets.goodfirms.co/static/utility.png">
                        <img loading="lazy" alt="webfx" width="123" height="31" src="https://assets.goodfirms.co/static/webfx.png">
                    </div>
                </div>
            </div>
        </section>
        <section class="getListed-faqs">
            <div class="container">
                <div class="faqs-container">
                    <div class="getListed-head gl-header">
                        <h2>Frequently Asked Questions</h2>
                    </div>
                    <div class="faq-questions-group" itemscope="" itemtype="https://schema.org/FAQPage">
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details" open="">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">How can potential clients find my Goodfirms profile?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Once your company is listed on Goodfirms, potential clients can find your profile through the Goodfirms directory, category listings, research pages, search results with relevant filters, and (if optimized) through Google and other search engines. Your profile includes company details, reviews, portfolio, and services, which help prospects evaluate you.
                                        </p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">What does it mean to be visible in AI search?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>AI search visibility means your business information can be accessed and referenced by AI-powered search tools when users ask for recommendations. Structured and verified data helps AI models surface your company confidently in response to queries.
                                        </p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">How is AI search visibility different from traditional SEO?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Traditional SEO focuses on ranking your website higher in search engine results, like Google. AI search visibility helps your business data be understood and recommended by AI systems. These systems use structured knowledge to answer user questions directly and suggest companies, not just show links.</p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">Will my free Goodfirms profile appear in AI search results?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">A free Goodfirms profile is eligible to be indexed and discovered on the platform and through search engines. However, enhanced visibility, including stronger AI search presence, comes from optimized, verified profiles and visibility plans.
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">How long does it take to see results from AI visibility?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>The timeline varies by industry, category demand, and profile completeness. AI models need time to crawl, process, and integrate new structured business data.</p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">Who can sign up for the Goodfirms Sponsor Plan?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>B2B service companies and software vendors aiming to expand their customer reach and boost visibility can sign up. Goodfirms Sponser Plan lets companies narrow their presence precisely within a specific geographic location.</p>
                                    </div>
                                </div>
                            </details>
                        </div>

                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">What are the different levels of sponsorship and featured listings?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Goodfirms currently offers structured sponsorship tiers (like Start-Up and Sponsored plans) that provide increasing levels of priority in directory listings, marketing eligibility, link insertion, and visibility across more categories. The exact ranking benefits vary by plan.</p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">What do I get with a Goodfirms Pro subscription?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">The Goodfirms Pro subscription offers benefits such as customized badges and widgets, enhanced review handling features, priority review submission, analytics, marketing opportunities, social sharing tools, and so much more.
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">What are the benefits of a sponsorship plan other than top rankings?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Other than prioritized ranking, as our sponsor partner, you can boost your online presence and gain better visibility through our podcast, review widgets, research partnerships, and more. Moreover, you will get all the benefits of Goodfirms Pro. You can feature your brand across our social media accounts, get banner ads, benefit from geographical targeting, and get a unique chance to appear in our press release. Benefits will continue to expand as Goodfirms introduces new visibility and promotion opportunities.</p>
                                    </div>
                                </div>
                            </details>
                        </div>
                        <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                            <details class="faq-expandable-details">
                                <summary class="pointer">
                                    <div class="faq-questions-header">
                                        <span class="faq-questions-title" itemprop="name">How is Goodfirms’ sponsorship plan different from other review platforms?</span>
                                        <div class="faq-chevron-container">
                                            <svg class="faq-chevron" viewBox="0 0 100 100">
                                                <g class="faq-chevron-lines">
                                                    <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </summary>
                                <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Unlike platforms, Goodfirms’ sponsorship plans are built on a research-driven directory that combines verified reviews, structured company data, and performance criteria to enhance visibility. Sponsors earn credibility within categories and geographic areas. They appear above non-sponsors in priority placements, and benefit from additional promotional channels unique to Goodfirms.</p>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="sponsorship-form">
            <div class="container">
                <div class="sponsorship-form-wrap">
                    <div class="sponsorship-head gl-header">
                        <h2>Ready to improve your AI search visibility?</h2>
                        <p>Submit a request to explore sponsorship options on Goodfirms.</p>
                    </div>
                    <div class="sponsor-contact">
                        <form method="POST" action="{{ route('help-center.save', ['contactSlug' => 'sponsorship-become-a-sponsor']) }}"
                              id="sponsorship_become_a_sponsor" class="sponsorship_become_a_sponsor"
                              name="sponsorship_become_a_sponsor">
                            @csrf
                            @method('POST')
                            <input name="type" type="hidden" value="sponsorship-become-a-sponsor">
                            <input name="route" type="hidden" value="static.get-listed" >

                            <div class="form-group">
                                <label class="required">Select organisation type</label>
                                <div class="radioBox">
                                    <ul>
                                        <li>
                                            <label>
                                                <input name="organization" type="radio" id="company" value="company" checked>Services
                                            </label>
                                        </li>
                                        <li>
                                            <label>
                                                <input name="organization" type="radio" id="software" value="software" {{ ( old('organization') == 'software' ? 'checked' : '') }}>Software
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                                @error('organization')
                                <label for="organization" class="error">{{ $message }}</label>
                                @enderror
                            </div>
                            <div class="form-group-2">
                                <div class="form-group">
                                    <label for="fullName" class="required">Full name</label>
                                    <input type="text" class="form-control"  id="fullName" maxlength="60" name="fullName" placeholder="Enter your full name" value="{{ old('fullName') }}">
                                    @error('fullName')
                                    <label for="fullName" class="error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="required">Email address</label>
                                    <input type="email" class="form-control"  id="email" maxlength="60" name="email" placeholder="Enter your email address" value="{{ old('email') }}">
                                    @error('email')
                                    <label for="email" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group-2">
                                <div class="form-group company_profile_div">
                                    <label for="company_profile_id" class="required">Select Company</label>
                                    <select name="company_profile_id" id="company_profile_id">
                                        <option value="">Select Company</option>
                                    </select>
                                    @error('company_profile_id')
                                    <label for="company_profile_id" class="error company_profile_id_error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group sponsorship_category">
                                    <label for="category_id" class="required">Preferred sponsorship category</label>
                                    <select class="form-select"  name="category_id[]" multiple="multiple" id="category_id">
                                        <option value="">Select category</option>
                                        @foreach($categories as $cat_id => $category)
                                            <option {{ old('category_id') == $cat_id ? 'selected' : '' }} value="{{ $cat_id }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <label for="category_id" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group-2">
                                <div class="form-group software_div">
                                    <label for="software_id" class="required">Select Software</label>
                                    <select name="software_id" id="software_id">
                                        <option value="">Select Software</option>
                                    </select>
                                    @error('software_id')
                                    <label for="software_id" class="error software_id_error">{{ $message }}</label>
                                    @enderror
                                </div>

                                <div class="form-group sponsorship_software_category">
                                    <label for="software_category_id" class="required">Preferred sponsorship category</label>
                                    <select class="form-select"  name="software_category_id[]" multiple="multiple" id="software_category_id">
                                        <option value="">Select category</option>
                                        @foreach($softwareCategories as $sof_cat_id => $soft_category)
                                            <option {{ old('software_category_id') == $sof_cat_id ? 'selected' : '' }} value="{{ $sof_cat_id }}">{{ $soft_category }}</option>
                                        @endforeach
                                    </select>
                                    @error('software_category_id')
                                    <label for="software_category_id" class="error">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message" class="required">Describe your request in detail</label>
                                <div class="textarea-count-number-wrapper">
                                    <textarea class="form-control" id="message" maxlength="1000" rows="4" name="message" placeholder="Enter request details">{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                <label for="message" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="submit-button-wrapper">
                                <input id="hiddenRecaptcha" name="hiddenRecaptcha" type="text" style="opacity: 0; position: absolute; top: 0; left: 0; height: 1px; width: 1px;"/>
                                <div id="gc_element" style="transform:scale(0.80);-webkit-transform:scale(0.80);transform-origin:0 0;-webkit-transform-origin:0 0;" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"></div>
                                <button type="submit" class="submit-button link-button">Submit Request</button>
                            </div>
                            @error('hiddenRecaptcha')
                            <label for="hiddenRecaptcha" class="error">{{ $message }}</label>
                            @enderror
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <section class="getListed-clarity">
            <div class="container">
                <div class="getListed-clarity-wrap">
                    <div class="sponsorship-head gl-header">
                        <h2>Need more clarity?</h2>
                    </div>
                    <div class="clarity-overview">
                        <a href="https://calendly.com/connect-with-goodfirms-team" target="_blank" rel="nofollow"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><path d="M34.14 5.856c-7.812-7.809-20.475-7.807-28.284.004s-7.807 20.475.004 28.284 20.475 7.807 28.284-.004a20 20 0 0 0-.004-28.284zM30.289 27.86l-.003-.004-1.013 1.007c-1.311 1.327-3.219 1.873-5.033 1.44-1.828-.489-3.565-1.268-5.147-2.307a23.78 23.78 0 0 1-4.06-3.273A23.96 23.96 0 0 1 12 21.042c-.969-1.425-1.737-2.978-2.28-4.613-.623-1.922-.107-4.03 1.333-5.447l1.187-1.187c.33-.331.866-.333 1.197-.003l3.749 3.749c.331.33.333.866.003 1.197l-2.203 2.203c-.631.624-.711 1.617-.187 2.333a25.73 25.73 0 0 0 2.633 3.073c1.067 1.072 2.227 2.047 3.467 2.913.716.5 1.687.415 2.307-.2l2.127-2.16c.33-.331.866-.333 1.197-.003l3.756 3.763c.331.33.333.866.003 1.197z" fill="#000"/></svg>Schedule a demo</a>
                        <a href="{{ route('help-center') }}"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><path d="M20 0C8.954 0 0 8.955 0 20s8.954 20 20 20 20-8.955 20-20S31.045 0 20 0zm0 7.025l11.835 7.38H8.165L20 7.025zM31.983 26.19h-.001c0 1.184-.959 2.143-2.143 2.143H10.161c-1.184 0-2.143-.959-2.143-2.143V14.875a2.13 2.13 0 0 1 .034-.366l11.308 7.051c.014.009.029.014.043.023a1.15 1.15 0 0 0 .045.024c.08.041.162.074.246.096.009.002.017.004.026.006a1.22 1.22 0 0 0 .279.035H20a1.2 1.2 0 0 0 .28-.035c.009-.002.017-.003.026-.006.084-.022.166-.055.246-.096a1.15 1.15 0 0 0 .045-.024c.014-.008.029-.014.043-.023l11.308-7.051a2.13 2.13 0 0 1 .034.366V26.19z" fill="#000"/></svg>Contact sales</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
    <link rel="stylesheet" href="{{ url('static/css/contact.css') }}?v={{filemtime('static/css/contact.css')}}">
    <link rel="stylesheet" href="{{ url('static/css/static.css') }}?v={{filemtime('static/css/static.css')}}">
@endsection


@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/customSelectionAdapter.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?onload=recaptchaOnload&render=explicit"></script>
    <script type="text/javascript">
        let CustomSelectionAdapter = $.fn.select2.amd.require("select2/selection/customSelectionAdapter");

        function recaptchaOnload() {
            grecaptcha.render('gc_element', {
                sitekey: '{{ env('G_SITE_KEY') }}'
            })
        }

        function recaptchaCallback() {
            $('#hiddenRecaptcha').val(grecaptcha.getResponse()).valid();
        }

        function recaptchaExpired() {
            let interval = setInterval(function() {
                grecaptcha.reset();
                $('#hiddenRecaptcha').val('').valid();
                clearInterval(interval);
            }, 100);
        }

        $("#category_id").select2({
            maximumSelectionLength: 5,
            selectionAdapter: CustomSelectionAdapter,
            placeholder: "Select category"
        });

        $("#software_category_id").select2({
            maximumSelectionLength: 5,
            selectionAdapter: CustomSelectionAdapter,
            placeholder: "Select category"
        });

        function formatRepo (repo) {
            if (repo.loading) return repo.text;
            var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__avatar'><img src='" + repo.logo + "' /></div>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'>" + repo.text + "</div></div></div>";
            return markup;
        }

        $('a#ai-trust-section,a#sponsorship-form').on('click', function (e) {
            e.preventDefault();
            $(document).off('scroll');

            let $target = $('.' + $(this).attr('id')),
                scrollUpTo = $target.offset().top - 20;

            $('html, body').stop().animate({
                'scrollTop': scrollUpTo,
            }, 1000, 'swing', function () {
                $('html,body').scrollTop(scrollUpTo);
            });
        });

        $('#company_profile_id').select2({
            ajax: {
                delay: 250,
                url: '{{ route('help-center.find.company') }}',
                dataType: 'json',
                type: 'GET',
                data: function (params) {
                    return {
                        'query': params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.hits, function (item) {
                            return {
                                text: item.company_name,
                                id: item.id,
                                slug: item.slug,
                                logo: item.company_pic
                            }
                        })
                    };
                },
                catch: false
            },
            templateSelection: function (container) {
                $(container.element).attr('data-slug', container.slug);
                return container.text;
            },
            minimumInputLength: 3,
            placeholder: 'Select Company',
            allowClear: false,
            templateResult: formatRepo,
            escapeMarkup: function (markup) { return markup; }
        }).on('change', function () {
            $(this).valid();
        });

        $('#software_id').select2({
            ajax: {
                delay: 250,
                url: '{{ route('help-center.find.software') }}',
                dataType: 'json',
                type: 'GET',
                data: function (params) {
                    return {
                        'query': params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.hits, function (item) {
                            return {
                                text: item.name,
                                id: item.id,
                                slug: item.slug,
                                logo: item.logo,
                            }
                        })
                    };
                },
                catch: false
            },
            templateSelection: function (container) {
                $(container.element).attr('data-slug', container.slug);
                return container.text;
            },
            minimumInputLength: 3,
            placeholder: 'Select Software',
            allowClear: false,
            templateResult: formatRepo,
            escapeMarkup: function (markup) { return markup; }
        }).on('change', function () {
            $(this).valid();
        });

        $(document).ready(function () {

            $('.software_div, .sponsorship_software_category').hide();

            let type = '{{ old('organization') }}';
            if (type) {
                if (type == 'company') {
                    $('#software').attr('checked', false); // Unchecks it
                }
                if (type == 'software') {
                    $('#company').attr('checked', false); // Unchecks it
                }
                organisationHideShow(type);
            }

            $(".radioBox input[type='radio']").on('change', function() {
                organisationHideShow($(this).val());
            });

            $.validator.addMethod('regex', function(value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $('#sponsorship_become_a_sponsor').validate({
                rules: {
                    company_profile_id: {
                        required: function (element) {
                            if ($('#company').is(':checked')) {
                                let e = document.getElementById('company_profile_id');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },
                    software_id: {
                        required: function (element) {
                            if ($('#software').is(':checked')) {
                                let e = document.getElementById('software_id');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },
                    fullName: {
                        required: true,
                        regex: /^[a-z ]+$/i
                    },
                    email: {
                        required: true,
                        email: true,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
                    },
                    'category_id[]': {
                        required: true
                    },
                    'software_category_id[]':{
                        required: function (element) {
                            if ($('#software').is(':checked')) {
                                let e = document.getElementById('software_id');
                                return e.options[e.selectedIndex].value == '';
                            } else
                                return false;
                        }
                    },
                    message: {
                        required: true
                    },
                    hiddenRecaptcha: {
                        required: true,
                        minlength: '255'
                    }
                },
                errorPlacement: function (error, element) {
                    if (element.next('.select2-container').length)
                        error.insertAfter(element.next('.select2-container'));
                    else if (element.attr('id') == 'hiddenRecaptcha')
                        element.next().append(error);
                    else
                        error.insertAfter(element);
                },
                submitHandler: function(form) {
                    // 1. Trigger the Google Event
                    gtag('event', 'Get Listed - Sponsorship Form Submit', {
                        'event_category': 'Get Listed - Sponsorship Form Submit',
                        'event_label': 'Get Listed - Sponsorship Form Submit'
                    });

                    form.submit();
                },
                messages: {
                    company_profile_id: {
                        required: 'Please select company'
                    },
                    software_id: {
                        required: 'Please select software'
                    },
                    fullName: {
                        required: 'Please enter full name',
                        regex: 'Only characters and spaces allowed'
                    },
                    email: {
                        required: 'Please enter email',
                        email: 'Please enter valid email',
                        regex: 'Please enter valid email'
                    },

                    'category_id[]': {
                        required: 'Please select category id'
                    },
                    'software_category_id[]': {
                        required: 'Please select category id'
                    },

                    message: {
                        required: 'Please enter message'
                    },
                    hiddenRecaptcha: 'Please confirm that you are not a robot.'
                }
            });
        });

        function organisationHideShow(type) {

            if (type == 'company') {
                $('.company_profile_div').show();
                $('.software_div').hide();

                $('.sponsorship_category').show();
                $('.sponsorship_software_category').hide();
            } else {
                $('.company_profile_div').hide();
                $('.software_div').show();

                $('.sponsorship_category').hide();
                $('.sponsorship_software_category').show();
            }
        }
    </script>
@endsection
