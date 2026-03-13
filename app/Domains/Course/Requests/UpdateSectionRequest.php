<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->course);
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'Judul section maksimal 255 karakter',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_published' => $this->boolean('is_published', $this->section->is_published),
        ]);
    }
}
