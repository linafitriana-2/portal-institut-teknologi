<?php

namespace App\Http\Requests\Admin;

use App\Models\Publication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicationRequest extends FormRequest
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
            'researcher_id' => ['required', 'integer', 'exists:researchers,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(Publication::TYPES)],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'venue' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'identifier' => ['nullable', 'string', 'max:150'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'abstract' => ['required', 'string'],
            'doi_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'researcher_id' => 'peneliti',
            'title' => 'judul publikasi',
            'type' => 'jenis publikasi',
            'year' => 'tahun terbit',
            'venue' => 'jurnal / prosiding / penerbit',
            'publisher' => 'penerbit',
            'identifier' => 'DOI / ISBN / nomor paten',
            'keywords' => 'kata kunci',
            'abstract' => 'abstrak',
            'doi_url' => 'tautan DOI',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'researcher_id.required' => 'Peneliti wajib dipilih.',
            'researcher_id.exists' => 'Peneliti yang dipilih tidak ditemukan.',
            'title.required' => 'Judul publikasi wajib diisi.',
            'type.in' => 'Jenis publikasi harus Jurnal, Prosiding, Buku, atau Riset.',
            'year.required' => 'Tahun terbit wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa angka.',
            'year.min' => 'Tahun terbit tidak valid.',
            'year.max' => 'Tahun terbit tidak valid.',
            'venue.required' => 'Nama jurnal/prosiding/penerbit wajib diisi.',
            'abstract.required' => 'Abstrak wajib diisi.',
            'doi_url.url' => 'Tautan DOI harus berupa URL yang valid.',
        ];
    }
}
