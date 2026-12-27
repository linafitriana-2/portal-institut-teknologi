<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));

        if (! in_array($type, Post::TYPES, true)) {
            $type = '';
        }

        $posts = Post::query()
            ->with('user')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->whereLike('title', $like)
                        ->orWhereLike('slug', $like)
                        ->orWhereLike('category', $like);
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'q', 'type'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'type' => Post::TYPE_BERITA,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = SlugGenerator::unique(Post::class, $data['title']);
        $data['user_id'] = $request->user()->id;

        if (blank($data['excerpt'] ?? null)) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 160);
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = Media::store($request->file('thumbnail'), 'posts');
        } else {
            unset($data['thumbnail']);
        }

        Post::create($data);

        $label = $data['type'] === Post::TYPE_BERITA ? 'Berita' : 'Pengumuman';

        return redirect()
            ->route('admin.posts.index')
            ->with('status', $label.' berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['excerpt'] ?? null)) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 160);
        }

        if ($request->hasFile('thumbnail')) {
            Media::delete($post->thumbnail);
            $data['thumbnail'] = Media::store($request->file('thumbnail'), 'posts');
        } else {
            unset($data['thumbnail']);
        }

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Media::delete($post->thumbnail);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Konten berhasil dihapus.');
    }
}
