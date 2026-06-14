<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahap' => 'required|in:refleksi,afektif',
            'pertanyaan' => 'required|string',
            'contoh_penyampaian' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'tahap.required' => 'Tahap wajib dipilih.',
            'tahap.in' => 'Tahap harus refleksi atau afektif.',
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
        ];
    }
}
