<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Aturan input supplier, dipakai untuk tambah dan ubah.
class SupplierRequest extends FormRequest
{
    // Hak akses Admin sudah dicek middleware di route.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_supplier' => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
