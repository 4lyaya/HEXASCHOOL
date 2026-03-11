@extends('layouts.dashboard')

@section('title', 'Backup Management')
@section('page-title', 'Backup Management')

@section('content')
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Database & File Backups</h3>
            <div class="flex space-x-2">
                <button onclick="showCreateBackupModal()" class="btn-primary">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Backup
                </button>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6 bg-gray-50">
            <div class="bg-white rounded-lg p-4 shadow-sm">
                <p class="text-sm text-gray-500">Total Backups</p>
                <p class="text-2xl font-bold text-gray-900" id="total-backups">{{ $stats['total_backups'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-lg p-4 shadow-sm">
                <p class="text-sm text-gray-500">Total Size</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_size'] ?? '0 B' }}</p>
            </div>
            <div class="bg-white rounded-lg p-4 shadow-sm">
                <p class="text-sm text-gray-500">Last Backup</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['last_backup'] ?? 'Never' }}</p>
            </div>
        </div>

        <!-- Backups List -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Filename</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Modified</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($backups as $backup)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($backup['type'] == 'sql')
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                        </svg>
                                    @endif
                                    <span class="text-sm font-medium text-gray-900">{{ $backup['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    {{ $backup['type'] == 'sql' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ strtoupper($backup['type']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $backup['size'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $backup['last_modified'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('super-admin.backups.download', $backup['name']) }}"
                                       class="text-blue-600 hover:text-blue-900"
                                       title="Download">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                    <button onclick="showRestoreModal('{{ $backup['name'] }}', '{{ $backup['type'] }}')"
                                            class="text-green-600 hover:text-green-900"
                                            title="Restore">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('super-admin.backups.destroy', $backup['name']) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this backup?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900"
                                                title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                <p class="text-gray-500">No backups found</p>
                                <button onclick="showCreateBackupModal()" class="btn-primary mt-4">
                                    Create First Backup
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Backup Modal -->
    <div id="createBackupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Backup</h3>
                <form action="{{ route('super-admin.backups.create') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Backup Type</label>
                        <div class="space-y-2 mt-2">
                            <label class="flex items-center">
                                <input type="radio" name="type" value="database" checked class="mr-2">
                                <span>Database Only</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="type" value="files" class="mr-2">
                                <span>Files Only</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="type" value="full" class="mr-2">
                                <span>Full Backup (Database + Files)</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideCreateBackupModal()" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Create Backup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Restore Modal -->
    <div id="restoreModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Restore Backup</h3>
                <form id="restoreForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Restore Type</label>
                        <div class="space-y-2 mt-2" id="restoreTypeOptions">
                            <!-- Will be filled by JavaScript -->
                        </div>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    <strong>Warning:</strong> Restoring will overwrite existing data. Make sure you have a current backup.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideRestoreModal()" class="btn-secondary">Cancel</button>
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Restore</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function showCreateBackupModal() {
        document.getElementById('createBackupModal').classList.remove('hidden');
    }

    function hideCreateBackupModal() {
        document.getElementById('createBackupModal').classList.add('hidden');
    }

    function showRestoreModal(filename, type) {
        const modal = document.getElementById('restoreModal');
        const form = document.getElementById('restoreForm');
        const options = document.getElementById('restoreTypeOptions');

        form.action = '{{ route("super-admin.backups.restore", "") }}/' + filename;

        if (type === 'sql') {
            options.innerHTML = `
                <label class="flex items-center">
                    <input type="radio" name="type" value="database" checked class="mr-2">
                    <span>Restore Database</span>
                </label>
            `;
        } else if (type === 'zip') {
            options.innerHTML = `
                <label class="flex items-center">
                    <input type="radio" name="type" value="files" checked class="mr-2">
                    <span>Restore Files</span>
                </label>
            `;
        } else {
            options.innerHTML = `
                <label class="flex items-center">
                    <input type="radio" name="type" value="database" checked class="mr-2">
                    <span>Restore Database</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="type" value="files" class="mr-2">
                    <span>Restore Files</span>
                </label>
            `;
        }

        modal.classList.remove('hidden');
    }

    function hideRestoreModal() {
        document.getElementById('restoreModal').classList.add('hidden');
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('fixed')) {
            hideCreateBackupModal();
            hideRestoreModal();
        }
    }
</script>
@endpush
