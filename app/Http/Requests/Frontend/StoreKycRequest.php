<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreKycRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|max:255,string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'full_address' => 'required|max:255,string',
            'document_type' => 'required|in:passport,driving_license,id_card',
            'document_scan_copy' => 'required|mimes:png,pdf,csv,docx|max:10000'
        ];
    }
}
