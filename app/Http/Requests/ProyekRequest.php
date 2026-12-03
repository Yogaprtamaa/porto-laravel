<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProyekRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'kategori_id' => ['nullable', 'integer', 'exists:tbl_kategori,id_kategori'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'link' => ['required', 'string', 'max:255'],
            'label_link' => ['required', 'string', 'max:80'],
            'gaya_link' => ['required', 'in:primary,outline'],
            'urutan' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'judul.required' => 'Judul proyek wajib diisi.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi.',
            'gambar.required' => 'Path atau URL gambar wajib diisi.',
            'link.required' => 'Link proyek wajib diisi.',
            'label_link.required' => 'Label tombol wajib diisi.',
            'gaya_link.in' => 'Gaya tombol harus primary atau outline.',
            'urutan.required' => 'Urutan tampil wajib diisi.',
            'urutan.integer' => 'Urutan harus berupa bilangan bulat.',
            'urutan.min' => 'Urutan tidak boleh negatif.',
        ];
    }
}
