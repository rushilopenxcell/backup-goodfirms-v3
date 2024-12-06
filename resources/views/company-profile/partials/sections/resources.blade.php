@section('profile-sections-resources')
    <section id="resources" class="profile-resources-section">
        <div class="container">
            <div class="profile-resources-section-wrap border-lite-radius flex-column gap-30 box-padding">
                <h2 class="profile-resources-title box-main-title">Resources<button type="button" class="collapse" aria-label="Resources section accordion"></button></h2>
                <div class="profile-resources-wrap flex-column gap-30">
                    <div class="resource-preview hide border-lite-radius gap-30">
                        <div class="resource-preview-image d-flex flex-center border-lite">
                            <img alt="" src="">
                        </div>
                        <div class="resource-info-wrap flex-column gap-15">
                            <h3></h3>
                            <div class="resource-download d-flex align-items-center gap-10"></div>
                            <div class="resource-description"></div>
                            <div class="resource-downloads-container d-flex">
                                <form class="resource-downloads-form d-flex align-items-center gap-20" action="" method="post">
                                    @csrf
                                    @if(!isUserLoggedIn())
                                        <div class="form-group">
                                            <input class="form-control" type="email" name="email" id="email" placeholder="Email Address" required>
                                        </div>
                                    @endif
                                    <button type="submit" class="download-resource-btn d-flex flex-center border-radius">Download</button>
                                </form>
                            </div>
                            <button type="button" class="close-resource-preview-btn"></button>
                        </div>
                    </div>
                    <div class="profile-resources-list">
                        @foreach($company->resources as $key => $resource)
                            <div class="resource-item d-flex flex-center border-lite">
                                <div class="resource-image-wrap">
                                    <img alt="{{ $resource->title }}" src="" data-src="{{ asset_url('company-resources/' . $resource->preview, true) }}" class="lazy" loading="lazy" fetchpriority="low">
                                    <div class="resource-item-overlay d-flex flex-center">
                                        <button type="button" class="view-resource-preview-btn" aria-label="View eBook"></button>
                                        <span class="resource-item-details hide" data-title="{{ $resource->title }}"
                                              data-total-download="{{ $resource->total_downloads }}"
                                              data-description="{{ $resource->short_description }}"
                                              data-slug="{{ $resource->slug }}"></span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($company->resources->count() > 13)
                        <button type="button" class="profile-resources-show-more-btn d-flex flex-center gap-10" aria-label="Show All eBooks"></button>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
