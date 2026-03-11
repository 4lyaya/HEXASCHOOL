@extends('layouts.dashboard')

@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Edit Profil</h3>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <!-- Avatar -->
                <div class="sm:col-span-2">
                    <label class="form-label">Foto Profil</label>
                    <div class="flex items-center space-x-4">
                        <div class="h-16 w-16 rounded-full bg-primary-100 flex items-center justify-center overflow-hidden">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                                class="h-full w-full object-cover">
                        </div>
                        <div>
                            <input type="file" name="avatar" id="avatar" accept="image/*" class="text-sm">
                            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG. Maks: 1MB</p>
                        </div>
                    </div>
                    @error('avatar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', auth()->user()->name) }}"
                        class="form-input @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" name="email" id="email" required
                        value="{{ old('email', auth()->user()->email) }}"
                        class="form-input @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username"
                        value="{{ old('username', auth()->user()->username) }}"
                        class="form-input @error('username') border-red-500 @enderror">
                    @error('username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="form-label">No. Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone) }}"
                        class="form-input @error('phone') border-red-500 @enderror">
                </div>

                <div>
                    <label for="school_name" class="form-label">Nama Sekolah</label>
                    <input type="text" name="school_name" id="school_name"
                        value="{{ old('school_name', auth()->user()->school_name) }}" class="form-input">
                </div>

                <div>
                    <label for="date_of_birth" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" id="date_of_birth"
                        value="{{ old('date_of_birth', auth()->user()->date_of_birth?->format('Y-m-d')) }}"
                        class="form-input">
                </div>

                <div>
                    <label for="gender" class="form-label">Jenis Kelamin</label>
                    <select name="gender" id="gender" class="form-input">
                        <option value="">Pilih</option>
                        <option value="male" {{ old('gender', auth()->user()->gender) == 'male' ? 'selected' : '' }}>
                            Laki-laki</option>
                        <option value="female" {{ old('gender', auth()->user()->gender) == 'female' ? 'selected' : '' }}>
                            Perempuan</option>
                        <option value="other" {{ old('gender', auth()->user()->gender) == 'other' ? 'selected' : '' }}>
                            Lainnya</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea name="bio" id="bio" rows="4" class="form-input">{{ old('bio', auth()->user()->bio) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('profile.show') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
