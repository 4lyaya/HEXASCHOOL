@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        <form class="space-y-6" action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Track Selection -->
            <div>
                <label class="form-label mb-3">Pilih Jalur Karir *</label>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($tracks as $track)
                        <label
                            class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none hover:border-gray-400 transition-colors"
                            :class="{ 'border-primary-500 ring-2 ring-primary-500': selectedTrack == {{ $track->id }} }"
                            x-data="{ selectedTrack: {{ old('track_id', 'null') }} }" @click="selectedTrack = {{ $track->id }}">
                            <input type="radio" name="track_id" value="{{ $track->id }}" class="sr-only"
                                {{ old('track_id') == $track->id ? 'checked' : '' }} required>
                            <span class="flex flex-1">
                                <span class="flex flex-col">
                                    <span class="block text-sm font-medium text-gray-900">{{ $track->name }}</span>
                                    <span class="mt-1 flex items-center text-sm text-gray-500">
                                        {{ Str::limit($track->description, 50) }}
                                    </span>
                                </span>
                            </span>
                            <svg class="h-5 w-5 text-primary-600"
                                :class="{ 'invisible': selectedTrack != {{ $track->id }} }" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </label>
                    @endforeach
                </div>
                @error('track_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}"
                        class="form-input @error('name') border-red-500 @enderror" placeholder="John Doe">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}"
                        class="form-input @error('email') border-red-500 @enderror" placeholder="nama@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="form-label">Username (Opsional)</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"
                        class="form-input @error('username') border-red-500 @enderror" placeholder="johndoe">
                    @error('username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="school_name" class="form-label">Nama Sekolah</label>
                    <input type="text" name="school_name" id="school_name" value="{{ old('school_name') }}"
                        class="form-input @error('school_name') border-red-500 @enderror" placeholder="SMA Negeri 1">
                </div>

                <div>
                    <label for="password" class="form-label">Password *</label>
                    <input type="password" name="password" id="password" required
                        class="form-input @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="form-input" placeholder="Ulangi password">
                </div>
            </div>

            <div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-gray-700">
                            Saya setuju dengan <a href="#" class="text-primary-600 hover:text-primary-500">Syarat dan
                                Ketentuan</a> serta <a href="#"
                                class="text-primary-600 hover:text-primary-500">Kebijakan Privasi</a>
                        </label>
                    </div>
                </div>
                @error('terms')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Buat Akun Gratis
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-primary-600 hover:text-primary-500">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
@endsection
