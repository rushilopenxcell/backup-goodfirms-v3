<?php

namespace App\Http\Controllers;

use App\Models\Glossary;
use Illuminate\Http\Request;
use App\Models\GlossaryCategory;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Str;
use Symfony\Component\VarDumper\VarDumper;

class GlossariesController extends Controller
{
    public function index(Request $request): Factory|View|Application
    {
        $search = $categorySlug = '';

        if ($request->input('s')) {
            $search = $request->input('s');
        }

        if (!empty($search)) {
            $glossaries = Glossary::where('is_active', 1)->where('title', 'LIKE', "%". $search . "%")->get();
        }
        else {

            $glossaries = Glossary::where('is_active', 1)->where('category_id', 1)->get();
            $categorySlug = 'a';
        }

        return view('glossary.index', compact('glossaries', 'categorySlug', 'search'));
    }

    public function view($slug): Factory|View|Redirector|RedirectResponse|Application
    {
        if (empty($slug)) {
            return redirect(session()->pull('from', "/"))->with('error', config('global.INVALID_URL'));
        }

        $glossaryDetail = Glossary::where(['slug' => $slug])->where('is_active', 1)->first();

        if (empty($glossaryDetail)) {
            abort(404);
        }

        $metaKeywords = '';
        $metaTitle = $glossaryDetail->question ?? 'Glossary';
        $metaDescription = $glossaryDetail->content;

        return view('glossary.view', compact('glossaryDetail', 'metaKeywords', 'metaTitle', 'metaDescription'));
    }

    public function category($categorySlug): Factory|View|Application
    {
        if (empty($categorySlug)) {
            abort(404);
        }

        $glossaryCategory = GlossaryCategory::where(['slug' => $categorySlug])
            ->first();

        if (empty($glossaryCategory)) {
            abort(404);
        }

        $glossaries = Glossary::where('is_active', 1)
            ->where('category_id', $glossaryCategory->id)
            ->get();

        if ($glossaries->isEmpty()) {
            abort(404);
        }

        return view('glossary.index', compact('glossaries', 'glossaryCategory'));
    }
}
