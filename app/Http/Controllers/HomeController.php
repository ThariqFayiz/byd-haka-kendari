<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Ambil 3 artikel terbaru buat ditampilkan di homepage
        $latestPosts = Post::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        // Ambil model mobil aktif buat section lineup
        $models = CarModel::active()
            ->with('variants')
            ->orderBy('order')
            ->orderBy('name')
            ->take(4)
            ->get();

        return view('home', compact('latestPosts', 'models'));
    }
}