<?php

namespace App\Http\Controllers;

use App\Models\PressRelease;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PressReleasesController extends Controller
{
    public function index(Request $request)
    {
        return view('press-release.index');
    }

    public function view(Request $request)
    {
        $prNews = PressRelease::where([
            'id' => 1
        ])->firstOrFail();
        return view('press-release.view',compact('prNews'));
    }
}
