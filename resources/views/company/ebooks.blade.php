@section('ebooks')
    @if( isset( $resources ) && !empty( $resources ) )
        <section id="ebooks" class="ebooks-wrapper">
            <div class="container">
                <h2>Resources
                    <button type="button" class="collapse"></button>
                </h2>
                <div class="ebooks-list short">
                    <div class="ebooks-preview">
                        <div class="ebook-preview-image">
                            <img alt="" src="">
                        </div>
                        <div class="ebooks-info-container">
                            <h3>The Internet of Things : Things Matter Now</h3>
                            <div class="ebooks-download">24 Downloads</div>
                            <div class="ebooks-description">IoT specifies the ability of one machine to talk to another.
                                In broader terms, the concept of IoT is to connect any device with an on-off switch to
                                the Internet. It’s feasible to turn anything from a pill to an airplane into IoT.
                            </div>
                            <div class="ebooks-downloads-container">
                                <form action="" method="post">
                                    @csrf
                                    @guest()
                                        <div class="form-group">
                                            <input class="form-control" type="email" name="email" id="email"
                                                   placeholder="Email Address" required>
                                        </div>
                                    @endguest
                                    <button type="submit" class="download-ebooks-button">Download</button>
                                </form>
                            </div>
                            <button type="button" class="closeEbooks"></button>
                        </div>
                    </div>
                    <div class="ebooks-cards-section">
                        @foreach($resources as $key => $resource)
                            <div class="ebook-card">
                                <div class="ebook-image-wrapper">
                                    <img alt="{{ $resource['title'] }}" src="{{ asset_url('company-resources/' . $resource['preview'], true) }}"/>
                                    <div class="ebook-image-overlay">
                                        <span>View eBook</span>
                                    </div>
                                </div>
                                <input type="hidden" class="ebookTitle" value="{{ $resource['title'] }}">
                                <input type="hidden" class="ebookTotalDownload" value="{{ $resource['total_downloads'] }}">
                                <input type="hidden" class="ebookDescription" value="{{ $resource['short_description'] }}">
                                <input type="hidden" class="ebookSlug" value="{{ $resource['slug'] }}">
                            </div>
                        @endforeach
                    </div>
                    @if( count($resources) > 11)
                        <button type="button" class="show-all-ebooks">Show all eBooks</button>
                        <button type="button" class="show-less-ebooks">Show less eBooks</button>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endsection
