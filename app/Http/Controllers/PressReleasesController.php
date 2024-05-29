<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use App\Models\PressRelease;
use Illuminate\Http\Request;

class PressReleasesController extends Controller
{
    public function index(Request $request)
    {
        $pressReleases = PressRelease::getActive()->orderByDesc('created')->paginate(10);
        return view('press-release.index', compact('pressReleases'));
    }

    public function view(Request $request, $slug)
    {
        $prNews = PressRelease::where('slug', $slug)->firstOrFail();

        if ($prNews->is_active == 0 && CheckSSO::activeGuard() != 'admin')
            abort(404);

        $metaTitle = $prNews->meta_title;
        $metaDescription = $prNews->meta_description;

        $similarPrNews = PressRelease::getActive()->whereNot('slug', $slug)->orderByDesc('created')->take(4)->get();

        return view('press-release.view',compact('prNews', 'similarPrNews', 'metaTitle', 'metaDescription'));
    }
}
