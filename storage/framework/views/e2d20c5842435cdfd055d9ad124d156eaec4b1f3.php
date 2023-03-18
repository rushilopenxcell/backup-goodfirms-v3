<?php $__env->startSection('interview'); ?>
    <?php if($interview): ?>
    <section id="interview" class="interview-wrapper">
        <div class="container">
            <h2>Executive Interview <button type="button" class="collapse"></button></h2>
            <div class="interview-section">
                <div class="interview-header-wrapper">
                    <div class="interviewer-info-wrapper">
                        <div class="interviewer-image">
                            <img src="<?php echo e(asset_url('interview/profile/original/' . $interview->profile_pic, true)); ?>" alt="<?php echo e($interview->name); ?>" />
                        </div>
                        <div class="interviewer-info-section">
                            <div class="interviewer-name"><?php echo e($interview->name); ?></div>
                            <div class="interviewer-position"><?php echo e($interview->position); ?></div>
                        </div>
                    </div>
                    <a target="_blank" href="<?php echo e($interview->linkedin); ?>" rel="nofollow" class="interviewer-linkedin-profile"><span class="linkedin-share-btn"></span>Visit Profile</a>
                </div>
                <div class="interview-qna-wrapper short">
                    <?php $__currentLoopData = json_decode($interview->interview_question); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($key < 2): ?>
                            <div class="interview-question"><?php echo e($question); ?></div>
                            <div class="interview-answer"><?php echo nl2br(json_decode($interview->interview)[$key]); ?>

                            </div>
                        <?php else: ?>
                            <div class="more-interview-qna">
                                <div class="interview-question"><?php echo e($question); ?></div>
                                <div class="interview-answer"><?php echo nl2br(json_decode($interview->interview)[$key]); ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="read-full-interview">Read full Interview</button>
                    <button type="button" class="read-less-interview">Read less</button>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/interview.blade.php ENDPATH**/ ?>