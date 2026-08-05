<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $models = CarModel::active()
            ->orderBy('order')
            ->get(['slug', 'updated_at']);

        $posts = Post::published()
            ->latest('published_at')
            ->get(['slug', 'updated_at']);

        $content = view('sitemap', compact('models', 'posts'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}