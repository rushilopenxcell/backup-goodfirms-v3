<?php

namespace App\Models;

class SoftwareUrl extends MongoApp
{
    protected $collection = 'software-url';

    public function getUrlForCategory($categorySlug)
    {
        $softwareId = $this->software_id;
        return isset($this->$softwareId[$categorySlug]) ? $this->$softwareId[$categorySlug] : '';
    }
}
