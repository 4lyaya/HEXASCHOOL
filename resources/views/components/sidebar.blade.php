<div class="hidden md:flex flex-col w-64 bg-gray-900 text-white">
    <div class="flex items-center justify-center h-16 bg-gray-800">
        <span class="text-xl font-bold">HEXASCHOOL</span>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
        @if (auth()->user()->isStudent())
            <a href="{{ route('student.dashboard') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('student.dashboard') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('student.courses') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('student.courses') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Kursus Saya
            </a>

            <a href="{{ route('student.certificates') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('student.certificates') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Sertifikat
            </a>
        @endif

        @if (auth()->user()->isInstructor())
            <a href="{{ route('instructor.dashboard') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('instructor.dashboard') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('instructor.courses') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('instructor.courses') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Kelola Kursus
            </a>

            <a href="{{ route('instructor.students') }}"
                class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('instructor.students') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Siswa Saya
            </a>
        @endif

        @if (auth()->user()->isAdmin())
            <div class="pt-4 mt-4 border-t border-gray-700">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-4 py-3 mt-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Users
                </a>

                <a href="{{ route('admin.roles.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.roles.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Roles
                </a>

                <a href="{{ route('admin.tracks.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.tracks.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Tracks
                </a>
            </div>
        @endif

        @if (auth()->user()->isSuperAdmin())
            <div class="pt-4 mt-4 border-t border-gray-700">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Super Admin</p>

                <a href="{{ route('super-admin.dashboard') }}"
                    class="flex items-center px-4 py-3 mt-2 rounded-lg {{ request()->routeIs('super-admin.dashboard') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('super-admin.logs.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('super-admin.logs.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    System Logs
                </a>

                <a href="{{ route('super-admin.backups.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('super-admin.backups.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                    </svg>
                    Backups
                </a>

                <a href="{{ route('super-admin.system.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('super-admin.system.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    </svg>
                    System Info
                </a>

                <a href="{{ route('super-admin.settings.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('super-admin.settings.*') ? 'bg-primary-600' : 'hover:bg-gray-800' }} transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Settings
                </a>
            </div>
        @endif
    </nav>
</div>
