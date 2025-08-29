<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\Banner;

class LandingController extends Controller
{
    public function index(){

        // $banners = Banner::all();
        // $featureds = Article::where('is_featured', true)->get();
        $banners = Banner::with('article.cityCategory')->get();
        $featureds = Article::with('cityCategory')
            ->where('is_featured', true)
            ->latest()
            ->get()
            ->groupBy(fn($article) => $article->cityCategory->city ?? 'Tanpa Kota')
            ->map(fn($articles) => $articles->take(4));



        return view('pages.landing', compact('banners', 'featureds'));
    }
}
