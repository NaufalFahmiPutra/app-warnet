<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTopupRequest extends FormRequest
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
            'member_id' => 'required|exists:members,id',
            'nominal' => 'required|integer|min:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'member_id.required' => 'Member wajib dipilih.',
            'member_id.exists' => 'Member tidak ditemukan.',
            'nominal.required' => 'Nominal top-up wajib diisi.',
            'nominal.integer' => 'Nominal top-up harus bilangan bulat.',
            'nominal.min' => 'Nominal top-up minimal Rp 1.000.',
        ];
    }
}
