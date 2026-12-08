<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'stok_aktual' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ];
    }
}
