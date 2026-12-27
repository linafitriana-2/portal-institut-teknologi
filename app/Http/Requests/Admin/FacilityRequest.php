<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'highlights' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama fasilitas',
            'category' => 'kategori',
            'location' => 'lokasi',
            'description' => 'deskripsi',
            'image' => 'foto fasilitas',
            'highlights' => 'fitur unggulan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image' => 'Foto fasilitas harus berupa berkas gambar.',
            'image.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ];
    }
}
