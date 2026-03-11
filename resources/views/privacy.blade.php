@extends('layouts.app')

@section('title', 'Privacy Policy')
@section('content')
    <div class="bg-white py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Privacy Policy</h1>
            <div class="prose prose-primary">
                <p class="text-gray-600 mb-4">Last updated: {{ date('F d, Y') }}</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">1. Information We Collect</h2>
                <p class="text-gray-600 mb-4">We collect information you provide directly to us when you register for an account, such as your name, email address, and educational background.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">2. How We Use Your Information</h2>
                <p class="text-gray-600 mb-4">We use the information we collect to provide, maintain, and improve our services, to communicate with you, and to personalize your learning experience.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">3. Information Sharing</h2>
                <p class="text-gray-600 mb-4">We do not share your personal information with third parties except as described in this policy or with your consent.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">4. Data Security</h2>
                <p class="text-gray-600 mb-4">We take reasonable measures to help protect your personal information from loss, theft, misuse, and unauthorized access.</p>

                <h2 class="text-xl font-bold text-gray-900 mt-8 mb-4">5. Contact Us</h2>
                <p class="text-gray-600 mb-4">If you have any questions about this Privacy Policy, please contact us at privacy@hexaschool.id.</p>
            </div>
        </div>
    </div>
@endsection
