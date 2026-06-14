<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mata_pelajaran' => 'required|string|max:255',
            'topik' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'total_pertemuan' => 'required|integer|min:1',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'mata_pelajaran.required' => 'Mata pelajaran wajib diisi.',
            'topik.required' => 'Topik wajib diisi.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas tidak ditemukan.',
            'student_ids.required' => 'Pilih minimal 1 siswa.',
            'student_ids.min' => 'Pilih minimal 1 siswa.',
        ];
    }
}
