<?php $__env->startSection('newsletter'); ?>
    <section id="newsletter-wrapper">
        <div class="container">
            <div class="subscribe-wrapper" id="resource-subscribe-form">
                <div class="subscribe-info">
                    <h3>Join to our Newsletter</h3>
                    <p>Subscribe to our newsletter and stay updated with latest reseach conducted by GoodFirms</p>
                </div>
                <form id="subscribe-form" method="post" action="<?php echo e(route('research.subscribe')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('POST'); ?>
                    <div class="form-group <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <input type="text" name="email" class="subscribe-input" placeholder="Enter your email" autocomplete="off" />
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <label id="email-error" class="error" for="email"><?php echo e($message); ?></label>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="subscribe-action" id="subscribe-action">Subscribe</button>
                </form>
                <div class="newsletter-svg">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="424" height="242" >
                        <style><![CDATA[.B{stroke:#3a7af3}.C{fill:#ebf1ff}]]></style>
                        <defs>
                            <path id="A" d="M.042 0h.917v1.996H.042z"/>
                            <path id="B" d="M0 0h50.348v40.299H0z"/>
                            <path id="C" d="M0 0h78.166v13.508H0z"/>
                            <path id="D" d="M201.579 13.508l-6.273 17.228 13.169-10.284 50.347-18.259z"/>
                        </defs>
                        <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                            <g transform="translate(0 56)">
                                <g transform="translate(0 117.054)">
                                    <mask id="E" fill="#fff">
                                        <use xlink:href="#A"/>
                                    </mask>
                                    <path d="M.417 0L.5 1.996" stroke-width=".75" opacity=".3" mask="url(#E)" class="B"/>
                                </g>
                                <g stroke-width=".75">
                                    <path d="M1.36 123.977c6.586 25.157 46.762 55.604 91.47 36.237 48.192-20.875 46.397-100.261 108.627-133.789" opacity=".3" stroke-dasharray="4.007,5.009" class="B"/>
                                    <path d="M203.679 25.261l1.793-.892" stroke="#263238"/>
                                </g>
                                <use xlink:href="#D" fill="#ffc727"/>
                                <g class="B C">
                                    <use xlink:href="#D"/>
                                    <path d="M210.165 24.466l-14.859 6.271 13.169-10.285z"/>
                                </g>
                                <g transform="translate(208.475 2.193)">
                                    <mask id="F" fill="#fff">
                                        <use xlink:href="#B"/>
                                    </mask>
                                    <path mask="url(#F)" d="M0 18.259L50.348 0 9.052 40.299z" class="B C"/>
                                </g>
                                <g transform="translate(180.656)">
                                    <mask id="G" fill="#fff">
                                        <use xlink:href="#C"/>
                                    </mask>
                                    <path mask="url(#G)" d="M20.923 13.508L0-.001l78.166 2.194z" class="B C"/>
                                </g>
                            </g>
                            <g opacity=".168">
                                <g class="B">
                                    <path fill="#eef5fc" d="M363.363 239.571h12.867V95.002h-12.867z"/>
                                    <path d="M393.48 16.852h-70.203v78.151h99.723V46.371c0-16.303-13.216-29.519-29.519-29.519" class="C"/>
                                    <g fill="#e4e8f2">
                                        <path d="M353.552 95.002h-60.553V47.127c0-16.721 13.556-30.276 30.276-30.276s30.276 13.556 30.276 30.276v47.874z"/>
                                    </g>
                                    <path d="M296.406 91.596V47.127c0-14.816 12.054-26.869 26.87-26.869s26.87 12.053 26.87 26.869v44.469h-53.74z" fill="#eef5fc"/>
                                    <g fill="#e4e8f2">
                                        <path d="M376.719 0v7.968h-8.789l.001 57.424h-5.353V0h14.141z"/>
                                        <path d="M370.666 63.969c0 3.369-2.423 6.1-5.413 6.1s-5.412-2.731-5.412-6.1 2.423-6.101 5.412-6.101 5.413 2.732 5.413 6.101"/>
                                    </g>
                                </g>
                                <path d="M367.93 63.969c0 1.715-1.198 3.107-2.677 3.107s-2.676-1.391-2.676-3.107 1.198-3.107 2.676-3.107 2.677 1.391 2.677 3.107" fill="#3a7af3"/>
                                <path d="M323.276 157.068h0c-16.721 0-30.276-13.555-30.276-30.276V95.002h60.553v31.789c0 16.722-13.556 30.276-30.276 30.276" class="B C"/>
                            </g>
                        </g>
                    </svg>
                </div>
            </div>
            <div class="blog-subscribe-wrapper hide" id="resource-subscribe-message">
                <div class="thanks-subscribe">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40">
                        <path d="M20 0c11.046 0 20 8.954 20 20s-8.954 20-20 20S0 31.046 0 20 8.954 0 20 0zm0 3C10.611 3 3 10.611 3 20s7.611 17 17 17 17-7.611 17-17S29.389 3 20 3zm7.855 11.854l.107.097a1.5 1.5 0 0 1 0 2.121l-8.802 8.802a1.5 1.5 0 0 1-2.121 0l-4.152-4.152a1.5 1.5 0 0 1 2.121-2.121l3.091 3.091 7.741-7.741a1.5 1.5 0 0 1 2.014-.097z" fill="#2ecc71"/>
                    </svg>
                    <div class="thanks-message">
                        <h3>Thank you for subscribing</h3>
                        <p>You have successfully subscribed our newsletter for future articles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/partials/newsletter.blade.php ENDPATH**/ ?>