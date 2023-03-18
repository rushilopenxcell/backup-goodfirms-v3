<?php

namespace App\Models;

/**
 * Class Software
 * @package App\Models
 * @property SoftwareUrl softwareUrl
 *
 * @property string name
 * @property string tagline
 * @property array categories
 * @property string website
 * @property string facebook
 * @property string twitter
 * @property string linkedin
 * @property string summary
 * @property string video
 * @property string pricing_plan
 * @property string vendor_name
 * @property string vendor_price_link
 * @property string trial
 * @property array Deployment
 * @property array Devices Supported
 * @property array Pricing Model
 * @property array Resources
 * @property array Support
 * @property array Business Size
 * @property array Users
 * @property string logo
 * @property string slug
 * @property int user_id
 * @property double average
 * @property int total_reviews
 * @property int|boolean is_featured
 * @property int|boolean is_claimed
 * @property boolean is_active
 * @property int visit_website_counter
 * @property array screenshots
 * @property string visit_profile
 * @property int accounting-software
 * @property array custom
 * @property string brand_namename
 * @property int total_question
 * @property boolean is_sponsored
 * @property int video_review
 * @property array review
 * @property string free_version
 * @property array knowledge_base
 * @property string open_api
 * @property string pricing_plan_package
 */
class SoftwareScreenshot extends MongoApp
{
    protected $collection = 'software-screenshots';
}
