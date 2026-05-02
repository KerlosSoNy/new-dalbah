<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coming Soon - {{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .text-shadow {
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="min-h-screen gradient-bg flex flex-col">
    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Website Logo -->
            <div class="mb-8 animate-float">
                <div class="inline-flex items-center justify-center w-32 h-32 bg-white rounded-full shadow-2xl mb-6">
                    {{-- <svg class="w-16 h-16 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg> --}}
                    <!-- Add Logo -->
                    <img src="{{ asset('images/logo.jpeg') }}" class="rounded-full" alt="Logo" class="w-16 h-16">
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white text-shadow mb-4">
                {{ config('app.name', 'Dalbah') }}
            </h1>

            <!-- Slug/Subtitle -->
            <p class="text-xl sm:text-2xl text-white/90 font-light mb-8 max-w-2xl mx-auto">
                Premium, sustainably sourced wood products for construction, design, and craftsmanship.
            </p>

            <!-- Coming Soon Badge -->
            <div class="inline-flex items-center px-8 py-4 glass-effect rounded-full mb-12">
                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse-slow mr-3"></div>
                <span class="text-white font-semibold text-lg">Coming Soon</span>
            </div>

            <!-- Progress Bar -->
            <div class="max-w-md mx-auto mb-8">
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-white h-2 rounded-full animate-pulse-slow" style="width: 25%"></div>
                </div>
                <p class="text-white/70 text-sm mt-2">Development Progress: 25%</p>
            </div>

            <!-- Features Preview -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mb-12">
                <div class="glass-effect rounded-lg p-6">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Lightning Fast</h3>
                    <p class="text-white/70 text-sm">Optimized for speed and performance</p>
                </div>

                <div class="glass-effect rounded-lg p-6">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                        {{-- <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg> --}}

                        <!-- Suitable svg for sustainable -->
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2"
                                d="M12 2C10.343 2 9 3.343 9 5c0 1.657 1.343 3 3 3s3-1.343 3-3c0-1.657-1.343-3-3-3zm0 0v2m0 0c-5.523 0-10 4.477-10 10 0 4.418 3.582 8 8 8h4c4.418 0 8-3.582 8-8 0-5.523-4.477-10-10-10zm-2 14a2 2 0 104 0" />
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Sustainable</h3>
                    <p class="text-white/70 text-sm">Sustainably sourced wood products</p>
                </div>

                <div class="glass-effect rounded-lg p-6">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Quality</h3>
                    <p class="text-white/70 text-sm">Premium, sustainably sourced wood products</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer with Logos -->
    <footer class="py-8 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row items-center justify-between">
                <!-- Development Company Logo -->
                <div class="flex items-center mb-4 sm:mb-0">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                        {{-- <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg> --}}
                        <img src="{{ asset('images/purpose.svg') }}" alt="Logo" class="w-16 h-16">

                    </div>
                    <div>
                        <p class="text-white font-semibold">PURPOSE</p>
                        <p class="text-white/60 text-sm">Development & Training</p>
                    </div>
                </div>

                <!-- Website Logo -->
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                        {{-- <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg> --}}
                        <img src="{{ asset('images/logo.jpeg') }}" class="rounded-full" alt="Logo"
                            class="w-16 h-16">
                    </div>
                    <div>
                        <p class="text-white font-semibold">{{ config('app.name', 'Dalbah') }}</p>
                        <p class="text-white/60 text-sm">Digital Innovation</p>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="text-center mt-6">
                <p class="text-white/50 text-sm">
                    © {{ date('Y') }} {{ config('app.name', 'Dalbah') }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</body>

</html>
