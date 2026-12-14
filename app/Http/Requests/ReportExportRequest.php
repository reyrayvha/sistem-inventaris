<?php

namespace App\Http\Requests;

// Filter sama dengan laporan, ditambah format file.
class ReportExportRequest extends ReportFilterRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'format' => ['required', 'in:pdf,xlsx'],
        ];
    }
}
