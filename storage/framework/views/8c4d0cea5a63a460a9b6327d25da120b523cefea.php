<?php $__env->startSection('support'); ?>
    <section id="support" class="support-wrapper">
        <div class="container">
            <div class="licensing-support-wrapper">
                <div class="licensing-wrapper licensing-support-container">
                    <h3>LICENSING & DEPLOYMENT</h3>
                    <ul>
                       <?php
                       if(isset($software['licensing-model']))
                       {
                           if($software['licensing-model'] == 'proprietary')
                               echo '<li><div class="title">Proprietary</div></li>';
                           else
                               echo '<li><div class="title">Open Source</div></li>';
                       }

                       if(isset($software['Deployment']))
                       {
                           $selected_deployment = $software['Deployment'];
                           $deployments = config('global.software-deployment');
                          // $deployments = config('global.software-deployment');
                           foreach( $deployments as $size_key => $deployment ) {
                               if( in_array( $size_key, $selected_deployment ) )
                               {
                                   echo '<li><div class="title">' . $deployment . '</div></li>';
                               }
                           }
                       }

                       if(isset($software['Devices Supported']))
                       {
                           $selected_device = $software['Devices Supported'];
                           $devices_support = config('global.devices-supported');
                           foreach( $devices_support as $size_key => $device ) {
                               if( in_array( $size_key, $selected_device ) )
                               {
                                   if($size_key == 'Web-based')
                                   {
                                       if(isset($software['weburl']) && trim($software['weburl']))
                                       {
                                           $device  = '<a  href="'.$software["weburl"].'" target="_blank" rel="nofollow">'.$device.'<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#7F8BA5"/></svg></a>';
                                       }
                                   }
                                   else if($size_key == 'iPhone/iPad')
                                   {
                                       if(isset($software['appstoreurl']) && trim($software['appstoreurl']))
                                       {
                                           $device  = '<a  href="'.$software["appstoreurl"].'" target="_blank" rel="nofollow">'.$device.'<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#7F8BA5"/></svg></a>';
                                       }
                                   }
                                   else if($size_key == 'Android')
                                   {
                                       if(isset($software['androidurl']) && trim($software['androidurl']))
                                       {
                                           $device  = '<a  href="'.$software["androidurl"].'" target="_blank" rel="nofollow">'.$device.'<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#7F8BA5"/></svg></a>';
                                       }
                                   }
                                   echo '<li><div class="title">' . $device . '</div></li>';
                               }
                           }
                       }
                       ?>
                   </ul>
               </div>
                <?php if(isset($software['Support']) || isset($software['training'])): ?>
                    <?php
                        $wholeDiv = 0;
                        if(isset($software['Support']))
                        {
                            $supports = config('global.supports');
                            $selected_support = $software['Support'];
                            foreach( $supports as $support_key => $support ) {
                                if( in_array( $support_key, $selected_support ) )
                                {
                                    $give_support =1;
                                    $wholeDiv = 1;
                                }
                            }

                            if(isset($software['all_day_support']) && $software['all_day_support'])
                            {
                                $give_support = 1;
                                $wholeDiv = 1;
                            }
                        }
                        if(isset($software['training']))
                        {
                            $wholeDiv = 1;
                        }
                    ?>
                    <?php if($wholeDiv == 1): ?>
                        <div class="support-training-wrapper licensing-support-container">
                            <?php
                                if($give_support == 1)
                                {
                                    ?>
                                    <div class="only-support-wrapper">
                                        <h3>SUPPORT</h3>
                                        <ul>
                                            <?php
                                            foreach( $supports as $support_key => $support ) {
                                                if( in_array( $support_key, $selected_support ) )
                                                {
                                                    echo '<li><div class="title">' . $support . '</div></li>';
                                                }
                                            }

                                            if(isset($software['all_day_support']) && $software['all_day_support'])
                                            {
                                            if($software['all_day_support'] == 'yes')
                                            {
                                                echo '<li><div class="title">24x7 Support</div></li>';
                                            }
                                            else
                                            {
                                            if(isset($software['support_day_lists']))
                                            {
                                            $days = config('global.days');
                                            $selected_days = $software['support_day_lists'];
                                            ?>
                                            <li>
                                                <div class="support_day_lists_wrapper popover">
                                                    <div class="popoverContainer"><div class="title">
                                                    <?php
                                                        if(sizeof($selected_days) == 7)
                                                        {
                                                            echo 'Everyday';
                                                        }
                                                        else
                                                        {
                                                            if(sizeof($selected_days) == 5)
                                                            {
                                                                $weekdays = array('monday'=>'Monday','tuesday'=>'Tuesday','wednesday'=>'Wednesday','thursday'=>'Thursday','friday'=>'Friday');
                                                                $newweekcount = 0;
                                                                foreach( $weekdays as $day_key => $day ) {
                                                                    if( in_array( $day_key, $selected_days ) )
                                                                    {
                                                                        $newweekcount++;
                                                                    }
                                                                }
                                                                if($newweekcount == 5)
                                                                {
                                                                    echo 'Weekdays';
                                                                }
                                                                else
                                                                {
                                                                    echo 'Support Days';
                                                                }
                                                            }
                                                            else
                                                            {
                                                                echo 'Support Days';
                                                            }
                                                        }
                                                            ?><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M5 0a5 5 0 1 1 0 10A5 5 0 1 1 5 0zm.56 4.026H4.431v3.271H5.56V4.026zm-.555-1.773c-.22 0-.386.063-.497.189s-.168.281-.168.464a.65.65 0 0 0 .168.458c.112.122.278.183.497.183s.387-.061.5-.183.171-.275.171-.458-.057-.338-.171-.464-.281-.189-.5-.189z" fill="#7f8ba5"/></svg></div>
                                                        <div class="popup-body view-timing-wrapper">

                                                                <div class="view-days-wrapper">
                                                                    <div class="entity-licensing-support-title">Support Days</div>
                                                                    <ul>
                                                                        <?php
                                                                        foreach( $days as $day_key => $day ) {
                                                                            if( in_array( $day_key, $selected_days ) )
                                                                            {
                                                                                echo '<li>' . $day . '</li>';
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                </div>
                                                                <?php
                                                                if(isset($software['support_time']) && !empty($software['support_time']))
                                                                {
                                                                $support_time_length = $software['support_time'];
                                                                $support_time_length = json_decode(json_encode($support_time_length, true));

                                                                $time_selection = config('global.time_selection');
                                                                $time_selection_end = config('global.time_selection_end');
                                                                ?>
                                                                <div class="view-times-wrapper">
                                                                    <div class="entity-licensing-support-title">Support Time</div>
                                                                    <ul>

                                                                        <?php
                                                                        foreach ($support_time_length as $key => $support_time)
                                                                        {
                                                                            $support_time = (array)$support_time;
                                                                            if( (isset($support_time['start_time']) && !empty($support_time['start_time'])) && (isset($support_time['end_time']) && !empty($support_time['end_time'])) && (isset($support_time['timezone']) && !empty($support_time['timezone'])) )
                                                                            {
                                                                                echo '<li>'.$support_time['start_time'].' to '.$support_time['end_time'].' ('.strtoupper($support_time['timezone']).')';
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                </div>
                                                                <?php
                                                                }
                                                                ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <?php
                                            }
                                            }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                    <?php
                                }

                                if(isset($software['training']))
                                {
                                    $trainings = config('global.training');
                                    $selected_training = $software['training'];
                                    if(!empty($selected_training))
                                    {
                                        ?>
                                        <div class="training-wrapper">
                                            <h3>Training</h3>
                                            <ul>
                                                <?php
                                                foreach( $trainings as $training_key => $training )
                                                {
                                                    if( in_array( $training_key, $selected_training ) )
                                                    {
                                                        echo '<li><div class="title">' . $training . '</div></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                        <?php
                                    }
                                }
                            ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php
                    if(isset($software['knowledge_base']))
                    {
                        $knowledge_bases = $software['knowledge_base'];
                        $showknowledge = 0;

                        if(!empty($knowledge_bases))
                        {
                            foreach ($knowledge_bases as $key => $knowledge)
                            {
                                if(!empty($knowledge['url']) && !empty($knowledge['type']))
                                {
                                    $showknowledge = 1;
                                }
                                else if(!empty($knowledge['type']))
                                {
                                    $showknowledge = 1;
                                }
                            }
                        }
                        if($showknowledge == 1)
                        {
                            ?>
                            <div class="knowledge-wrapper licensing-support-container">
                                <h3>Knowledge Base</h3>
                                <ul>
                                    <?php
                                    foreach ($knowledge_bases as $key => $knowledge)
                                    {
                                        if(!empty($knowledge['url']) && !empty($knowledge['type']))
                                        {
                                            echo '<li><div class="title"><a  href="'.$knowledge['url'].'" target="_blank" rel="nofollow">'.$knowledge['type'].'<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#7F8BA5"/></svg></a></div></li>';
                                        }
                                        else if(!empty($knowledge['type']))
                                        {
                                            echo '<li><div class="title">'.$knowledge['type'].'</div></li>';
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                            <?php
                        }
                    }
                ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/support.blade.php ENDPATH**/ ?>