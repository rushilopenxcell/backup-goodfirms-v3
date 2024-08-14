<?php

namespace App\Models;

class BlogView extends App
{
    const null UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ip_address', 'blog_id'
    ];

    public static function getLastViewByIpAddress($ipAddress, $blogId): BlogView|null
    {
        return self::where([
                'ip_address' => $ipAddress,
                'blog_id' => $blogId
            ])
            ->where('created', '>=', date('Y-m-d H:i:s', strtotime('-1 day')))
            ->first();
    }
}
