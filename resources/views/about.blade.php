@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base font-semibold text-primary-600 tracking-wide uppercase">Tentang HEXASCHOOL</h2>
                <p class="mt-1 text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">
                    Misi Kami
                </p>
                <p class="max-w-xl mt-5 mx-auto text-xl text-gray-500">
                    Memberikan akses pendidikan teknologi berkualitas secara gratis untuk semua siswa Indonesia.
                </p>
            </div>

            <div class="mt-16">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi</h3>
                        <p class="text-gray-600 mb-6">
                            Menjadi platform pembelajaran coding terdepan di Indonesia yang menghasilkan generasi developer
                            berkualitas siap bersaing di pasar global.
                        </p>

                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Misi</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-primary-600 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Menyediakan kurikulum berkualitas yang selalu diperbarui
                            </li>
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-primary-600 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Membangun komunitas belajar yang supportive
                            </li>
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-primary-600 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Memberikan sertifikasi yang diakui industri
                            </li>
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-primary-600 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Memfasilitasi koneksi dengan industri teknologi
                            </li>
                        </ul>
                    </div>

                    <div class="bg-primary-50 rounded-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Hubungi Kami</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-primary-600 mr-3" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span class="text-gray-600">info@hexaschool.id</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-primary-600 mr-3" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600">Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
