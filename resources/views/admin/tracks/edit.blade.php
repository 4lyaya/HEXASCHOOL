@extends('layouts.dashboard')

@section('title', 'Edit Track')
@section('page-title', 'Edit Track')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Edit Track</h3>
        </div>

        <form action="{{ route('admin.tracks.update', $track ?? 0) }}" method="POST" enctype="multipart/form-data"
            class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Nama Track *</label>
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', $track->name ?? '') }}"
                        class="form-input @error('name') border-red-500 @enderror">
                </div>

                <div>
                    <label for="icon" class="form-label">Icon Class</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $track->icon ?? '') }}"
                        class="form-input">
                </div>

                <div>
                    <label for="color" class="form-label">Warna *</label>
                    <input type="color" name="color" id="color" required
                        value="{{ old('color', $track->color ?? '#3B82F6') }}" class="form-input h-10 w-20">
                </div>

                <div>
                    <label for="order" class="form-label">Urutan</label>
                    <input type="number" name="order" id="order" min="0"
                        value="{{ old('order', $track->order ?? 0) }}" class="form-input">
                </div>

                <div>
                    <label for="thumbnail" class="form-label">Thumbnail</label>
                    @if (isset($track) && $track->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $track->thumbnail) }}" alt="Current thumbnail"
                                class="h-20 w-20 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="form-input">
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" required class="form-input">{{ old('description', $track->description ?? '') }}</textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $track->is_active ?? true) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Aktifkan Track</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.tracks.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Update Track</button>
            </div>
        </form>
    </div>
@endsection
