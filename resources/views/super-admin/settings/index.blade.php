@extends('layouts.dashboard')

@section('title', 'System Settings')
@section('page-title', 'System Settings')

@section('content')
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Cache Management</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <form action="{{ route('super-admin.system.cache-clear') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="config">
                    <button type="submit" class="w-full p-4 bg-gray-50 rounded-lg text-center hover:bg-gray-100 transition">
                        <svg class="w-8 h-8 mx-auto text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        <span class="text-sm font-medium">Clear Config</span>
                    </button>
                </form>

                <form action="{{ route('super-admin.system.cache-clear') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="route">
                    <button type="submit" class="w-full p-4 bg-gray-50 rounded-lg text-center hover:bg-gray-100 transition">
                        <svg class="w-8 h-8 mx-auto text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <span class="text-sm font-medium">Clear Routes</span>
                    </button>
                </form>

                <form action="{{ route('super-admin.system.cache-clear') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="view">
                    <button type="submit" class="w-full p-4 bg-gray-50 rounded-lg text-center hover:bg-gray-100 transition">
                        <svg class="w-8 h-8 mx-auto text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span class="text-sm font-medium">Clear Views</span>
                    </button>
                </form>

                <form action="{{ route('super-admin.system.cache-clear') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="all">
                    <button type="submit" class="w-full p-4 bg-gray-50 rounded-lg text-center hover:bg-gray-100 transition">
                        <svg class="w-8 h-8 mx-auto text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span class="text-sm font-medium">Clear All</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Application Settings</h3>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('super-admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="form-label">App Name</label>
                        <input type="text" name="app_name" value="{{ config('app.name') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">App URL</label>
                        <input type="url" name="app_url" value="{{ config('app.url') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">App Environment</label>
                        <select name="app_env" class="form-input">
                            <option value="local" {{ config('app.env') == 'local' ? 'selected' : '' }}>Local</option>
                            <option value="staging" {{ config('app.env') == 'staging' ? 'selected' : '' }}>Staging</option>
                            <option value="production" {{ config('app.env') == 'production' ? 'selected' : '' }}>Production</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">App Debug</label>
                        <select name="app_debug" class="form-input">
                            <option value="true" {{ config('app.debug') ? 'selected' : '' }}>Enabled</option>
                            <option value="false" {{ !config('app.debug') ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t">
                        <button type="submit" class="btn-primary">Save Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
