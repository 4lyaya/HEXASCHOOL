@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Contact Us</h2>
                <p class="mt-4 text-lg text-gray-500">Have questions? We'd love to hear from you.</p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="bg-white rounded-lg shadow p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Get in Touch</h3>
                    <form>
                        <div class="mb-4">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-input" placeholder="Your name">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="your@email.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Message</label>
                            <textarea rows="5" class="form-input" placeholder="Your message..."></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">Send Message</button>
                    </form>
                </div>

                <div class="bg-primary-600 rounded-lg shadow p-8 text-white">
                    <h3 class="text-xl font-bold mb-6">Contact Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <svg class="h-6 w-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>info@hexaschool.id</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="h-6 w-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Jakarta, Indonesia</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="h-6 w-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+62 21 1234 5678</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
