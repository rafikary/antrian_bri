<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAkunRequest extends FormRequest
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
            
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $this->route('akun'),
            'password' => 'nullable|string|max:255',
            'role' => 'required|string|in:headadmin,admin,teller,cs',
            'cabang_id' => 'required|exists:cabangs,id',
        ];
    }
}
