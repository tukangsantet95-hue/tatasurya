@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 pt-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Back Button -->
        <a href="{{ route('planets.index') }}" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 mb-8 transition duration-300">
            ← Kembali ke Daftar Planet
        </a>

        <!-- Planet Header -->
        <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-lg shadow-2xl overflow-hidden border border-indigo-500/30 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                <!-- Planet Visualization -->
                <div class="flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-48 h-48 mx-auto mb-6 rounded-full" style="background: linear-gradient(135deg, {{ $planet->color }} 0%, rgba(0,0,0,0.3) 100%); box-shadow: 0 0 50px {{ $planet->color }}, inset -10px -10px 30px rgba(0,0,0,0.5);"></div>
                        <p class="text-gray-400 text-sm">Visualisasi Ukuran Planet</p>
                    </div>
                </div>

                <!-- Planet Info -->
                <div class="text-white">
                    <h1 class="text-5xl font-bold mb-2">{{ $planet->name }}</h1>
                    <p class="text-2xl text-indigo-300 mb-6">{{ $planet->nickname }}</p>

                    <div class="space-y-4 text-lg">
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">📍 Posisi:</span>
                            <span class="font-semibold">Planet ke-{{ $planet->position }} dari Matahari</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">📏 Diameter:</span>
                            <span class="font-semibold">{{ number_format($planet->diameter_km) }} km</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">📡 Jarak:</span>
                            <span class="font-semibold">{{ number_format($planet->distance_from_sun_km) }} km</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">🌙 Jumlah Bulan:</span>
                            <span class="font-semibold">{{ $planet->moons }} {{ $planet->moons == 1 ? 'bulan' : 'bulan' }}</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">🌡️ Suhu:</span>
                            <span class="font-semibold">{{ $planet->temperature_celsius }}°C</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-gray-400 w-40">🪨 Tipe:</span>
                            <span class="font-semibold capitalize">
                                @if($planet->type == 'terrestrial')
                                    Planet Berbatu
                                @elseif($planet->type == 'gas giant')
                                    Raksasa Gas
                                @else
                                    Raksasa Es
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Information -->
        <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-lg shadow-xl p-8 border border-indigo-500/30">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center">
                <span class="text-4xl mr-3">📚</span>
                Informasi Lengkap
            </h2>
            <div class="prose prose-invert max-w-none">
                <p class="text-gray-300 leading-relaxed text-lg">
                    {{ $planet->detailed_info }}
                </p>
            </div>
        </div>

        <!-- Interesting Facts -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Facts about this planet -->
            <div class="bg-gradient-to-br from-blue-900/50 to-slate-800 rounded-lg p-6 border border-blue-500/30">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                    <span class="text-2xl mr-2">⭐</span>
                    Fakta Menarik
                </h3>
                <ul class="space-y-3 text-gray-300">
                    @if($planet->name == 'Merkurius')
                        <li>✓ Satu hari di Merkurius lebih panjang dari satu tahunnya</li>
                        <li>✓ Tidak memiliki bulan atau atmosfer</li>
                        <li>✓ Terdekat dengan Matahari tapi bukan yang terpanas</li>
                        <li>✓ Permukaannya penuh dengan kawah meteor</li>
                    @elseif($planet->name == 'Venus')
                        <li>✓ Paling terang di langit malam dan pagi</li>
                        <li>✓ Berputar dari timur ke barat (berlawanan arah)</li>
                        <li>✓ Planet paling panas di tata surya</li>
                        <li>✓ Tekanan atmosfernya 92 kali lebih tinggi dari Bumi</li>
                    @elseif($planet->name == 'Bumi')
                        <li>✓ Satu-satunya planet dengan kehidupan yang dikenal</li>
                        <li>✓ Usia sekitar 4,5 miliar tahun</li>
                        <li>✓ 71% permukaan tertutup air</li>
                        <li>✓ Kecepatan rotasi 1670 km/jam di ekuator</li>
                    @elseif($planet->name == 'Mars')
                        <li>✓ Dikenal sebagai "Planet Merah" karena besi oksida</li>
                        <li>✓ Gunung teratas: Olympus Mons (25 km tinggi!)</li>
                        <li>✓ Lembah terbesar: Valles Marineris (4.000 km panjang)</li>
                        <li>✓ Target utama eksplorasi ruang angkasa manusia</li>
                    @elseif($planet->name == 'Jupiter')
                        <li>✓ Dapat menampung 1.321 Bumi di dalamnya</li>
                        <li>✓ Bintik Merah Besar adalah badai selama berabad-abad</li>
                        <li>✓ Memancarkan lebih banyak energi dari yang diterima</li>
                        <li>✓ Periode rotasi tercepat: 10 jam saja</li>
                    @elseif($planet->name == 'Saturnus')
                        <li>✓ Planet paling ringan - bisa mengapung di air</li>
                        <li>✓ Cincin terbuat dari miliaran partikel es dan batu</li>
                        <li>✓ Titan, bulannya, memiliki danau metana cair</li>
                        <li>✓ Angin mencapai 1.800 km/jam</li>
                    @elseif($planet->name == 'Uranus')
                        <li>✓ Berputar pada sisinya seperti bola bowling</li>
                        <li>✓ Ditemukan pada 1781 oleh William Herschel</li>
                        <li>✓ Warna biru-hijau dari metana di atmosfer</li>
                        <li>✓ Periode orbit: 84 tahun Bumi</li>
                    @elseif($planet->name == 'Neptunus')
                        <li>✓ Angin tercepat: 2.100 km/jam</li>
                        <li>✓ Ditemukan melalui prediksi matematis sebelum pengamatan</li>
                        <li>✓ Bulan Triton memiliki geyser nitrogen aktif</li>
                        <li>✓ Terjauh dari Matahari di tata surya kita</li>
                    @endif
                </ul>
            </div>

            <!-- Comparison with Earth -->
            <div class="bg-gradient-to-br from-green-900/50 to-slate-800 rounded-lg p-6 border border-green-500/30">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                    <span class="text-2xl mr-2">🌍</span>
                    Dibandingkan dengan Bumi
                </h3>
                <div class="space-y-4 text-gray-300">
                    <div>
                        <p class="text-sm text-gray-400">Rasio Ukuran</p>
                        <p class="font-semibold text-lg">{{ number_format($planet->diameter_km / 12742, 2) }}x ukuran Bumi</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Jarak dari Matahari</p>
                        <p class="font-semibold text-lg">{{ number_format($planet->distance_from_sun_km / 149597871, 2) }} AU</p>
                        <p class="text-xs text-gray-500">1 AU = jarak Bumi-Matahari</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Perbedaan Suhu</p>
                        <p class="font-semibold text-lg">
                            @php
                                $tempDiff = abs($planet->temperature_celsius - 15);
                            @endphp
                            {{ $tempDiff }}°C
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="mt-8 flex justify-between items-center">
            @if($planet->position > 1)
                @php
                    $prevPlanet = \App\Models\Planet::where('position', $planet->position - 1)->first();
                @endphp
                <a href="{{ route('planets.show', $prevPlanet) }}" class="text-indigo-400 hover:text-indigo-300 transition duration-300 flex items-center">
                    ← {{ $prevPlanet->name }}
                </a>
            @else
                <div></div>
            @endif

            <a href="{{ route('planets.index') }}" class="text-indigo-400 hover:text-indigo-300 transition duration-300">
                Semua Planet
            </a>

            @if($planet->position < 8)
                @php
                    $nextPlanet = \App\Models\Planet::where('position', $planet->position + 1)->first();
                @endphp
                <a href="{{ route('planets.show', $nextPlanet) }}" class="text-indigo-400 hover:text-indigo-300 transition duration-300 flex items-center">
                    {{ $nextPlanet->name }} →
                </a>
            @else
                <div></div>
            @endif
        </div>
    </div>
</div>
@endsection
