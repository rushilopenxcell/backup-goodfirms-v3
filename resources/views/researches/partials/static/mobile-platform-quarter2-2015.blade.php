@extends('layouts.default')

@section('meta_keywords',@$metaKeywords)
@section('meta_title', @$metaTitle)
@section('meta_description', @$metaDescription)

@include('researches.partials.detail-header')
@include('researches.partials.author')
@include('researches.partials.similar-researches')
{{--//@extends('layouts.amp-source')--}}
@section('content')
    <div itemscope itemtype="https://schema.org/Article">
    @yield('researchHeader')
    <main class="article-content-wrapper">
        <div class="container">
            <div class="article-content nofollow" itemprop="description">
                <div class="col-md-12 no-padding researchwidth">

                    <div class="sections-main-title">
                        <h2>Android vs iOS: Revisiting Q2</h2>
                    </div>
                    <div class="padding-top">
                        <p>
                            Each year, the mobile world  grows even more green and  blue, and to every developer these two have become the primary colors of  accomplishment. But, until now, we really don’t have the answer if the world is more green or more blue. Do we? But yes, we certainly do know that the mobile world and the app world, together, have grown tremendously and their achievement in years till now has been amazing. This year as well, the industry multiplied into an even bigger sphere marking new technological developments, newer portfolios, new vendors and more innovations.
                        </p>
                        <p>
                            As the quarter three of 2015 is soon to end,  the mobile app developers need to revisit the highlights of mobile landscape up till now, so as to be calculative in taking up their future projects. Below are several key decision variables to help you assess the who, why, what and where of mobile application development.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>App Revenues</h3>
                        <p>
                            App Revenue is perhaps the most important decision variable for a developer. The revenue landscape is dominated by Apple’s iOS. Interestingly, people using iOS are spending more to get better app experiences in contrast to those using Android. This ideology of the owners has led to an evidently wide gap between the revenues of Google Play and App Store. During past two, three years, with iOS’s growing acceptance and popularity even in the developing nations, the revenue gap has even widened between the duo. By leveraging alone on iPhone 6 and iPhone 6 plus, Apple was able to add another $51.2 billion of revenues to their cart. Now with the launch of iPhone 6S and iPhone 6S plus, the revenues are predicted to touch revolutionary heights. The App Store’s global revenue in the second quarter of 2015 was about 70 percent higher than Google Play’s, a trend almost similar to the first quarter of this year.
                        </p>
                        <?php
                        $apprevenuechart_yaxis_title = 'Indexed Revenues';
                        $apprevenuechart_colors = json_encode(array('#fcb040', '#3d90cf'));
                        $apprevenuechart_years 	= json_encode(array('2013', '2014','2015(Q1)','2015(Q2)'));
                        $apprevenuechart_value 	= array(
                            array(
                                'name'=>'App Store',
                                'data'=> array(100, 150, 100, 102),
                                'stack'=> 'ios'
                            ),
                            array(
                                'name'=>'Play Store',
                                'data'=> array(50, 90, 70, 71),
                                'stack'=> 'android'
                            )
                        );
                        $apprevenuechart_value = json_encode($apprevenuechart_value);
                        ?>
                        <div id="apprevenuechart" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            This great lead of iOS over Android is in a way ‘enormous but creased’. App Store’s revenues have increased just by 10 percent from the last quarter of 2014, when it bagged a win by 60 percent higher revenues than Google Play. This growth is a function of already established markets like the United States, China and Japan.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>App Downloads</h3>
                        <p>
                            Another key decision variable is the app downloads which in a way also signifies the strength of market presence. The fact that iOS is mostly popular in established markets and Android in every other part of the globe, is a factor influencing this landscape. iOS might clearly dominate App Revenues, but the App Download market is ruled by Android. As per the figures, Google Play governed the iOS App Store in downloads by approximately 45 percent in 2014, up from 35 percent in the previous year. Also, Google Play’s global downloads in the second quarter of 2015 were about 85 percent higher than Apple’s App Store, a noteworthy jump above the 7​0 percent noted in the first quarter of 2015.
                        </p>
                        <?php
                        $appdownloadschart_yaxis_title = 'Indexed Downloads';
                        $appdownloadschart_colors = json_encode(array('#fcb040', '#3d90cf'));
                        $appdownloadschart_years 	= json_encode(array('2013', '2014','2015(Q1)','2015(Q2)'));
                        $appdownloadschart_value 	= array(
                            array(
                                'name'=>'App Store',
                                'data'=> array(100, 110, 100, 100),
                                'stack'=> 'ios'
                            ),
                            array(
                                'name'=>'Play Store',
                                'data'=> array(135, 160, 170, 185),
                                'stack'=> 'android'
                            )
                        );
                        $appdownloadschart_value = json_encode($appdownloadschart_value);
                        ?>
                        <div id="appdownloadschart" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Google Play’s lead over App Store is in continuation with previous app download trends unlike the creased trend of App Store over Google Play in terms of revenue; where App Store could just manage to drift only a little higher. Google Play’s win in terms of download is majorly attributed to  the growth in ownership of Android’s low cost-highly capable handsets in emerging markets like Mexico and Phillipines.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>Loyalty</h3>
                        <p>
                            Loyalty to an OS is yet another factor which is critical to app developers. As a developer you would wish to never loose your target customers; but reality is customers switch: either their vendors or their OS. The latter can be disheartening. Loyalty is a measure derived from how many loyal customers you have versus how many switch over to another OS when buying a new phone. More conservative minds on this will say that the users of Apple tend to stay with it as its ‘ecosystem’ upholds loyalty, whereas the Android users are not loyalty-hit and thus readily switch to iOS. But this so not the case; instead Android user loyalty has jumped several notches and even exceeds that of iOS.
                        </p>
                        <p>
                            Despite all the differences between Apple iOS and Google Android, the retention rates for both of them are approximately equal. Both of them, quite impressively, have retained their users at almost the same rates. The dynamics behind how they retain their user loyalty is not yet widely known by now.
                        </p>
                        <div class="padding-top">
                            <h4 align="center">Retention -2013-Q3 – 2015-Q2</h4>
                            <div class="table-scroll">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>New OS</th>
                                    <th colspan="7">Previous OS</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>Android</th>
                                    <th>iOS</th>
                                    <th>Windows</th>
                                    <th>Blackberry</th>
                                    <th>Basic</th>
                                    <th>First</th>
                                    <th>Aggregate</th>
                                </tr>
                                <tr>
                                    <th>Android</th>
                                    <td>82%</td>
                                    <td>20%</td>
                                    <td>45%</td>
                                    <td>39%</td>
                                    <td>59%</td>
                                    <td>62%</td>
                                    <td>58%</td>
                                </tr>
                                <tr>
                                    <th>iOS</th>
                                    <td>16%</td>
                                    <td>78%</td>
                                    <td>35%</td>
                                    <td>50%</td>
                                    <td>24%</td>
                                    <td>24%</td>
                                    <td>37%</td>
                                </tr>
                                <tr>
                                    <th>Windows</th>
                                    <td>2%</td>
                                    <td>1%</td>
                                    <td>19%</td>
                                    <td>7%</td>
                                    <td>4%</td>
                                    <td>5%</td>
                                    <td>3%</td>
                                </tr>
                                <tr>
                                    <th>Blackberry</th>
                                    <td>0%</td>
                                    <td>0%</td>
                                    <td>1%</td>
                                    <td>4%</td>
                                    <td>1%</td>
                                    <td>0%</td>
                                    <td>0%</td>
                                </tr>
                                <tr>
                                    <th>Basic</th>
                                    <td>0%</td>
                                    <td>1%</td>
                                    <td>0%</td>
                                    <td>1%</td>
                                    <td>12%</td>
                                    <td>9%</td>
                                    <td>2%</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td>100%</td>
                                    <td>100%</td>
                                    <td>100%</td>
                                    <td>100%</td>
                                    <td>100%</td>
                                    <td>100%</td>
                                    <td>100%</td>
                                </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <p>
                            As per the figures above, the user retention rate for Android has remarkably increased to 82 percent in the period 2014-2015 from 77 percent a year before in 2013-2014. Whereas the user retention rate for iOS remained somewhat constant at 78 percent in 2014-2015 as compared to 79 percent in the previous period. These figures clearly imply that when buying a new phone, there is more probability of an Android user to stay with Android than the probability of an iOS user to continue using iOS. Also, out of those who previously used iOS, 20 percent  switched to a new Android OS; and the users who previously owned Android, 16 percent of them switched to iOS when purchasing a new phone. It is evident from the above figure that the users purchasing their first smartphone are more likely to choose Android OS over iOS.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>Device Activations</h3>
                        <p>
                            The worldwide smartphone market is multiplying with an ever increased rate and this rate is not going to slow down any sooner. This year too, the global smartphone market grew 13 percent YOY in the second quarter 2015, with approximately 342 million shipments. This growth is primarily attributed to the gains in both established as well as emerging markets. For iPhone, its the sudden surge in China for bigger screens whereas for Android its the usability and economical aspect that makes it popular in emerging markets like Mexico and Brazil. The overwhelming growth is also a derivation of recent advancements in the mobile technology space with iOS and Android coming up with several advanced models, making recent developments and advancements in technology. Android still dominates with an 82.8 percent share in the second quarter of the year 2015 with iOS being next in line with about 13.9 percent share. By now, Android has more than 3 billion device activations as compared to 1 billion+ iPhone device activations.
                        </p>
                        <p>
                            Device activations are also growing in mobile enterprise space with the total number activations increasing 20 percent quarter over quarter. Here, Apple’s iOS dominate majority of device activations with 64 percent activations in quarter two 2015, 6 percent lower than quarter one which was 70 percent activations. Even with the drop, it still enjoys a massive lead over its rival, Android with a growing 32 percent activations in second quarter 2015 (increased from 26 percent in the previous quarter).
                        </p>
                        <?php
                        $deviceactivation_yaxis_title = '% Global Device Activation';
                        $deviceactivation_colors = json_encode(array('#fcb040', '#3d90cf','#f7664e','#2bbfba','#939393'));
                        $deviceactivation_years 	= json_encode(array('2012(Q1)','2012(Q2)','2013(Q1)','2013(Q2)','2014(Q1)','2014(Q2)','2015(Q1)','2015(Q2)'));
                        $deviceactivation_value 	= array(
                            array(
                                'name'=>'Android',
                                'data'=> array(59.2,69.3,75.5,79.8,81.2,84.8,78.0,82.8),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'iOS',
                                'data'=> array(22.9,16.6,16.9,12.9,15.2,11.6,18.3,13.9),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'Windows Phone',
                                'data'=> array(2.0,3.1,3.2,3.4,2.5,2.5,2.7,2.6 ),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'BlackBerry OS',
                                'data'=> array(6.3,4.9,2.9,2.8,0.5,0.5,0.3,0.3),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'Others',
                                'data'=> array(9.5,6.1,1.5,1.2,0.7,0.7,0.7,0.4),
                                //'marker' => array('symbol'=>'circle')
                            ),
                        );
                        $deviceactivation_value = json_encode($deviceactivation_value);
                        ?>
                        <div id="deviceactivation" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Though iOS leads in enterprise device activations, Android dominates global device activations thereby making it crucial for the developers to understand this yet another decisive factor for app development.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>Tablet World</h3>
                        <p>
                            Mobile and Tablet are two different worlds. Contrary to the ever growing mobile market, the tablet market continues to fall at a rate of -7 percent YOY till the second quarter of 2015.This fall is majorly because of vendors putting more focus on the mobile market than tablet market, and thus this space has seen little to no hardware innovations and limited assortment updates. The total, global shipments until quarter two of 2015 amounted to 44.7 million units; decreased by -7.3 percent as compared to the same quarter last year and -3.9 percent compared to the first quarter of this year.
                        </p>
                        <p>
                            Regardless of a persistent fall in growth and shipments for tablets, Apple sustained its lead in this market space with around 24.5 percent market share in the second quarter of 2015. The rest of the market share is divided between the many different Android based vendors. The key Andoird vendors hold roughly around 30 percent market share.
                        </p>
                        <?php
                        $tableworldstacked_xaxis_title = '% of Market Share For 2014 & 2015';
                        $tableworldstacked_colors = json_encode(array('#fcb040', '#3d90cf','#f7664e','#2bbfba','#939393','#5dd0fb'));
                        $tableworldstacked_categories 	= json_encode(array('2014', '2015'));
                        $tableworldstacked_value 	= array(
                            array(
                                'name'=>'Other',
                                'data'=> array(46.7, 45.6),
                            ),
                            array(
                                'name'=>'LG',
                                'data'=> array(1.0, 3.6),
                            ),
                            array(
                                'name'=>'Huawei',
                                'data'=> array(1.7, 3.7),
                            ),
                            array(
                                'name'=>'Lenovo',
                                'data'=> array(4.9, 5.7),
                            ),
                            array(
                                'name'=>'Samsung',
                                'data'=> array(18.0, 17.0),
                            ),
                            array(
                                'name'=>'Apple',
                                'data'=> array(27.7, 24.5),
                            )

                        );
                        $tableworldstacked_value = json_encode($tableworldstacked_value);
                        ?>
                        <div id="tableworldstacked" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 300px; margin: 0 auto"></div>
                        <p>
                            iOS also maintains a top spot  in the enterprise tablet market. However, its market share is increasingly declining since past three quarters. It sustains a top rank with a total of 64 percent tablet activations in the enterprise space, dropping from 81 percent in the first quarter of 2015. It is increasingly giving away its market share to Android and Windows. Android is closing the gap by growing from 15 percent activations in the first quarter of 2015 to 25 percent activations in quarter two this year. Windows has also shown a notable increase and has a total of 11 percent activations by the end of second quarter 2015. With the launch of the new iPad by Apple, there is a chance that it regains its lost shares in the coming quarters.
                        </p>
                        <?php
                        $tableworldline_yaxis_title = '% of Enterprise Tablet Activations';
                        $tableworldline_colors = json_encode(array('#fcb040', '#3d90cf','#f7664e','#2bbfba'));
                        $tableworldline_years 	= json_encode(array('2014','2015 (Q1)','2015 (Q2)'));
                        $tableworldline_value 	= array(
                            array(
                                'name'=>'Apple',
                                'data'=> array(92, 81, 64),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'Android',
                                'data'=> array(7, 15, 25),
                                //'marker' => array('symbol'=>'circle')
                            ),
                            array(
                                'name'=>'Windows',
                                'data'=> array(1, 4, 11),
                                //'marker' => array('symbol'=>'circle')
                            ),
                        );
                        $tableworldline_value = json_encode($tableworldline_value);
                        ?>
                        <div id="tableworldline" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                    </div>
                    <div class="padding-top">
                        <h3>Industry Adoption</h3>
                        <p>
                            The organizations are increasingly mobilizing their apps and content at a galloping pace and thus developers developing for enterprises need to know the industry-wide preferences for operating systems.
                        </p>
                        <p>
                            Three quarters in a row, iOS significantly outpaced Android in regulated industries. Apple’s iOS maintains its lead with 79 percent activations in Public sector, 76 percent activations in Education sector and 63 percent activations in the sector of Financial Services in the second quarter of 2015.
                        </p>
                        <?php
                        $industryadoptionios_yaxis_title = '% of Industry Activations (iOS)';
                        $industryadoptionios_colors = json_encode(array('#fcb040', '#3d90cf'));
                        $industryadoptionios_years 	= json_encode(array('Public', 'Financial Services','Education'));
                        $industryadoptionios_value 	= array(
                            array(
                                'name'=>'2015 (Q1)',
                                'data'=> array(80,76,83),
                                'stack'=> '2015 (Q1)'
                            ),
                            array(
                                'name'=>'2015 (Q2)',
                                'data'=> array(79,63,76),
                                'stack'=> '2015 (Q2)'
                            )
                        );
                        $industryadoptionios_value = json_encode($industryadoptionios_value);
                        ?>
                        <div id="industryadoptionios" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Surprisingly, iOS witnessed a declining trend in its total activations as its first quarter’s activations were much higher compared to second quarter of 2015.
                        </p>
                        <?php
                        $industryadoptionandroid_yaxis_title = '% of Industry Activation (Android)';
                        $industryadoptionandroid_colors = json_encode(array('#fcb040', '#3d90cf'));
                        $industryadoptionandroid_years 	= json_encode(array('Hi-Tech', 'Energy'));
                        $industryadoptionandroid_value 	= array(
                            array(
                                'name'=>'2015 (Q1)',
                                'data'=> array(47,44),
                                'stack'=> '2015_Q1',
                                'pointWidth'=> 80
                            ),
                            array(
                                'name'=>'2015 (Q2)',
                                'data'=> array(53, 48),
                                'stack'=> '2015_Q2',
                                'pointWidth'=> 80
                            )
                        );
                        $industryadoptionandroid_value = json_encode($industryadoptionandroid_value);
                        ?>
                        <div id="industryadoptionandroid" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            However, Android observed a positive trend in activations with its much popular adoption in less-regulated industries like high-tech sectore where it has around 53 percent activations, a six counts rise than the previous quarter; and energy sector where it has 48 percent activations, with a jump of 4 percent from the previous quarter.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>Key Takeaways</h3>
                        <p>
                            The conventional way of going about this is- developers should choose iOS if they want to bag big revenues whereas those who value wider reach without worrying much about the revenues should develop for Android.
                        </p>
                        <p>
                            But as said, those are just conventional thoughts, as the trends are signalling something very different. Here are some trends to consider before landing up on further conclusions.

                        <ol class="resource-points padding-top">
                            <li>
                                Since the time Apple has launched in the market, it has been winning in revenues; but if we look closely at the data for last four quarters (including Q2 2015), there lead over Google’s Android is not that enormous, intead it is limited.
                            </li>
                            <li>
                                App Store revenues are only 10 percent higher than Google Play when compared to figures from last quarter of 2014, and zero percent higher when compared to first quarter of 2015. So what are we seeing next!! A  fall in its share of revenues!! What might be hidding behind the figures is Android’s efforts to close this clichéd revenue gap.
                            </li>
                            <li>
                                Android led with just 35 percent more downloads than App Store in 2013, but then it grew to 45 percent in 2014, 70 percent in first quarter 2015 and now 85 percent in the most recent quarter. In contrast to app revenue gap which is narrowing with time, the app download gap is widening and has witnessed a very positive trend in favour of Andoids’s Play store which is expected to remain positive for coming quarters.
                            </li>
                            <li>
                                Android is multiplying in device activations; growing activations means more customers to add to revenue. But if we look closely at figures, their share of activations dropped this year in contrast to quarter one and two of 2014. This might be a function of Apple’s last year release of iPhone 6 and 6 plus. But, since Apple has added to more phones to their assortment this fall, we might see changes in upcoming quarter in the device activation landscape.
                            </li>
                            <li>
                                Android is more blessed with loyal users than iOS; but the wider screen smartphone surge in China since the launch of iPhone 6 and 6 plus; and now with two more wider screen handsets launched this fall, we might se changes to user retention landscape.
                            </li>
                            <li>
                                Apple, though dominates the tablet market, is continuously witnessing a falling share; while Android though not leading, but is still growing in numbers year over year.  Android is getting more hold of market with model revisions, fragmentation fixes, timely updates, more innovation and capable & easy-to-pocket price. But, then Apple’s workaround strategy to regain its lost shares- iPad pro- might bring changes to this landscape.
                            </li>
                            <li>
                                iOS is popular among industry activations because of their closed ecosystem and assumed security, but it is witnessing a declining trend there aswell, the reasons for which are yet not known.
                            </li>
                        </ol>
                        </p>
                        <p>
                            Whether these figures occur to you as striking or not, but as a developer your success strategy should be a function of a calculated approach, keeping in mind all the aforementioned decisive factors. The figures above exemplify the current trends in the mobile industry. With the growing innovations and advancement in technology, mobile industry might witness even bigger changes by the end of this year.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @yield('author')
    </div>
    @if(isset($recentResearches) && !$recentResearches->isEmpty())
        @include('researches.partials.similar-researches')
        @yield('similarResearches')
    @endif
@endsection

@section('css')
    @if (config('app.debug'))
        <link rel="stylesheet" href="{{ url('/static/css/blog.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('static/css/blog.css') }}">
    @endif
@endsection

@section('js')
    <script src="https://www.goodfirms.co/js/hicharts/highcharts.js"></script>
    <script type="text/javascript">
        $(function () {
            /* App Revenue Chart Starts */
            $('#apprevenuechart').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $apprevenuechart_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $apprevenuechart_years ?>
                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '<?php echo $apprevenuechart_yaxis_title ?>'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': ' + this.y + '<br/>' +
                            'Total: ' + this.point.stackTotal;
                    }
                },
                plotOptions: {
                    column: {
                        stacking: 'normal'
                    }
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                },
                series: <?php echo $apprevenuechart_value; ?>
            });
            /* App Revenue Chart Ends */

            /* App Download Chart Starts */
            $('#appdownloadschart').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $appdownloadschart_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $appdownloadschart_years ?>
                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '<?php echo $appdownloadschart_yaxis_title ?>'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': ' + this.y + '<br/>' +
                            'Total: ' + this.point.stackTotal;
                    }
                },
                plotOptions: {
                    column: {
                        stacking: 'normal'
                    }
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                },
                series: <?php echo $appdownloadschart_value; ?>
            });
            /* App Download Chart Ends */

            /* Device Activation Line Chart Starts */
            $('#deviceactivation').highcharts({
                credits: {
                    enabled: false
                },
                title: {
                    text: '',
                    x: -20 //center
                },
                subtitle: {
                    text: '',
                    x: -20
                },
                colors: <?php echo $deviceactivation_colors ?>,
                xAxis: {
                    categories: <?php echo $deviceactivation_years ?>
                },
                yAxis: {
                    title: {
                        text: '<?php echo $deviceactivation_yaxis_title ?>'
                    },
                    plotLines: [{
                        value: 0,
                        width: 1,
                        color: '#808080'
                    }]
                },
                tooltip: {
                    valueSuffix: '%'
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                    borderWidth: 0,
                    /*symbol:'circle'*/
                },
                series: <?php echo $deviceactivation_value ?>
            });
            /* Device Activation Line Chart Ends */

            /* Table World Stacked Starts */
            $('#tableworldstacked').highcharts({
                credits: {
                    enabled: false
                },
                chart: {
                    type: 'bar'
                },
                title: {
                    text: ''
                },
                colors: <?php echo $tableworldstacked_colors ?>,
                xAxis: {
                    categories: <?php echo $tableworldstacked_categories; ?>,
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: '<?php echo $tableworldstacked_xaxis_title ?>'
                    }
                },
                legend: {
                    reversed: true
                },
                plotOptions: {
                    series: {
                        stacking: 'normal'
                    }
                },
                series: <?php echo $tableworldstacked_value ?>
            });
            /* Table World Stacked Ends */

            /* Table Worlds Line Chart Starts */
            $('#tableworldline').highcharts({
                credits: {
                    enabled: false
                },
                title: {
                    text: '',
                    x: -20 //center
                },
                subtitle: {
                    text: '',
                    x: -20
                },
                colors: <?php echo $tableworldline_colors ?>,
                xAxis: {
                    categories: <?php echo $tableworldline_years ?>
                },
                yAxis: {
                    title: {
                        text: '<?php echo $tableworldline_yaxis_title ?>'
                    },
                    plotLines: [{
                        value: 0,
                        width: 1,
                        color: '#808080'
                    }],
                    min:0
                },
                tooltip: {
                    valueSuffix: '%'
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                    borderWidth: 0,
                    /*symbol:'circle'*/
                },
                series: <?php echo $tableworldline_value ?>
            });
            /* Table Worlds Line Chart Ends */

            /* Industry Adoption IOS Chart Starts */
            $('#industryadoptionios').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $industryadoptionios_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $industryadoptionios_years ?>
                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '<?php echo $industryadoptionios_yaxis_title ?>'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': ' + this.y + '<br/>' +
                            'Total: ' + this.point.stackTotal;
                    }
                },
                plotOptions: {
                    column: {
                        stacking: 'normal'
                    }
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                },
                series: <?php echo $industryadoptionios_value; ?>
            });
            /* Industry Adoption IOS Chart Ends */

            /* Industry Adoption Android Chart Starts */
            $('#industryadoptionandroid').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $industryadoptionandroid_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $industryadoptionandroid_years ?>
                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '<?php echo $industryadoptionandroid_yaxis_title ?>'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': ' + this.y + '<br/>' +
                            'Total: ' + this.point.stackTotal;
                    }
                },
                plotOptions: {
                    column: {
                        stacking: 'normal',
                        pointPadding: 0,
                        borderWidth: 0
                    },
                },
                legend: {
                    layout: 'horizontal',
                    align: 'right',
                    verticalAlign: 'top',
                },
                series: <?php echo $industryadoptionandroid_value; ?>
            });
            /* Industry Adoption Android Chart Ends */
        });
    </script>
@endsection
