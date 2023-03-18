<?php

namespace App\Models;

class State extends App
{
    public static function getCompanyStateId($slug)
    {
        $state = static::getState($slug);

        if (isset($state['id']))
            return $state['id'];

        return false;
    }

    public static function getState($slug)
    {
        $slug = trim(str_replace('-', ' ', $slug));

        if ($slug == 'ontario')
            $state = State::where([['state', $slug], ['iso2', 'CA']])->first()->toArray();
        else if ($slug == 'montana')
            $state = State::where([['state', $slug], ['iso2', 'US']])->first()->toArray();
        else
            $state = State::where('state', $slug)->first()->toArray();

        return $state;
    }
}
