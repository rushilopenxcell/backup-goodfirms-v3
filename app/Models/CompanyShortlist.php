<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Shortlist
 * @package App\Models
 * @property int user_id
 * @property int company_id
 *
 * @property User|null user
 * @property CompanyProfile|null companyProfile
 */

class CompanyShortlist extends Model
{
    use HasFactory;

    const COMPANY_SHORTLIST = 'company_shortlist';
    const SOFTWARE_SHORTLIST = 'software_shortlist';
    const COLUMN_user_id = 'user_id';
    const COLUMN_company_id = 'company_id';

    public static function addOrUpdateShortlist(CompanyProfile $companyProfile, $shortlist = [], ?User $user = null)
    {
        if (in_array($companyProfile->id, $shortlist))
            $shortlist = array_diff($shortlist, [$companyProfile->id]);
        else
            $shortlist[] = $companyProfile->id;

        if (is_null($user))
        {
            return json_encode(array_unique($shortlist));
        }
        else
        {
            $shortlist = array_diff($shortlist, $user->shortlistedCompanies()->pluck('company_id')->toArray());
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
                $model->company_id = $item;
                $user->shortlistedCompanies()->save($model);
            }
            //cookie()->forget('shortlist');
        }
    }

}
