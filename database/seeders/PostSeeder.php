<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Support\PortalData;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@itn.ac.id')->first();
        $editor = User::query()->where('email', 'editor@itn.ac.id')->first();

        $fallbackAuthor = $admin ?? $editor ?? User::query()->first();

        if ($fallbackAuthor === null) {
            return;
        }

        foreach (PortalData::posts() as $post) {
            $author = $post['type'] === Post::TYPE_BERITA
                ? ($admin ?? $fallbackAuthor)
                : ($editor ?? $fallbackAuthor);

            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'type' => $post['type'],
                    'category' => $post['category'] ?? null,
                    'excerpt' => $post['excerpt'] ?? null,
                    'content' => implode("\n\n", $post['content'] ?? []),
                    'thumbnail' => $post['thumbnail'] ?? null,
                    'published_at' => $post['published_at'] ?? null,
                    'user_id' => $author->id,
                ]
            );
        }
    }
}
