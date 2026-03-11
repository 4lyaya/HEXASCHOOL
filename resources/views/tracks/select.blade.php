@extends('layouts.app')

@section('title', 'Pilih Jalur Karir')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Pilih Jalur Karir Anda</h2>
                <p class="mt-4 text-lg text-gray-600">Pilih salah satu jalur di bawah untuk memulai perjalanan coding Anda
                </p>
            </div>

            <form action="{{ route('track.select') }}" method="POST" class="space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($tracks ?? [] as $track)
                        <label
                            class="relative flex flex-col bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow cursor-pointer overflow-hidden group"
                            :class="{ 'ring-4 ring-primary-500': selected == {{ $track->id }} }" x-data="{ selected: {{ old('track_id', 'null') }} }"
                            @click="selected = {{ $track->id }}">

                            <input type="radio" name="track_id" value="{{ $track->id }}" class="sr-only" required>

                            <!-- Track Color Header -->
                            <div class="h-32 flex items-center justify-center"
                                style="background-color: {{ $track->color }}20;">
                                <div class="h-20 w-20 rounded-full flex items-center justify-center text-4xl"
                                    style="background-color: {{ $track->color }}; color: white;">
                                    @if ($track->slug == 'web-developer')
                                        🌐
                                    @elseif($track->slug == 'mobile-developer')
                                        📱
                                    @elseif($track->slug == 'game-developer')
                                        🎮
                                    @else
                                        💻
                                    @endif
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $track->name }}</h3>
                                <p class="text-gray-600 text-sm flex-1">{{ $track->description }}</p>

                                <div class="mt-6 flex items-center justify-between">
                                    <span class="text-sm font-medium" style="color: {{ $track->color }}">
                                        Pelajari lebih lanjut →
                                    </span>

                                    <div class="h-6 w-6 rounded-full border-2 flex items-center justify-center"
                                        :class="selected == {{ $track->id }} ? 'bg-primary-500 border-primary-500' :
                                            'border-gray-300'">
                                        <svg x-show="selected == {{ $track->id }}" class="h-4 w-4 text-white"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                @if (empty($tracks))
                    <div class="text-center py-12">
                        <p class="text-gray-500">Tidak ada jalur karir yang tersedia saat ini.</p>
                    </div>
                @endif

                @error('track_id')
                    <p class="text-center text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex justify-center pt-8">
                    <button type="submit"
                        class="px-8 py-4 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors text-lg">
                        Mulai Belajar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
