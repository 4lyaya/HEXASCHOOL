<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->course);
    }

    public function rules(): array
    {
        return [
            'track_id' => ['sometimes', 'exists:tracks,id'],
            'title' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('courses')->ignore($this->course->id)
            ],
            'description' => ['sometimes', 'string', 'min:100'],
            'short_description' => ['sometimes', 'string', 'max:255'],
            'level' => ['sometimes', 'in:beginner,intermediate,advanced'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_free' => ['boolean'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['boolean'],
            'learning_objectives' => ['nullable', 'array'],
            'prerequisites' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_free' => $this->boolean('is_free', $this->course->is_free),
            'is_published' => $this->boolean('is_published', $this->course->is_published),
        ]);
    }
}
