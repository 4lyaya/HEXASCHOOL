<?php

namespace App\Domains\Discussion\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:2'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Konten balasan wajib diisi',
            'content.min' => 'Konten minimal 2 karakter',
        ];
    }
}
