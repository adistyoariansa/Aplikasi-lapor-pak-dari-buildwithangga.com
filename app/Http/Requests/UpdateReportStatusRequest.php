<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    public function rules(): array
    {
        return [
            'report_id'=>'required|exists:reports,id',
            'image'=>'nullable|file',
            'status'=>'required|string',
            'description'=>'required|string'
        ];
    }
}
