<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Course::class);
    }

    public function rules(): array
    {
        return [
            'track_id' => ['required', 'exists:tracks,id'],
            'title' => ['required', 'string', 'max:255', 'unique:courses,title'],
            'description' => ['required', 'string', 'min:100'],
            'short_description' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_free' => ['boolean'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'learning_objectives' => ['nullable', 'array'],
            'prerequisites' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul course wajib diisi',
            'title.unique' => 'Judul course sudah digunakan',
            'description.required' => 'Deskripsi course wajib diisi',
            'description.min' => 'Deskripsi minimal 100 karakter',
            'track_id.required' => 'Track wajib dipilih',
            'level.required' => 'Level course wajib dipilih',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_free' => $this->boolean('is_free', false),
        ]);
    }
}
