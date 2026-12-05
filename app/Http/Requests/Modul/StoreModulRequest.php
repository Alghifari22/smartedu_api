<?php

namespace App\Http\Requests\Modul;

use Illuminate\Foundation\Http\FormRequest;

class StoreModulRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'kelas' => ['required', 'string', 'max:255'],
            'mapel_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'file' => ['nullable', 'file', 'max:5120', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'file.mimes' => 'Tipe file harus berupa pdf, doc, docx, ppt, pptx, jpg, jpeg, atau png.',
            'file.uploaded' => 'File gagal diunggah, periksa ukuran file.',
        ];
    }
}
