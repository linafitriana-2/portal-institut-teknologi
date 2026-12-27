<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function berita(Request $request): View
    {
        return $this->listing($request, 'berita');
    }

    public function pengumuman(Request $request): View
    {
        return $this->listing($request, 'pengumuman');
    }

    public function show(string $slug): View
    {
        $post = PortalData::findPost($slug);

        abort_if($post === null, 404);

        $related = PortalData::postsByType($post['type'])
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        return view('posts.show', compact('post', 'related'));
    }

    protected function listing(Request $request, string $type): View
    {
        $allPosts = PortalData::postsByType($type);

        $categories = $allPosts
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();

        $category = trim((string) $request->query('kategori', ''));

        if ($category !== '' && ! $categories->contains($category)) {
            $category = '';
        }

        $filtered = $category === ''
            ? $allPosts
            : $allPosts->where('category', $category)->values();

        $paginator = PortalData::paginate($filtered, 4, $request);

        $counts = [
            'berita' => PortalData::postsByType('berita')->count(),
            'pengumuman' => PortalData::postsByType('pengumuman')->count(),
        ];

        return view('posts.index', [
            'type' => $type,
            'posts' => $paginator,
            'categories' => $categories,
            'category' => $category,
            'counts' => $counts,
            'totalAll' => $allPosts->count(),
            'totalFiltered' => $filtered->count(),
        ]);
    }
}
