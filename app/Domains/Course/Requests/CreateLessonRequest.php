<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Lesson::class);
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'section_id' => ['nullable', 'exists:course_sections,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required_if:type,text', 'nullable', 'string'],
            'type' => ['required', 'in:video,text,quiz'],
            'video_url' => ['required_if:type,video', 'nullable', 'url'],
            'video_provider' => ['required_if:type,video', 'nullable', 'in:youtube,vimeo,local'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'is_free' => ['boolean'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul lesson wajib diisi',
            'type.required' => 'Tipe lesson wajib dipilih',
            'video_url.required_if' => 'URL video wajib diisi untuk tipe video',
            'content.required_if' => 'Konten wajib diisi untuk tipe text',
        ];
    }
}
