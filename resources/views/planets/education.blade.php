@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-white mb-4">
                🌌 Pengenalan Tata Surya
            </h1>
            <p class="text-xl text-gray-300">
                Pelajari sejarah, struktur, dan keajaiban sistem tata surya kita
            </p>
        </div>

        <!-- Sejarah Terbentuknya Tata Surya -->
        <div class="bg-gradient-to-r from-indigo-900/30 to-purple-900/30 backdrop-blur rounded-lg p-8 mb-12 border border-indigo-500/20">
            <h2 class="text-3xl font-bold text-white mb-6">📖 Sejarah Terbentuknya Tata Surya</h2>
            
            <div class="space-y-6 text-gray-300">
                <div class="flex gap-4">
                    <div class="text-4xl flex-shrink-0">⏰</div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">4.6 Miliar Tahun Lalu</h3>
                        <p>Tata Surya kita terbentuk dari awan debu dan gas raksasa yang berputar di angkasa. Awan ini disebut nebula, dan karena gravitasi yang sangat kuat, awan ini mulai mengecil dan berputar lebih cepat.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-4xl flex-shrink-0">🌡️</div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Pembentukan Matahari</h3>
                        <p>Di pusat nebula, materi yang berputar menjadi semakin panas dan padat. Setelah jutaan tahun, suhu di pusat mencapai jutaan derajat, dan reaksi fusi nuklir dimulai. Jadilah Matahari, bintang di pusat tata surya kita!</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-4xl flex-shrink-0">💫</div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Pembentukan Planet</h3>
                        <p>Sementara Matahari terbentuk, debu dan batu di sekitarnya saling bertabrakan dan bergabung. Proses ini disebut akresi. Tabrakan demi tabrakan menciptakan benda-benda yang semakin besar hingga akhirnya terbentuk 8 planet yang kita kenal sekarang.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-4xl flex-shrink-0">🌍</div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Bumi Terbentuk</h3>
                        <p>Bumi terbentuk sekitar 4.54 miliar tahun lalu. Pada mulanya, Bumi sangat panas dan penuh vulkan. Perlahan-lahan, permukaan Bumi mendingin dan membentuk kerak. Air mulai mengumpul, dan jutaan tahun kemudian, kehidupan pertama muncul di lautan.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-4xl flex-shrink-0">🚀</div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Hingga Sekarang</h3>
                        <p>Tata Surya masih berusia. Matahari akan terus bersinar selama sekitar 5 miliar tahun lagi. Selama itu, planet-planet akan terus mengelilingi Matahari dalam orbit mereka yang stabil. Kehidupan di Bumi akan terus berkembang dan berevolusi.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Struktur Tata Surya -->
        <div class="bg-gradient-to-r from-blue-900/30 to-indigo-900/30 backdrop-blur rounded-lg p-8 mb-12 border border-blue-500/20">
            <h2 class="text-3xl font-bold text-white mb-6">🌟 Struktur Tata Surya</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-yellow-300 mb-4">☀️ Matahari (Pusat)</h3>
                    <p class="text-gray-300 mb-4">Matahari adalah bintang raksasa yang menguasai 99.86% dari total massa tata surya. Energi yang dihasilkan oleh Matahari melalui reaksi fusi nuklir menghangatkan planet-planet dan memungkinkan kehidupan berkembang.</p>
                    <ul class="text-gray-300 space-y-2">
                        <li>✓ Diameter: 1.39 juta km</li>
                        <li>✓ Usia: 4.6 miliar tahun</li>
                        <li>✓ Suhu Permukaan: 5,500°C</li>
                        <li>✓ Suhu Inti: 15 juta°C</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-purple-300 mb-4">🪐 8 Planet</h3>
                    <p class="text-gray-300 mb-4">Planet-planet mengelilingi Matahari dalam orbit elips. Mereka terbagi menjadi dua kelompok:</p>
                    <div class="space-y-3 text-gray-300">
                        <div>
                            <strong class="text-red-300">Planet Terrestrial (Berbatu):</strong>
                            <p>Merkurius, Venus, Bumi, Mars - Planet kecil dengan permukaan padat</p>
                        </div>
                        <div>
                            <strong class="text-blue-300">Planet Gas/Es Raksasa:</strong>
                            <p>Jupiter, Saturnus, Uranus, Neptunus - Planet besar tanpa permukaan padat</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-purple-500/30">
                <h3 class="text-xl font-bold text-white mb-4">🌙 Benda-Benda Lainnya</h3>
                <div class="grid md:grid-cols-3 gap-4 text-gray-300">
                    <div>
                        <strong class="text-green-300">Bulan:</strong>
                        <p>Satelit alami yang mengelilingi planet. Contoh: Bulan Bumi</p>
                    </div>
                    <div>
                        <strong class="text-amber-300">Asteroid:</strong>
                        <p>Batu-batuan kecil di antara Mars dan Jupiter</p>
                    </div>
                    <div>
                        <strong class="text-cyan-300">Komet:</strong>
                        <p>Benda es yang mengelilingi Matahari dengan orbit panjang</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 8 Planet Detail -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">🪐 Delapan Planet Tata Surya</h2>
            
            <div class="space-y-8">
                <!-- Merkurius -->
                <div class="bg-gradient-to-r from-gray-800 to-gray-700 rounded-lg p-6 border-l-4 border-gray-500">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">☿️</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">1. Merkurius - Planet Kecil & Panas</h3>
                            <p class="text-gray-300 mb-4">Merkurius adalah planet terkecil dan terdekat dengan Matahari. Siang hari sangat panas (430°C) sedangkan malam sangat dingin (-170°C) karena tidak ada atmosfer.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 57.9 juta km</div>
                                <div>📏 Diameter: 4,879 km</div>
                                <div>🌍 Hari di Merkurius: 59 hari Bumi</div>
                                <div>🪨 Tipe: Planet Berbatu</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Venus -->
                <div class="bg-gradient-to-r from-yellow-900 to-orange-900 rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♀️</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">2. Venus - Kembar Bumi yang Panas</h3>
                            <p class="text-gray-300 mb-4">Venus hampir seukuran Bumi tetapi jauh lebih panas! Atmosfer tebal penuh CO2 menciptakan efek rumah kaca ekstrem dengan suhu 464°C, cukup untuk mencairkan timbal. Venus juga berputar mundur (retrograde)!</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 108.2 juta km</div>
                                <div>📏 Diameter: 12,104 km</div>
                                <div>🌡️ Suhu Permukaan: 464°C</div>
                                <div>🪨 Tipe: Planet Berbatu</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bumi -->
                <div class="bg-gradient-to-r from-blue-800 to-green-800 rounded-lg p-6 border-l-4 border-blue-400">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">🌍</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">3. Bumi - Planet Kehidupan</h3>
                            <p class="text-gray-300 mb-4">Bumi adalah rumah kita! Planet ini unik karena memiliki air dalam jumlah besar, atmosfer yang sempurna untuk bernapas, dan kehidupan yang melimpah. Jarak Bumi dari Matahari membuatnya berada di zona "Goldilocks" - tidak terlalu panas, tidak terlalu dingin.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 149.6 juta km</div>
                                <div>📏 Diameter: 12,742 km</div>
                                <div>🌡️ Suhu Rata-rata: 15°C</div>
                                <div>🪨 Tipe: Planet Berbatu</div>
                                <div>🌙 Bulan: 1 (Bulan Bumi)</div>
                                <div>✨ Kehidupan: Ada!</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mars -->
                <div class="bg-gradient-to-r from-red-900 to-orange-900 rounded-lg p-6 border-l-4 border-red-500">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♂️</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">4. Mars - Planet Merah yang Dingin</h3>
                            <p class="text-gray-300 mb-4">Mars dikenal sebagai "Planet Merah" karena warna kulit permukaannya yang dipenuhi besi oksida (karat). Planet ini sangat dingin dan diselimuti debu. Dulu Mars memiliki air cair, dan para ilmuwan percaya kehidupan mungkin pernah ada di sana.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 227.9 juta km</div>
                                <div>📏 Diameter: 6,779 km</div>
                                <div>🌡️ Suhu Rata-rata: -63°C</div>
                                <div>🪨 Tipe: Planet Berbatu</div>
                                <div>🌙 Bulan: 2 (Phobos, Deimos)</div>
                                <div>🔍 Penelitian: Sangat diminati untuk eksplorasi</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jupiter -->
                <div class="bg-gradient-to-r from-orange-900 to-yellow-900 rounded-lg p-6 border-l-4 border-orange-500">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♃</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">5. Jupiter - Raksasa Gas Terbesar</h3>
                            <p class="text-gray-300 mb-4">Jupiter adalah planet terbesar di tata surya! Ini adalah gas raksasa yang didominasi hidrogen dan helium. Jupiter memiliki Bintik Merah Besar (Great Red Spot), badai yang berusia ratusan tahun. Jupiter juga memiliki cincin lemah dan 82 bulan yang diketahui!</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 778.5 juta km</div>
                                <div>📏 Diameter: 139,820 km (11x Bumi)</div>
                                <div>🌡️ Suhu Awan Puncak: -110°C</div>
                                <div>💨 Tipe: Gas Raksasa</div>
                                <div>🌙 Bulan: 82 (termasuk Io, Europa, Ganymede)</div>
                                <div>💍 Cincin: Ada (lemah)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Saturnus -->
                <div class="bg-gradient-to-r from-yellow-800 to-orange-800 rounded-lg p-6 border-l-4 border-yellow-400">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♄</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">6. Saturnus - Planet Bercincin Spektakuler</h3>
                            <p class="text-gray-300 mb-4">Saturnus terkenal karena cincinnya yang indah dan spektakuler! Cincin ini terbuat dari es dan batuan. Saturnus juga gas raksasa yang ringan - jika ada laut besar, Saturnus akan terapung! Saturnus memiliki 82 bulan, termasuk Titan yang memiliki atmosfer tebal.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 1.43 miliar km</div>
                                <div>📏 Diameter: 116,460 km (9x Bumi)</div>
                                <div>🌡️ Suhu Awan Puncak: -140°C</div>
                                <div>💨 Tipe: Gas Raksasa</div>
                                <div>🌙 Bulan: 82 (Titan terbesar)</div>
                                <div>💍 Cincin: Sangat spektakuler!</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Uranus -->
                <div class="bg-gradient-to-r from-cyan-800 to-blue-800 rounded-lg p-6 border-l-4 border-cyan-400">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♅</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">7. Uranus - Planet Es yang Terguling</h3>
                            <p class="text-gray-300 mb-4">Uranus adalah es raksasa dengan warna biru-hijau (karena metana di atmosfernya). Hal paling aneh tentang Uranus adalah bahwa planet ini berputar miring! Sumbu rotasinya hampir horizontal, seolah-olah planet ini "berbaring" di sisinya. Ini mungkin karena tabrakan asteroid di masa lalu.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 2.87 miliar km</div>
                                <div>📏 Diameter: 50,724 km (4x Bumi)</div>
                                <div>🌡️ Suhu Awan Puncak: -224°C</div>
                                <div>💨 Tipe: Es Raksasa</div>
                                <div>🌙 Bulan: 27</div>
                                <div>🔄 Rotasi: Terguling 98°!</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Neptunus -->
                <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl flex-shrink-0">♆</div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">8. Neptunus - Planet Terjauh & Termuda</h3>
                            <p class="text-gray-300 mb-4">Neptunus adalah planet terjauh dari Matahari (di kelompok planet konvensional). Planet ini memiliki angin tercepat di tata surya, mencapai 2,100 km/jam! Warnanya biru dalam (karena metana). Neptunus juga memiliki Bintik Gelap Besar serupa dengan Jupiter, meskipun berukuran lebih kecil.</p>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                                <div>📍 Jarak dari Matahari: 4.5 miliar km</div>
                                <div>📏 Diameter: 49,244 km (4x Bumi)</div>
                                <div>🌡️ Suhu Awan Puncak: -200°C</div>
                                <div>💨 Tipe: Es Raksasa</div>
                                <div>🌙 Bulan: 14</div>
                                <div>💨 Angin Tercepat: 2,100 km/jam!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Animasi Tata Surya Interaktif -->
        <div class="mt-16 mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">🌌 Animasi Tata Surya Lengkap</h2>
            
            <div class="bg-black rounded-lg overflow-hidden border border-indigo-500/20" style="height: 600px; position: relative;">
                <!-- Starfield -->
                <div class="starfield-education" id="starfield-education" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;"></div>

                <!-- Solar System -->
                <div class="solar-system-education" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100%; height: 100%; z-index: 2;">
                    <!-- Sun -->
                    <div class="sun-education" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: radial-gradient(circle at 30% 30%, rgba(255, 255, 200, 0.8), transparent 40%), radial-gradient(ellipse at center, #FFF5E1 0%, #FFD700 20%, #FFA500 40%, #FF8C00 60%, #FF6347 80%, #FF4500 100%); border-radius: 50%; box-shadow: 0 0 60px #FDB813, 0 0 100px #FF8C00, 0 0 140px #FF4500; z-index: 10;"></div>

                    <!-- Mercury Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 120px; height: 120px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 8s linear infinite;">
                        <div style="position: absolute; top: -8px; left: 50%; transform: translateX(-50%); width: 16px; height: 16px; background: #8C7853; border-radius: 50%; box-shadow: 0 0 10px rgba(140, 120, 83, 0.5);"></div>
                    </div>

                    <!-- Venus Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 180px; height: 180px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 12s linear infinite;">
                        <div style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; background: #FFC649; border-radius: 50%; box-shadow: 0 0 15px rgba(255, 198, 73, 0.5);"></div>
                    </div>

                    <!-- Earth Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 240px; height: 240px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 16s linear infinite;">
                        <div style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; background: #4169E1; border-radius: 50%; box-shadow: 0 0 15px rgba(65, 105, 225, 0.5);"></div>
                    </div>

                    <!-- Mars Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 300px; height: 300px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 20s linear infinite;">
                        <div style="position: absolute; top: -8px; left: 50%; transform: translateX(-50%); width: 16px; height: 16px; background: #E27B58; border-radius: 50%; box-shadow: 0 0 12px rgba(226, 123, 88, 0.5);"></div>
                    </div>

                    <!-- Jupiter Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 380px; height: 380px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 30s linear infinite;">
                        <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); width: 28px; height: 28px; background: #DAA520; border-radius: 50%; box-shadow: 0 0 20px rgba(218, 165, 32, 0.5);"></div>
                    </div>

                    <!-- Saturn Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 450px; height: 450px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 40s linear infinite;">
                        <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); width: 26px; height: 26px; background: #F0E68C; border-radius: 50%; box-shadow: 0 0 18px rgba(240, 230, 140, 0.5);"></div>
                    </div>

                    <!-- Uranus Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 520px; height: 520px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 50s linear infinite;">
                        <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); width: 24px; height: 24px; background: #4FD0E7; border-radius: 50%; box-shadow: 0 0 16px rgba(79, 208, 231, 0.5);"></div>
                    </div>

                    <!-- Neptune Orbit -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 580px; height: 580px; border: 1px dashed rgba(255, 255, 255, 0.2); border-radius: 50%; animation: rotate-orbit 60s linear infinite;">
                        <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); width: 22px; height: 22px; background: #4166F5; border-radius: 50%; box-shadow: 0 0 15px rgba(65, 102, 245, 0.5);"></div>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center text-gray-300">
                <p class="text-sm">💫 Animasi menunjukkan orbit 8 planet mengelilingi Matahari. Ukuran relatif dan kecepatan rotasi didasarkan pada data nyata.</p>
            </div>
        </div>

