@extends('layouts.app')

@section('title', 'Dashboard - Tata Surya')

@push('styles')
<style>
    /* Reset SEMUA style dari Tailwind dan layout */
    #dashboard-solar-system,
    #dashboard-solar-system *,
    #dashboard-solar-system *::before,
    #dashboard-solar-system *::after {
        all: unset;
        display: revert;
        box-sizing: border-box;
    }

    /* Force override body & html */
    body {
        background: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        height: 100vh !important;
        width: 100vw !important;
    }

    html {
        background: #000000 !important;
        overflow: hidden !important;
    }

    /* Main Container */
    #dashboard-solar-system {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: #000000 !important;
        z-index: 99999 !important;
        overflow: hidden !important;
        font-family: Arial, sans-serif !important;
    }

    /* Starfield */
    #dashboard-solar-system .starfield {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    #dashboard-solar-system .star {
        position: absolute;
        background: white;
        border-radius: 50%;
        animation: twinkle 3s infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }

    #dashboard-solar-system .shooting-star {
        position: absolute;
        width: 2px;
        height: 2px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.8);
        animation: shoot 2s linear infinite;
    }

    @keyframes shoot {
        0% {
            transform: translateX(0) translateY(0);
            opacity: 1;
        }
        100% {
            transform: translateX(-300px) translateY(300px);
            opacity: 0;
        }
    }

    /* Solar System */
    #dashboard-solar-system .solar-system {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
        z-index: 2;
    }

    /* Sun */
    #dashboard-solar-system .sun {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100px;
        height: 100px;
        background: radial-gradient(ellipse at center, #FFF5E1 0%, #FFD700 20%, #FFA500 40%, #FF8C00 60%, #FF6347 80%, #FF4500 100%);
        border-radius: 50%;
        box-shadow: 0 0 60px #FDB813, 0 0 100px #FF8C00, 0 0 140px #FF4500;
        animation: sun-pulse 4s ease-in-out infinite;
        cursor: pointer;
        z-index: 10;
    }

    #dashboard-solar-system .sun:hover {
        transform: translate(-50%, -50%) scale(1.1);
    }

    @keyframes sun-pulse {
        0%, 100% {
            box-shadow: 0 0 60px #FDB813, 0 0 100px #FF8C00, 0 0 140px #FF4500;
        }
        50% {
            box-shadow: 0 0 80px #FDB813, 0 0 120px #FF8C00, 0 0 160px #FF4500;
        }
    }

    /* Orbit */
    #dashboard-solar-system .orbit {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: rotate-orbit 20s linear infinite;
    }

    @keyframes rotate-orbit {
        from { transform: translate(-50%, -50%) rotate(0deg); }
        to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Planets */
    #dashboard-solar-system .planet {
        position: absolute;
        border-radius: 50%;
        cursor: pointer;
        transition: transform 0.3s;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    #dashboard-solar-system .planet:hover {
        transform: translateX(-50%) scale(1.5);
        z-index: 100;
    }

    #dashboard-solar-system .planet::after {
        content: attr(data-name);
        position: absolute;
        top: -25px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-size: 11px;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s;
        pointer-events: none;
        text-shadow: 0 0 10px rgba(0, 0, 0, 0.8);
        font-family: Arial, sans-serif;
    }

    #dashboard-solar-system .planet:hover::after {
        opacity: 1;
    }

    /* Mercury */
    #dashboard-solar-system .mercury-orbit {
        width: 150px;
        height: 150px;
        animation-duration: 8s;
    }

    #dashboard-solar-system .mercury {
        width: 12px;
        height: 12px;
        background: radial-gradient(circle at 30% 30%, #B8B8B8, #8C7853 60%, #4A4A4A);
        box-shadow: inset -2px -2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Venus */
    #dashboard-solar-system .venus-orbit {
        width: 200px;
        height: 200px;
        animation-duration: 12s;
    }

    #dashboard-solar-system .venus {
        width: 18px;
        height: 18px;
        background: radial-gradient(circle at 30% 30%, #FFE4B5, #FFC649 50%, #D4A055);
        box-shadow: 0 0 8px rgba(255, 198, 73, 0.4);
    }

    /* Earth */
    #dashboard-solar-system .earth-orbit {
        width: 260px;
        height: 260px;
        animation-duration: 16s;
    }

    #dashboard-solar-system .earth {
        width: 20px;
        height: 20px;
        background: radial-gradient(circle at 30% 30%, #87CEEB, #4A90E2 50%, #1E3A5F);
        box-shadow: 0 0 10px rgba(74, 144, 226, 0.6);
    }

    /* Mars */
    #dashboard-solar-system .mars-orbit {
        width: 320px;
        height: 320px;
        animation-duration: 20s;
    }

    #dashboard-solar-system .mars {
        width: 16px;
        height: 16px;
        background: radial-gradient(circle at 30% 30%, #E89B7E, #C1440E 60%, #8B2500);
        box-shadow: inset -2px -2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Jupiter */
    #dashboard-solar-system .jupiter-orbit {
        width: 420px;
        height: 420px;
        animation-duration: 28s;
    }

    #dashboard-solar-system .jupiter {
        width: 45px;
        height: 45px;
        background: 
            linear-gradient(to bottom, 
                transparent 0%,
                rgba(220, 180, 140, 0.3) 15%,
                transparent 18%,
                rgba(200, 160, 120, 0.4) 45%,
                transparent 48%,
                rgba(190, 145, 105, 0.3) 80%,
                transparent 85%
            ),
            radial-gradient(ellipse at center, #E8D4A0, #C88B3A 60%, #8B6F47);
        box-shadow: 0 0 15px rgba(200, 139, 58, 0.5);
    }

    /* Saturn */
    #dashboard-solar-system .saturn-orbit {
        width: 520px;
        height: 520px;
        animation-duration: 35s;
    }

    #dashboard-solar-system .saturn {
        width: 40px;
        height: 40px;
        background: radial-gradient(ellipse at center, #FFF8DC, #FAD5A5 50%, #D4A574);
        position: relative;
    }

    #dashboard-solar-system .saturn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 65px;
        height: 25px;
        border: 4px solid transparent;
        border-top-color: rgba(250, 213, 165, 0.6);
        border-bottom-color: rgba(250, 213, 165, 0.3);
        border-radius: 50%;
    }

    /* Uranus */
    #dashboard-solar-system .uranus-orbit {
        width: 600px;
        height: 600px;
        animation-duration: 42s;
    }

    #dashboard-solar-system .uranus {
        width: 28px;
        height: 28px;
        background: radial-gradient(circle at 30% 30%, #A0E7FF, #4FD0E7 50%, #3A7BC8);
        box-shadow: 0 0 10px rgba(79, 208, 231, 0.4);
    }

    /* Neptune */
    #dashboard-solar-system .neptune-orbit {
        width: 680px;
        height: 680px;
        animation-duration: 50s;
    }

    #dashboard-solar-system .neptune {
        width: 26px;
        height: 26px;
        background: radial-gradient(circle at 30% 30%, #6495ED, #4169E1 50%, #002366);
        box-shadow: 0 0 10px rgba(65, 105, 225, 0.6);
    }

    /* Controls */
    #dashboard-solar-system .controls {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.8);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        padding: 15px 30px;
        z-index: 100;
        backdrop-filter: blur(10px);
        display: flex;
        gap: 20px;
        align-items: center;
    }

    #dashboard-solar-system .control-btn {
        background: linear-gradient(135deg, #4A90E2, #2E5C8A);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        font-family: Arial, sans-serif;
    }

    #dashboard-solar-system .control-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(74, 144, 226, 0.5);
    }

    #dashboard-solar-system .speed-label {
        color: white;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    /* Planet Info Card */
    #dashboard-solar-system .planet-info {
        position: fixed;
        top: 50%;
        right: 20px;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.9);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 25px;
        color: white;
        z-index: 100;
        backdrop-filter: blur(10px);
        max-width: 250px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
    }

    #dashboard-solar-system .planet-info.active {
        opacity: 1;
        pointer-events: auto;
    }

    #dashboard-solar-system .planet-info h2 {
        font-size: 20px;
        margin-bottom: 15px;
        color: #FDB813;
        font-weight: bold;
        font-family: Arial, sans-serif;
    }

    #dashboard-solar-system .planet-info p {
        font-size: 13px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.8);
        font-family: Arial, sans-serif;
    }

    #dashboard-solar-system .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 16px;
        font-family: Arial, sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #dashboard-solar-system .close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>
