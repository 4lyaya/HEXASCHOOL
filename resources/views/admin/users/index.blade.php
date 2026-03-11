@extends('layouts.dashboard')

@section('title', 'User Management')
@section('page-title', 'Manajemen User')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Daftar User</h3>
            <div class="flex space-x-2">
                <input type="text" placeholder="Cari user..." class="form-input text-sm w-64">
                <button class="btn-primary text-xs">+ Tambah User</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Track
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            Belum ada data user
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Menampilkan 0 dari 0 user</span>
                <div class="flex space-x-1">
                    <button class="px-3 py-1 border rounded text-sm disabled:opacity-50" disabled>Prev</button>
                    <button class="px-3 py-1 border rounded text-sm disabled:opacity-50" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection
