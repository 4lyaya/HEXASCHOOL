@extends('layouts.dashboard')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Edit Role</h3>
        </div>

        <form action="{{ route('admin.roles.update', $role ?? 0) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Nama Role *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $role->name ?? '') }}"
                        class="form-input @error('name') border-red-500 @enderror">
                </div>

                <div>
                    <label for="color" class="form-label">Warna</label>
                    <input type="color" name="color" id="color"
                        value="{{ old('color', $role->color ?? '#6B7280') }}" class="form-input h-10 w-20">
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-input">{{ old('description', $role->description ?? '') }}</textarea>
            </div>

            <!-- Permissions Checkbox -->
            <div>
                <label class="form-label mb-3">Permissions</label>
                <div class="border rounded-lg p-4 bg-gray-50 space-y-4">
                    @if (isset($permissions) && count($permissions) > 0)
                        @foreach ($permissions as $group => $groupPermissions)
                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">{{ $group }}</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                    @foreach ($groupPermissions as $permission)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission['id'] }}"
                                                {{ in_array($permission['id'], $rolePermissions ?? []) ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span class="ml-2 text-sm text-gray-600">{{ $permission['name'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-500 text-sm">Belum ada permissions yang tersedia.</p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.roles.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Update Role</button>
            </div>
        </form>
    </div>
@endsection