@endpush

@section('content')
<div id="dashboard-solar-system">
    <!-- Starfield -->
    <div class="starfield" id="starfield"></div>

    <!-- Solar System -->
    <div class="solar-system">
        <!-- Sun -->
        <div class="sun" data-planet="sun"></div>

        <!-- Mercury Orbit -->
        <div class="orbit mercury-orbit">
            <div class="planet mercury" data-name="Merkurius" data-planet="mercury"></div>
        </div>

        <!-- Venus Orbit -->
        <div class="orbit venus-orbit">
            <div class="planet venus" data-name="Venus" data-planet="venus"></div>
        </div>

        <!-- Earth Orbit -->
        <div class="orbit earth-orbit">
            <div class="planet earth" data-name="Bumi" data-planet="earth"></div>
        </div>

        <!-- Mars Orbit -->
        <div class="orbit mars-orbit">
            <div class="planet mars" data-name="Mars" data-planet="mars"></div>
        </div>

        <!-- Jupiter Orbit -->
        <div class="orbit jupiter-orbit">
            <div class="planet jupiter" data-name="Jupiter" data-planet="jupiter"></div>
        </div>

        <!-- Saturn Orbit -->
        <div class="orbit saturn-orbit">
            <div class="planet saturn" data-name="Saturnus" data-planet="saturn"></div>
        </div>

        <!-- Uranus Orbit -->
        <div class="orbit uranus-orbit">
            <div class="planet uranus" data-name="Uranus" data-planet="uranus"></div>
        </div>

        <!-- Neptune Orbit -->
        <div class="orbit neptune-orbit">
            <div class="planet neptune" data-name="Neptunus" data-planet="neptune"></div>
        </div>
    </div>

    <!-- Controls -->
    <div class="controls">
        <button class="control-btn" id="pauseBtn">⏸ Pause</button>
        <button class="control-btn" id="speedUpBtn">⚡ Percepat</button>
        <button class="control-btn" id="slowDownBtn">🐢 Perlambat</button>
        <span class="speed-label" id="speedLabel">Kecepatan: 1x</span>
    </div>

    <!-- Planet Info Card -->
    <div class="planet-info" id="planetInfo">
        <button class="close-btn" id="closeInfoBtn">×</button>
        <h2 id="planetName"></h2>
        <p id="planetDesc"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        'use strict';
        
        // Generate stars
        const starfield = document.getElementById('starfield');
        if (starfield) {
            for (let i = 0; i < 200; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    width: ${Math.random() * 2}px;
                    height: ${Math.random() * 2}px;
                    animation-delay: ${Math.random() * 3}s;
                `;
                starfield.appendChild(star);
            }

            // Generate shooting stars
            for (let i = 0; i < 5; i++) {
                const shootingStar = document.createElement('div');
                shootingStar.className = 'shooting-star';
                shootingStar.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 50}%;
                    animation-delay: ${Math.random() * 5}s;
                `;
                starfield.appendChild(shootingStar);
            }
        }

        // Planet data
        const planetData = {
            sun: {
                name: 'Matahari',
                desc: 'Matahari adalah bintang di pusat tata surya kita. Ini adalah bola gas panas yang sangat besar dengan diameter sekitar 1,4 juta kilometer. Matahari mengandung 99,86% massa total tata surya.'
            },
            mercury: {
                name: 'Merkurius',
                desc: 'Planet terkecil dan terdekat dengan Matahari. Permukaannya penuh dengan kawah dan suhu ekstrem dari -173°C hingga 427°C. Satu tahun di Merkurius hanya 88 hari Bumi.'
            },
            venus: {
                name: 'Venus',
                desc: 'Planet terpanas dalam tata surya dengan suhu permukaan 462°C. Atmosfernya sangat tebal dengan awan asam sulfat. Venus berputar berlawanan arah dengan planet lain.'
            },
            earth: {
                name: 'Bumi',
                desc: 'Planet rumah kita! Satu-satunya planet yang diketahui memiliki kehidupan. 71% permukaannya tertutup air. Memiliki satu satelit alami: Bulan.'
            },
            mars: {
                name: 'Mars',
                desc: 'Planet Merah yang terkenal dengan gunung berapi terbesar (Olympus Mons) dan ngarai terdalam (Valles Marineris) di tata surya. Memiliki dua bulan kecil: Phobos dan Deimos.'
            },
            jupiter: {
                name: 'Jupiter',
                desc: 'Planet terbesar dalam tata surya dengan massa 2,5 kali gabungan semua planet lainnya. Terkenal dengan Bintik Merah Besarnya, badai raksasa yang telah berlangsung ratusan tahun.'
            },
            saturn: {
                name: 'Saturnus',
                desc: 'Planet yang terkenal dengan cincinnya yang spektakuler, terdiri dari miliaran partikel es dan batu. Saturnus memiliki setidaknya 82 bulan yang diketahui.'
            },
            uranus: {
                name: 'Uranus',
                desc: 'Planet es raksasa yang berputar miring pada sisinya. Atmosfernya mengandung metana yang memberi warna biru kehijauan. Memiliki sistem cincin tipis.'
            },
            neptune: {
                name: 'Neptunus',
                desc: 'Planet terjauh dari Matahari dengan angin terkencang di tata surya, mencapai 2.100 km/jam. Warnanya biru cerah karena metana di atmosfernya.'
            }
        };

        // Speed control
        let currentSpeed = 1;
        let isPaused = false;
        const orbits = document.querySelectorAll('#dashboard-solar-system .orbit');
        
        const pauseBtn = document.getElementById('pauseBtn');
        if (pauseBtn) {
            pauseBtn.addEventListener('click', function() {
                isPaused = !isPaused;
                orbits.forEach(orbit => {
                    orbit.style.animationPlayState = isPaused ? 'paused' : 'running';
                });
                this.textContent = isPaused ? '▶ Play' : '⏸ Pause';
            });
        }

        const speedUpBtn = document.getElementById('speedUpBtn');
        if (speedUpBtn) {
            speedUpBtn.addEventListener('click', function() {
                if (currentSpeed < 5) {
                    currentSpeed += 0.5;
                    updateSpeed();
                }
            });
        }

        const slowDownBtn = document.getElementById('slowDownBtn');
        if (slowDownBtn) {
            slowDownBtn.addEventListener('click', function() {
                if (currentSpeed > 0.5) {
                    currentSpeed -= 0.5;
                    updateSpeed();
                }
            });
        }

        function updateSpeed() {
            const baseDurations = {
                'mercury-orbit': 8,
                'venus-orbit': 12,
                'earth-orbit': 16,
                'mars-orbit': 20,
                'jupiter-orbit': 28,
                'saturn-orbit': 35,
                'uranus-orbit': 42,
                'neptune-orbit': 50
            };

            orbits.forEach(orbit => {
                let baseDuration = 20;
                for (let className in baseDurations) {
                    if (orbit.classList.contains(className)) {
                        baseDuration = baseDurations[className];
                        break;
                    }
                }
                orbit.style.animationDuration = (baseDuration / currentSpeed) + 's';
            });
            
            const speedLabel = document.getElementById('speedLabel');
            if (speedLabel) {
                speedLabel.textContent = 'Kecepatan: ' + currentSpeed + 'x';
            }
        }

        // Planet click event
        const planetInfo = document.getElementById('planetInfo');
        const planetName = document.getElementById('planetName');
        const planetDesc = document.getElementById('planetDesc');

        document.querySelectorAll('#dashboard-solar-system [data-planet]').forEach(element => {
            element.addEventListener('click', function() {
                const planet = this.dataset.planet;
                const data = planetData[planet];
                
                if (data && planetName && planetDesc && planetInfo) {
                    planetName.textContent = data.name;
                    planetDesc.textContent = data.desc;
                    planetInfo.classList.add('active');
                }
            });
        });

        const closeInfoBtn = document.getElementById('closeInfoBtn');
        if (closeInfoBtn && planetInfo) {
            closeInfoBtn.addEventListener('click', function() {
                planetInfo.classList.remove('active');
            });
        }
    })();
</script>
@endpush