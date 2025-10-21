<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id ?? null;

        return [
            'name'    => ['required','string','max:150'],
            'email'   => ['required','email','max:150', Rule::unique('users','email')->ignore($userId)],
            'phone'   => ['nullable','string','max:30'],
            'village' => ['nullable','string','max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'กรุณากรอกชื่อ-สกุล',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique'   => 'อีเมลนี้ถูกใช้แล้ว',
        ];
    }
}
