@extends('layouts.dashboard')

@section('title', 'System Information')
@section('page-title', 'System Information')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- System Info -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">System Information</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-3">
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Laravel Version</dt>
                        <dd class="text-sm text-gray-900">{{ $systemInfo['laravel_version'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">PHP Version</dt>
                        <dd class="text-sm text-gray-900">{{ $systemInfo['php_version'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Environment</dt>
                        <dd class="text-sm">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $systemInfo['environment'] == 'production' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($systemInfo['environment']) }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Debug Mode</dt>
                        <dd class="text-sm">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $systemInfo['debug_mode'] ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                {{ $systemInfo['debug_mode'] ? 'Enabled' : 'Disabled' }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">App URL</dt>
                        <dd class="text-sm text-gray-900">{{ $systemInfo['url'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Timezone</dt>
                        <dd class="text-sm text-gray-900">{{ $systemInfo['timezone'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Locale</dt>
                        <dd class="text-sm text-gray-900">{{ $systemInfo['locale'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Server Info -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Server Information</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-3">
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Server Software</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['server_software'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Server Name</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['server_name'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Server Port</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['server_port'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Document Root</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['document_root'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Database Connection</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['database_connection'] }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-sm font-medium text-gray-500">Database Name</dt>
                        <dd class="text-sm text-gray-900">{{ $serverInfo['database_name'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- PHP Extensions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">PHP Extensions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($extensionsStatus as $ext => $loaded)
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 mr-2">{{ $ext }}</span>
                        @if($loaded)
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Directory Permissions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Directory Permissions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($writablePaths as $path => $writable)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">{{ $path }}</span>
                        @if($writable)
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Writable
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                Not Writable
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Storage Link -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Storage Link</h3>
        </div>
        <div class="p-6">
            @if($storageLink)
                <div class="flex items-center text-green-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm">Storage link is configured correctly</span>
                </div>
            @else
                <div class="flex items-center text-yellow-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm">Storage link is not configured. Run <code>php artisan storage:link</code></span>
                </div>
            @endif
        </div>
    </div>
@endsection
