<?php $__env->startSection('serviceList'); ?>
    <section class="service-directory-list">
        <div class="container">
            <div class="explore-page">
                <div class="explore-menu-wrapper">
                    <div class="explore-menu-header">
                        Categories
                    </div>
                    <div class="explore-menus">
                        <ul>
                            <?php $__currentLoopData = $parentMenuList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($menu['is_parent'] == 1): ?>
                                    <?php
                                        $parentMenuLink = url($menu['category_slug']);
                                        if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                                            $parentMenuLink = url($menu['tab'] . '/' . $menu['section']['slug'] . '/' . $menu['category_slug']);
                                    ?>
                                    <?php if(isset($sectionMenuList[$menu['category_id']])): ?>
                                        <?php if($menu['category_slug'] != 'mobile-app-design-companies'): ?>
                                            <li class="<?php echo e($key == 0? "active" : ""); ?>" id="<?php echo e($menu['category_slug']); ?>-parent" data-testId="<?php echo e($menu['category_id']); ?>">
                                                <a class="explore-title" data-id="<?php echo e($menu['category_slug']); ?>" d-href="<?php echo e($parentMenuLink); ?>" >
                                                    <?php echo e($menu['name']); ?>

                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <li class="<?php echo e($key == 0? "active" : ""); ?>" id="<?php echo e($menu['category_slug']); ?>-parent" data-testId="<?php echo e($menu['category_id']); ?>">
                                            <a class="explore-title" href="<?php echo e($parentMenuLink); ?>" >
                                                <?php echo e($menu['name']); ?>

                                            </a>
                                        </li>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <li class="<?php echo e($key == 0? "active" : ""); ?>" id="<?php echo e($menu['slug']); ?>-parent" data-testId="<?php echo e($menu['category_id']); ?>">
                                        <a class="explore-title" data-id="<?php echo e($menu['slug']); ?>" d-href="<?php echo e(url($menu['slug'])); ?>" >
                                            <?php echo e($menu['name']); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <div class="explore-menu-detail-wrapper">
                    <?php if(isset($parentMenuList)): ?>
                        <?php $__currentLoopData = $parentMenuList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <?php
                                $parentMenuLink = url($menu['category_slug']);
                                    if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                                        $parentMenuLink = url($menu['tab'] . '/' . $menu['section']['slug'] . '/' . $menu['category_slug']);
                            ?>

                            <?php if($menu['is_parent'] == 1): ?>
                                <?php if(isset($sectionMenuList[$menu['category_id']])): ?>
                                    <div id="<?php echo e($menu['slug']); ?>" class="explore-page-container <?php echo e($key == 0? "" : "hide"); ?>">
                                        <div class="explore-page-in">
                                        <button type="button" class="tablet-explore-menu">Categories</button>
                                            <a href="<?php echo e($parentMenuLink); ?>"><?php echo e($menu['name']); ?></a>
                                            <a href="<?php echo e($parentMenuLink); ?>" class="view-all-menu">View all<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.347 8.694L1.5 9.847 6.347 5 1.5.153.347 1.306 4.041 5z" fill="#3a7af3"/></svg></a>
                                        </div>

                                        <div class="hunt-page"><input type="text" placeholder="Search by country, state, city, platform etc." class="hunt"></div>

                                        <?php
                                            $tmpSection = $sectionMenuList[$menu['category_id']];
                                            $sectionSize = sizeof($tmpSection);
                                            $temp = $others = $lastField = $countryField = $stateFields = $cityFields = array();
                                            foreach ($tmpSection as $n_key => $val) {
                                                if($val == 'Countries' || $val == 'States' || $val == 'Cities' || $val == 'Country' || $val == 'State' || $val == 'City' || $val == 'Others' || $val == 'Other')
                                                {
                                                    if($val == 'Countries' || $val == 'Country')
                                                    {
                                                        $countryField[$n_key] =$val;
                                                    }
                                                    else if($val == 'States' || $val == 'State')
                                                    {
                                                        $stateFields[$n_key] =$val;
                                                    }
                                                    else if($val == 'Cities' || $val == 'City')
                                                    {
                                                        $cityFields[$n_key] =$val;
                                                    }
                                                    else if($val == 'Others' || $val == 'Other')
                                                    {
                                                        $others[$n_key] =$val;
                                                    }
                                                }
                                                else
                                                    $temp[$n_key]= $val;
                                            }
                                            $tmpSection = $temp+$others+$countryField+$stateFields+$cityFields;
                                        ?>
                                        <?php $__currentLoopData = $tmpSection; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secKey => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="result-section <?php echo e($secKey == array_key_first($tmpSection) ? "open": ""); ?>">
                                                <div class="result-section-title collapse">
                                                    <div class="tab-content-list-title"><?php echo e($section); ?><button type="button" class="collapse"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="8"><path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z" fill="#3a7af3"/></svg></button></div>
                                                </div>
                                                <div class="result-section-output">
                                                    <ul class="result-in-row">
                                                        <?php if(isset($childMenuList)): ?>
                                                            <?php
                                                            $tmpChild = $childMenuList[$menu['category_id']];
                                                            uasort($tmpChild, function($a, $b)
                                                            {
                                                                if (strtolower($a['name']) == strtolower($b['name'])) {
                                                                    return 0;
                                                                }
                                                                return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                            });
                                                            ?>
                                                            <?php $__currentLoopData = $tmpChild; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childMenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if($childMenu['section_id'] == $secKey && $childMenu['is_child'] == 0): ?>
                                                                    <?php
                                                                        if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_SHORT_URL_CATEGORY_ID')))
                                                                            $childMenuLink = url($childMenu['category_slug'] . '/' . $childMenu['slug']);
                                                                        else if (in_array($childMenu['focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID')))
                                                                            $childMenuLink = url($childMenu['slug']);
                                                                        else if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                                                                            $childMenuLink = url($menu['tab'] . '/' . $childMenu['section']['slug'] . '/' . $childMenu['category_slug'] . '/' . $childMenu['slug']);
                                                                        else
                                                                            $childMenuLink = url($menu['category_slug'] . '/' . $childMenu['slug']);

                                                                        $l3MenuFlag = isset($child_results[$childMenu['focus_id']]);
                                                                        //$l3Menus = $level3ChildMenu->where('parent_section_id', $childMenu['section_id'])->where('parent_focus_id', $childMenu['focus_id']);
                                                                        //$l3Sections = array_unique($l3Menus->pluck('section')->pluck('name')->toArray());
                                                                    ?>
                                                                    <li class="<?php echo e($l3MenuFlag ? "level-3-menu" : ""); ?>">
                                                                        <a href="<?php echo e($childMenuLink); ?>">
                                                                            <?php echo e($childMenu['name']); ?>

                                                                        </a>

                                                                        <?php if($l3MenuFlag): ?>
                                                                        <button type="button" class="sub-menu-tab"></button>
                                                                        <div class="level-3-container">
                                                                        <?php $__currentLoopData = $foci_wise_section[$childMenu['focus_id']]['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l3Section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php
                                                                                $counter = 1;
                                                                                $level3 = $child_results[$childMenu['focus_id']];
                                                                                uasort($level3, function($a, $b)
                                                                                {
                                                                                    if (strtolower($a['name']) == strtolower($b['name'])) {
                                                                                        return 0;
                                                                                    }
                                                                                    return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                                                });
                                                                            ?>
                                                                            <div class="lev_3_area">
                                                                                    <div class="lev_3_title"><?php echo e($child_sections[$l3Section]['menu_name']); ?></div>
                                                                                        <div class="lev_3_output">
                                                                                            <ul>
                                                                                                <?php $__currentLoopData = $level3; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                                    <?php if($item['section_id'] == $l3Section): ?>
                                                                                                        <?php

                                                                                                            if(in_array($item['focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID')) || in_array($item['parent_focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID')))
                                                                                                                {
                                                                                                                    $url = 'https://www.goodfirms.co';
                                                                                                                    if($item['tab'] == 'research')
                                                                                                                        $url = url('/'.$item['tab']);
                                                                                                                }
                                                                                                                else if(in_array($item['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                                                                                                                {
                                                                                                                    $url = url('/'.$item['tab'].'/'.$item['section']['slug'].'/'.$item['category_slug']);
                                                                                                                }
                                                                                                                else
                                                                                                                {
                                                                                                                    $url = url('/'.$item['category_slug']);
                                                                                                                    if($item['tab'] == 'research')
                                                                                                                        $url = url('/'.$item['tab'].'/'.$item['category_slug']);
                                                                                                                }

                                                                                                                $url .= '/'.$item['parent_focus_slug'].'/'.$item['slug'];
                                                                                                        ?>

                                                                                                        <li class="<?php echo e(($counter > 8)? "hide" : ""); ?>"><a href="<?php echo e($url); ?>"><?php echo e($item['name']); ?></a></li>
                                                                                                        <?php $counter++; ?>
                                                                                                    <?php endif; ?>


                                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                            </ul>
                                                                                            <div class="view-all-menu-list">View All</div>
                                                                                        </div>
                                                                            </div>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                        <?php endif; ?>
                                                                    </li>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(isset($industryMenu[$menu['category_id']])): ?>

                                        <div class="result-section">
                                            <div class="result-section-title">
                                                <div class="tab-content-list-title">Industries<button type="button" class="collapse"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="8"><path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z" fill="#3a7af3"/></svg></button></div>
                                            </div>
                                            <div class="result-section-output">
                                                <ul>
                                                    <?php $__currentLoopData = $industryMenu[$menu['category_id']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><a href="<?php echo e(url($industry['category_slug'] . '/' . $industry['slug'])); ?>"><?php echo e($industry['name']); ?></a></li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="result-not-found hide">
                                            <h3 class="padding-bottom">Your search returned 0 results.</h3>
                                            <p>Please check your spelling</p>
                                        </div>
                            </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if(isset($sectionMenuList[$menu['focus_id']])): ?>
                                    <?php
                                        $tmpSection = $sectionMenuList[$menu['focus_id']];
									    $sectionSize = sizeof($tmpSection);

                                    ?>
                                    <div id="<?php echo e($menu['slug']); ?>" class="explore-page-container <?php echo e($key == 0? "" : "hide"); ?>">
                                            <div class="explore-page-in">
                                                <button type="button" class="tablet-explore-menu">Categories</button>
                                                <a href="<?php echo e(url($menu['slug'])); ?>"><?php echo e("seo" . $menu['name']); ?></a>
                                                <a href="<?php echo e(url($menu['slug'])); ?>" class="view-all-menu">View all<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.347 8.694L1.5 9.847 6.347 5 1.5.153.347 1.306 4.041 5z" fill="#3a7af3"/></svg></a>
                                            </div>

                                            <div class="hunt-page"><input type="text" placeholder="Search by country, state, city, platform etc." class="hunt"></div>
                                            <?php $__currentLoopData = $tmpSection; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secKey => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="result-section <?php echo e($secKey == array_key_first($tmpSection) ? "open": ""); ?>">
                                                    <div class="result-section-title">
                                                        <div class="tab-content-list-title"><?php echo e($section); ?><button type="button" class="collapse"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="8"><path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z" fill="#3a7af3"/></svg></button></div>
                                                    </div>
                                                    <div class="result-section-output">
                                                        <ul class="result-in-row">
                                                            <?php if(isset($childMenuList)): ?>
                                                                <?php
                                                                $tmpChild = $childMenuList[$menu['focus_id']];
                                                                    uasort($tmpChild, function($a, $b) {
                                                                    if (strtolower($a['name']) == strtolower($b['name'])) {
                                                                        return 0;
                                                                    }
                                                                    return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                                });
                                                                ?>
                                                                <?php $__currentLoopData = $tmpChild; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childMenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php if($childMenu['section_id'] == $secKey): ?>

                                                                        <li >
                                                                            <a href="<?php echo e(url($childMenu['parent_focus_slug'].'/'.$childMenu['slug'])); ?>">
                                                                                <?php echo e($childMenu['name']); ?>

                                                                            </a>
                                                                        </li>

                                                                    <?php endif; ?>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <?php endif; ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
                <div class="explore-overlay"></div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/directory/serviceList.blade.php ENDPATH**/ ?>