<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function berita(Request $request): View
    {
        return $this->listing($request, Post::TYPE_BERITA);
    }

    public function pengumuman(Request $request): View
    {
        return $this->listing($request, Post::TYPE_PENGUMUMAN);
    }

    public function show(string $slug): View
    {
        $post = Post::with('user')->where('slug', $slug)->firstOrFail();

        $related = Post::query()
            ->where('type', $post->type)
            ->where('slug', '!=', $slug)
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'related'));
    }

    protected function listing(Request $request, string $type): View
    {
        $categories = Post::query()
            ->where('type', $type)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $category = trim((string) $request->query('kategori', ''));

        if ($category !== '' && ! $categories->contains($category)) {
            $category = '';
        }

        $query = Post::query()
            ->with('user')
            ->where('type', $type)
            ->when($category !== '', fn ($builder) => $builder->where('category', $category));

        $posts = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(4)
            ->withQueryString();

        $counts = [
            'berita' => Post::berita()->count(),
            'pengumuman' => Post::pengumuman()->count(),
        ];

        $totalAll = $counts[$type];

        return view('posts.index', [
            'type' => $type,
            'posts' => $posts,
            'categories' => $categories,
            'category' => $category,
            'counts' => $counts,
            'totalAll' => $totalAll,
            'totalFiltered' => $posts->total(),
        ]);
    }
}
