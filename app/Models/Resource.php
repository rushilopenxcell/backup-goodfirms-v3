<?php

namespace App\Models;

use Jenssegers\Mongodb\Relations\HasMany;

/**
 * Class Resource
 * @package App\Models
 * @property string resource_id
 */
class Resource extends MongoApp
{
    protected $collection = 'resources';

    public function resourceDownloadLogs(): HasMany
    {
        return $this->hasMany(ResourceDownloadLog::class, 'resource_id');
    }
}
