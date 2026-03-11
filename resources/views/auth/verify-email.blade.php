@extends('layouts.auth')

@section('title', 'Verifikasi Email')

@section('content')
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 mb-4">
            <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>

        <h3 class="text-lg font-medium text-gray-900 mb-2">Verifikasi Email Diperlukan</h3>

        <p class="text-sm text-gray-600 mb-6">
            Terima kasih telah mendaftar! Silakan cek email Anda untuk link verifikasi.
            Jika tidak menerima email, klik tombol di bawah untuk mengirim ulang.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                Link verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="inline">
            @csrf
            <button type="submit" class="btn-primary">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="inline ml-3">
            @csrf
            <button type="submit" class="btn-secondary">
                Logout
            </button>
        </form>
    </div>
@endsection
