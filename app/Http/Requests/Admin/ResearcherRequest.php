<?php

namespace App\Http\Requests\Admin;

use App\Models\Researcher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearcherRequest extends FormRequest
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
        $researcher = $this->route('researcher');
        $ignoreId = $researcher instanceof Researcher ? $researcher->id : $researcher;

        return [
            'name' => ['required', 'string', 'max:200'],
            'nidn' => [
                'required',
                'string',
                'max:30',
                Rule::unique('researchers', 'nidn')->ignore($ignoreId),
            ],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            'position' => ['nullable', 'string', 'max:100'],
            'expertise' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama peneliti',
            'nidn' => 'NIDN',
            'study_program_id' => 'program studi',
            'position' => 'jabatan fungsional',
            'expertise' => 'bidang keahlian',
            'email' => 'email',
            'bio' => 'biografi singkat',
            'photo' => 'foto profil',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama peneliti wajib diisi.',
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah digunakan oleh peneliti lain.',
            'expertise.required' => 'Bidang keahlian wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak ditemukan.',
            'photo.image' => 'Foto profil harus berupa berkas gambar.',
            'photo.mimes' => 'Format foto profil harus jpg, jpeg, png, atau webp.',
            'photo.max' => 'Ukuran foto profil maksimal 4 MB.',
        ];
    }
}
