<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\CityCategory;

class ArticleController extends Controller
{
    public function show($slug){
        $article = Article::where('slug', $slug)->first();
        $articles = Article::with('cityCategory')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('pages.article.show', compact('article', 'articles'));
    }

    public function category($slug){
        $category = CityCategory::where('slug', $slug)->firstOrFail();
        $articles = $category->articles()->paginate(8);

        return view('pages.article.category', compact('category', 'articles'));
    }
}
