@extends('layouts.dashboard')

@section('title', 'Log Details')
@section('page-title', 'Log Details')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Log Entry #{{ $log->id }}</h3>
            <a href="{{ route('super-admin.logs.index') }}" class="btn-secondary">Back to Logs</a>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">Timestamp</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $log->created_at->format('Y-m-d H:i:s') }}</dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">User</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        @if($log->user)
                            {{ $log->user->name }} ({{ $log->user->email }})
                        @else
                            System
                        @endif
                    </dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">Action</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($log->action == 'created') bg-green-100 text-green-800
                            @elseif($log->action == 'updated') bg-blue-100 text-blue-800
                            @elseif($log->action == 'deleted') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($log->action) }}
                        </span>
                    </dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">Model</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $log->model_type }} #{{ $log->model_id }}</dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $log->ip_address ?? '-' }}</dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">User Agent</dt>
                    <dd class="mt-1 text-sm text-gray-900 break-words">{{ $log->user_agent ?? '-' }}</dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">URL</dt>
                    <dd class="mt-1 text-sm text-gray-900 break-words">{{ $log->url ?? '-' }}</dd>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500">Method</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $log->method ?? '-' }}</dd>
                </div>
            </dl>

            @if($oldValues)
                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-2">Old Values</h4>
                    <pre class="bg-gray-800 text-gray-200 p-4 rounded-lg text-sm overflow-x-auto">{{ $oldValues }}</pre>
                </div>
            @endif

            @if($newValues)
                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-2">New Values</h4>
                    <pre class="bg-gray-800 text-gray-200 p-4 rounded-lg text-sm overflow-x-auto">{{ $newValues }}</pre>
                </div>
            @endif
        </div>
    </div>
@endsection
