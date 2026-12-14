<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
