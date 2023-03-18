<?php echo $__env->make('company.overview', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('details'); ?>
    <section class="profile-overview-wrapper">
        <div class="container">
              <div class="profile-overview-container">
                  <div class="profile-overview">
                      <?php echo $__env->yieldContent('overview'); ?>
                  </div>
                  <div class="profile-services">
                      <div class="profile-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
                          <div class="icon-wrapper"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"><path d="M7.5 0l.233.004A7.51 7.51 0 0 1 15 7.5 7.51 7.51 0 0 1 7.5 15 7.51 7.51 0 0 1 0 7.5 7.51 7.51 0 0 1 7.5 0zm0 .938l-.225.004C3.76 1.06.938 3.957.938 7.5c0 3.618 2.944 6.563 6.563 6.563s6.563-2.944 6.563-6.562S11.118.938 7.5.938zM7.493 3c.184 0 .333.149.333.333v.358c1.024.087 1.763.63 2.003 1.43a.4.4 0 0 1-.383.517h-.041c-.181 0-.334-.123-.386-.297-.142-.469-.585-.806-1.194-.881v2.429l.427.104c1.227.328 1.788.934 1.788 1.927 0 1.177-.815 1.922-2.215 2.036v.338c0 .184-.149.333-.333.333s-.333-.149-.333-.333v-.333c-1.103-.081-1.889-.619-2.14-1.415-.088-.278.121-.562.412-.562.19 0 .353.125.413.305.165.494.632.818 1.314.901V7.609L6.762 7.5c-1.068-.283-1.654-.939-1.654-1.853 0-1.083.785-1.828 2.051-1.952v-.363c0-.184.149-.333.333-.333zm.333 4.743v2.464c.864-.045 1.356-.487 1.356-1.217 0-.661-.422-1.048-1.356-1.247zM7.16 4.46c-.695.04-1.197.517-1.197 1.137 0 .586.412.983 1.197 1.147z" fill="#7f8ba5"/></svg></div>
                          <span><?php echo e($company->hourly_rate != 'NA'? $company->hourly_rate . '/hr' : $company->hourly_rate); ?></span>
                      </div>
                      <?php if($company->total_employees): ?>
                      <div class="profile-employees custom_tooltip" data-content="<i>Employees</i>" data-tooltip-position=".icon-wrapper">
                          <div class="icon-wrapper"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="14"><path d="M9.182 8.582H3.727A3.33 3.33 0 0 0 .4 11.909v1.364a.6.6 0 0 0 .6.6h10.909a.6.6 0 0 0 .6-.6v-1.364a3.33 3.33 0 0 0-3.327-3.327zm0 1.2l.152.005a2.13 2.13 0 0 1 1.975 2.122v.763H1.6v-.763a2.13 2.13 0 0 1 2.127-2.127h5.455zM6.455.4a3.33 3.33 0 0 0-3.327 3.327 3.33 3.33 0 0 0 3.327 3.327 3.33 3.33 0 0 0 3.327-3.327A3.33 3.33 0 0 0 6.455.4zm0 1.2a2.13 2.13 0 0 1 2.127 2.127 2.13 2.13 0 0 1-2.127 2.127 2.13 2.13 0 0 1-2.127-2.127A2.13 2.13 0 0 1 6.455 1.6zm6.919 7.52a.6.6 0 0 1 .731-.431 3.33 3.33 0 0 1 2.495 3.22v1.364a.6.6 0 0 1-1.2 0V11.91c-.001-.969-.657-1.816-1.595-2.058a.6.6 0 0 1-.431-.731zM10.646.94a.6.6 0 0 1 .73-.432 3.33 3.33 0 0 1 0 6.447.6.6 0 0 1-.298-1.162c.941-.241 1.6-1.089 1.6-2.061s-.658-1.82-1.6-2.061a.6.6 0 0 1-.432-.73z" fill="#7f8ba5"/></svg></div>
                          <span><?php echo e($company->total_employees); ?></span>
                      </div>
                      <?php endif; ?>

                      <?php if($company->founded_year): ?>
                      <div class="profile-founded custom_tooltip" data-content="<i>Founded</i>" data-tooltip-position=".icon-wrapper">
                          <div class="icon-wrapper"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"><path d="M11.25 0a.47.47 0 0 1 .469.469v.938h2.032A1.25 1.25 0 0 1 15 2.656V13.75A1.25 1.25 0 0 1 13.75 15H1.25A1.25 1.25 0 0 1 0 13.75V2.656a1.25 1.25 0 0 1 1.25-1.25h2.031V.469A.47.47 0 0 1 3.75 0a.47.47 0 0 1 .469.469v.938h2.813V.469A.47.47 0 0 1 7.5 0a.47.47 0 0 1 .469.469v.938h2.813V.469A.47.47 0 0 1 11.25 0zM3.281 2.344H1.25c-.173 0-.313.14-.313.312V13.75c0 .172.14.313.313.313h12.5c.172 0 .312-.14.312-.313V2.656c0-.172-.14-.312-.312-.312h-2.032v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H7.969v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H4.219v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937zm1.875 7.969v1.406H3.281v-1.406h1.875zm3.281 0v1.406H6.563v-1.406h1.875zm3.281 0v1.406H9.844v-1.406h1.875zM5.156 7.969v1.406H3.281V7.969h1.875zm3.281 0v1.406H6.563V7.969h1.875zm3.281 0v1.406H9.844V7.969h1.875zM5.156 5.625v1.406H3.281V5.625h1.875zm3.281 0v1.406H6.563V5.625h1.875zm3.281 0v1.406H9.844V5.625h1.875z" fill="#7f8ba5"/></svg></div>
                          <span><?php echo e($company->founded_year); ?></span>
                      </div>
                      <?php endif; ?>

                      <div class="social-profile">
                          <?php if($company->linkedin): ?>
                              <a href="<?php echo e($company->linkedin); ?>" rel="nofollow"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"><path d="M5.756 4.373a1.36 1.36 0 0 0-1.347-1.373c-.744-.005-1.365.607-1.374 1.354-.009.738.603 1.363 1.338 1.368a1.35 1.35 0 0 0 1.383-1.348M5.449 9.66V6.708c0-.295-.11-.403-.407-.404a209.71 209.71 0 0 0-1.297 0c-.28.001-.402.122-.402.398v5.888c0 .28.13.409.411.41h1.25c.337 0 .444-.109.445-.451V9.66m3.093-2.562c-.013-.032-.02-.042-.021-.051l-.004-.39c-.007-.246-.112-.349-.357-.35H6.786c-.268 0-.378.109-.378.379v5.935c0 .262.12.379.385.38h1.297c.324 0 .421-.096.421-.415l.002-3.03c.002-.385.086-.755.305-1.08.241-.358.587-.494 1.011-.456.437.04.741.271.85.687a4.25 4.25 0 0 1 .126.999l.005 2.921c0 .258.111.369.372.37h1.406c.265-.001.383-.118.383-.382l-.008-3.28c-.004-.499-.042-.998-.18-1.482-.238-.837-.739-1.412-1.621-1.587a3.34 3.34 0 0 0-1.5.039c-.424.11-.766.341-1.033.685l-.087.108M0 14.125V1.875c.01-.017.025-.034.028-.052C.246.713 1.106 0 2.231 0h11.596a2.17 2.17 0 0 1 2.176 2.171v11.655c0 .933-.587 1.752-1.472 2.054-.142.048-.289.08-.434.119H1.907c-.029-.01-.057-.024-.087-.03-.892-.176-1.467-.705-1.743-1.565L0 14.125" fill="#0a66c2"/></svg></a>
                          <?php endif; ?>
                          <?php if($company->facebook): ?>
                              <a href="<?php echo e($company->facebook); ?>" rel="nofollow"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="16"><path d="M.667 13.938V2.063c.01-.024.024-.047.029-.071C.889.829 1.84.003 3.004.002H14.33a2.33 2.33 0 0 1 2.333 2.333l-.003 11.328c-.003.967-.476 1.674-1.336 2.105-.223.112-.48.156-.721.231h-4.062v-5.658h2.372l.469-2.817h-2.832V5.623h2.823V2.819c-.995 0-1.981-.041-2.962.009-1.569.081-2.677 1.297-2.682 2.869v1.656.183H5.861v2.809h1.868V16H2.729c-.024-.01-.046-.024-.071-.028A2.27 2.27 0 0 1 .885 14.63c-.102-.217-.147-.461-.218-.693" fill="#4267b2"/></svg></a>
                          <?php endif; ?>
                          <?php if($company->twitter): ?>
                              <a href="<?php echo e($company->twitter); ?>" rel="nofollow"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="16"><path d="M13.933 0a2.4 2.4 0 0 1 2.4 2.4v11.2a2.4 2.4 0 0 1-2.4 2.4h-11.2a2.4 2.4 0 0 1-2.4-2.4V2.4a2.4 2.4 0 0 1 2.4-2.4h11.2zm-2.41 4.581c-.701-.667-1.691-.773-2.504-.249-.558.36-.866.886-.91 1.552-.013.195.008.392.014.596-1.671-.113-3.046-.823-4.135-2.106-.255.467-.338.946-.223 1.456s.391.907.829 1.231a2.07 2.07 0 0 1-.888-.239c-.038.689.417 1.701 1.577 2.001-.297.073-.581.078-.889.031.344.86.954 1.328 1.878 1.414-.883.661-1.855.925-2.94.827.014.017.019.025.026.03.675.424 1.407.695 2.195.811.65.096 1.301.083 1.949-.036a5.35 5.35 0 0 0 3.346-2.002c.882-1.119 1.316-2.398 1.291-3.828-.001-.04.024-.094.055-.118.264-.201.5-.429.711-.684l.11-.145.105-.148c-.357.129-.711.234-1.085.271.39-.272.675-.619.828-1.09l-.101.052c-.342.192-.707.324-1.088.413-.064.015-.104.004-.151-.041z" fill="#00acee"/></svg></a>
                          <?php endif; ?>
                      </div>
                  </div>
                  <?php if($company->locations): ?>
                  <div class="profile-locations short">
                      <div class="location-header">
                          <div class="location-title">
                          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15"><path d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z" fill="#ff7042"/></svg>
                          Locations
                          </div>
                          <?php if($company->locations()->count() > 1): ?>
                          <button type="button" class="show-all-location">Show All</button>
                          <button type="button" class="show-less-location">Show Less</button>
                          <?php endif; ?>
                      </div>
                      <div class="location-section">
                          <?php $__currentLoopData = $company->locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <?php if($location->country_name && $location->street): ?>
                              <div class="profile-location" itemprop="address" itemscope="" itemtype="https://schema.org/PostalAddress">
                                  <?php if($location->country_name): ?>
                                  <div class="profile-location-country" itemprop="addressCountry"><?php echo e(country_code_to_country($location->country_name)); ?></div>
                                  <?php endif; ?>

                                  <?php if($location->street): ?>
                                  <div class="profile-location-address">
                                      <span itemprop="streetAddress"><?php echo e($location->street); ?></span>,
                                      <?php if( $location->city || $location->city_id || $location->state || $location->state_id): ?>
                                          <?php
                                            $city = $location->getCityAndState();
                                          ?>
                                      <span itemprop="addressLocality"><?php echo e($city['city']); ?></span>,
                                      <span itemprop="addressRegion"><?php echo e($city['state']); ?></span>
                                      <?php endif; ?>
                                      <?php if($location->postal_code): ?>
                                      <span itemprop="postalCode"><?php echo e($location->postal_code); ?></span>
                                      <?php endif; ?>
                                  </div>
                                  <?php endif; ?>
                                  <?php if($location->phone): ?>
                                  <div class="entity-telephone" itemprop="telephone"><?php echo e($location->phone); ?></div>
                                  <?php endif; ?>
                              </div>
                              <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </div>
                  </div>
                  <?php endif; ?>
              </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/details.blade.php ENDPATH**/ ?>