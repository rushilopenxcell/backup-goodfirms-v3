<?php

namespace App\Models;

class ResourceDownloadLog extends MongoApp
{
    protected $collection = 'resource_download_log';

    public const UPDATED_AT = 'modified';
}
