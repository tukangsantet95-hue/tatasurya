@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 pt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-white mb-4">
                🌍 Sistem Tata Surya 🌟
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                Jelajahi 8 planet yang menakjubkan dalam tata surya kita
            </p>
            <a href="{{ route('planets.interactive') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                🎮 Lihat Pandangan Interaktif
            </a>
        </div>

        <!-- Grid Planet -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($planets as $planet)
                <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 transform hover:scale-105 overflow-hidden border border-indigo-500/30">
                    <!-- Planet Circle -->
                    <div class="h-40 flex items-center justify-center bg-gradient-to-br from-slate-600 to-slate-700">
                        <div class="w-32 h-32 rounded-full" style="background: linear-gradient(135deg, {{ $planet->color }} 0%, rgba(0,0,0,0.3) 100%); box-shadow: 0 0 30px {{ $planet->color }}, inset -5px -5px 15px rgba(0,0,0,0.5);"></div>
                    </div>

                    <!-- Info -->
                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-white mb-2">{{ $planet->name }}</h2>
                        <p class="text-indigo-300 text-sm mb-4">{{ $planet->nickname }}</p>
                        
                        <div class="space-y-3 text-gray-300 text-sm mb-6">
                            <div class="flex justify-between">
                                <span>📍 Posisi:</span>
                                <span class="font-semibold text-white">{{ $planet->position }}{{ $planet->position == 1 ? 'st' : ($planet->position == 2 ? 'nd' : ($planet->position == 3 ? 'rd' : 'th')) }} dari Matahari</span>
                            </div>
                            <div class="flex justify-between">
                                <span>📏 Diameter:</span>
                                <span class="font-semibold text-white">{{ number_format($planet->diameter_km) }} km</span>
                            </div>
                            <div class="flex justify-between">
                                <span>🌙 Bulan:</span>
                                <span class="font-semibold text-white">{{ $planet->moons }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>🌡️ Suhu:</span>
                                <span class="font-semibold text-white">{{ $planet->temperature_celsius }}°C</span>
                            </div>
                        </div>

                        <p class="text-gray-300 mb-6 line-clamp-3">{{ $planet->description }}</p>

                        <a href="{{ route('planets.show', $planet) }}" class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-300 text-center">
                            Pelajari Lebih Lanjut →
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-white text-center col-span-full">Tidak ada data planet</p>
            @endforelse
        </div>

        <!-- Info Menarik -->
        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-700/50 rounded-lg p-6 border border-blue-500/30">
                <h3 class="text-lg font-bold text-white mb-3">💡 Tahukah Kamu?</h3>
                <p class="text-gray-300 text-sm">Jupiter adalah planet terbesar dan dapat menampung 1.321 Bumi di dalamnya!</p>
            </div>
            <div class="bg-slate-700/50 rounded-lg p-6 border border-yellow-500/30">
                <h3 class="text-lg font-bold text-white mb-3">🔍 Jarak Jauh</h3>
                <p class="text-gray-300 text-sm">Cahaya dari Matahari membutuhkan waktu 8 menit untuk mencapai Bumi, tetapi 4 jam untuk mencapai Neptunus!</p>
            </div>
            <div class="bg-slate-700/50 rounded-lg p-6 border border-purple-500/30">
                <h3 class="text-lg font-bold text-white mb-3">🌌 Planet Apa Itu?</h3>
                <p class="text-gray-300 text-sm">Suatu benda adalah planet jika: mengorbit Matahari, cukup besar untuk bulat, dan membersihkan jalurnya.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
