@include('software.overview')
@section('details')
    <section class="profile-overview-wrapper">
        <div class="container">
              <div class="profile-overview-container">
                  <div class="software-overview">
                      @yield('overview')
                  </div>
                  <div class="software-media-wrapper">
                      <h3>Screenshot & Video</h3>
                      <div class="media-control-button">
                          <a class="carousel-control-prev prev carousel-control disabled" href="#mediaCarousel" role="button" aria-label="Previous slide" data-slide="prev"></a>
                          <?php
                              $count = 0;
                              if (!empty($softwareVideo))
                                  $count = 1;

                              if (!empty($softwareScreenshots))
                                  $count += count($softwareScreenshots);
                          ?>
                          <sapn class="current-media-wrapper"><span class="current-media">1</span><span class="total-media">/<?=$count?></span></sapn>
                          <a class="carousel-control-next next carousel-control" href="#mediaCarousel" role="button" aria-label="Next slide" data-slide="next"></a>
                      </div>
                      <div id="mediaCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                          <div class="carousel-inner" aria-label="Media items" role="listbox">
                              @if(!empty($softwareVideo))
                                  <div class="item carousel-item active" role="option">
                                      <div class="entity-media">
                                          {!! ReturnSoftwareImgVideoUrl($softwareVideo, $software['_id'], $software['name']) !!}
                                      </div>
                                  </div>
                              @endif
                              @php
                                  $screenshotCount = 1; $active = empty($softwareVideo) ? 'active' : '';
                              @endphp
                              @if(!empty($softwareScreenshots))
                                  @foreach($softwareScreenshots as $softwareScreenshot)
                                      <div class="item carousel-item {{ ($screenshotCount === 1) ? $active : ''}}" role="option">
                                          <div class="entity-media">
                                              <img alt="{{ $software['name'] }}" loading="lazy" src="" data-src="{{ asset_url('sw_screenshots/' . $softwareScreenshot['software_id'] . '/' . $softwareScreenshot['image'], true) }}" class="lazy"/>
                                          </div>
                                      </div>
                                          @php $screenshotCount++ @endphp
                                  @endforeach
                              @endif
                          </div>
                         </div>
                      </div>
                  </div>
            </div>
        </section>
    @endsection
