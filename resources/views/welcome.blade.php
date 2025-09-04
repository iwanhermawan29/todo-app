<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    @vite('resources/css/app.css')
    <style>
        .glow-text {
            text-shadow: 0 0 10px #6EE7B7, 0 0 20px #3B82F6, 0 0 30px #9333EA;
        }

        .glass-card {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="antialiased bg-gradient-to-br from-gray-900 via-indigo-900 to-black text-white">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-6">

        <!-- Navbar (Login/Register/Dashboard) -->
        @if (Route::has('login'))
            <div class="absolute top-6 right-6">
                <nav class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-lg shadow-indigo-500/30 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-5 py-2 rounded-lg bg-gradient-to-r from-green-400 to-emerald-600 hover:from-green-500 hover:to-emerald-700 shadow-lg shadow-green-500/30 transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-5 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 shadow-lg shadow-purple-500/30 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        @endif

        <!-- Card Welcome -->
        <div class="glass-card p-10 rounded-2xl shadow-2xl max-w-2xl text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 glow-text">
                TEST IT DEVELOPMENT
            </h1>
            <h2 class="text-2xl md:text-3xl font-semibold mb-2 text-gray-200">
                IWAN HERMAWAN
            </h2>
            <h3 class="text-lg md:text-xl text-gray-400 tracking-wide">
                PT INDOPLAT PERKASA PURNAMA
            </h3>
        </div>

        <!-- Footer kecil -->
        <div class="absolute bottom-4 text-gray-500 text-xs">
            © {{ date('Y') }} PT INDOPLAT PERKASA PURNAMA. All rights reserved.
        </div>
    </div>
</body>

</html>
