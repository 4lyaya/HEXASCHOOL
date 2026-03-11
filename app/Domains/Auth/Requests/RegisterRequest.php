<?php
// app/Domains/Auth/Requests/RegisterRequest.php

namespace App\Domains\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'username' => [
                'nullable',
                'string',
                'min:3',
                'max:50',
                'unique:users',
                'alpha_dash',
                'regex:/^[a-zA-Z0-9_-]+$/',
                'not_regex:/\s/',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), // Cek apakah password pernah bocor
            ],
            'track_id' => ['required', 'exists:tracks,id,is_active,1'], // Hanya track aktif
            'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other'],
            'terms' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.regex' => 'Format email tidak valid.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, underscore (_), dan strip (-).',
            'username.regex' => 'Username tidak boleh mengandung spasi.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.uncompromised' => 'Password ini telah ditemukan dalam kebocoran data. Silakan gunakan password lain.',
            'track_id.required' => 'Pilih jalur karir Anda.',
            'track_id.exists' => 'Jalur karir tidak tersedia.',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini.',
            'date_of_birth.after' => 'Tanggal lahir tidak valid.',
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->email)),
            ]);
        }

        if ($this->has('username')) {
            $this->merge([
                'username' => strtolower(trim($this->username)),
            ]);
        }
    }

    public function getUserData(): array
    {
        return [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'username' => $this->input('username'),
            'password' => $this->input('password'),
            'track_id' => $this->input('track_id'),
            'date_of_birth' => $this->input('date_of_birth'),
            'school_name' => $this->input('school_name'),
            'gender' => $this->input('gender'),
        ];
    }
}
