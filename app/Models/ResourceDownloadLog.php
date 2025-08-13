<?php

namespace App\Models;

class ResourceDownloadLog extends MongoApp
{
    protected $table = 'resource_download_log';

    public const UPDATED_AT = 'modified';
}
