<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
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
            'degree' => ['required', 'string', Rule::in(StudyProgram::DEGREES)],
            'accreditation' => ['required', 'string', 'max:100'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'duration' => ['nullable', 'string', 'max:50'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:200'],
            'description' => ['required', 'string'],
            'highlights' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'degree' => 'jenjang',
            'accreditation' => 'akreditasi',
            'faculty' => 'fakultas',
            'duration' => 'masa studi',
            'credits' => 'jumlah SKS',
            'description' => 'deskripsi',
            'highlights' => 'keunggulan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.in' => 'Jenjang harus S1, S2, atau D4.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'credits.integer' => 'Jumlah SKS harus berupa angka.',
        ];
    }
}
