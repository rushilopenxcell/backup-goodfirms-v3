<?php
return [
    1 => [
        'name' => 'Mobile App Development',
        'sections' => [
            'Platforms' => [
                'iPhone App Development' => url('directory/platform/app-development/iphone'),
                'Android App Development' => url('directory/platform/app-development/android'),
                'iPad App Development' => url('directory/platform/app-development/ipad'),
                'Flutter App Development' => url('directory/frameworks/app-development/flutter'),
                'Hybrid App Development' => url('directory/platform/app-development/hybrid'),
                'React Native App Development' => url('directory/frameworks/app-development/react-native'),
                'Ionic App Development' => url('directory/frameworks/app-development/ionic'),
                'Xamarin App Development' => url('directory/frameworks/app-development/xamarin'),
                'Wearable App Development' => url('directory/platform/app-development/wearable'),
                'Explore all' => route('serviceDirectory') . '#app-development&platforms'
            ],
            'Countries' => [
                'United States' => url('directory/country/app-development/us'),
                'India' => url('directory/country/app-development/in'),
                'United Kingdom' => url('directory/country/app-development/gb'),
                'Australia' => url('directory/country/app-development/au'),
                'Canada' => url('directory/country/app-development/ca'),
                'UAE' => url('directory/country/app-development/ae'),
                'Singapore' => url('directory/country/app-development/singapore'),
                'Germany' => url('directory/country/app-development/de'),
                'Saudi Arabia' => url('directory/country/app-development/saudi-arabia'),
                'Explore all' => route('serviceDirectory') . '#app-development&countries'
            ],
            'States' => [
                'New York' => url('directory/state/app-development/new-york'),
                'California' => url('directory/state/app-development/california'),
                'Texas' => url('directory/state/app-development/texas'),
                'Florida' => url('directory/state/app-development/florida'),
                'Ohio' => url('directory/state/app-development/ohio'),
                'Washington' => url('directory/state/app-development/washington'),
                'Michigan' => url('directory/state/app-development/michigan'),
                'North Carolina' => url('directory/state/app-development/north-carolina'),
                'Illinois' => url('directory/state/app-development/illinois'),
                'Explore all' => route('serviceDirectory') . '#app-development&states'
            ],
            'Cities' => [
                'Los Angeles' => url('directory/city/app-development/los-angeles'),
                'San Francisco' => url('directory/city/app-development/san-francisco'),
                'Atlanta' => url('directory/city/app-development/atlanta'),
                'Chicago' => url('directory/city/app-development/chicago'),
                'Bangalore' => url('directory/city/app-development/bangalore'),
                'Seattle' => url('directory/city/app-development/seattle'),
                'Toronto' => url('directory/city/app-development/toronto'),
                'Sydney' => url('directory/city/app-development/sydney'),
                'Melbourne' => url('directory/city/app-development/melbourne'),
                'Explore all' => route('serviceDirectory') . '#app-development&cities'
            ],
            'Industries' => [
                'Startups' => url('app-development/startups'),
                'Education' => url('app-development/education'),
                'Financial' => url('app-development/financial'),
                'Healthcare' => url('app-development/healthcare-medical'),
                'E-commerce' => url('app-development/ecommerce'),
                'Enterprise' => url('app-development/enterprise'),
                'Real Estate' => url('app-development/real-estate'),
                'Travel' => url('app-development/travel-lifestyle'),
                'Business Intelligence' => url('app-development/business-intelligence'),
                'Explore all' => route('serviceDirectory') . '#app-development&industries'
            ]
        ]
    ],
    2 => [
        'name' => 'Web Development',
        'sections' => [
            'CMS' => [
                'WordPress Development' => url('companies/web-development-agency/wordpress'),
                'Drupal Development' => url('companies/web-development-agency/drupal'),
                'Joomla Development' => url('companies/web-development-agency/joomla'),
                'Sitecore Development' => url('companies/web-development-agency/sitecore'),
                'Explore all' => route('serviceDirectory') . '#top-website-development-companies&cms'
            ],
            'Countries' => [
                'United States' => url('companies/web-development-agency/us'),
                'India' => url('companies/web-development-agency/in'),
                'United Kingdom' => url('companies/web-development-agency/gb'),
                'Australia' => url('companies/web-development-agency/au'),
                'Canada' => url('companies/web-development-agency/ca'),
                'UAE' => url('companies/web-development-agency/ae'),
                'Germany' => url('companies/web-development-agency/de'),
                'Saudi Arabia' => url('companies/web-development-agency/saudi-arabia'),
                'Egypt' => url('companies/web-development-agency/egypt'),
                'Explore all' => route('serviceDirectory') . '#top-website-development-companies&countries'
            ],
            'States' => [
                'New York' => url('companies/web-development-agency/new-york'),
                'California' => url('companies/web-development-agency/california'),
                'New Jersey' => url('companies/web-development-agency/new-jersey'),
                'Pennsylvania' => url('companies/web-development-agency/pennsylvania'),
                'Florida' => url('companies/web-development-agency/florida'),
                'Texas' => url('companies/web-development-agency/texas'),
                'Virginia' => url('companies/web-development-agency/virginia'),
                'Ohio' => url('companies/web-development-agency/ohio'),
                'Washington' => url('companies/web-development-agency/washington'),
                'Explore all' => route('serviceDirectory') . '#top-website-development-companies&states'
            ],
            'Cities' => [
                'Chicago' => url('companies/web-development-agency/chicago'),
                'Los Angeles' => url('companies/web-development-agency/los-angeles'),
                'Atlanta' => url('companies/web-development-agency/atlanta'),
                'San Francisco' => url('companies/web-development-agency/san-francisco'),
                'Bangalore' => url('companies/web-development-agency/bangalore'),
                'London' => url('companies/web-development-agency/london'),
                'Vancouver' => url('companies/web-development-agency/vancouver'),
                'Toronto' => url('companies/web-development-agency/toronto'),
                'Melbourne' => url('companies/web-development-agency/melbourne'),
                'Explore all' => route('serviceDirectory') . '#top-website-development-companies&cities'
            ],
            'Industries' => [
                'Real Estate' => url('companies/web-development-agency/real-estate'),
                'Healthcare' => url('companies/web-development-agency/healthcare'),
                'Explore all' => route('serviceDirectory') . '#top-website-development-companies&industries'
            ]
        ]
    ],
    3 => [
        'name' => 'Custom Software Development',
        'sections' => [
            'Languages' => [
                'Java Development' => url('directory/languages/top-software-development-companies/java'),
                'PHP Development' => url('directory/languages/top-software-development-companies/php'),
                'Python Development' => url('directory/languages/top-software-development-companies/python'),
                'C# Development' => url('directory/languages/top-software-development-companies/c-sharp'),
                'ReactJS Development' => url('directory/languages/top-software-development-companies/reactjs'),
                'NodeJS Development' => url('directory/languages/top-software-development-companies/node-js'),
                'AngularJS Development' => url('directory/languages/top-software-development-companies/angularjs'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&languages'
            ],
            'Frameworks' => [
                '.NET Development' => url('directory/frameworks/top-software-development-companies/net'),
                'CakePHP Development' => url('directory/frameworks/top-software-development-companies/cakephp'),
                'Laravel Development' => url('directory/frameworks/top-software-development-companies/laravel'),
                'Ruby On Rails Development' => url('directory/frameworks/top-software-development-companies/ruby-on-rails'),
                'Codeigniter Development' => url('directory/frameworks/top-software-development-companies/codeigniter'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&frameworks'
            ],
            'Countries' => [
                'United States' => url('directory/country/top-software-development-companies/us'),
                'India' => url('directory/country/top-software-development-companies/in'),
                'United Kingdom' => url('directory/country/top-software-development-companies/gb'),
                'Canada' => url('directory/country/top-software-development-companies/ca'),
                'Australia' => url('directory/country/top-software-development-companies/au'),
                'UAE' => url('directory/country/top-software-development-companies/ae'),
                'Egypt' => url('directory/country/top-software-development-companies/egypt'),
                'Germany' => url('directory/country/top-software-development-companies/de'),
                'South Africa' => url('directory/country/top-software-development-companies/south-africa'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&countries'
            ],
            'States' => [
                'New York' => url('directory/state/top-software-development-companies/new-york'),
                'California' => url('directory/state/top-software-development-companies/california'),
                'Texas' => url('directory/state/top-software-development-companies/texas'),
                'New Jersey' => url('directory/state/top-software-development-companies/new-jersey'),
                'Florida' => url('directory/state/top-software-development-companies/florida'),
                'Virginia' => url('directory/state/top-software-development-companies/virginia'),
                'Massachusetts' => url('directory/state/top-software-development-companies/massachusetts'),
                'Georgia' => url('directory/state/top-software-development-companies/georgia'),
                'Ohio' => url('directory/state/top-software-development-companies/ohio'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&states'
            ],
            'Cities' => [
                'Chicago' => url('directory/city/top-software-development-companies/chicago'),
                'San Francisco' => url('directory/city/top-software-development-companies/san-francisco'),
                'Austin' => url('directory/city/top-software-development-companies/austin'),
                'Los Angeles' => url('directory/city/top-software-development-companies/los-angeles'),
                'Ahmedabad' => url('directory/city/top-software-development-companies/ahmedabad'),
                'Toronto' => url('directory/city/top-software-development-companies/toronto'),
                'Bangalore' => url('directory/city/top-software-development-companies/bangalore'),
                'London' => url('directory/city/top-software-development-companies/london'),
                'Sydney' => url('directory/city/top-software-development-companies/sydney'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&cities'
            ],
            'Industries' => [
                'Manufacturing' => url('top-software-development-companies/manufacturing'),
                'Real Estate' => url('top-software-development-companies/real-estate'),
                'Healthcare' => url('top-software-development-companies/healthcare'),
                'Supply Chain' => url('top-software-development-companies/supply-chain'),
                'Automotive' => url('top-software-development-companies/automotive'),
                'Hospitality' => url('top-software-development-companies/hospitality'),
                'Banking' => url('top-software-development-companies/banking'),
                'Explore all' => route('serviceDirectory') . '#top-software-development-companies&industries'
            ]
        ]
    ],
    5 => [
        'name' => 'Design',
        'sections' => [
            'Services' => [
                'Graphic Design' => url('directory/services/top-web-design-companies/graphic'),
                'UX Design' => url('directory/services/top-web-design-companies/user-experience'),
                'Product Design' => url('directory/services/top-web-design-companies/product'),
                'Logo Design' => url('directory/services/top-web-design-companies/logo'),
                'Digital Design' => url('directory/services/top-web-design-companies/digital'),
                'Illustrators' => url('directory/services/top-web-design-companies/illustration'),
                'Packaging Design' => url('directory/services/top-web-design-companies/packaging'),
                'Print Design' => url('directory/services/top-web-design-companies/print'),
                'Explore all' => route('serviceDirectory') . '#top-web-design-companies&services'
            ],
            'Countries' => [
                'United States' => url('directory/country/top-web-design-companies/us'),
                'India' => url('directory/country/top-web-design-companies/in'),
                'Australia' => url('directory/country/top-web-design-companies/au'),
                'United Kingdom' => url('directory/country/top-web-design-companies/gb'),
                'Canada' => url('directory/country/top-web-design-companies/ca'),
                'Germany' => url('directory/country/top-web-design-companies/de'),
                'UAE' => url('directory/country/top-web-design-companies/ae'),
                'Netherlands' => url('directory/country/top-web-design-companies/netherlands'),
                'South Africa' => url('directory/country/top-web-design-companies/south-africa'),
                'Explore all' => route('serviceDirectory') . '#top-web-design-companies&countries'
            ],
            'States' => [
                'New York' => url('directory/state/top-web-design-companies/new-york'),
                'California' => url('directory/state/top-web-design-companies/california'),
                'Texas' => url('directory/state/top-web-design-companies/texas'),
                'Virginia' => url('directory/state/top-web-design-companies/virginia'),
                'New Jersey' => url('directory/state/top-web-design-companies/new-jersey'),
                'Michigan' => url('directory/state/top-web-design-companies/michigan'),
                'Pennsylvania' => url('directory/state/top-web-design-companies/pennsylvania'),
                'Florida' => url('directory/state/top-web-design-companies/florida'),
                'Ohio' => url('directory/state/top-web-design-companies/ohio'),
                'Explore all' => route('serviceDirectory') . '#top-web-design-companies&states'
            ],
            'Cities' => [
                'San Francisco' => url('directory/city/top-web-design-companies/san-francisco'),
                'Atlanta' => url('directory/city/top-web-design-companies/atlanta'),
                'Seattle' => url('directory/city/top-web-design-companies/seattle'),
                'Chicago' => url('directory/city/top-web-design-companies/chicago'),
                'Hyderabad' => url('directory/city/top-web-design-companies/hyderabad'),
                'Mumbai' => url('directory/city/top-web-design-companies/mumbai'),
                'Sydney' => url('directory/city/top-web-design-companies/sydney'),
                'Toronto' => url('directory/city/top-web-design-companies/toronto'),
                'Leeds' => url('directory/city/top-web-design-companies/leeds'),
                'Explore all' => route('serviceDirectory') . '#top-web-design-companies&cities'
            ],
            'Industries' => [
                'Healthcare' => url('top-web-design-companies/healthcare'),
                'Real Estate' => url('top-web-design-companies/real-estate'),
                'Automotive' => url('top-web-design-companies/automotive'),
                'Manufacturing' => url('top-web-design-companies/manufacturing'),
                'Explore all' => url('#top-web-design-companies&industries')
            ]
        ]
    ],
    6 => [
        'name' => 'E-Commerce Development',
        'sections' => [
            'Platforms' => [
                'Magento Development' => url('ecommerce-development-companies/magento'),
                'Shopify Development' => url('ecommerce-development-companies/shopify'),
                'WooCommerce Development' => url('ecommerce-development-companies/woocommerce'),
                'BigCommerce Development' => url('ecommerce-development-companies/bigcommerce'),
                'Explore all' => route('serviceDirectory') . '#ecommerce-development-companies&platforms'
            ],
            'Countries' => [
                'United States' => url('ecommerce-development-companies/us'),
                'India' => url('ecommerce-development-companies/in'),
                'United Kingdom' => url('ecommerce-development-companies/gb'),
                'Australia' => url('ecommerce-development-companies/au'),
                'Canada' => url('ecommerce-development-companies/ca'),
                'UAE' => url('ecommerce-development-companies/ae'),
                'Saudi Arabia' => url('ecommerce-development-companies/saudi-arabia'),
                'France' => url('ecommerce-development-companies/fr'),
                'Egypt' => url('ecommerce-development-companies/egypt'),
                'Explore all' => route('serviceDirectory') . '#ecommerce-development-companies&countries'
            ],
            'States' => [
                'New Jersey' => url('ecommerce-development-companies/new-jersey'),
                'California' => url('ecommerce-development-companies/california'),
                'Ohio' => url('ecommerce-development-companies/ohio'),
                'Florida' => url('ecommerce-development-companies/florida'),
                'New York' => url('ecommerce-development-companies/new-york'),
                'Nevada' => url('ecommerce-development-companies/nevada'),
                'Georgia' => url('ecommerce-development-companies/georgia'),
                'Texas' => url('ecommerce-development-companies/texas'),
                'Michigan' => url('ecommerce-development-companies/michigan'),
                'Explore all' => route('serviceDirectory') . '#ecommerce-development-companies&states'
            ],
            'Cities' => [
                'San Francisco' => url('ecommerce-development-companies/san-francisco'),
                'Chicago' => url('ecommerce-development-companies/chicago'),
                'Seattle' => url('ecommerce-development-companies/seattle'),
                'Boston' => url('ecommerce-development-companies/boston'),
                'Bangalore' => url('ecommerce-development-companies/bangalore'),
                'Pune' => url('ecommerce-development-companies/pune'),
                'Dubai' => url('ecommerce-development-companies/dubai'),
                'Manchester' => url('ecommerce-development-companies/manchester'),
                'Toronto' => url('ecommerce-development-companies/toronto'),
                'Explore all' => route('serviceDirectory') . '#ecommerce-development-companies&cities'
            ]
        ]
    ],
    7 => [
        'name' => 'Software Testing',
        'sections' => [
            'Services' => [
                'QA' => url('software-testing-companies/qa'),
                'AB Testing' => url('software-testing-companies/ab'),
                'Acceptance' => url('software-testing-companies/acceptance'),
                'Beta' => url('software-testing-companies/beta'),
                'Integration' => url('software-testing-companies/integration'),
                'Manual' => url('software-testing-companies/manual'),
                'Unit' => url('software-testing-companies/unit'),
                'Security' => url('software-testing-companies/application-security'),
                'Stress' => url('software-testing-companies/stress'),
                'Explore all' => route('serviceDirectory') . '#software-testing-companies'
            ],
            'Countries' => [
                'United States' => url('software-testing-companies/usa'),
                'India' => url('software-testing-companies/india'),
                'United Kingdom' => url('software-testing-companies/uk'),
                'Germany' => url('software-testing-companies/germany'),
                'Australia' => url('software-testing-companies/australia'),
                'Canada' => url('software-testing-companies/canada'),
                'South Africa' => url('software-testing-companies/south-africa'),
                'Netherlands' => url('software-testing-companies/netherlands'),
                'UAE' => url('software-testing-companies/uae'),
                'Explore all' => route('serviceDirectory') . '#software-testing-companies&countries'
            ],
            'States' => [
                'California' => url('software-testing-companies/california'),
                'New York' => url('software-testing-companies/new-york'),
                'Texas' => url('software-testing-companies/texas'),
                'Florida' => url('software-testing-companies/florida'),
                'New Jersey' => url('software-testing-companies/new-jersey'),
                'Illinois' => url('software-testing-companies/illinois'),
                'Washington' => url('software-testing-companies/washington'),
                'Pennsylvania' => url('software-testing-companies/pennsylvania'),
                'Georgia' => url('software-testing-companies/georgia'),
                'Explore all' => route('serviceDirectory') . '#software-testing-companies&states'
            ],
            'Cities' => [
                'San Francisco' => url('software-testing-companies/san-francisco'),
                'Seattle' => url('software-testing-companies/seattle'),
                'Denver' => url('software-testing-companies/denver'),
                'London' => url('software-testing-companies/london'),
                'Dubai' => url('software-testing-companies/dubai'),
                'Melbourne' => url('software-testing-companies/melbourne'),
                'Bangalore' => url('software-testing-companies/bangalore'),
                'Pune' => url('software-testing-companies/pune'),
                'Toronto' => url('software-testing-companies/toronto'),
                'Explore all' => route('serviceDirectory') . '#software-testing-companies&cities'
            ]
        ]
    ],
    10 => [
        'name' => 'IT Services',
        'sections' => [
            'Services' => [
                'Cyber Security' => url('it-services/cyber-security'),
                'Data Recovery' => url('it-services/data-recovery'),
                'Database Administration' => url('it-services/database-administration'),
                'IT Consulting' => url('it-services/it-consulting'),
                'Outsourcing' => url('it-services/outsourcing-companies'),
                'Staff Augmentation' => url('it-services/staff-augmentation'),
                'System Administration' => url('it-services/system-administration'),
                'VoIP' => url('it-services/voip'),
                'IT & Networking' => url('it-services/it-networking-companies'),
                'Explore all' => route('serviceDirectory') . '#it-services&services'
            ],
            'Countries' => [
                'United States' => url('it-services/usa'),
                'India' => url('it-services/india'),
                'United Kingdom' => url('it-services/uk'),
                'Canada' => url('it-services/canada'),
                'Australia' => url('it-services/australia'),
                'UAE' => url('it-services/uae'),
                'Poland' => url('it-services/poland'),
                'Philippines' => url('it-services/philippines'),
                'Ukraine' => url('it-services/ukraine'),
                'Explore all' => route('serviceDirectory') . '#it-services&countries'
            ],
            'States' => [
                'California' => url('it-services/california'),
                'New York' => url('it-services/new-york'),
                'New Jersey' => url('it-services/new-jersey'),
                'Texas' => url('it-services/texas'),
                'Virginia' => url('it-services/virginia'),
                'Washington' => url('it-services/washington'),
                'Ohio' => url('it-services/ohio'),
                'Explore all' => route('serviceDirectory') . '#it-services&states'
            ],
            'Cities' => [
                'London' => url('it-services/london'),
                'Toronto' => url('it-services/toronto'),
                'Adelaide' => url('it-services/adelaide'),
                'Bangalore' => url('it-services/bangalore'),
                'Dubai' => url('it-services/dubai'),
                'San Francisco' => url('it-services/san-francisco'),
                'Atlanta' => url('it-services/atlanta'),
                'Los Angeles' => url('it-services/los-angeles'),
                'Seattle' => url('it-services/seattle'),
                'Explore all' => route('serviceDirectory') . '#it-services&cities'
            ],
            'Industries' => [
                'Banking' => url('it-services/banking'),
                'Healthcare' => url('it-services/healthcare'),
                'Accounting' => url('it-services/accounting'),
                'Insurance' => url('it-services/insurance'),
                'Retail' => url('it-services/retail'),
                'Startups' => url('it-services/startups'),
                'Hospitality' => url('it-services/hospitality'),
                'Explore all' => route('serviceDirectory') . '#it-services&industries'
            ]
        ]
    ],
    11 => [
        'name' => 'Big Data Companies',
        'sections' => [
            'Services' => [
                'Data Mining' => url('big-data-analytics/data-mining'),
                'Data Visualization' => url('big-data-analytics/data-visualization'),
                'Data Analytics' => url('big-data-analytics/data-analytics'),
                'Data Science' => url('big-data-analytics/data-science'),
                'Data Warehousing' => url('big-data-analytics/data-warehousing'),
                'Predictive Analytics' => url('big-data-analytics/predictive-analytics'),
                'Text Analytics' => url('big-data-analytics/text-analytics'),
                'Explore all' => route('serviceDirectory') . '#big-data-analytics&services'
            ],
            'Countries' => [
                'United States' => url('big-data-analytics/usa'),
                'India' => url('big-data-analytics/india'),
                'United Kingdom' => url('big-data-analytics/uk'),
                'Canada' => url('big-data-analytics/canada'),
                'Australia' => url('big-data-analytics/australia'),
                'UAE' => url('big-data-analytics/uae'),
                'Poland' => url('big-data-analytics/poland'),
                'Germany' => url('big-data-analytics/germany'),
                'Ukraine' => url('big-data-analytics/ukraine'),
                'Explore all' => route('serviceDirectory') . '#big-data-analytics&countries'
            ],
            'States' => [
                'California' => url('big-data-analytics/california'),
                'New York' => url('big-data-analytics/new-york'),
                'New Jersey' => url('big-data-analytics/new-jersey'),
                'Texas' => url('big-data-analytics/texas'),
                'Virginia' => url('big-data-analytics/virginia'),
                'Washington' => url('big-data-analytics/washington'),
                'Ohio' => url('big-data-analytics/ohio'),
                'Explore all' => route('serviceDirectory') . '#big-data-analytics&states'
            ],
            'Cities' => [
                'London' => url('big-data-analytics/london'),
                'Toronto' => url('big-data-analytics/toronto'),
                'Adelaide' => url('big-data-analytics/adelaide'),
                'Bangalore' => url('big-data-analytics/bangalore'),
                'Dubai' => url('big-data-analytics/dubai'),
                'San Francisco' => url('big-data-analytics/san-francisco'),
                'Atlanta' => url('big-data-analytics/atlanta'),
                'Los Angeles' => url('big-data-analytics/los-angeles'),
                'Washington DC' => url('big-data-analytics/washington-dc'),
                'Explore all' => route('serviceDirectory') . '#big-data-analytics&cities'
            ]
        ]
    ],
    12 => [
        'name' => 'Cloud Computing Services',
        'sections' => [
            'Services' => [
                'Cloud Security' => url('cloud-computing-companies/security'),
                'Hybrid Cloud' => url('cloud-computing-companies/hybrid'),
                'IaaS (Infrastructure as a Service)' => url('cloud-computing-companies/iaas'),
                'PaaS (Platform as a Service)' => url('cloud-computing-companies/paas'),
                'Private Cloud' => url('cloud-computing-companies/private'),
                'Public Cloud' => url('cloud-computing-companies/public'),
                'SaaS (Software as a Service)' => url('cloud-computing-companies/saas'),
                'Explore all' => route('serviceDirectory') . '#cloud-computing-companies&services'
            ],
            'Countries' => [
                'United States' => url('cloud-computing-companies/usa'),
                'India' => url('cloud-computing-companies/india'),
                'United Kingdom' => url('cloud-computing-companies/uk'),
                'Canada' => url('cloud-computing-companies/canada'),
                'Australia' => url('cloud-computing-companies/australia'),
                'UAE' => url('cloud-computing-companies/uae'),
                'Germany' => url('cloud-computing-companies/germany'),
                'Singapore' => url('cloud-computing-companies/singapore'),
                'Philippines' => url('cloud-computing-companies/philippines'),
                'Explore all' => route('serviceDirectory') . '#cloud-computing-companies&countries'
            ],
            'States' => [
                'California' => url('cloud-computing-companies/california'),
                'New York' => url('cloud-computing-companies/new-york'),
                'New Jersey' => url('cloud-computing-companies/new-jersey'),
                'Texas' => url('cloud-computing-companies/texas'),
                'Virginia' => url('cloud-computing-companies/virginia'),
                'Washington' => url('cloud-computing-companies/washington'),
                'Ohio' => url('cloud-computing-companies/ohio'),
                'Explore all' => route('serviceDirectory') . '#cloud-computing-companies&states'
            ],
            'Cities' => [
                'London' => url('cloud-computing-companies/london'),
                'Toronto' => url('cloud-computing-companies/toronto'),
                'Adelaide' => url('cloud-computing-companies/adelaide'),
                'Bangalore' => url('cloud-computing-companies/bangalore'),
                'Dubai' => url('cloud-computing-companies/dubai'),
                'San Francisco' => url('cloud-computing-companies/san-francisco'),
                'Atlanta' => url('cloud-computing-companies/atlanta'),
                'Los Angeles' => url('cloud-computing-companies/los-angeles'),
                'Washington DC' => url('cloud-computing-companies/washington-dc'),
                'Explore all' => route('serviceDirectory') . '#cloud-computing-companies&cities'
            ]
        ]
    ],
    13 => [
        'name' => 'Digital Marketing',
        'sections' => [
            'Services' => [
                'SEO Agencies' => url('seo-agencies'),
                'Content Marketing' => url('directory/marketing-services/top-digital-marketing-companies/content-marketing'),
                'PPC Agencies' => url('directory/marketing-services/top-digital-marketing-companies/advertising-ppc'),
                'Inbound Marketing' => url('directory/marketing-services/top-digital-marketing-companies/inbound-marketing'),
                'Influencer Marketing' => url('directory/marketing-services/top-digital-marketing-companies/influencer'),
                'Email Marketing' => url('directory/marketing-services/top-digital-marketing-companies/email-marketing'),
                'Affiliate Marketing' => url('directory/marketing-services/top-digital-marketing-companies/affiliate-marketing'),
                'Event Marketing' => url('directory/marketing-services/top-digital-marketing-companies/event-marketing'),
                'Social Media Marketing' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'Countries' => [
                'United States' => url('directory/country/top-digital-marketing-companies/us'),
                'India' => url('directory/country/top-digital-marketing-companies/in'),
                'United Kingdom' => url('directory/country/top-digital-marketing-companies/gb'),
                'Canada' => url('directory/country/top-digital-marketing-companies/ca'),
                'Australia' => url('directory/country/top-digital-marketing-companies/au'),
                'UAE' => url('directory/country/top-digital-marketing-companies/ae'),
                'Germany' => url('directory/country/top-digital-marketing-companies/de'),
                'New Zealand' => url('directory/country/top-digital-marketing-companies/new-zealand'),
                'Ukraine' => url('directory/country/top-digital-marketing-companies/ua'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&countries'
            ],
            'States' => [
                'California' => url('directory/state/top-digital-marketing-companies/california'),
                'New York' => url('directory/state/top-digital-marketing-companies/new-york'),
                'New Jersey' => url('directory/state/top-digital-marketing-companies/new-jersey'),
                'Texas' => url('directory/state/top-digital-marketing-companies/texas'),
                'Virginia' => url('directory/state/top-digital-marketing-companies/virginia'),
                'Washington' => url('directory/state/top-digital-marketing-companies/washington'),
                'Ohio' => url('directory/state/top-digital-marketing-companies/ohio'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&states'
            ],
            'Cities' => [
                'London' => url('directory/city/top-digital-marketing-companies/london'),
                'Toronto' => url('directory/city/top-digital-marketing-companies/toronto'),
                'Adelaide' => url('directory/city/top-digital-marketing-companies/adelaide'),
                'Bangalore' => url('directory/city/top-digital-marketing-companies/bangalore'),
                'Mumbai' => url('directory/city/top-digital-marketing-companies/mumbai'),
                'San Francisco' => url('directory/city/top-digital-marketing-companies/san-francisco'),
                'Chicago' => url('directory/city/top-digital-marketing-companies/chicago'),
                'Los Angeles' => url('directory/city/top-digital-marketing-companies/los-angeles'),
                'Seattle' => url('directory/city/top-digital-marketing-companies/seattle'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&cities'
            ],
            'Industries' => [
                'Automotive' => url('digital-marketing-companies/automotive'),
                'E-commerce' => url('digital-marketing-companies/ecommerce'),
                'Law Firms' => url('digital-marketing-companies/law-firms'),
                'Travel & Tourism' => url('digital-marketing-companies/travel-tourism'),
                'Healthcare' => url('digital-marketing-companies/healthcare'),
                'Real Estate' => url('digital-marketing-companies/real-estate'),
                'Retail' => url('digital-marketing-companies/retail'),
                'Fashion' => url('digital-marketing-companies/fashion'),
                'Food' => url('digital-marketing-companies/food'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&industries'
            ]
        ]
    ],
    17 => [
        'name' => 'Bot Development',
        'sections' => [
            'Services' => [
                'Chatbot Developers' => url('bot-development/chatbot')
            ],
            'Countries' => [
                'United States' => url('bot-development/usa'),
                'India' => url('bot-development/india'),
                'United Kingdom' => url('bot-development/uk'),
                'Canada' => url('bot-development/canada'),
                'Australia' => url('bot-development/australia'),
                'UAE' => url('bot-development/uae'),
                'Singapore' => url('bot-development/singapore'),
                'Explore all' => route('serviceDirectory') . '#bot-development&countries'
            ],
            'States' => [
                'California' => url('bot-development/california'),
                'New York' => url('bot-development/new-york'),
                'New Jersey' => url('bot-development/new-jersey'),
                'Texas' => url('bot-development/texas'),
                'Virginia' => url('bot-development/virginia'),
                'Explore all' => route('serviceDirectory') . '#bot-development&states'
            ],
            'Cities' => [
                'London' => url('bot-development/london'),
                'Toronto' => url('bot-development/toronto'),
                'Melbourne' => url('bot-development/melbourne'),
                'Bangalore' => url('bot-development/bangalore'),
                'Hyderabad' => url('bot-development/hyderabad'),
                'Dubai' => url('bot-development/dubai'),
                'San Francisco' => url('bot-development/san-francisco'),
                'Explore all' => route('serviceDirectory') . '#bot-development&cities'
            ]
        ]
    ],
    18 => [
        'name' => 'Blockchain Development',
        'sections' => [
            'Services' => [
                'Hyperledger' => url('companies/blockchain-development-services/hyperledger'),
                'Ethereum' => url('companies/blockchain-development-services/ethereum'),
                'Smart Contract' => url('companies/blockchain-development-services/smart-contract-development'),
                'Crypto Wallet' => url('companies/blockchain-development-services/cryptocurrency-wallet'),
                'Private Blockchain' => url('companies/blockchain-development-services/private-blockchain-development'),
                'Crypto Exchange' => url('companies/blockchain-development-services/cryptocurrency-exchange'),
                'Explore all' => route('serviceDirectory') . '#list-blockchain-technology-companies&services'
            ],
            'Countries' => [
                'United States' => url('companies/blockchain-development-services/usa'),
                'India' => url('companies/blockchain-development-services/india'),
                'United Kingdom' => url('companies/blockchain-development-services/uk'),
                'Australia' => url('companies/blockchain-development-services/australia'),
                'Canada' => url('companies/blockchain-development-services/canada'),
                'Malaysia' => url('companies/blockchain-development-services/malaysia'),
                'Germany' => url('companies/blockchain-development-services/germany'),
                'South Africa' => url('companies/blockchain-development-services/south-africa'),
                'Sweden' => url('companies/blockchain-development-services/sweden'),
                'Explore all' => route('serviceDirectory') . '#list-blockchain-technology-companies&countries'
            ],
            'States' => [
                'Florida' => url('companies/blockchain-development-services/florida'),
                'California' => url('companies/blockchain-development-services/california'),
                'Texas' => url('companies/blockchain-development-services/texas'),
                'New York' => url('companies/blockchain-development-services/new-york'),
                'New Jersey' => url('companies/blockchain-development-services/new-jersey'),
                'North Carolina' => url('companies/blockchain-development-services/north-carolina'),
                'Virginia' => url('companies/blockchain-development-services/virginia'),
                'Ohio' => url('companies/blockchain-development-services/ohio'),
                'Washington' => url('companies/blockchain-development-services/washington'),
                'Explore all' => route('serviceDirectory') . '#list-blockchain-technology-companies&states'
            ],
            'Cities' => [
                'Chicago' => url('companies/blockchain-development-services/chicago'),
                'Los Angeles' => url('companies/blockchain-development-services/los-angeles'),
                'San Francisco' => url('companies/blockchain-development-services/san-francisco'),
                'Miami' => url('companies/blockchain-development-services/miami'),
                'Bangalore' => url('companies/blockchain-development-services/bangalore'),
                'Toronto' => url('companies/blockchain-development-services/toronto'),
                'London' => url('companies/blockchain-development-services/london'),
                'Melbourne' => url('companies/blockchain-development-services/melbourne'),
                'Vancouver' => url('companies/blockchain-development-services/vancouver'),
                'Explore all' => route('serviceDirectory') . '#list-blockchain-technology-companies&cities'
            ],
            'Industries' => [
                'Banking & Financial' => url('companies/blockchain-development-services/banking-financial'),
                'Healthcare' => url('companies/blockchain-development-services/healthcare'),
                'Insurance' => url('companies/blockchain-development-services/insurance'),
                'Supply Chain & Logistics' => url('companies/blockchain-development-services/supply-chain-logistics'),
                'Government & Public Sector' => url('companies/blockchain-development-services/government-public-sector'),
                'Real Estate' => url('companies/blockchain-development-services/real-estate'),
                'Retail' => url('companies/blockchain-development-services/retail')
            ]
        ]
    ],
    19 => [
        'name' => 'AR & VR Development',
        'sections' => [
            'Countries' => [
                'United States' => url('augmented-virtual-reality/usa'),
                'India' => url('augmented-virtual-reality/india'),
                'United Kingdom' => url('augmented-virtual-reality/uk'),
                'Canada' => url('augmented-virtual-reality/canada'),
                'Australia' => url('augmented-virtual-reality/australia'),
                'UAE' => url('augmented-virtual-reality/uae'),
                'Germany' => url('augmented-virtual-reality/germany'),
                'Israel' => url('augmented-virtual-reality/israel'),
                'Malaysia' => url('augmented-virtual-reality/malaysia'),
                'Explore all' => route('serviceDirectory') . '#augmented-virtual-reality&countries'
            ],
            'States' => [
                'California' => url('augmented-virtual-reality/california'),
                'New York' => url('augmented-virtual-reality/new-york'),
                'New Jersey' => url('augmented-virtual-reality/new-jersey'),
                'Texas' => url('augmented-virtual-reality/texas'),
                'Virginia' => url('augmented-virtual-reality/virginia'),
                'Washington' => url('augmented-virtual-reality/washington'),
                'Ohio' => url('augmented-virtual-reality/ohio'),
                'Pennsylvania' => url('augmented-virtual-reality/pennsylvania'),
                'Explore all' => route('serviceDirectory') . '#augmented-virtual-reality&states'
            ],
            'Cities' => [
                'London' => url('augmented-virtual-reality/london'),
                'Toronto' => url('augmented-virtual-reality/toronto'),
                'Adelaide' => url('augmented-virtual-reality/adelaide'),
                'Bangalore' => url('augmented-virtual-reality/bangalore'),
                'Dubai' => url('augmented-virtual-reality/dubai'),
                'San Francisco' => url('augmented-virtual-reality/san-francisco'),
                'NYC' => url('augmented-virtual-reality/nyc'),
                'Los Angeles' => url('augmented-virtual-reality/los-angeles'),
                'Seattle' => url('augmented-virtual-reality/seattle'),
                'Explore all' => route('serviceDirectory') . '#augmented-virtual-reality&cities'
            ],
            'Industries' => [
                'Education' => url('augmented-virtual-reality/education'),
                'Gaming' => url('augmented-virtual-reality/gaming'),
                'Entertainment' => url('augmented-virtual-reality/entertainment'),
                'Healthcare' => url('augmented-virtual-reality/healthcare'),
                'Tourism' => url('augmented-virtual-reality/tourism'),
                'Real Estate' => url('augmented-virtual-reality/real-estate'),
                'Manufacturing' => url('augmented-virtual-reality/manufacturing'),
                'Sports' => url('augmented-virtual-reality/sports'),
                'Marketing' => url('augmented-virtual-reality/marketing'),
                'Explore all' => route('serviceDirectory') . '#augmented-virtual-reality&industries'
            ]
        ]
    ],
    20 => [
        'name' => 'IoT Development',
        'sections' => [
            'Countries' => [
                'United States' => url('internet-of-things/usa'),
                'India' => url('internet-of-things/india'),
                'United Kingdom' => url('internet-of-things/uk'),
                'Canada' => url('internet-of-things/canada'),
                'Australia' => url('internet-of-things/australia'),
                'UAE' => url('internet-of-things/uae'),
                'Germany' => url('internet-of-things/germany'),
                'Singapore' => url('internet-of-things/singapore'),
                'Malaysia' => url('internet-of-things/malaysia'),
                'Explore all' => route('serviceDirectory') . '#internet-of-things&countries'
            ],
            'States' => [
                'California' => url('internet-of-things/california'),
                'New York' => url('internet-of-things/new-york'),
                'New Jersey' => url('internet-of-things/new-jersey'),
                'Texas' => url('internet-of-things/texas'),
                'Virginia' => url('internet-of-things/virginia'),
                'Washington' => url('internet-of-things/washington'),
                'Ohio' => url('internet-of-things/ohio'),
                'Pennsylvania' => url('internet-of-things/pennsylvania'),
                'Explore all' => route('serviceDirectory') . '#internet-of-things&states'
            ],
            'Cities' => [
                'London' => url('internet-of-things/london'),
                'Toronto' => url('internet-of-things/toronto'),
                'Sydney' => url('internet-of-things/sydney'),
                'Bangalore' => url('internet-of-things/bangalore'),
                'Dubai' => url('internet-of-things/dubai'),
                'San Francisco' => url('internet-of-things/san-francisco'),
                'NYC' => url('internet-of-things/nyc'),
                'Los Angeles' => url('internet-of-things/los-angeles'),
                'Boston' => url('internet-of-things/boston'),
                'Explore all' => route('serviceDirectory') . '#internet-of-things&cities'
            ],
            'Industries' => [
                'Logistics' => url('internet-of-things/logistics'),
                'Healthcare' => url('internet-of-things/healthcare'),
                'Automotive' => url('internet-of-things/automotive'),
                'Manufacturing' => url('internet-of-things/manufacturing')
            ]
        ]
    ],
    21 => [
        'name' => 'Artificial Intelligence',
        'sections' => [
            'Services' => [
                'Deep Learning' => url('artificial-intelligence/deep-learning'),
                'Machine Learning' => url('artificial-intelligence/machine-learning'),
                'ChatGPT Development' => url('artificial-intelligence/chatgpt-development'),
                'Generative AI' => url('artificial-intelligence/generative-ai'),
                'AI Consulting' => url('artificial-intelligence/ai-consulting'),
                'Large Language Model (LLM)' => url('artificial-intelligence/large-language-model-development'),
                'OpenAI' => url('artificial-intelligence/openai'),
                'RAG' => url('artificial-intelligence/retrieval-augmented-generation'),
                'Natural Language Processing' => url('artificial-intelligence/natural-language-processing'),
                'Explore all' => route('serviceDirectory') . '#artificial-intelligence&services'
            ],
            'Countries' => [
                'United States' => url('artificial-intelligence/usa'),
                'India' => url('artificial-intelligence/india'),
                'United Kingdom' => url('artificial-intelligence/uk'),
                'Canada' => url('artificial-intelligence/canada'),
                'Australia' => url('artificial-intelligence/australia'),
                'UAE' => url('artificial-intelligence/uae'),
                'Germany' => url('artificial-intelligence/germany'),
                'New Zealand' => url('artificial-intelligence/new-zealand'),
                'Singapore' => url('artificial-intelligence/singapore'),
                'Explore all' => route('serviceDirectory') . '#artificial-intelligence&countries'
            ],
            'States' => [
                'California' => url('artificial-intelligence/california'),
                'New York' => url('artificial-intelligence/new-york'),
                'New Jersey' => url('artificial-intelligence/new-jersey'),
                'Texas' => url('artificial-intelligence/texas'),
                'Virginia' => url('artificial-intelligence/virginia'),
                'Washington' => url('artificial-intelligence/washington'),
                'Ohio' => url('artificial-intelligence/ohio'),
                'Explore all' => route('serviceDirectory') . '#artificial-intelligence&states'
            ],
            'Cities' => [
                'London' => url('artificial-intelligence/london'),
                'Toronto' => url('artificial-intelligence/toronto'),
                'Adelaide' => url('artificial-intelligence/adelaide'),
                'Bangalore' => url('artificial-intelligence/bangalore'),
                'Hyderabad' => url('artificial-intelligence/hyderabad'),
                'San Francisco' => url('artificial-intelligence/san-francisco'),
                'Chicago' => url('artificial-intelligence/chicago'),
                'Los Angeles' => url('artificial-intelligence/los-angeles'),
                'Seattle' => url('artificial-intelligence/seattle'),
                'Explore all' => route('serviceDirectory') . '#artificial-intelligence&cities'
            ],
            'Industries' => [
                'Insurance' => url('artificial-intelligence/insurance'),
                'Healthcare' => url('artificial-intelligence/healthcare'),
                'Finance' => url('artificial-intelligence/finance'),
                'Retail & E-commerce' => url('artificial-intelligence/retail-ecommerce'),
                'Manufacturing' => url('artificial-intelligence/manufacturing'),
                'Transportation' => url('artificial-intelligence/transportation'),
                'Marketing' => url('artificial-intelligence/marketing')
            ]
        ]
    ],
    22 => [
        'name' => 'Business Services',
        'sections' => [
            'Services' => [
                'Accounting' => url('business-services/accounting'),
                'Answering Services' => url('business-services/answering-services'),
                'Data Entry' => url('business-services/data-entry'),
                'Data Processing' => url('business-services/data-processing'),
                'Event Management Services' => url('business-services/event-management'),
                'Training & Development' => url('business-services/corporate-training'),
                'Financial Planning' => url('business-services/financial-planning'),
                'HR (Human Resources)' => url('business-services/hr'),
                'Management Consulting' => url('business-services/management-consulting'),
                'Explore all' => route('serviceDirectory') . '#business-services&services'
            ]
        ]
    ],
    23 => [
        'name' => 'BPO Services',
        'sections' => [
            'Services' => [
                'Call Center Services' => url('bpo-services/call-center-services'),
                'Chat Services' => url('bpo-services/chat-services'),
                'Customer Service' => url('bpo-services/customer-service'),
                'Back Office Services' => url('bpo-services/back-office-services'),
                'Medical Billing' => url('bpo-services/medical-billing-companies'),
                'Technical Support' => url('bpo-services/technical-support'),
                'Telemarketing' => url('bpo-services/telemarketing-companies'),
                'Virtual Assistant' => url('bpo-services/virtual-assistant')
            ],
            'Countries' => [
                'United States' => url('bpo-services/usa'),
                'India' => url('bpo-services/india'),
                'Philippines' => url('bpo-services/philippines'),
                'Indonesia' => url('bpo-services/indonesia'),
                'Malaysia' => url('bpo-services/malaysia'),
                'UAE' => url('bpo-services/uae'),
                'South Africa' => url('bpo-services/south-africa'),
                'Bangladesh' => url('bpo-services/bangladesh'),
                'Explore all' => route('serviceDirectory') . '#bpo-services&countries'
            ],
            'States' => [
                'California' => url('bpo-services/california'),
                'Texas' => url('bpo-services/texas'),
                'Florida' => url('bpo-services/florida'),
                'Georgia' => url('bpo-services/georgia'),
                'Ohio' => url('bpo-services/ohio'),
                'Pennsylvania' => url('bpo-services/pennsylvania'),
                'Michigan' => url('bpo-services/michigan'),
                'North Carolina' => url('bpo-services/north-carolina'),
                'Massachusetts' => url('bpo-services/massachusetts'),
                'Explore all' => route('serviceDirectory') . '#bpo-services&states'
            ],
            'Cities' => [
                'Bangalore' => url('bpo-services/bangalore'),
                'Ahmedabad' => url('bpo-services/ahmedabad'),
                'Delhi' => url('bpo-services/delhi'),
                'Mumbai' => url('bpo-services/mumbai'),
                'Chennai' => url('bpo-services/chennai'),
                'Manila' => url('bpo-services/manila'),
                'Dubai' => url('bpo-services/dubai'),
                'Explore all' => route('serviceDirectory') . '#bpo-services&cities'
            ]
        ]
    ],
    29 => [
        'name' => 'Translation Services',
        'sections' => [
            'Services' => [
                'Legal Translation' => url('translation-services-companies/legal'),
                'Medical Translation' => url('translation-services-companies/medical'),
                'Technical Translation' => url('translation-services-companies/technical'),
                'Localization Services' => url('translation-services-companies/localization'),
                'Chinese Translation' => url('translation-services-companies/language-chinese'),
                'Spanish Translation' => url('translation-services-companies/language-spanish'),
                'Arabic Translation' => url('translation-services-companies/language-arabic'),
                'French Translation' => url('translation-services-companies/language-french'),
                'German Translation' => url('translation-services-companies/language-german'),
                'Explore all' => route('serviceDirectory') . '#translation-services-companies&services'
            ],
            'Countries' => [
                'United States' => url('translation-services-companies/usa'),
                'India' => url('translation-services-companies/india'),
                'United Kingdom' => url('translation-services-companies/uk'),
                'Canada' => url('translation-services-companies/canada'),
                'Australia' => url('translation-services-companies/australia'),
                'UAE' => url('translation-services-companies/uae'),
                'Germany' => url('translation-services-companies/germany'),
                'Nigeria' => url('translation-services-companies/nigeria'),
                'Philippines' => url('translation-services-companies/philippines'),
                'Explore all' => route('serviceDirectory') . '#translation-services-companies&countries'
            ],
            'States' => [
                'California' => url('translation-services-companies/california'),
                'New York' => url('translation-services-companies/new-york'),
                'New Jersey' => url('translation-services-companies/new-jersey'),
                'Texas' => url('translation-services-companies/texas'),
                'Virginia' => url('translation-services-companies/virginia'),
                'Washington' => url('translation-services-companies/washington'),
                'Explore all' => route('serviceDirectory') . '#translation-services-companies&states'
            ],
            'Cities' => [
                'Bangalore' => url('translation-services-companies/bangalore'),
                'Chennai' => url('translation-services-companies/chennai'),
                'Delhi' => url('translation-services-companies/delhi'),
                'Mumbai' => url('translation-services-companies/mumbai'),
                'Dubai' => url('translation-services-companies/dubai'),
                'London' => url('translation-services-companies/london'),
                'NYC' => url('translation-services-companies/nyc'),
                'San Francisco' => url('translation-services-companies/san-francisco'),
                'Boston' => url('translation-services-companies/boston'),
                'Explore all' => route('serviceDirectory') . '#translation-services-companies&cities'
            ]
        ]
    ],
    30 => [
        'name' => 'Implementation Services',
        'sections' => [
            'Services' => [
                'CRM Consulting' => url('implementation-services/crm-consulting'),
                'Salesforce Consulting' => url('implementation-services/salesforce'),
                'ERP Consulting' => url('implementation-services/erp-consulting'),
                'AWS Consulting' => url('implementation-services/aws-partners'),
                'Cloud Consulting' => url('implementation-services/cloud-consulting'),
                'SAP ERP Consulting' => url('implementation-services/sap-erp-consulting'),
                'Hubspot Consulting' => url('implementation-services/hubspot-consulting'),
                'ECM Consulting' => url('implementation-services/ecm-consulting'),
                'Explore all' => route('serviceDirectory') . '#implementation-services&services'
            ]
        ]
    ],
    31 => [
        'name' => 'DevOps',
        'sections' => [
            'Services' => [
                'DevOps as a Service' => url('devops-companies/devops-as-a-service'),
                'Kubernetes' => url('devops-companies/kubernetes'),
                'Explore all' => route('serviceDirectory') . '#devops-companies&services'
            ],
            'Countries' => [
                'United States' => url('devops-companies/usa'),
                'India' => url('devops-companies/india'),
                'United Kingdom' => url('devops-companies/uk'),
                'Canada' => url('devops-companies/canada'),
                'Australia' => url('devops-companies/australia'),
                'UAE' => url('devops-companies/uae'),
                'Ukraine' => url('devops-companies/ukraine'),
                'Singapore' => url('devops-companies/singapore'),
                'Ireland' => url('devops-companies/ireland'),
                'Explore all' => route('serviceDirectory') . '#devops-companies&countries'
            ],
            'States' => [
                'California' => url('devops-companies/california'),
                'New York' => url('devops-companies/new-york'),
                'New Jersey' => url('devops-companies/new-jersey'),
                'Texas' => url('devops-companies/texas'),
                'Virginia' => url('devops-companies/virginia'),
                'Washington' => url('devops-companies/washington'),
                'Explore all' => route('serviceDirectory') . '#devops-companies&states'
            ],
            'Cities' => [
                'London' => url('devops-companies/london'),
                'Toronto' => url('devops-companies/toronto'),
                'Melbourne' => url('devops-companies/melbourne'),
                'Bangalore' => url('devops-companies/bangalore'),
                'Hyderabad' => url('devops-companies/hyderabad'),
                'Dubai' => url('devops-companies/dubai'),
                'San Francisco' => url('devops-companies/san-francisco'),
                'Austin' => url('devops-companies/austin'),
                'Los Angeles' => url('devops-companies/los-angeles'),
                'Explore all' => route('serviceDirectory') . '#devops-companies&cities'
            ]
        ]
    ],
    34 => [
        'name' => 'Advertising',
        'sections' => [
            'Services' => [
                'Creative Agencies' => url('advertising-companies/creative'),
                'Programmatic Advertising Agencies' => url('advertising-companies/programmatic'),
                'Naming' => url('advertising-companies/naming'),
                'Branding' => url('directory/marketing-services/top-digital-marketing-companies/branding')
            ],
            'Countries' => [
                'United States' => url('advertising-companies/usa'),
                'India' => url('advertising-companies/india'),
                'United Kingdom' => url('advertising-companies/uk'),
                'Canada' => url('advertising-companies/canada'),
                'Australia' => url('advertising-companies/australia'),
                'UAE' => url('advertising-companies/uae'),
                'Germany' => url('advertising-companies/germany'),
                'New Zealand' => url('advertising-companies/new-zealand'),
                'Singapore' => url('advertising-companies/singapore'),
                'Explore all' => route('serviceDirectory') . '#advertising-companies&countries'
            ],
            'States' => [
                'California' => url('advertising-companies/california'),
                'New York' => url('advertising-companies/new-york'),
                'New Jersey' => url('advertising-companies/new-jersey'),
                'Texas' => url('advertising-companies/texas'),
                'Virginia' => url('advertising-companies/virginia'),
                'Washington' => url('advertising-companies/washington'),
                'Ohio' => url('advertising-companies/ohio'),
                'Illinois' => url('advertising-companies/illinois'),
                'Explore all' => route('serviceDirectory') . '#advertising-companies&states'
            ],
            'Cities' => [
                'London' => url('advertising-companies/london'),
                'Toronto' => url('advertising-companies/toronto'),
                'Melbourne' => url('advertising-companies/melbourne'),
                'Bangalore' => url('advertising-companies/bangalore'),
                'Mumbai' => url('advertising-companies/mumbai'),
                'San Francisco' => url('advertising-companies/san-francisco'),
                'Chicago' => url('advertising-companies/chicago'),
                'Los Angeles' => url('advertising-companies/los-angeles'),
                'Austin' => url('advertising-companies/austin'),
                'Explore all' => route('serviceDirectory') . '#advertising-companies&cities'
            ],
            'Industries' => [
                'Healthcare' => url('advertising-companies/healthcare'),
                'Retail' => url('advertising-companies/retail'),
                'Travel & Tourism' => url('advertising-companies/hospitality'),
                'Finance' => url('advertising-companies/finance'),
                'Real Estate' => url('advertising-companies/real-estate'),
                'B2B' => url('advertising-companies/b2b'),
                'Explore all' => route('serviceDirectory') . '#advertising-companies&industries'
            ]
        ]
    ],
    36 => [
        'name' => 'Supply Chain & Logistics',
        'sections' => [
            'Services' => [
                'Air Freight' => url('supply-chain-logistics-companies/air-freight'),
                'Customs Brokerage Services' => url('supply-chain-logistics-companies/customs-brokerage'),
                'Freight Forwarding' => url('supply-chain-logistics-companies/freight-forwarding'),
                'Fulfillment Services' => url('supply-chain-logistics-companies/fulfillment'),
                'Ocean Freight' => url('supply-chain-logistics-companies/ocean-freight'),
                'Rail Freight' => url('supply-chain-logistics-companies/rail-freight'),
                'Trucking' => url('supply-chain-logistics-companies/trucking'),
                'Shipping' => url('supply-chain-logistics-companies/shipping'),
                'Third Party Logistics' => url('supply-chain-logistics-companies/3pl'),
                'Explore all' => route('serviceDirectory') . '#supply-chain-logistics-companies&services'
            ],
            'Countries' => [
                'United States' => url('supply-chain-logistics-companies/usa'),
                'India' => url('supply-chain-logistics-companies/india'),
                'United Kingdom' => url('supply-chain-logistics-companies/uk'),
                'Canada' => url('supply-chain-logistics-companies/canada'),
                'Australia' => url('supply-chain-logistics-companies/australia'),
                'UAE' => url('supply-chain-logistics-companies/uae'),
                'China' => url('supply-chain-logistics-companies/china'),
                'Malaysia' => url('supply-chain-logistics-companies/malaysia'),
                'Explore all' => route('serviceDirectory') . '#supply-chain-logistics-companies&countries'
            ],
            'States' => [
                'California' => url('supply-chain-logistics-companies/california'),
                'New York' => url('supply-chain-logistics-companies/new-york'),
                'New Jersey' => url('supply-chain-logistics-companies/new-jersey'),
                'Texas' => url('supply-chain-logistics-companies/texas'),
                'Virginia' => url('supply-chain-logistics-companies/virginia'),
                'Washington' => url('supply-chain-logistics-companies/washington'),
                'Ohio' => url('supply-chain-logistics-companies/ohio'),
                'Pennsylvania' => url('supply-chain-logistics-companies/pennsylvania'),
                'Explore all' => route('serviceDirectory') . '#supply-chain-logistics-companies&states'
            ],
            'Cities' => [
                'London' => url('supply-chain-logistics-companies/london'),
                'Toronto' => url('supply-chain-logistics-companies/toronto'),
                'Adelaide' => url('supply-chain-logistics-companies/adelaide'),
                'Mumbai' => url('supply-chain-logistics-companies/mumbai'),
                'Dubai' => url('supply-chain-logistics-companies/dubai'),
                'San Francisco' => url('supply-chain-logistics-companies/san-francisco'),
                'NYC' => url('supply-chain-logistics-companies/nyc'),
                'Los Angeles' => url('supply-chain-logistics-companies/los-angeles'),
                'Dallas' => url('supply-chain-logistics-companies/dallas'),
                'Explore all' => route('serviceDirectory') . '#supply-chain-logistics-companies&cities'
            ],
            'Industries' => [
                'Government' => url('supply-chain-logistics-companies/government'),
                'E-commerce' => url('supply-chain-logistics-companies/ecommerce'),
                'Healthcare' => url('supply-chain-logistics-companies/healthcare'),
                'Defense & Aerospace' => url('supply-chain-logistics-companies/defense-aerospace'),
                'Industrial' => url('supply-chain-logistics-companies/industrial'),
                'Automotive' => url('supply-chain-logistics-companies/automotive'),
                'Retail' => url('supply-chain-logistics-companies/retail'),
                'Energy' => url('supply-chain-logistics-companies/energy')
            ]
        ]
    ],
    99 => [
        'name' => 'SEO Agencies',
        'sections' => [
            'Countries' => [
                'United States' => url('seo-agencies/usa'),
                'India' => url('seo-agencies/india'),
                'United Kingdom' => url('seo-agencies/uk'),
                'Canada' => url('seo-agencies/canada'),
                'Australia' => url('seo-agencies/australia'),
                'UAE' => url('seo-agencies/uae'),
                'Germany' => url('seo-agencies/germany'),
                'New Zealand' => url('seo-agencies/new-zealand'),
                'Ukraine' => url('seo-agencies/ukraine'),
                'Explore all' => route('serviceDirectory') . '#seo-agencies&countries'
            ],
            'States' => [
                'California' => url('seo-agencies/california'),
                'New York' => url('seo-agencies/new-york'),
                'New Jersey' => url('seo-agencies/new-jersey'),
                'Texas' => url('seo-agencies/texas'),
                'Virginia' => url('seo-agencies/virginia'),
                'Washington' => url('seo-agencies/washington'),
                'Ohio' => url('seo-agencies/ohio'),
                'Explore all' => route('serviceDirectory') . '#seo-agencies&states'
            ],
            'Cities' => [
                'London' => url('seo-agencies/london'),
                'Toronto' => url('seo-agencies/toronto'),
                'Adelaide' => url('seo-agencies/adelaide'),
                'Bangalore' => url('seo-agencies/bangalore'),
                'Mumbai' => url('seo-agencies/mumbai'),
                'San Francisco' => url('seo-agencies/san-francisco'),
                'Chicago' => url('seo-agencies/chicago'),
                'Los Angeles' => url('seo-agencies/los-angeles'),
                'Seattle' => url('seo-agencies/seattle'),
                'Explore all' => route('serviceDirectory') . '#seo-agencies&cities'
            ]
        ]
    ],
    101 => [
        'name' => 'Social Media Marketing',
        'sections' => [
            'Services' => [
                'Facebook' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing/facebook'),
                'Instagram' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing/instagram'),
                'LinkedIn' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing/linkedin'),
                'Snapchat' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing/snapchat'),
                'Twitter' => url('directory/marketing-services/top-digital-marketing-companies/social-media-marketing/twitter'),
            ],
            'Countries' => [
                'United States' => url('directory/country/top-digital-marketing-companies/social-media-marketing/usa'),
                'India' => url('directory/country/top-digital-marketing-companies/social-media-marketing/india'),
                'United Kingdom' => url('directory/country/top-digital-marketing-companies/social-media-marketing/uk'),
                'Canada' => url('directory/country/top-digital-marketing-companies/social-media-marketing/canada'),
                'Australia' => url('directory/country/top-digital-marketing-companies/social-media-marketing/australia'),
                'UAE' => url('directory/country/top-digital-marketing-companies/social-media-marketing/uae'),
                'Singapore' => url('directory/country/top-digital-marketing-companies/social-media-marketing/singapore'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'States' => [
                'California' => url('directory/state/top-digital-marketing-companies/social-media-marketing/california'),
                'New York' => url('directory/state/top-digital-marketing-companies/social-media-marketing/new-york'),
                'New Jersey' => url('directory/state/top-digital-marketing-companies/social-media-marketing/new-jersey'),
                'Texas' => url('directory/state/top-digital-marketing-companies/social-media-marketing/texas'),
                'Virginia' => url('directory/state/top-digital-marketing-companies/social-media-marketing/virginia'),
                'Illinois' => url('directory/state/top-digital-marketing-companies/social-media-marketing/illinois'),
                'Arizona' => url('directory/state/top-digital-marketing-companies/social-media-marketing/arizona'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'Cities' => [
                'London' => url('directory/city/top-digital-marketing-companies/social-media-marketing/london'),
                'Calgary' => url('directory/city/top-digital-marketing-companies/social-media-marketing/calgary'),
                'Melbourne' => url('directory/city/top-digital-marketing-companies/social-media-marketing/melbourne'),
                'Bangalore' => url('directory/city/top-digital-marketing-companies/social-media-marketing/bangalore'),
                'Mumbai' => url('directory/city/top-digital-marketing-companies/social-media-marketing/mumbai'),
                'San Francisco' => url('directory/city/top-digital-marketing-companies/social-media-marketing/san-francisco'),
                'NYC' => url('directory/city/top-digital-marketing-companies/social-media-marketing/nyc'),
                'Los Angeles' => url('directory/city/top-digital-marketing-companies/social-media-marketing/los-angeles'),
                'Austin' => url('directory/city/top-digital-marketing-companies/social-media-marketing/austin'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ]
        ]
    ],
    107 => [
        'name' => 'Branding',
        'sections' => [
            'Countries' => [
                'United States' => url('directory/country/top-digital-marketing-companies/branding/usa'),
                'India' => url('directory/country/top-digital-marketing-companies/branding/india'),
                'United Kingdom' => url('directory/country/top-digital-marketing-companies/branding/uk'),
                'Canada' => url('directory/country/top-digital-marketing-companies/branding/canada'),
                'Australia' => url('directory/country/top-digital-marketing-companies/branding/australia'),
                'UAE' => url('directory/country/top-digital-marketing-companies/branding/uae'),
                'Germany' => url('directory/country/top-digital-marketing-companies/branding/germany'),
                'New Zealand' => url('directory/country/top-digital-marketing-companies/branding/new-zealand'),
                'France' => url('directory/country/top-digital-marketing-companies/branding/france'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'States' => [
                'California' => url('directory/state/top-digital-marketing-companies/branding/california'),
                'New York' => url('directory/state/top-digital-marketing-companies/branding/new-york'),
                'New Jersey' => url('directory/state/top-digital-marketing-companies/branding/new-jersey'),
                'Texas' => url('directory/state/top-digital-marketing-companies/branding/texas'),
                'Virginia' => url('directory/state/top-digital-marketing-companies/branding/virginia'),
                'Washington' => url('directory/state/top-digital-marketing-companies/branding/washington'),
                'Ohio' => url('directory/state/top-digital-marketing-companies/branding/ohio'),
                'Illinois' => url('directory/state/top-digital-marketing-companies/branding/illinois'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'Cities' => [
                'London' => url('directory/city/top-digital-marketing-companies/branding/london'),
                'Toronto' => url('directory/city/top-digital-marketing-companies/branding/toronto'),
                'Melbourne' => url('directory/city/top-digital-marketing-companies/branding/melbourne'),
                'Bangalore' => url('directory/city/top-digital-marketing-companies/branding/bangalore'),
                'Mumbai' => url('directory/city/top-digital-marketing-companies/branding/mumbai'),
                'Delhi' => url('directory/city/top-digital-marketing-companies/branding/delhi'),
                'San Francisco' => url('directory/city/top-digital-marketing-companies/branding/san-francisco'),
                'NYC' => url('directory/city/top-digital-marketing-companies/branding/nyc'),
                'Los Angeles' => url('directory/city/top-digital-marketing-companies/branding/los-angeles'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ]
        ]
    ],
    624 => [
        'name' => 'Market Research',
        'sections' => [
            'Countries' => [
                'United States' => url('directory/country/top-digital-marketing-companies/market-research/usa'),
                'India' => url('directory/country/top-digital-marketing-companies/market-research/india'),
                'United Kingdom' => url('directory/country/top-digital-marketing-companies/market-research/uk'),
                'Canada' => url('directory/country/top-digital-marketing-companies/market-research/canada'),
                'Australia' => url('directory/country/top-digital-marketing-companies/market-research/australia'),
                'UAE' => url('directory/country/top-digital-marketing-companies/market-research/uae'),
                'Germany' => url('directory/country/top-digital-marketing-companies/market-research/germany'),
                'New Zealand' => url('directory/country/top-digital-marketing-companies/market-research/new-zealand'),
                'South Africa' => url('directory/country/top-digital-marketing-companies/market-research/south-africa'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'States' => [
                'California' => url('directory/state/top-digital-marketing-companies/market-research/california'),
                'New York' => url('directory/state/top-digital-marketing-companies/market-research/new-york'),
                'New Jersey' => url('directory/state/top-digital-marketing-companies/market-research/new-jersey'),
                'Texas' => url('directory/state/top-digital-marketing-companies/market-research/texas'),
                'Virginia' => url('directory/state/top-digital-marketing-companies/market-research/virginia'),
                'Washington' => url('directory/state/top-digital-marketing-companies/market-research/washington'),
                'British Columbia' => url('directory/state/top-digital-marketing-companies/market-research/british-columbia'),
                'Hawaii' => url('directory/state/top-digital-marketing-companies/market-research/hawaii'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ],
            'Cities' => [
                'London' => url('directory/city/top-digital-marketing-companies/market-research/london'),
                'Toronto' => url('directory/city/top-digital-marketing-companies/market-research/toronto'),
                'Melbourne' => url('directory/city/top-digital-marketing-companies/market-research/melbourne'),
                'Bangalore' => url('directory/city/top-digital-marketing-companies/market-research/bangalore'),
                'Mumbai' => url('directory/city/top-digital-marketing-companies/market-research/mumbai'),
                'Seattle' => url('directory/city/top-digital-marketing-companies/market-research/seattle'),
                'San Francisco' => url('directory/city/top-digital-marketing-companies/market-research/san-francisco'),
                'NYC' => url('directory/city/top-digital-marketing-companies/market-research/nyc'),
                'Los Angeles' => url('directory/city/top-digital-marketing-companies/market-research/los-angeles'),
                'Explore all' => route('serviceDirectory') . '#top-digital-marketing-companies&services'
            ]
        ]
    ],
    829 => [
        'name' => 'IT Consulting',
        'sections' => [
            'Countries' => [
                'United States' => url('it-services/it-consulting/usa'),
                'United Kingdom' => url('it-services/it-consulting/uk'),
                'Canada' => url('it-services/it-consulting/canada'),
                'Australia' => url('it-services/it-consulting/australia'),
                'Singapore' => url('it-services/it-consulting/singapore'),
                'Explore all' => route('serviceDirectory') . '#it-services&countries'
            ],
            'States' => [
                'California' => url('it-services/it-consulting/california'),
                'New York' => url('it-services/it-consulting/new-york'),
                'New Jersey' => url('it-services/it-consulting/new-jersey'),
                'Texas' => url('it-services/it-consulting/texas'),
                'Virginia' => url('it-services/it-consulting/virginia'),
                'Explore all' => route('serviceDirectory') . '#it-services&states'
            ],
            'Cities' => [
                'London' => url('it-services/it-consulting/london'),
                'Toronto' => url('it-services/it-consulting/toronto'),
                'Sydney' => url('it-services/it-consulting/sydney'),
                'Bangalore' => url('it-services/it-consulting/bangalore'),
                'Mumbai' => url('it-services/it-consulting/mumbai'),
                'Austin' => url('it-services/it-consulting/austin'),
                'NYC' => url('it-services/it-consulting/nyc'),
                'Los Angeles' => url('it-services/it-consulting/los-angeles'),
                'Washington DC' => url('it-services/it-consulting/washington-dc'),
                'Explore all' => route('serviceDirectory') . '#it-services&cities'
            ]
        ]
    ],
];
