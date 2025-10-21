<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // หรือใส่ logic ตรวจสิทธิ์ตามต้องการ
    }

    public function rules(): array
    {
        return [
            // ตัวอย่าง:
            // 'name' => ['required','string','max:255'],
            // 'email' => ['required','email','max:255'],
            // 'phone' => ['nullable','string','max:20'],
        ];
    }
}
