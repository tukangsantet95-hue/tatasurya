@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-black dark:from-gray-900 dark:via-gray-800 dark:to-gray-950 transition-colors duration-300" style="margin-top: 70px;">
    <!-- Main Content -->
    <div class="flex items-center justify-center p-4 min-h-[calc(100vh-70px)]">
        <div class="text-center max-w-4xl">
            <!-- Hero Section -->
            <div class="mb-12">
                <h1 class="text-6xl sm:text-7xl font-bold text-white mb-6 animate-pulse">
                    🌌 Tata Surya
                </h1>
                <p class="text-2xl text-indigo-300 dark:text-indigo-400 mb-4">
                    Jelajahi Keindahan Sistem Tata Surya Kami
                </p>
                <p class="text-lg text-gray-400 dark:text-gray-300 mb-8">
                    Platform pembelajaran interaktif untuk anak-anak tentang 8 planet menakjubkan
                </p>
            </div>

            <!-- CTA Buttons -->
            <div class="space-y-4 sm:space-y-0 sm:space-x-4 mb-16 flex flex-col sm:flex-row items-center justify-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold rounded-lg transition duration-300 transform hover:scale-105 text-lg w-full sm:w-auto text-center">
                        🚀 Mulai Jelajahi
                    </a>
                    <a href="{{ route('planets.interactive') }}" class="px-8 py-4 bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 text-white font-bold rounded-lg transition duration-300 transform hover:scale-105 text-lg w-full sm:w-auto text-center">
                        🎮 Pandangan Interaktif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold rounded-lg transition duration-300 transform hover:scale-105 text-lg w-full sm:w-auto text-center">
                        🔐 Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 text-white font-bold rounded-lg transition duration-300 transform hover:scale-105 text-lg w-full sm:w-auto text-center">
                        📝 Daftar
                    </a>
                @endauth
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div class="bg-slate-700/50 dark:bg-gray-700/50 backdrop-blur rounded-lg p-8 border border-indigo-500/30 dark:border-indigo-400/30 hover:border-indigo-500 dark:hover:border-indigo-400 transition duration-300">
                    <div class="text-4xl mb-4">🌍</div>
                    <h3 class="text-xl font-bold text-white mb-3">8 Planet Unik</h3>
                    <p class="text-gray-300 dark:text-gray-400">Pelajari karakteristik unik setiap planet dalam tata surya kita</p>
                </div>
                <div class="bg-slate-700/50 dark:bg-gray-700/50 backdrop-blur rounded-lg p-8 border border-purple-500/30 dark:border-purple-400/30 hover:border-purple-500 dark:hover:border-purple-400 transition duration-300">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-bold text-white mb-3">Data Lengkap</h3>
                    <p class="text-gray-300 dark:text-gray-400">Informasi detail tentang ukuran, jarak, suhu, dan banyak lagi</p>
                </div>
                <div class="bg-slate-700/50 dark:bg-gray-700/50 backdrop-blur rounded-lg p-8 border border-blue-500/30 dark:border-blue-400/30 hover:border-blue-500 dark:hover:border-blue-400 transition duration-300">
                    <div class="text-4xl mb-4">🎮</div>
                    <h3 class="text-xl font-bold text-white mb-3">Interaktif</h3>
                    <p class="text-gray-300 dark:text-gray-400">Jelajahi sistem tata surya dengan visualisasi yang menarik</p>
                </div>
            </div>

            <!-- Info Section -->
            <div class="bg-indigo-600/20 dark:bg-indigo-500/10 border border-indigo-500/50 rounded-lg p-8 text-center">
                <h2 class="text-2xl font-bold text-white mb-4">📚 Tentang Aplikasi Ini</h2>
                <p class="text-gray-300 dark:text-gray-400 mb-4">
                    Tata Surya adalah platform edukasi interaktif yang dirancang khusus untuk anak-anak. 
                </p>
                <p class="text-gray-300 dark:text-gray-400">
                    Mulai dari sekarang dan temukan keajaiban alam semesta! 🚀
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>
@endsection