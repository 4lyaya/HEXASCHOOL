<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->lesson);
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string'],
            'section_id' => ['nullable', 'exists:course_sections,id'],
            'type' => ['sometimes', 'in:video,text,quiz,assignment'],
            'video_url' => ['nullable', 'url', 'required_if:type,video'],
            'video_provider' => ['nullable', 'in:youtube,vimeo,local', 'required_if:type,video'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'is_free' => ['boolean'],
            'is_published' => ['boolean'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'Judul lesson maksimal 255 karakter',
            'video_url.required_if' => 'URL video wajib diisi untuk tipe video',
            'video_url.url' => 'Format URL video tidak valid',
            'duration_minutes.integer' => 'Durasi harus berupa angka',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_free' => $this->boolean('is_free', $this->lesson->is_free),
            'is_published' => $this->boolean('is_published', $this->lesson->is_published),
        ]);
    }
}
