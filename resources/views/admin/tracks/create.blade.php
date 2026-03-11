@extends('layouts.dashboard')

@section('title', 'Tambah Track')
@section('page-title', 'Tambah Track Baru')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Tambah Track</h3>
        </div>

        <form action="{{ route('admin.tracks.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Nama Track *</label>
                    <input type="text" name="name" id="name" required
                        class="form-input @error('name') border-red-500 @enderror" placeholder="Contoh: Data Science">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="form-label">Slug *</label>
                    <input type="text" name="slug" id="slug" required
                        class="form-input @error('slug') border-red-500 @enderror" placeholder="Contoh: data-science">
                </div>

                <div>
                    <label for="icon" class="form-label">Icon Class</label>
                    <input type="text" name="icon" id="icon" class="form-input" placeholder="Contoh: fa-brain">
                </div>

                <div>
                    <label for="color" class="form-label">Warna *</label>
                    <input type="color" name="color" id="color" value="#3B82F6" required
                        class="form-input h-10 w-20">
                </div>

                <div>
                    <label for="order" class="form-label">Urutan</label>
                    <input type="number" name="order" id="order" value="0" min="0" class="form-input">
                </div>

                <div>
                    <label for="thumbnail" class="form-label">Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="form-input">
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" required
                    class="form-input @error('description') border-red-500 @enderror"
                    placeholder="Deskripsi lengkap tentang track ini..."></textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Aktifkan Track</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.tracks.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Track</button>
            </div>
        </form>
    </div>
@endsection
