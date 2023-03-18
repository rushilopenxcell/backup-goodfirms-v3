<?php $__env->startSection('interview'); ?>
    <?php if(isset($interview) && !empty($interview)): ?>
        <section id="interview" class="interview-wrapper">
        <div class="container">
            <h2>Executive Interview <button type="button" class="collapse"></button></h2>
            <div class="interview-section">
                <div class="interview-header-wrapper">
                    <div class="interviewer-info-wrapper">
                        <div class="interviewer-image">
                            <?php
                                $image = !empty($interview->profile_pic)  ? $interview->profile_pic :  "default.png"
                            ?>
                            <img src="<?= config('global.S3_ASSETS_BASE_URL') . 'interview/software/' . $interview->software_id . '/' . $image; ?>" alt="<?php echo e($interview->name); ?>" />
                        </div>
                        <div class="interviewer-info-section">
                            <div class="interviewer-name"><?php echo e($interview->name); ?></div>
                            <div class="interviewer-position"><?php echo e($interview->position. ", " . $software['name']); ?></div>
                        </div>
                    </div>
                    <?php if(isset($interview->linkedin)): ?>
                        <a target="_blank" href="<?php echo e($interview->linkedin); ?>" rel="nofollow" class="interviewer-linkedin-profile"><span class="linkedin-share-btn"></span>Visit Profile</a>
                    <?php endif; ?>
                </div>
                <div class="interview-qna-wrapper short">
                    <div class="interview-question">Please introduce your company and your role within the company.</div>
                    <div class="interview-answer">I started Clavax in June 2011 and in less than five years we have become a multinational company &amp; have grown at a rate of 100% to 200% every year. My role in the company is to look into the technical aspects of the operations. I look into the architectural needs of complex project and also involved in closing deals and maintaining client relationships at times. I make sure that I meet my clients once every year just to make sure if they are having any challenges and how can Clavax offer hands to solve any of their problems.<br>
                        <br>
                        Clavax is full-service IT SOLUTIONS COMPANY. We offer complete product development starting from documentation of the thought, improving the idea, making the App to launching it and also managing the servers and App store optimization. In terms of infrastructure, we have an office in San Jose, CA, which is marketing and support office having a team size of 25 to 30 employees. Another one is located at Gurgaon, which is our own development Centre with a team of 160 to 170 employees.<br>
                        <br>
                        We cater to extremely diversified client base. If it’s a medium sized project, we take care of everything from our offshore center in Gurgaon where we have a dedicated project manager, team leader underneath, various developers (iOS and Android - as per the project requirement) and the QA coding team. If the project is big sized and the client can afford, then we recruit an on-site project manager for the client, who is responsible for all the communication happening between the client and Clavax. The person is responsible for all the deliverables. We call this hybrid model, which works really well for our enterprise level clients where the project manager coordinates between the client and the offshore team at Gurgaon. For offshore development we charge 20 to 25 US$ and for on-shore resource like a project manager or a developer we charge 60 to 70 US$. <br>
                        <br>
                        We have a dedicated team of Business Analyst. Each time a new project comes; a Business Analyst is assigned to a project that regularly communicates with the client to understand their requirement. Many times it’s difficult to understand the client’s aspirations by just seeing the document they put their idea on, so we emphasize on continuous interaction. For clients who give emphasis on price from the beginning, we have an estimate planner on our website. We ask them to go through ten different screens where we ask them basic questions about their technical requirements and they get an estimate on the price.<br>
                        <br>
                    </div>
                    <div class="interview-question">Mention the objectives or the parameters critical in determining the time frame of developing a mobile app</div>
                    <div class="interview-answer">For developing a mobile app the key rule is, time and cost go hand in hand. If something is taking more time, than it is going to cost more. The critical parameters that we consider while committing the delivery time to our clients involve whether they are accepting payments on the app or not, if they want to do native apps or just want to do phone gap or some responsive stuff. If a hardware intra-activity kind of process is involved it will take longer to develop than a simple app where you need to consume API and display information and then send the information back to the server. Hardware intra-activity where we need to connect with a Wi-Fi or Bluetooth, such kind of apps takes a little longer. Then it comes down to features and complexity of the app itself.</div>
                    <?php if(isset($interview)): ?>
                        <?php
                            $questions = json_decode($interview->question);
                            $answer   = json_decode($interview->answer);
                        ?>
                        <div class="more-interview-qna">
                            <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="interview-question"><?= $question ?></div>
                                <div class="interview-answer"><?= nl2br( $answer[ $index ] ) ?></div>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="read-full-interview">Read full Interview</button>
                    <button type="button" class="read-less-interview">Read less</button>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/interview.blade.php ENDPATH**/ ?>