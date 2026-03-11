@extends('layouts.dashboard')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Ubah Password</h3>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="max-w-lg">
                <div>
                    <label for="current_password" class="form-label">Password Saat Ini *</label>
                    <input type="password" name="current_password" id="current_password" required
                        class="form-input @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="new_password" class="form-label">Password Baru *</label>
                    <input type="password" name="new_password" id="new_password" required
                        class="form-input @error('new_password') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
                    @error('new_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru *</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                        class="form-input">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('profile.show') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Ubah Password</button>
            </div>
        </form>
    </div>
@endsection
