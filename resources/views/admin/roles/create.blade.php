@extends('layouts.dashboard')

@section('title', 'Tambah Role')
@section('page-title', 'Tambah Role Baru')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Tambah Role</h3>
        </div>

        <form action="{{ route('admin.roles.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Nama Role *</label>
                    <input type="text" name="name" id="name" required
                        class="form-input @error('name') border-red-500 @enderror" placeholder="Contoh: Editor">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="form-label">Slug *</label>
                    <input type="text" name="slug" id="slug" required
                        class="form-input @error('slug') border-red-500 @enderror" placeholder="Contoh: editor">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="level" class="form-label">Level *</label>
                    <input type="number" name="level" id="level" required min="0" max="999"
                        class="form-input @error('level') border-red-500 @enderror" placeholder="Contoh: 50">
                    <p class="mt-1 text-xs text-gray-500">999 = Super Admin, 100 = Admin, 50 = Instructor, 10 = Student</p>
                </div>

                <div>
                    <label for="color" class="form-label">Warna</label>
                    <input type="color" name="color" id="color" value="#6B7280" class="form-input h-10 w-20">
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                    class="form-input @error('description') border-red-500 @enderror"></textarea>
            </div>

            <!-- Permissions Checkbox -->
            <div>
                <label class="form-label mb-3">Permissions</label>
                <div class="border rounded-lg p-4 bg-gray-50">
                    <p class="text-gray-500 text-sm">Permissions akan ditampilkan di sini setelah tersedia.</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.roles.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Role</button>
            </div>
        </form>
    </div>
@endsection
