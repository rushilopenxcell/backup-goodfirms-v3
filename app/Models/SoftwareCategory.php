<?php

namespace App\Models;

class SoftwareCategory extends MongoApp
{
    protected $table = 'software-category';

    public static function getSoftwareCategoryList(): array
    {
        return self::pluck('name','id')->toArray();
    }


}
