<?php

namespace App\Models;

class SoftwareUrl extends MongoApp
{
    protected $table = 'software-url';

    public function getUrlForCategory($categorySlug)
    {
        $softwareId = $this->software_id;
        return isset($this->$softwareId[$categorySlug]) ? $this->$softwareId[$categorySlug] : '';
    }
}
