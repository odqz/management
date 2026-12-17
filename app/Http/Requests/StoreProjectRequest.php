<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'proj_name' => 'required|string|max:120',
            'proj_description' => 'required|string',
            'proj_status' => 'required|string',
            'proj_type' => 'required|string',
            'proj_access_code' => 'required|string|min:6|max:6|uppercase|alpha_num:ascii',
        ];
    }
}
