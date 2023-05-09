<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Shortlist
 * @package App\Models
 * @property int user_id
 * @property int company_id
 * @property string software_id
 *
 * @property User|null user
 * @property CompanyProfile|null companyProfile
 * @property Software|null software
 */
class Shortlist extends App
{
    use HasFactory;

    const COMPANY_SHORTLIST = 'company_shortlist';
    const SOFTWARE_SHORTLIST = 'software_shortlist';
    const COLUMN_user_id = 'user_id';
    const COLUMN_company_id = 'company_id';
    const COLUMN_software_id = 'software_id';

    public static function addOrUpdateShortlist(CompanyProfile $company = null, Software $software = null, $shortlist = [], ?User $user = null)
    {
        if (isset($company)) {
            if (in_array($company->id, $shortlist))
                $shortlist = array_diff($shortlist, [$company->id]);
            else
                $shortlist[] = $company->id;
            if (is_null($user))
            {
                // dd(Cookie::get('shortlist'));
                //cookie()->forget('shortlist');
                return json_encode(array_unique($shortlist));
            }
            else
            {
                $shortlist = array_diff($shortlist, $user->shortlistedCompanies()->pluck('company_id')->toArray());
                self::moveItemsToUser($user, $shortlist);
            }
        }

        if (isset($software))
        {
            if (in_array($software->_id, $shortlist))
                $shortlist = array_diff($shortlist, [$software->_id]);
            else
                $shortlist[] = $software->_id;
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

    function softwareShortlist()
    {
        return $this->belongsTo(User::class, 'user_id', self::COLUMN_software_id);
    }

    function companyShortlist()
    {
        return $this->belongsTo(User::class, 'user_id', self::COLUMN_company_id);
    }

}