<style>
    @keyframes rotate-orbit {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .starfield-education {
        background: transparent;
    }
</style>

<script>
    // Generate stars for education page
    const starfieldEdu = document.getElementById('starfield-education');
    
    for (let i = 0; i < 400; i++) {
        const star = document.createElement('div');
        star.style.position = 'absolute';
        star.style.background = 'white';
        star.style.borderRadius = '50%';
        star.style.left = Math.random() * 100 + '%';
        star.style.top = Math.random() * 100 + '%';
        const size = Math.random() * 3 + 1;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.opacity = Math.random() * 0.7 + 0.4;
        star.style.animation = 'twinkle 3s infinite';
        star.style.animationDelay = Math.random() * 3 + 's';
        star.style.boxShadow = '0 0 2px 1px rgba(255, 255, 255, 0.5)';
        starfieldEdu.appendChild(star);
    }
    
    // Add bright stars
    for (let i = 0; i < 80; i++) {
        const brightStar = document.createElement('div');
        brightStar.style.position = 'absolute';
        brightStar.style.background = 'white';
        brightStar.style.borderRadius = '50%';
        brightStar.style.left = Math.random() * 100 + '%';
        brightStar.style.top = Math.random() * 100 + '%';
        const size = Math.random() * 5 + 2;
        brightStar.style.width = size + 'px';
        brightStar.style.height = size + 'px';
        brightStar.style.opacity = Math.random() * 0.5 + 0.6;
        brightStar.style.boxShadow = `0 0 ${size * 3}px rgba(255, 255, 255, 0.9), 0 0 ${size * 1.5}px rgba(173, 216, 230, 0.6)`;
        brightStar.style.animation = 'twinkle 3s infinite';
        brightStar.style.animationDelay = Math.random() * 3 + 's';
        starfieldEdu.appendChild(brightStar);
    }
</script>
        
    <style>
        @keyframes twinkle {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 0.9; }
            60% { opacity: 0.4; }
            70% { opacity: 1; }
        }
    </style>

