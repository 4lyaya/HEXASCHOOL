@extends('layouts.app')

@section('title', 'Terms of Service')
@section('content')
    <div class="bg-white py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Terms of Service</h1>
            <div class="prose prose-primary">
                <p class="text-gray-600 mb-4">Last updated: {{ date('F d, Y') }}</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">1. Acceptance of Terms</h2>
                <p class="text-gray-600 mb-4">By accessing or using HEXASCHOOL, you agree to be bound by these Terms of Service.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">2. Description of Service</h2>
                <p class="text-gray-600 mb-4">HEXASCHOOL provides an online learning platform for coding education. We offer free courses in web development, mobile development, and game development.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">3. User Accounts</h2>
                <p class="text-gray-600 mb-4">You are responsible for maintaining the security of your account and password. You must be at least 13 years old to use this service.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">4. User Conduct</h2>
                <p class="text-gray-600 mb-4">You agree not to use the service for any unlawful purpose or to violate any laws.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">5. Intellectual Property</h2>
                <p class="text-gray-600 mb-4">The content on HEXASCHOOL, including courses, text, graphics, and logos, is protected by copyright and other intellectual property laws.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">6. Termination</h2>
                <p class="text-gray-600 mb-4">We reserve the right to terminate or suspend your account at our sole discretion, without notice, for conduct that we believe violates these Terms.</p>
            </div>
        </div>
    </div>
@endsection
