<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'products'  => Product::latest()->take(6)->get(),
            'articles'  => Article::latest()->take(3)->get(),
            'galleries' => Gallery::latest()->take(6)->get(),
        ]);
    }

    public function about()
    {
        return view('public.about', ['company' => CompanyProfile::first()]);
    }

    public function products(Request $request)
    {
        $categories = Product::select('category')->distinct()->pluck('category');
        $products = Product::when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->latest()->paginate(9)->withQueryString();

        return view('public.products', compact('products', 'categories'));
    }

    public function articles()
    {
        return view('public.articles', ['articles' => Article::latest()->paginate(6)]);
    }

    public function articleShow(string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $others = Article::where('id', '!=', $article->id)->latest()->take(3)->get();

        return view('public.article-show', compact('article', 'others'));
    }

    public function gallery()
    {
        return view('public.gallery', ['galleries' => Gallery::latest()->paginate(12)]);
    }

    public function contact()
    {
        return view('public.contact', ['company' => CompanyProfile::first()]);
    }
}