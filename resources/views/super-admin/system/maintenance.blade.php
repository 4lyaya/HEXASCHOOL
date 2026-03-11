@extends('layouts.dashboard')

@section('title', 'Maintenance Mode')
@section('page-title', 'Maintenance Mode')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Maintenance Mode Settings</h3>
        </div>

        <div class="p-6">
            @if(app()->isDownForMaintenance())
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong class="font-medium">Maintenance mode is currently ENABLED.</strong>
                                The application is not accessible to regular users.
                            </p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('super-admin.system.maintenance') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mode" value="up">
                    <button type="submit" class="btn-primary">
                        Bring Application Up
                    </button>
                </form>
            @else
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">
                                <strong class="font-medium">Maintenance mode is DISABLED.</strong>
                                The application is accessible to all users.
                            </p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('super-admin.system.maintenance') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="mode" value="down">

                    <div>
                        <label class="form-label">Secret (Optional)</label>
                        <input type="text" name="secret" class="form-input" placeholder="maintenance-secret">
                        <p class="mt-1 text-xs text-gray-500">Access the site via /{secret} to bypass maintenance mode</p>
                    </div>

                    <div>
                        <label class="form-label">Message (Optional)</label>
                        <textarea name="message" rows="3" class="form-input" placeholder="We are performing scheduled maintenance..."></textarea>
                    </div>

                    <div>
                        <label class="form-label">Allowed IPs (Optional)</label>
                        <input type="text" name="allowed_ips" class="form-input" placeholder="192.168.1.1, 10.0.0.1">
                        <p class="mt-1 text-xs text-gray-500">Comma-separated IP addresses that can access the site</p>
                    </div>

                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Enable Maintenance Mode
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
