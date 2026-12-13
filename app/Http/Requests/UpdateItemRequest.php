<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $item = $this->route('item');
        $itemId = is_object($item) ? $item->id : $item;

        return [
            'kode_barang' => [
                'required',
                'string',
                'max:100',
                Rule::unique('items', 'kode_barang')->ignore($itemId),
            ],
            'nama_barang' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ];
    }
}