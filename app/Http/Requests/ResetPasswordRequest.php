<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // 'confirmed' mewajibkan password_confirmation berisi nilai yang sama.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
