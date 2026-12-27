<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(Post::TYPES)],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'type' => 'jenis konten',
            'category' => 'kategori',
            'excerpt' => 'ringkasan',
            'content' => 'isi konten',
            'published_at' => 'tanggal terbit',
            'thumbnail' => 'gambar sampul',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'type.in' => 'Jenis konten harus berupa berita atau pengumuman.',
            'thumbnail.image' => 'Gambar sampul harus berupa berkas gambar.',
            'thumbnail.mimes' => 'Format gambar sampul harus jpg, jpeg, png, atau webp.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 4 MB.',
        ];
    }
}
