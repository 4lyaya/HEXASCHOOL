@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        <div class="mb-4 text-sm text-gray-600">
            Lupa password? Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
        </div>

        @if (session('status'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <form class="space-y-6" action="{{ route('password.email') }}" method="POST">
            @csrf

            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                    class="form-input @error('email') border-red-500 @enderror" placeholder="nama@email.com">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Kirim Link Reset
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                Kembali ke Login
            </a>
        </div>
    </div>
@endsection
