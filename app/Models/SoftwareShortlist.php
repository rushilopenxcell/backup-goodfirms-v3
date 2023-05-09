<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * Class Shortlist
 * @package App\Models
 * @property int user_id
 * @property int software_id
 *
 * @property User|null user
 * @property Software|null companyProfile
 */
class SoftwareShortlist extends App
{
    use HasFactory;

    const SOFTWARE_SHORTLIST = 'software_shortlist';

    public static function addOrUpdateShortlist(Software $software, $shortlist = [], ?User $user = null)
    {
        if (in_array($software->id, $shortlist))
            $shortlist = array_diff($shortlist, [$software->id]);
        else
            $shortlist[] = $software->id;

        if (is_null($user))
        {
            // dd(Cookie::get('shortlist'));
            //cookie()->forget('shortlist');
            return json_encode(array_unique($shortlist));
        }
        else
        {
            $shortlist = array_diff($shortlist, $user->shortlistedSoftwares()->pluck('software_id')->toArray());
            self::moveItemsToUser($user, $shortlist);
        }
    }

    public static function moveItemsToUser(User $user, $shortlist = [])
    {
        if (isset($shortlist))
        {

            foreach ($shortlist as $item)
            {
                $model = new self();
                $model->software_id = $item;
                $user->shortlistedSoftwares()->save($model);
            }

            //cookie()->forget('shortlist');

        }
    }

    function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
