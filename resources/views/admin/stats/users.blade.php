{{-- resources/views/admin/stats/users.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'User Statistics')
@section('page-title', 'Statistik Pengguna')

@section('content')
    <!-- Header Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-primary-100 text-primary-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalUsers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($activeUsers) }}</p>
                    <p class="text-xs text-gray-500">{{ round(($activeUsers / $totalUsers) * 100) }}%</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Verified</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($verifiedUsers) }}</p>
                    <p class="text-xs text-gray-500">{{ round(($verifiedUsers / $totalUsers) * 100) }}%</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Today</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($activeUsersToday) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- User Trend Chart -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">User Registration Trend (7 Hari)</h3>
            </div>
            <div class="p-6">
                <div class="h-64 flex items-end space-x-2">
                    @foreach ($userTrend as $data)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-primary-100 rounded-t-lg relative"
                                style="height: {{ ($data['count'] / max($userTrend->max('count'), 1)) * 200 }}px">
                                <div
                                    class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-xs font-medium text-gray-600">
                                    {{ $data['count'] }}
                                </div>
                            </div>
                            <span class="mt-2 text-xs text-gray-500">{{ $data['date'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Users by Role -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Users by Role</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach ($usersByRole as $role)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium" style="color: {{ $role['color'] }}">{{ $role['role'] }}</span>
                                <span class="text-gray-600">{{ $role['count'] }} users
                                    ({{ round(($role['count'] / $totalUsers) * 100) }}%)
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full"
                                    style="width: {{ ($role['count'] / $totalUsers) * 100 }}%; background-color: {{ $role['color'] }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Users by Track -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Users by Track</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($usersByTrack as $track)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium"
                                    style="color: {{ $track['color'] }}">{{ $track['track'] }}</span>
                                <span class="text-gray-600">{{ $track['count'] }} users</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full"
                                    style="width: {{ ($track['count'] / $totalUsers) * 100 }}%; background-color: {{ $track['color'] }}">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada data track</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Users by Gender -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Users by Gender</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <span class="text-3xl font-bold text-blue-600">{{ $usersByGender['male'] }}</span>
                        <p class="text-sm text-gray-600 mt-1">Laki-laki</p>
                    </div>
                    <div class="text-center p-4 bg-pink-50 rounded-lg">
                        <span class="text-3xl font-bold text-pink-600">{{ $usersByGender['female'] }}</span>
                        <p class="text-sm text-gray-600 mt-1">Perempuan</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <span class="text-3xl font-bold text-purple-600">{{ $usersByGender['other'] }}</span>
                        <p class="text-sm text-gray-600 mt-1">Lainnya</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <span class="text-3xl font-bold text-gray-600">{{ $usersByGender['unspecified'] }}</span>
                        <p class="text-sm text-gray-600 mt-1">Tidak Spesifik</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Pengguna Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Track</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bergabung</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($recentUsers as $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-8 w-8 rounded-full" src="{{ $user['avatar'] }}" alt="">
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $user['name'] }}</div>
                                        <div class="text-sm text-gray-500">{{ $user['email'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full"
                                    style="background-color: {{ $user['role_color'] }}20; color: {{ $user['role_color'] }}">
                                    {{ $user['role'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($user['track'])
                                    <span class="px-2 py-1 text-xs font-medium rounded-full"
                                        style="background-color: {{ $user['track_color'] }}20; color: {{ $user['track_color'] }}">
                                        {{ $user['track'] }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($user['is_active'])
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Inactive</span>
                                @endif
                                @if (!$user['is_verified'])
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800 ml-1">Unverified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $user['created_at'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Most Active Users -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">User Paling Aktif</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach ($mostActiveUsers as $user)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full" src="{{ $user['avatar'] }}" alt="">
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">{{ $user['name'] }}</div>
                                <div class="text-sm text-gray-500">{{ $user['email'] }}</div>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $user['last_active'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
