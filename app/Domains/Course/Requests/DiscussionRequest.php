<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiscussionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
            'type' => ['required', 'in:question,discussion,announcement'],
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul diskusi wajib diisi',
            'title.min' => 'Judul minimal 5 karakter',
            'content.required' => 'Konten diskusi wajib diisi',
            'content.min' => 'Konten minimal 10 karakter',
            'type.required' => 'Tipe diskusi wajib dipilih',
        ];
    }
}
