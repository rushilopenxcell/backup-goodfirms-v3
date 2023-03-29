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
                        <h2>ANDROID Market vs. iOS Market - Mobile and Tablet Overview</h2>
                    </div>
                    <div class="padding-top">
                        <p>
                            Since the advent of iOS and Android since 2007 and 2008 respectively, both the operating systems have seen tremendous growth up till 2015. Because of which there has been a shift in the kind of mobile devices people use - from basic bulky mobile phones to metallic body smart phones to high-end phones offering sleek and lightweight body, QHD displays and biometric features. But above all this, the real change has occurred for BlackBerry and Windows phones which have literally become non-existent in the current times. So for most of us, the choice of which device to buy comes down to choose between Android and iOS.
                        </p>
                        <p>
                            The worldwide tablet market also shows interesting stints. Their importance in current times cannot be understated especially where they play a role of laptop but obviously a mini version.  In the following sections, we take a deeper look at the year 2015 and present a snapshot of where did the top operating systems and top brands stand in comparison to each other.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>GEOGRAPHICAL GATEWAY</h3>
                        <p>
                            By the end of 2015, Android came out as the undisputed winner in terms of sales across major countries. Except for Japan, the OS by the search giant occupied more than fifty percent of the market share. Even in countries like USA and UK, where Apple has always been a favourite among the masses, the inclination towards Android was clearly visible. Only Japan has the highest market share of iPhones in 2015. In Brazil, Android has a market monopoly with Windows OS coming second at 5%. The market share of Apple smart phones in this part of the world is the least in comparison to other countries.
                        </p>
                        <div class="padding-top">
                            <h4 align="center">Smartphone Operating System Sales Market Share (Dec-2015)</h4>
                            <div class="table-scroll">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <th>Country</th>
                                    <th>Australia</th>
                                    <th>Brazil</th>
                                    <th>China</th>
                                    <th>France</th>
                                    <th>Germany</th>
                                    <th>Italy</th>
                                    <th>Japan</th>
                                    <th>Spain</th>
                                    <th>Uk</th>
                                    <th>USA</th>
                                </tr>
                                <tr>
                                    <th>Android</th>
                                    <td>53.5%</td>
                                    <td>91.8%</td>
                                    <td>71.4%</td>
                                    <td>69.8%</td>
                                    <td>72.6%</td>
                                    <td>76.9%</td>
                                    <td>44.4%</td>
                                    <td>86.3%</td>
                                    <td>51.9%</td>
                                    <td>59.1%</td>
                                </tr>
                                <tr>
                                    <th>iOS</th>
                                    <td>39.6%</td>
                                    <td>2.8%</td>
                                    <td>27.2%</td>
                                    <td>20.5%</td>
                                    <td>20.2%</td>
                                    <td>14.5%</td>
                                    <td>54.1%</td>
                                    <td>12.2%</td>
                                    <td>38.6%</td>
                                    <td>39.1%</td>
                                </tr>
                                <tr>
                                    <th>Blackberry</th>
                                    <td>0.3%</td>
                                    <td>0%</td>
                                    <td>0%</td>
                                    <td>0.6%</td>
                                    <td>0.6%</td>
                                    <td>0.3%</td>
                                    <td>1.2%</td>
                                    <td>0%</td>
                                    <td>0.3%</td>
                                    <td>0.1%</td>
                                </tr>
                                <tr>
                                    <th>Windows</th>
                                    <td>6.3%</td>
                                    <td>5.1%</td>
                                    <td>1.3%</td>
                                    <td>8.7%</td>
                                    <td>6.4%</td>
                                    <td>8.1%</td>
                                    <td>0%</td>
                                    <td>1.5%</td>
                                    <td>9.1%</td>
                                    <td>1.6%</td>
                                </tr>
                                <tr>
                                    <th>Others</th>
                                    <td>0.3%</td>
                                    <td>0.3%</td>
                                    <td>0.2%</td>
                                    <td>0.4%</td>
                                    <td>0.2%</td>
                                    <td>0.2%</td>
                                    <td>0.3%</td>
                                    <td>0%</td>
                                    <td>0.1%</td>
                                    <td>0.1%</td>
                                </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <p>
                            Continued demand for affordable smart devices is the key factor people switch easily from their basic phones (limited feature phone) to new devices because of the small price gap. In the mobile phone operating system domain, Android offers a lot of options to choose from – which is one of the many reasons that it was the leader in terms of worldwide sales.
                        </p>
                        <p>
                            As per the sales figures at the end of Q4 2015, Android was the leading OS with 80.7% market share. It overtook iOS which came second with a market share of 17.7% but was nowhere close to the market leader. Windows held a market share of a little above 1% whereas Blackberry and other OS couldn’t even touch the 0.5% mark having negligible effect on the market. Windows mobile though have a small foothold in the global market, had a share of 2.5% in the first half which dropped to 1.1% by Dec, 2015.
                        </p>
                        <?php
                        $geographical_xaxis_title = 'Fig.1 - Worldwide Smart Phone Sales by Operating System (% Share – 2015)';
                        $geographical_colors = json_encode(array('#2bbfba','#dd2811','#87b71a','#ff9e03','#14598c'));
                        $geographical_categories 	= json_encode(array('Q1','Q2','Q3','Q4'));
                        $geographical_value 	= array(
                            array(
                                'name'=>'Other',
                                'data'=> array(0.38,0.37,0.32,0.22),
                            ),
                            array(
                                'name'=>'Blackberry',
                                'data'=> array(0.39,0.35,0.28,0.22),
                            ),
                            array(
                                'name'=>'Windows',
                                'data'=> array(2.46,2.49,1.66,1.09),
                            ),
                            array(
                                'name'=>'iOS',
                                'data'=> array(17.91,14.59,13.05,17.74),
                            ),
                            array(
                                'name'=>'Android',
                                'data'=> array(78.86,82.20,84.68,80.72),
                            ),
                        );
                        $geographical_value = json_encode($geographical_value);
                        ?>
                        <div id="geographical" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 300px; margin: 0 auto"></div>
                        <p>
                            From Fig.1, it is clear that since the commencement of 2015, the share of Android has increased up till Q3 with iOS being the second largest player offering its services globally. Though iPhone saw a constant decline in the first three quarters of the year, in Q4 the sales share increased to 17.7% from 13% in Q3.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>MOBILE MANIA</h3>
                        <p>
                            For smart phones sales in 2015, Apple iPhone saw a Q-on-Q positive growth except for Q4 where it decreased by approximately 3% in comparison to 2014. iOS saw a sharp dip in global sales for Q2 and Q3, but called off 2015 with sales figures similar to Q1.
                        </p>
                        <?php
                        $iOSglobalsales_xaxis_title = 'Fig. 2 - iOS  Global Sales Market Share';
                        $iOSglobalsales_colors = json_encode(array('#ff9e03','#14598c'));
                        $iOSglobalsales_years 	= json_encode(array('Q1','Q2','Q3','Q4'));
                        $iOSglobalsales_value 	= array(
                            array(
                                'name'=>'Y - 2015',
                                'data'=> array(17.9,14.6,13.1,17.7),
                            ),
                            array(
                                'name'=>'Y - 2014',
                                'data'=> array(15.3,12.2,12.5,20.4),
                            ),
                        );
                        $iOSglobalsales_value = json_encode($iOSglobalsales_value);
                        ?>
                        <div id="iOSglobalsales" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 275px; margin: 0 auto"></div>
                        <p>
                            Also, the figures shows a similar decrease and increase for the cycle Q1-Q2 and Q3-Q4 respectively in both the years though the hold of Apple mobiles decreased for Q2-Q3, 2015 which was marginally strong for the same period in 2014.
                        </p>
                        <?php
                        $androidglobalsales_xaxis_title = 'Fig.3 - Android - Global Sales Market Share';
                        $androidglobalsales_colors = json_encode(array('#ff9e03','#14598c'));
                        $androidglobalsales_years 	= json_encode(array('Q1','Q2','Q3','Q4'));
                        $androidglobalsales_value 	= array(
                            array(
                                'name'=>'Y - 2015',
                                'data'=> array(78.9,82.2,84.7,80.7),
                            ),
                            array(
                                'name'=>'Y - 2014',
                                'data'=> array(80.8,83.8,83.3,76.0),
                            ),
                        );
                        $androidglobalsales_value = json_encode($androidglobalsales_value);
                        ?>
                        <div id="androidglobalsales" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 275px; margin: 0 auto"></div>
                        <p>
                            Unlike iOS, the trend reversed for Android, where it saw increase in market share up until Sep, 2015 and sales dropped by 4% post September. Android closed the year at 1.8% higher in sales globally from where it was at the end of first quarter. Android wore the crown for having the highest market share for smart phone sales across the globe ahead of iOS. The giant share is because of the easy availability of Android smart phones across a range of different price brackets in emerging markets. iOS also ended the year on a positive note, thanks to the desire of Chinese population for phones with larger screens.
                        </p>
                        <div class="padding-top">
                            <div class="col-md-6">
                                <h4 align="center">Android (2015)</h4>
                                <div class="table-scroll">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <th>Android Version</th>
                                        <th>Market Share</th>
                                    </tr>
                                    <tr>
                                        <td>MARSHMELLOW</td>
                                        <td>1.2%</td>
                                    </tr>
                                    <tr>
                                        <td>LOLLIPOP</td>
                                        <td>34.1%</td>
                                    </tr>
                                    <tr>
                                        <td>KITKAT</td>
                                        <td>35.5%</td>
                                    </tr>
                                    <tr>
                                        <td>JELLY BEAN</td>
                                        <td>23.9%</td>
                                    </tr>
                                    <tr>
                                        <td>ICE CREAM SANDWICH</td>
                                        <td>2.5%</td>
                                    </tr>
                                    <tr>
                                        <td>GINGERBREAD</td>
                                        <td>2.8%</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL </th>
                                        <th>100%</th>
                                    </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4 align="center">iOS (2015)</h4>
                                <div class="table-scroll">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <th>iOS Version</th>
                                        <th>Market Share</th>
                                    </tr>
                                    <tr>
                                        <td>9X</td>
                                        <td>77.8%</td>
                                    </tr>
                                    <tr>
                                        <td>8X</td>
                                        <td>11.9%</td>
                                    </tr>
                                    <tr>
                                        <td>7X</td>
                                        <td>9.2%</td>
                                    </tr>
                                    <tr>
                                        <td>6X</td>
                                        <td>1%</td>
                                    </tr>
                                    <tr>
                                        <td>5X</td>
                                        <td>0.1%</td>
                                    </tr>
                                    <tr>
                                        <td>4X</td>
                                        <td>0%</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL </th>
                                        <th>100%</th>
                                    </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                        <p>
                            With the release of iOS 9 in September last year, Apple offered its users with refined features, improved functionality and better performance. The last quarter of the year saw major software updates and by the end, nearly 77% of the iOS devices were running on the latest version provided by the company.  Android’s MarshMellow which was also launched a month later does not narrate a similar story. Having only 1.2% of devices running on its latest version by the year end is an indicator of the cumbersome and slow upgrade process. Unlike iOS, users snuggled to the older versions of Lollipop and Kitkat contributing to 70% of the active devices. Android smartphone makers and even the wireless carriers test each device with every new version from Google before rolling it out to the users which means consumers have to wait for weeks or even months for the latest version.
                        </p>
                        <div class="padding-top">
                            <div class="col-md-6">
                                <h4 align="center">Active Devices for Android Top Models</h4>
                                <div class="table-scroll">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <th>MODEL</th>
                                        <th>DEC 2014</th>
                                        <th>DEC 2015</th>
                                    </tr>
                                    <tr>
                                        <th>Galaxy S5</th>
                                        <td>9.3%</td>
                                        <td>8.8%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy S3</th>
                                        <td>10.7%</td>
                                        <td>8.5%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy S4</th>
                                        <td>12.6%</td>
                                        <td>7.2%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy S4 Mini</th>
                                        <td>2.8%</td>
                                        <td>4.2%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy Note 3</th>
                                        <td>5.3%</td>
                                        <td>3.8%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy S3 Mini</th>
                                        <td>2.8%</td>
                                        <td>3.3%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy Note 2</th>
                                        <td>3.2%</td>
                                        <td>3.1%</td>
                                    </tr>
                                    <tr>
                                        <th>Galaxy Note 4</th>
                                        <td>1.4%</td>
                                        <td>2.9%</td>
                                    </tr>
                                    <tr>
                                        <th>Others</th>
                                        <td>53.9%</td>
                                        <td>58.2%</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th>100%</th>
                                        <th>100%</th>
                                    </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4 align="center"> Active Devices for iOS Top Models</h4>
                                <div class="table-scroll">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <th>MODEL</th>
                                        <th>DEC 2014</th>
                                        <th>DEC 2015</th>
                                    </tr>
                                    <tr>
                                        <th>iPhone 6s+</th>
                                        <td>NA</td>
                                        <td>3.5%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 6s</th>
                                        <td>NA</td>
                                        <td>9.3%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 6+</th>
                                        <td>5.7%</td>
                                        <td>11%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 6</th>
                                        <td>15.2%</td>
                                        <td>31.3%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 5s</th>
                                        <td>27%</td>
                                        <td>18.5%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 5c</th>
                                        <td>8.6%</td>
                                        <td>6.4%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 5</th>
                                        <td>19%</td>
                                        <td>9.3%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 4s</th>
                                        <td>15%</td>
                                        <td>6.4%</td>
                                    </tr>
                                    <tr>
                                        <th>iPhone 4</th>
                                        <td>9.5%</td>
                                        <td>4.3%</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th>100%</th>
                                        <th>100%</th>
                                    </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                        <p>
                            A look at above tables shows the top active mobile devices for iOS and Android. With the launch of iPhone’s new models 6s and 6s+ last year, there has been a sudden decrease in the current active state of older models especially the 4 and 4s series. Though the share of new models is 13% all together, it’s interesting to observe the increase in the share of iPhone 6 which stands at 31.3%, a little above of where it was in 2014. In contrast to the iOS industry, the Android landscape is much more fragmented, with dozens of manufacturers and thousands of devices – Samsung being the leader in the domain. Samsung, the greatest mobile vendor for Android OS saw a dip in the number of active devices for all of the top models it offers. Except for minor boost in the market share for Galaxy S4 mini, Galaxy S3 mini and Galaxy Note 4 no other genre of mobile phones by Samsung saw a rise.
                        </p>
                        <?php
                        $avgsellprice_xaxis_title = 'Fig.4 - Average Selling Price of Mobile Phones ';
                        $avgsellprice_colors = json_encode(array('#14598c','#ff9e03'));
                        $avgsellprice_years 	= json_encode(array('2012', '2013','2014','2015'));
                        $avgsellprice_value 	= array(
                            array(
                                'name'=>'Apple iOS',
                                'data'=> array(686, 650, 657, 671),
                                'stack'=> 'ios'
                            ),
                            array(
                                'name'=>'Android',
                                'data'=> array(320, 276, 254, 219),
                                'stack'=> 'android'
                            )
                        );
                        $avgsellprice_value = json_encode($avgsellprice_value);
                        ?>
                        <div id="avgsellprice" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 350px; margin: 0 auto"></div>
                        <p>
                            The price of owning a smartphone could be high. Google’s prodigy of offering these devices across all price ranges makes it a hit mainly in the developing geographies which also reflects the kind of worldwide market share it holds. Over the years, there has been drastic decrease in the average selling price of Android devices, falling by 31.5% in 2015 as compared to 2012. But for iOS, the picture is fluctuating – decreased by 5.2% in 2013, up by just 1% in 2014 and settling again at a high of 2.1% by 2015. The average reduction in the price of an Apple smart hone was only 2.2% in last 3 years as compared to Android where the figure was fifteen times.
                        </p>
                        <?php
                        $smartphonesales_xaxis_title = 'Fig.5 -2015 Worldwide Smartphone Sales';
                        $smartphonesales_colors = json_encode(array('#14598c'));
                        $smartphonesales_years 	= json_encode(array('Q1', 'Q2','Q3','Q4'));
                        $smartphonesales_value 	= array(
                            array(
                                'name'=>'Million Units',
                                'data'=> array(336,330,353,403),
                            ),
                        );
                        $smartphonesales_value = json_encode($smartphonesales_value);
                        ?>
                        <div id="smartphonesales" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 285px; margin: 0 auto"></div>
                        <p>
                            The smart phones market reached a gigantic figure by selling 1.42 Billion smart devices in 2015. The first half of the year remained slow with sales figures standing at 336 million and 330 million in Q1 and Q2 respectively. The market saw a sudden elevation when it closed its third quarter at 353 million units. With the launch of new mobile devices by Apple – iPhone 6s and iPhone 6s Plus in the last week of Q3, the fans gained momentum and the sales of smart devices reached its peak. This was one of the major factors that contributed to the increase in the market share this year.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>VENDOR VENGEANCE</h3>
                        <p>
                            The last quarter of 2015 was merrier for Apple with the launch of new model and iPhone fans made the most of the holiday season. Though Samsung saw a dip in sales during the same period, it closed the year some points low at 30.9% which was 32.2% in January. Almost all the vendors saw a similar trend across 2015 where they lost a small portion of market share to other competitors. Only Huawei had a marginal increase in its market share and reached 2.4% from 1.6% at the beginning of the year.
                        </p>
                        <?php
                        $worldmarketshare_xaxis_title = 'Fig. 6 - Worldwide Market Share of Mobile Vendors (2015)';
                        $worldmarketshare_colors = json_encode(array('#14598c','#ff9e03','#984807','#8064a2','#31859c','#953735','#77933c'));
                        $worldmarketshare_years = json_encode(array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'));
                        $worldmarketshare_value = array(
                            array(
                                'name'=>'Samsung',
                                'data'=> array(32.2,32.0,32.1,32.3,32.2,31.6,31.4,31.7,32.5,32.6,31.8,30.9),
                            ),
                            array(
                                'name'=>'Apple',
                                'data'=> array(22.8,23.2,22.6,20.8,20.2,20.2,20.4,19.0,18.1,17.7,19.3,19.2),
                            ),
                            array(
                                'name'=>'Nokia',
                                'data'=> array(11.2,10.3,9.7,9.9,9.8,9.6,9.1,8.6,8.3,8.4,8.1,7.9),
                            ),
                            array(
                                'name'=>'LG',
                                'data'=> array(4.0,4.2,4.2,4.2,4.2,4.1,4.2,4.1,4.2,4.3,4.4,4.2),
                            ),
                            array(
                                'name'=>'Sony Erricson',
                                'data'=> array(3.1,3.1,3.1,3.2,3.1,3.0,2.8,2.7,2.7,2.7,2.7,2.6),
                            ),
                            array(
                                'name'=>'Huawei',
                                'data'=> array(1.6,1.7,1.7,1.8,1.8,1.9,1.9,2.1,2.2,2.2,2.3,2.4),
                            ),
                            array(
                                'name'=>'Others',
                                'data'=> array(25.1,25.6,26.6,28.0,28.7,29.7,30.1,31.7,32.0,32.1,31.5,32.7),
                            )
                        );
                        $worldmarketshare_value = json_encode($worldmarketshare_value);
                        ?>
                        <div id="worldmarketshare" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Talking about the top two vendors in the mobile category, again Apple and Samsung stand out. Samsung remained the mass favourite globally and emerged leader across all quarters in 2015. Though it saw a decrease in market share but nothing that should make the leader worried about. The image though is not great for Apple, its market share reduced considerably throughout the year. Though the new launches improved the overall sales of smart phones globally, it did not serve the self-purpose very well.
                        </p>
                        <?php
                        $worldmarketsharesa_xaxis_title = 'Fig. 7 - Worldwide  Mobile Market Share of Apple and Samsung (2015)';
                        $worldmarketsharesa_colors = json_encode(array('#14598c','#ff9e03'));
                        $worldmarketsharesa_years = json_encode(array('Q1','Q2','Q3','Q4'));
                        $worldmarketsharesa_value = array(
                            array(
                                'name'=>'Samsung',
                                'data'=> array(32.10,32.01,31.89,31.80),
                            ),
                            array(
                                'name'=>'Apple',
                                'data'=> array(22.84,20.40,19.18,18.70),
                            ),
                        );
                        $worldmarketsharesa_value = json_encode($worldmarketsharesa_value);
                        ?>
                        <div id="worldmarketsharesa" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Taking a look at the top mobile vendors, Huawei which was the only in the category to see a minor increase in its share by the year end comes at the third spot after Samsung and Apple respectively.
                        </p>
                        <?php
                        $vendorphonesales_xaxis_title = 'Fig.8 - Worldwide Vendor Smartphone Sales to Consumers (2015)';
                        $vendorphonesales_colors = json_encode(array('#14598c','#ff9e03','#984807','#8064a2'));
                        $vendorphonesales_years 	= json_encode(array('Samsung', 'Apple','Lenovo','Huawei','Other'));
                        $vendorphonesales_value 	= array(
                            array(
                                'name'=>'Q1',
                                'data'=> array(81,60,19,18,158),
                                'stack'=> 'Q1',
                            ),
                            array(
                                'name'=>'Q2',
                                'data'=> array(72,48,16,26,167),
                                'stack'=> 'Q2',
                            ),
                            array(
                                'name'=>'Q3',
                                'data'=> array(84,46,17,27,178),
                                'stack'=> 'Q3',
                            ),
                            array(
                                'name'=>'Q4',
                                'data'=> array(83,72,20,32,196),
                                'stack'=> 'Q4',
                            ),
                        );
                        $vendorphonesales_value = json_encode($vendorphonesales_value);
                        ?>
                        <div id="vendorphonesales" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 350px; margin: 0 auto"></div>
                        <p>
                            The Fig.8 indicates the quarter wise sales of smart phones to consumers highlighting the same trend that Samsung and Apple are the leaders in the mobile category.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>TABLET TUSSLE</h3>
                        <p>
                            In the tablet landscape, Apple and Samsung came out to be the major players. The tablet market saw a decrease of 10% in the number of devices sold in 2015 in comparison to 2014. Of all the major vendors only Huawei doubled its tablet market share. Lenovo stayed where it was last year maintaining a stable head in the competition. For all others, the year did not bring in any good news.
                        </p>
                        <?php
                        $shipmentbyvendor_xaxis_title = 'Fig.9 - Worldwide Unit Shipment by Vendor';
                        $shipmentbyvendor_colors = json_encode(array('#14598c','#ff9e03'));
                        $shipmentbyvendor_years 	= json_encode(array('Apple','Samsung','Lenovo','ASUS','Huawei','Other'));
                        $shipmentbyvendor_value 	= array(
                            array(
                                'name'=>'2015',
                                'data'=> array(49.6,33.4,11.2,7.1,6.5,99.1),
                                'stack'=> '2015',
                            ),
                            array(
                                'name'=>'2014',
                                'data'=> array(63.4,39.8,11.2,11.8,3,100.9),
                                'stack'=> '2014',
                            ),
                        );
                        $shipmentbyvendor_value = json_encode($shipmentbyvendor_value);
                        ?>
                        <div id="shipmentbyvendor" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 350px; margin: 0 auto"></div>
                        <p>
                            A look at the tablet vendors give a clear picture that the market is ruled by Apple and Samsung.  The gap between the two is far from lessening in the future. Apple is the king of the tablet landscape maintaining its lion’s share month after month.
                        </p>
                        <?php
                        $marketshareas_xaxis_title = 'Fig.10 - Tablet Market Share of Apple and Samsung';
                        $marketshareas_colors = json_encode(array('#14598c','#ff9e03'));
                        $marketshareas_years = json_encode(array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'));
                        $marketshareas_value = array(
                            array(
                                'name'=>'Apple',
                                'data'=> array(66.57,66.47,66.34,66.39,65.12,64.94,64.88,65.51,66.04,65.02,66.31,66.38),
                                'stack'=> 'Apple',
                            ),
                            array(
                                'name'=>'Samsung',
                                'data'=> array(15.72,15.96,16.06,15.90,16.10,15.97,16.05,16.44,16.93,17.46,16.58,16.33),
                                'stack'=> 'Samsung',
                            ),
                        );
                        $marketshareas_value = json_encode($marketshareas_value);
                        ?>
                        <div id="marketshareas" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Though, most of the market share of tablet industry is dominated by iOS variants; still the company makes some regular upgrades for the existing products. However, for companies that rely completely on Android based tablets the future looks shady. The usage of tablets will reduce drastically unless the service providers and vendors come out with something as good that is enough to replace either of the existing smart phones, phablets or laptops.
                        </p>
                        <?php
                        $tabletvendoermarketshare_xaxis_title = 'Fig.11 - Market Share of Tablet Vendors';
                        $tabletvendoermarketshare_colors = json_encode(array('#14598c','#ff9e03','#984807','#8064a2','#31859c','#953735'));
                        $tabletvendoermarketshare_years = json_encode(array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'));
                        $tabletvendoermarketshare_value = array(
                            array(
                                'name'=>'Amazon',
                                'data'=> array(2.86,2.70,2.79,2.79,2.68,2.73,2.75,2.63,2.16,1.67,1.64,1.60),
                            ),
                            array(
                                'name'=>'Asus',
                                'data'=> array(1.62,1.67,1.70,1.77,1.63,1.56,1.51,1.54,1.51,1.53,1.44,1.35),
                            ),
                            array(
                                'name'=>'Google',
                                'data'=> array(1.71,1.67,1.59,1.63,1.61,1.63,1.36,1.24,1.21,1.22,1.23,1.28),
                            ),
                            array(
                                'name'=>'Acer',
                                'data'=> array(1.10,1.08,1.11,1.14,1.09,1.05,1.01,1.00,0.98,0.99,0.91,0.86),
                            ),
                            array(
                                'name'=>'Microsoft',
                                'data'=> array(1.20,1.16,1.03,0.99,0.95,0.88,0.79,0.79,0.80,0.80,0.81,0.75),
                            ),
                            array(
                                'name'=>'Lenovo',
                                'data'=> array(0.49,0.47,0.47,0.47,0.45,0.43,0.41,0.41,0.40,0.40,0.38,0.37),
                            )
                        );
                        $tabletvendoermarketshare_value = json_encode($tabletvendoermarketshare_value);
                        ?>
                        <div id="tabletvendoermarketshare" class="padding-top border whitebg padding-bottom" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <p>
                            Other tablet vendors shown in Fig.11, especially Google and Asus have given each other a tough fight throughout the year to fight for the fourth slot in the tab market, not much far behind Amazon who enjoys the third spot. Though the struggle between them is tight, none of these including Samsung would be in the league to fight head to head with Apple. It is said to enjoy the monopoly for years to come.
                        </p>
                        <div id="worldcontainer text-center"><img class="border" src="{{ url('https://assets.goodfirms.co/images/android-vs-ios-market-2015-map.png') }}" /></div>
                        <div class="text-center"><p>Fig.12 - Market Share of Tablet Vendors (2015)</p></div>
                        <p>Fig.12 shows a global lookout of the tab vendors across geographies. In North America and Australia though Samsung is the biggest competition to Apple tablets, still its market share is less than 10% in both the geographies. A long journey awaits Samsung to reach the peak in these areas. In Europe, Asia and South America, Apple remains the leader but it’s not far for Samsung to give it a neck to neck competition for the top slot. The situation in Africa is worth noticing – the first half of the year was dominated by Apple with a market share above 43% but in the latter half fell below 40% surrendering the top slot to Samsung.
                        </p>
                    </div>
                    <div class="padding-top">
                        <h3>KEY FINDINGS</h3>
                        <ol class="padding-top">
                            <li>
                                Android playfield is dominated by Samsung both for mobiles and tablets. Other players in the landscape have a long way to go before then enjoy laurels similar to Samsung.
                            </li>
                            <li>
                                2015 proved to be good year in terms of numbers. The year ended with a total sales of 1.42 billion smart phones, 14.3% higher than 2014.
                            </li>
                            <li>
                                The mobile phone market share of Apple has reduced drastically. It bore a loss of 4% over the period of 12 months.
                            </li>
                            <li>
                                The year on year decrease in the sale of the tablets calls out for some new innovations. Though Apple leads the industry but saw more than 20% year-over-year decline in tablet shipments.
                            </li>
                        </ol>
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
            /* Geographical Stacked Starts */
            $('#geographical').highcharts({
                credits: {
                    enabled: false
                },
                chart: {
                    type: 'bar'
                },
                title: {
                    text: ''
                },
                colors: <?php echo $geographical_colors ?>,
                xAxis: {
                    categories: <?php echo $geographical_categories; ?>,
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: '<?php echo $geographical_xaxis_title ?>'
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
                series: <?php echo $geographical_value ?>
            });
            /* Geographical Stacked Ends */

            /* worldmarketsharesa Line Chart Starts */
            $('#worldmarketsharesa').highcharts({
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
                colors: <?php echo $worldmarketsharesa_colors ?>,
                xAxis: {
                    categories: <?php echo $worldmarketsharesa_years ?>,
                    title: {
                        text: '<?php echo $worldmarketsharesa_xaxis_title ?>'
                    },
                },
                yAxis: {
                    title:{
                        text:''
                    }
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
                series: <?php echo $worldmarketsharesa_value ?>
            });
            /* worldmarketsharesa Line Chart Ends */

            /* worldmarketshare Line Chart Starts */
            $('#worldmarketshare').highcharts({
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
                colors: <?php echo $worldmarketshare_colors ?>,
                xAxis: {
                    categories: <?php echo $worldmarketshare_years ?>,
                    title: {
                        text: '<?php echo $worldmarketshare_xaxis_title ?>'
                    },
                },
                yAxis: {
                    title:{
                        text:''
                    }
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
                series: <?php echo $worldmarketshare_value ?>
            });
            /* worldmarketshare Line Chart Ends */

            /* tabletvendoermarketshare Line Chart Starts */
            $('#tabletvendoermarketshare').highcharts({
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
                colors: <?php echo $tabletvendoermarketshare_colors ?>,
                xAxis: {
                    categories: <?php echo $tabletvendoermarketshare_years ?>,
                    title: {
                        text: '<?php echo $tabletvendoermarketshare_xaxis_title ?>'
                    },
                },
                yAxis: {
                    title:{
                        text:''
                    }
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
                series: <?php echo $tabletvendoermarketshare_value ?>
            });
            /* tabletvendoermarketshare Line Chart Ends */

            /* iOSglobalsales Line Chart Starts */
            $('#iOSglobalsales').highcharts({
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
                colors: <?php echo $iOSglobalsales_colors ?>,
                xAxis: {
                    categories: <?php echo $iOSglobalsales_years ?>,
                    title: {
                        text: '<?php echo $iOSglobalsales_xaxis_title ?>'
                    },
                },
                yAxis: {
                    title:{
                        text:'Sales in %'
                    }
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
                series: <?php echo $iOSglobalsales_value ?>
            });
            /* iOSglobalsales Line Chart Ends */
            /* iOSglobalsales Line Chart Starts */
            $('#androidglobalsales').highcharts({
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
                colors: <?php echo $androidglobalsales_colors ?>,
                xAxis: {
                    categories: <?php echo $androidglobalsales_years ?>,
                    title: {
                        text: '<?php echo $androidglobalsales_xaxis_title ?>'
                    },
                },
                yAxis: {
                    title:{
                        text:'Sales in %'
                    }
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
                series: <?php echo $androidglobalsales_value ?>
            });
            /* androidglobalsales Line Chart Ends */
            /* avgsellprice Chart Starts */
            $('#avgsellprice').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $avgsellprice_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $avgsellprice_years ?>,
                    title: {
                        text: '<?php echo $avgsellprice_xaxis_title ?>'
                    }

                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: ''
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': <b>US$ ' + this.y+ '</b>' ;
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
                series: <?php echo $avgsellprice_value; ?>
            });
            /* avgsellprice Chart Ends */

            /* vendorphonesales Chart Starts */
            $('#vendorphonesales').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $vendorphonesales_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $vendorphonesales_years ?>,
                    title: {
                        text: '<?php echo $vendorphonesales_xaxis_title ?>'
                    }

                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '# of SmartPhones Sold (in Million Units)'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            this.series.name + ': <b> ' + this.y+ '</b> Million Units' ;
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
                series: <?php echo $vendorphonesales_value; ?>
            });
            /* vendorphonesales Chart Ends */

            /* smartphonesales Chart Starts */
            $('#smartphonesales').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $smartphonesales_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $smartphonesales_years ?>,
                    title: {
                        text: '<?php echo $smartphonesales_xaxis_title ?>'
                    }

                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: ''
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.x + '</b><br/>' +
                            '<b>' + this.y+ '</b> '+this.series.name ;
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
                series: <?php echo $smartphonesales_value; ?>
            });
            /* smartphonesales Chart Ends */


            /* shipmentbyvendor Chart Starts */
            $('#shipmentbyvendor').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $shipmentbyvendor_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $shipmentbyvendor_years ?>,
                    title: {
                        text: '<?php echo $shipmentbyvendor_xaxis_title ?>'
                    }

                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: '(in Million)'
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.series.name + '</b><br/>'
                            + '<b>' + this.y+ '</b> Million Units' ;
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
                series: <?php echo $shipmentbyvendor_value; ?>
            });
            /* shipmentbyvendor Chart Ends */

            /* marketshareas Chart Starts */
            $('#marketshareas').highcharts({
                credits: {
                    enabled: false
                },
                colors: <?php echo $marketshareas_colors ?>,
                chart: {
                    type: 'column'
                },

                title: {
                    text: ''
                },

                xAxis: {
                    categories:  <?php echo $marketshareas_years ?>,
                    title: {
                        text: '<?php echo $marketshareas_xaxis_title ?>'
                    }

                },

                yAxis: {
                    allowDecimals: false,
                    min: 0,
                    title: {
                        text: ''
                    }
                },

                tooltip: {
                    formatter: function () {
                        return '<b>' + this.series.name + '</b><br/>'
                            + '<b>' + this.y+ '%</b>' ;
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
                series: <?php echo $marketshareas_value; ?>
            });
            /* marketshareas Chart Ends */





        });
    </script>
@endsection
