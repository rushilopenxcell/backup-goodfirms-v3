@include('software.overview')
@section('details')
    <section class="profile-overview-wrapper">
        <div class="container">
              <div class="profile-overview-container">
                  <div class="software-overview">
                      @yield('overview')
                  </div>
                  <div class="software-media-wrapper ">
                      <h3>Screenshot & Video</h3>
                      <div class="media-control-button">
                          <a class="carousel-control-prev prev carousel-control disabled" href="#mediaCarousel" role="button" data-slide="prev"></a>
                          <?php
                          $count = 0;
                          if (isset($softwareVideo) && !empty($softwareVideo)){
                              $count = 1;
                          }
                          if ( isset($softwareScreenshots) && !empty($softwareScreenshots) ){
                              $count += count($softwareScreenshots);
                          }
                          ?>
                          <sapn class="current-media-wrapper"><span class="current-media">1</span><span class="total-media">/<?=$count?></span></sapn>
                          <a class="carousel-control-next next carousel-control" href="#mediaCarousel" role="button" data-slide="next"></a>
                      </div>
                      <div id="mediaCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                          <div class="carousel-inner" role="listbox">

                              @if( isset($softwareVideo) && !empty($softwareVideo) )
                                  <div class="item carousel-item active">
                                      <div class="entity-media">
                                          {{--<div class="demo-yt-player" data-id=""></div>--}}
                                          <?php $url = ReturnSoftwareImgVideoUrl($softwareVideo, $software['_id'],$software['name']);?>
                                          <?= $url; ?>
                                      </div>
                                  </div>
                              @endif
                              @php
                                  $screenshotCount = 1; $active = empty($softwareVideo) ? 'active' : '';
                              @endphp
                              @if(isset($softwareScreenshots) && !empty($softwareScreenshots))
                                  @foreach($softwareScreenshots as $softwareScreenshot)
                                      <div class="item carousel-item {{ ($screenshotCount == 1) ? $active : ''}}">
                                          <div class="entity-media">
                                              <img alt="{{ $software['name'] }}" data-src="{{ asset_url('sw_screenshots/' . $softwareScreenshot['software_id'] . '/' . $softwareScreenshot['image']) }}" class="lazy"/>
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
