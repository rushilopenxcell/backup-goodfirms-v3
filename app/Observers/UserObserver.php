<?php

namespace App\Observers;

use App\Models\User;
use App\Support\Image;
use Illuminate\Support\Str;

class UserObserver
{
    /**
     * Handle the User "created" event.
     *
     * @param User $user
     * @return void
     */
    public function created(User $user)
    {
        $profilePicture = 'default.jpg';

        if ( isset( $user->getAttributes()['profile_pic'] ) && !empty( $user->getAttributes()['profile_pic'] ) ) {

            $profilePicture = Str::of( $user->name )->slug() . '-' . Str::uuid() . '.jpg';

            if(Image::encodeAndStore($user->getAttributes()['profile_pic'], 'jpg', 100, config('global.user_picture_path.original', '') . $profilePicture)) {
                Image::resizeAndStore($user->getAttributes()['profile_pic'], 45, 45, 'jpg', 100, config('global.user_picture_path.small', '') . $profilePicture);
                Image::resizeAndStore($user->getAttributes()['profile_pic'], 115, 115, 'jpg', 100, config('global.user_picture_path.medium', '') . $profilePicture);
                Image::resizeAndStore($user->getAttributes()['profile_pic'], 200, 200, 'jpg', 100, config('global.user_picture_path.large', '') . $profilePicture);
            } else
                $profilePicture = 'default.jpg';
        }

        $user->profile_pic = $profilePicture;
        $user->save();
    }
}
