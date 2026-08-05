<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        // Artikel terbaru untuk ditampilkan sebagai featured
        $featured = Post::published()
            ->with('category')
            ->latest('published_at')
            ->first();

        // Sisanya masuk grid, tanpa yang sudah jadi featured
        $posts = Post::published()
            ->with('category')
            ->when($featured, fn ($query) => $query->where('id', '!=', $featured->id))
            ->latest('published_at')
            ->paginate(9);

        return view('blog.index', compact('posts', 'featured'));
    }

    public function show(Post $post): View
    {
        abort_unless(
            $post->status === 'published' && $post->published_at <= now(),
            404
        );

        $post->increment('views');

        // Prioritaskan artikel sekategori, tapi tetap penuhi sampai 3
        $related = Post::published()
            ->with('category')
            ->where('id', '!=', $post->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$post->category_id])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }
}