<?php

namespace App\Domains\Course\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderLessonsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->course);
    }

    public function rules(): array
    {
        return [
            'order' => ['required', 'array', 'min:1'],
            'order.*.id' => ['required', 'exists:lessons,id'],
            'order.*.sort_order' => ['required', 'integer', 'min:0'],
            'order.*.section_id' => ['nullable', 'exists:course_sections,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'order.required' => 'Data order wajib diisi',
            'order.array' => 'Format order tidak valid',
            'order.*.id.required' => 'ID lesson wajib diisi',
            'order.*.id.exists' => 'Lesson tidak ditemukan',
            'order.*.sort_order.required' => 'Urutan lesson wajib diisi',
            'order.*.sort_order.integer' => 'Urutan lesson harus berupa angka',
        ];
    }
}
