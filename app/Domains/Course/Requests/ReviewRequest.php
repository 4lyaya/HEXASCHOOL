<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:10', 'max:2000'],
            'pros' => ['nullable', 'array', 'max:5'],
            'pros.*' => ['string', 'max:255'],
            'cons' => ['nullable', 'array', 'max:5'],
            'cons.*' => ['string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Rating wajib diisi',
            'rating.min' => 'Rating minimal 1',
            'rating.max' => 'Rating maksimal 5',
            'content.required' => 'Konten review wajib diisi',
            'content.min' => 'Konten review minimal 10 karakter',
            'content.max' => 'Konten review maksimal 2000 karakter',
            'pros.max' => 'Maksimal 5 poin kelebihan',
            'cons.max' => 'Maksimal 5 poin kekurangan',
        ];
    }
}
