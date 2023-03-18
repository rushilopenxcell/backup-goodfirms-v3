<?php echo $__env->make('recommendation.banner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('content'); ?>
    <main>
        <?php echo $__env->yieldContent('banner'); ?>
        <section class="recommendation-page">
            <div class="container">
                <div class="recommendation-page-container">
                    <div class="how-recommendation-work">
                        <h2>How it works</h2>
                        <p>Our primary goal is to assist you find the best companies to work with for your business.</p>
                        <ul>
                            <li><h3>Tell us about your project</h3><p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p></li>
                            <li><h3>We browse over 15,000 agencies</h3><p>It was popularised in the 1960s with the release of Least sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p></li>
                            <li><h3>We introduce you to top candidates</h3><p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p></li>
                        </ul>
                    </div>
                    <div class="recommendation-form">
                        <form method="POST" action="<?php echo e(route('companyRecommendationEnquiry')); ?>" id="service_enquiry" name="service-enquiry">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('POST'); ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first-name" class="required">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo e(old('first_name')); ?>" placeholder="Enter your First Name">
                                    <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label id="first_name-error" class="error" for="first_name"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="form-group">
                                    <label for="last-name" class="required">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo e(old('last_name')); ?>" placeholder="Enter your last name">
                                    <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label id="last_name-error" class="error" for="last_name"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="company-name">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo e(old('company_name')); ?>" placeholder="Where do you work?">
                                <?php $__errorArgs = ['company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="company_name-error" class="error" for="company_name"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="form-group">
                                <label for="job-title">What is your job?</label>
                                <select class="form-select" name="job_title" id="job_title" data-placeholder="Select your job role">
                                    <option></option>
                                    <option value="Business Owner / CEO" <?php echo e(old('job_title') == 'Business Owner / CEO' ? "selected" : ""); ?>>Business Owner / CEO</option>
                                    <option value="Marketing Director / CMO" <?php echo e(old('job_title') == 'Marketing Director / CMO' ? "selected" : ""); ?>>Marketing Director / CMO</option>
                                    <option value="Marketing Manager or Brand Manager" <?php echo e(old('job_title') == 'Marketing Manager or Brand Manager' ? "selected" : ""); ?>>Marketing Manager or Brand Manager</option>
                                    <option value="Consultant" <?php echo e(old('job_title') == 'Consultant' ? "selected" : ""); ?>>Consultant</option>
                                    <option value="Procurement or Purchasing Manager" <?php echo e(old('job_title') == 'Procurement or Purchasing Manager' ? "selected" : ""); ?>>Procurement or Purchasing Manager</option>
                                    <option value="Marketing Agency" <?php echo e(old('job_title') == 'Marketing Agency' ? "selected" : ""); ?>>Marketing Agency</option>
                                    <option value="Sales Representative or Business Developer" <?php echo e(old('job_title') == 'Sales Representative or Business Developer' ? "selected" : ""); ?>>Sales Representative or Business Developer</option>
                                    <option value="Student" <?php echo e(old('job_title') == 'Student' ? "selected" : ""); ?>>Student</option>
                                </select>
                                <?php $__errorArgs = ['job_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="job_title-error" class="error" for="job_title"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="form-group">
                                <label for="email" class="required">Email address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="Enter your email address">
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
                            <div class="form-group">
                                <label for="phone-number">Phone number</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" value="<?php echo e(old('phone_number')); ?>" placeholder="Enter your phone number. e.g. +1-202-555-0179">
                                <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="phone_number-error" class="error" for="phone_number"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="form-group">
                                <label for="service-category" class="required">What service do you require?</label>
                                <select class="form-select" name="category_id" id="service_category" data-placeholder="Select service category">
                                    <option></option>
                                    <?php $__currentLoopData = \App\Support\ServiceFilters::getAllowedServiceFilters('services'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryId => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($categoryId); ?>" <?php echo e(old('category_id') == $categoryId ? "selected" : ""); ?>><?php echo e($category); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="category_id-error" class="error" for="category_id"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="form-group">
                                <label for="budget" class="required">Select your estimated budget</label>
                                <select class="form-select" name="budget" id="budget" data-placeholder="Select your estimated budget">
                                    <option></option>
                                    <option value="I am unsure of the budget/ I need budget help" <?php echo e(old('budget') == 'I am unsure of the budget/ I need budget help' ? "selected" : ""); ?>>I am unsure of the budget/ I need budget help</option>
                                    <option value="$1000" <?php echo e(old('budget') == '$1000' ? "selected" : ""); ?>><$1,000</option>
                                    <option value="$1000 - $2500" <?php echo e(old('budget') == '$1000 - $2500' ? "selected" : ""); ?>>$1,000 - $2,500</option>
                                    <option value="$2500 - $5000" <?php echo e(old('budget') == '$2500 - $5000' ? "selected" : ""); ?>>$2,500 - $5,000</option>
                                    <option value="$5000 - $10000" <?php echo e(old('budget') == '$5000 - $10000' ? "selected" : ""); ?>>$5,000 - $10,000</option>
                                    <option value="$10000 - $25000" <?php echo e(old('budget') == '$10000 - $25000' ? "selected" : ""); ?>>$10,000 - $25,000 </option>
                                    <option value="$25000 - $50000" <?php echo e(old('budget') == '$25000 - $50000' ? "selected" : ""); ?>>$25,000 - $50,000</option>
                                    <option value="$50000 - $100000" <?php echo e(old('budget') == '$50000 - $100000' ? "selected" : ""); ?>>$50,000 - $100,000</option>
                                    <option value="$100000 - $200000" <?php echo e(old('budget') == '$100000 - $200000' ? "selected" : ""); ?>>$100,000 - $200,000</option>
                                </select>
                                <?php $__errorArgs = ['budget'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="budget-error" class="error" for="budget"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group">
                                <label for="project-description">Could you describe your project in 3 lines?</label>
                                <textarea class="form-control" id="project_description" rows="4" name="project_description" value="<?php echo e(old('project_description')); ?>"></textarea>
                                <?php $__errorArgs = ['project_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <label id="project_description-error" class="error" for="project_description"><?php echo e($message); ?></label>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <button type="submit" class="submit_btn">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <section class="trusted-by-company-wrapper">
            <div class="container">
                <div class="trusted-by-company-container">
                    <h3>Trusted by</h3>
                    <div class="trusted-by-company">
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/adidas.png', true)); ?>" class="lazy" alt="Adidas" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/total.png', true)); ?>" class="lazy" alt="Total" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/gillette.png', true)); ?>" class="lazy" alt="Gillette" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/3m.png', true)); ?>" class="lazy" alt="3M" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/pepsi.png', true)); ?>" class="lazy" alt="Pepsi" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/cadbury.png', true)); ?>" class="lazy" alt="Cadbury" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/levis.png', true)); ?>" class="lazy" alt="Levis" />
                        </div>
                        <div class="media-coverage">
                            <img data-src="<?php echo e(asset_url('images/walmart.png', true)); ?>" class="lazy" alt="Walmart" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset_url('assets/css/select2.min.css', true)); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset_url('static/css/recommendation.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script type="text/javascript" src="<?php echo e(asset_url('assets/js/select2.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('assets/js/jquery-validation/jquery.validate.js', true)); ?>"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            $('select#job_title, select#budget, select#service_category').select2({}).on("change", function (e) {
                $(this).valid()
            });;

            jQuery.validator.methods.matches = function( value, element, params ) {
                let re = new RegExp(params);
                return this.optional( element ) || re.test( value );
            }

            $("#service_enquiry").validate({
                rules: {
                    "first_name": {
                        required: true,
                        maxlength: 255,
                    },
                    "last_name": {
                        required: true,
                        maxlength: 255,
                    },
                    "company_name": {
                        maxlength: 255
                    },
                    "email": {
                        required: true,
                        email: true,
                        maxlength: 255
                    },
                    "phone_number": {
                        matches: "[0-9]+",
                        minlength:15,
                        maxlength:15
                    },
                    "category_id": {
                        required: true
                    },
                    "budget": {
                        required: true
                    },

                },
                messages: {
                    "phone_number": "Invalid phone number"
                },
                errorPlacement: function(error, element) {
                    let elem = $(element);
                    if (elem.hasClass("select2-hidden-accessible")) {
                        element = $("#select2-" + elem.attr("id") + "-container").parent();
                        error.insertAfter(element);
                    } else
                        error.insertAfter(element);
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/recommendation/index.blade.php ENDPATH**/ ?>