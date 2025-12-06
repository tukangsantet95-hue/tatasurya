@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                🌌 Pandangan Interaktif Tata Surya
            </h1>
            <p class="text-gray-400 mb-4">Klik pada planet untuk melihat informasi lengkapnya</p>
            <a href="{{ route('planets.index') }}" class="inline-block text-indigo-400 hover:text-indigo-300 transition">
                ← Kembali ke Daftar Planet
            </a>
        </div>

        <!-- Solar System Visualization -->
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-lg p-8 mb-8 border border-indigo-500/20 overflow-hidden">
            <div id="space" class="w-full h-96 relative bg-black rounded-lg overflow-hidden" style="background-image: radial-gradient(2px 2px at 20px 30px, #eee, rgba(0,0,0,.2)), radial-gradient(2px 2px at 60px 70px, #fff, rgba(0,0,0,.3)), radial-gradient(1px 1px at 50px 50px, #ddd, rgba(0,0,0,.2)), radial-gradient(1px 1px at 130px 80px, #fff, rgba(0,0,0,.3)), radial-gradient(2px 2px at 90px 10px, #fff, rgba(0,0,0,.2)); background-repeat: repeat; background-size: 200px 200px;">
                <div id="solar-system" class="absolute" style="width: 600px; height: 600px; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <!-- Matahari -->
                    <div class="absolute rounded-full" style="width: 40px; height: 40px; background: radial-gradient(circle at 30% 30%, #FFD700, #FFA500); top: 50%; left: 50%; transform: translate(-50%, -50%); box-shadow: 0 0 30px #FFA500;"></div>

                    <!-- Orbit dan Planet -->
                    @foreach($planets as $planet)
                        @php
                            $orbitRadius = (40 + $planet->position * 70);
                            $angle = ($planet->position * 45);
                        @endphp
                        <div class="orbit" style="width: {{ $orbitRadius * 2 }}px; height: {{ $orbitRadius * 2 }}px; border: 1px solid rgba(100, 150, 200, 0.3);"></div>
                        
                        <div class="planet-container" style="
                            position: absolute;
                            width: {{ max(10, $planet->diameter_km / 1000) }}px;
                            height: {{ max(10, $planet->diameter_km / 1000) }}px;
                            top: 50%;
                            left: 50%;
                            animation: rotate-orbit-{{ $planet->position }} {{ 20 + $planet->position * 5 }}s linear infinite;
                        ">
                            <div class="planet" 
                                onclick="showPlanetInfo('{{ $planet->id }}', '{{ $planet->name }}')"
                                style="
                                    position: absolute;
                                    width: 100%;
                                    height: 100%;
                                    background: linear-gradient(135deg, {{ $planet->color }} 0%, rgba(0,0,0,0.3) 100%);
                                    border-radius: 50%;
                                    cursor: pointer;
                                    box-shadow: 0 0 15px {{ $planet->color }}, inset -2px -2px 8px rgba(0,0,0,0.4);
                                    transform: translate(-50%, -50%);
                                    transition: all 0.3s ease;
                                "
                                data-planet="{{ $planet->name }}"
                                data-info="{{ $planet->description }}">
                            </div>
                            <div class="planet-label" style="
                                position: absolute;
                                top: -25px;
                                left: -50%;
                                white-space: nowrap;
                                color: #fff;
                                font-size: 12px;
                                font-weight: bold;
                                transform: translateY(-100%);
                                text-align: center;
                                width: 200%;
                            ">{{ $planet->name }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Info Panel -->
            <div id="info-panel" class="mt-6 p-6 bg-slate-800 rounded-lg border border-indigo-500/50">
                <h2 id="planet-name" class="text-2xl font-bold text-white mb-2">Klik pada planet untuk informasi</h2>
                <p id="planet-info" class="text-gray-300">Hover atau klik pada planet untuk melihat deskripsi</p>
                <a id="planet-link" href="#" class="inline-block mt-4 text-indigo-400 hover:text-indigo-300 transition">
                    Lihat Detail Lengkap →
                </a>
            </div>
        </div>

        <!-- Daftar Planet -->
        <div>
            <h2 class="text-2xl font-bold text-white mb-6">📋 Daftar Semua Planet</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($planets as $planet)
                    <div class="bg-slate-800 rounded-lg p-4 border border-indigo-500/30 hover:border-indigo-500 cursor-pointer transition duration-300" 
                         onclick="scrollToPlanet('{{ $planet->name }}')">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full mr-3" style="background: linear-gradient(135deg, {{ $planet->color }} 0%, rgba(0,0,0,0.3) 100%); box-shadow: 0 0 10px {{ $planet->color }};"></div>
                            <div>
                                <p class="font-bold text-white text-sm">{{ $planet->name }}</p>
                                <p class="text-gray-400 text-xs">{{ $planet->position }}. Planet</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Styles untuk animasi orbit -->
<style>
    @keyframes rotate-orbit-1 {
        from { transform: rotate(0deg) translate(110px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(110px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-2 {
        from { transform: rotate(0deg) translate(180px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(180px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-3 {
        from { transform: rotate(0deg) translate(250px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(250px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-4 {
        from { transform: rotate(0deg) translate(320px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(320px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-5 {
        from { transform: rotate(0deg) translate(390px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(390px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-6 {
        from { transform: rotate(0deg) translate(460px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(460px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-7 {
        from { transform: rotate(0deg) translate(530px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(530px, 0) rotate(-360deg); }
    }
    @keyframes rotate-orbit-8 {
        from { transform: rotate(0deg) translate(600px, 0) rotate(0deg); }
        to { transform: rotate(360deg) translate(600px, 0) rotate(-360deg); }
    }

    .planet {
        transition: all 0.3s ease;
    }

    .planet:hover {
        box-shadow: 0 0 25px var(--color), inset -2px -2px 8px rgba(0,0,0,0.4) !important;
        transform: scale(1.3) translate(-50%, -50%) !important;
    }

    #space {
        background-attachment: fixed;
    }
</style>

<script>
    function showPlanetInfo(id, name) {
        const element = document.querySelector(`[data-planet="${name}"]`);
        const planetName = element.dataset.planet;
        const planetInfo = element.dataset.info;
        
        document.getElementById('planet-name').textContent = planetName;
        document.getElementById('planet-info').textContent = planetInfo;
        
        // Buat link ke detail planet berdasarkan nama
        const planetId = id;
        document.getElementById('planet-link').href = `/planets/${planetId}`;
        
        // Scroll ke info panel
        document.getElementById('info-panel').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function scrollToPlanet(planetName) {
        const element = document.querySelector(`[data-planet="${planetName}"]`);
        if (element) {
            element.click();
        }
    }

    // Tampilkan info planet pertama saat halaman dimuat
    window.addEventListener('load', function() {
        const firstPlanet = document.querySelector('[data-planet]');
        if (firstPlanet) {
            firstPlanet.click();
        }
    });
</script>
@endsection
