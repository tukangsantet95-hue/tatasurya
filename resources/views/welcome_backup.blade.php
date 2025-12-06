@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-black flex items-center justify-center p-4">
    <div class="text-center max-w-2xl">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-6xl md:text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-orange-400 to-pink-400 mb-4">
                🌌 Tata Surya Kita
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 mb-8">
                Jelajahi Keajaiban Sistem Tata Surya dengan Cara yang Menyenangkan dan Interaktif!
            </p>
        </div>

        <!-- Main CTA -->
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg p-8 shadow-2xl mb-8 border border-indigo-400/50">
            <h2 class="text-3xl font-bold text-white mb-4">Selamat Datang!</h2>
            <p class="text-gray-200 mb-6">
                Platform edukasi interaktif tentang planet-planet di tata surya kami. Cocok untuk anak-anak dan pelajar segala usia!
            </p>
            <a href="{{ route('planets.index') }}" class="inline-block bg-white text-indigo-600 hover:bg-gray-100 font-bold py-4 px-8 rounded-lg transition duration-300 text-lg">
                🚀 Mulai Eksplorasi
            </a>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-slate-700/50 rounded-lg p-6 border border-blue-500/30 hover:border-blue-500/60 transition">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="text-lg font-bold text-white mb-2">Pelajari 8 Planet</h3>
                <p class="text-gray-300 text-sm">Dapatkan informasi lengkap tentang setiap planet di tata surya</p>
            </div>
            <div class="bg-slate-700/50 rounded-lg p-6 border border-green-500/30 hover:border-green-500/60 transition">
                <div class="text-4xl mb-3">🎮</div>
                <h3 class="text-lg font-bold text-white mb-2">Visualisasi Interaktif</h3>
                <p class="text-gray-300 text-sm">Lihat animasi sistem tata surya yang menakjubkan</p>
            </div>
            <div class="bg-slate-700/50 rounded-lg p-6 border border-purple-500/30 hover:border-purple-500/60 transition">
                <div class="text-4xl mb-3">🌟</div>
                <h3 class="text-lg font-bold text-white mb-2">Fakta Menarik</h3>
                <p class="text-gray-300 text-sm">Temukan fakta-fakta menarik tentang planet dan luar angkasa</p>
            </div>
        </div>

        <!-- Auth Links -->
        <div class="text-gray-400">
            @if (Route::has('login'))
                <div class="flex justify-center gap-4 mb-4">
                    @auth
                        <span class="text-white">Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</span>
                    @else
                        <div class="space-y-3">
                            <p class="text-gray-300">Buat akun untuk menyimpan progress pembelajaran Anda</p>
                            <div class="flex justify-center gap-4">
                                <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold transition">
                                    Masuk
                                </a>
                                <span class="text-gray-500">|</span>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold transition">
                                        Daftar
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endauth
                </div>
            @endif
        </div>

        <!-- Fun Facts -->
        <div class="mt-12 bg-slate-800 rounded-lg p-6 border border-yellow-500/30">
            <h3 class="text-white font-bold mb-4">💡 Tahukah Kamu?</h3>
            <div class="text-gray-300 space-y-2 text-sm">
                <p>✨ Cahaya Matahari membutuhkan 8 menit untuk mencapai Bumi</p>
                <p>🪐 Jupiter dapat menampung 1.321 Bumi di dalamnya</p>
                <p>⭐ Saturnus adalah planet terringan - bisa mengapung di air!</p>
            </div>
        </div>
    </div>
</div>
@endsection
