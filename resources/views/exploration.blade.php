@extends('layouts.app')

@section('title', 'Jelajahi Tata Surya')

@push('styles')
<style>
    html, body {
        background: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        height: 100vh !important;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .dashboard-container {
        font-family: 'Arial', sans-serif;
        background: #000000 !important;
        width: 100vw !important;
        height: calc(100vh - 70px) !important;
        position: fixed !important;
        top: 70px !important;
        left: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        z-index: 1 !important;
    }

    .starfield {
        position: absolute !important;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1 !important;
    }

    .star {
        position: absolute;
        background: white;
        border-radius: 50%;
        animation: twinkle 3s infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }

    .shooting-star {
        position: absolute;
        width: 2px;
        height: 2px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.8);
        animation: shoot 2s linear infinite;
    }

    @keyframes shoot {
        0% { transform: translateX(0) translateY(0); opacity: 1; }
        100% { transform: translateX(-300px) translateY(300px); opacity: 0; }
    }

    .solar-system {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 100% !important;
        height: 100% !important;
        z-index: 2 !important;
    }

    .sun {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 100px !important;
        height: 100px !important;
        background: radial-gradient(ellipse at center, #FFF5E1 0%, #FFD700 20%, #FFA500 40%, #FF8C00 60%, #FF6347 80%, #FF4500 100%) !important;
        border-radius: 50% !important;
        box-shadow: 0 0 60px #FDB813, 0 0 100px #FF8C00, 0 0 140px #FF4500 !important;
        animation: sun-pulse 4s ease-in-out infinite !important;
        cursor: pointer !important;
        z-index: 10 !important;
    }

    .sun:hover { transform: translate(-50%, -50%) scale(1.1) !important; }

    @keyframes sun-pulse {
        0%, 100% { box-shadow: 0 0 60px #FDB813, 0 0 100px #FF8C00, 0 0 140px #FF4500; }
        50% { box-shadow: 0 0 80px #FDB813, 0 0 120px #FF8C00, 0 0 160px #FF4500; }
    }

    .orbit {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
        animation: rotate-orbit 20s linear infinite !important;
    }

    @keyframes rotate-orbit {
        from { transform: translate(-50%, -50%) rotate(0deg); }
        to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .planet {
        position: absolute !important;
        border-radius: 50% !important;
        cursor: pointer !important;
        transition: transform 0.3s !important;
        top: 0 !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
    }

    .planet:hover {
        transform: translateX(-50%) scale(1.5) !important;
        z-index: 100 !important;
    }

    .planet::after {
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
    }

    .planet:hover::after { opacity: 1; }

    .mercury-orbit { width: 150px !important; height: 150px !important; animation-duration: 8s !important; }
    .mercury { width: 12px !important; height: 12px !important; background: radial-gradient(circle, #B8B8B8, #8C7853 60%, #4A4A4A) !important; }

    .venus-orbit { width: 200px !important; height: 200px !important; animation-duration: 12s !important; }
    .venus { width: 18px !important; height: 18px !important; background: radial-gradient(circle, #FFE4B5, #FFC649 50%, #D4A055) !important; }

    .earth-orbit { width: 260px !important; height: 260px !important; animation-duration: 16s !important; }
    .earth { width: 20px !important; height: 20px !important; background: radial-gradient(circle, #87CEEB, #4A90E2 50%, #1E3A5F) !important; }

    .mars-orbit { width: 320px !important; height: 320px !important; animation-duration: 20s !important; }
    .mars { width: 16px !important; height: 16px !important; background: radial-gradient(circle, #E89B7E, #C1440E 60%, #8B2500) !important; }

    .jupiter-orbit { width: 420px !important; height: 420px !important; animation-duration: 28s !important; }
    .jupiter { width: 45px !important; height: 45px !important; background: linear-gradient(to bottom, transparent 0%, rgba(220,180,140,.3) 15%, transparent 18%, rgba(200,160,120,.4) 45%, transparent 48%), radial-gradient(ellipse, #E8D4A0, #C88B3A 60%, #8B6F47) !important; }

    .saturn-orbit { width: 520px !important; height: 520px !important; animation-duration: 35s !important; }
    .saturn { width: 40px !important; height: 40px !important; background: radial-gradient(ellipse, #FFF8DC, #FAD5A5 50%, #D4A574) !important; }

    .uranus-orbit { width: 600px !important; height: 600px !important; animation-duration: 42s !important; }
    .uranus { width: 28px !important; height: 28px !important; background: radial-gradient(circle, #A0E7FF, #4FD0E7 50%, #3A7BC8) !important; }

    .neptune-orbit { width: 680px !important; height: 680px !important; animation-duration: 50s !important; }
    .neptune { width: 26px !important; height: 26px !important; background: radial-gradient(circle, #6495ED, #4169E1 50%, #002366) !important; }

    .info-panel {
        position: fixed !important;
        top: 80px !important;
        left: 20px !important;
        background: rgba(0, 0, 0, 0.8) !important;
        border: 2px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 15px !important;
        padding: 20px !important;
        color: white !important;
        z-index: 10000 !important;
        max-width: 300px !important;
    }

    .info-panel h1 { font-size: 24px !important; margin-bottom: 10px !important; background: linear-gradient(45deg, #FDB813, #FF8C00) !important; -webkit-background-clip: text !important; -webkit-text-fill-color: transparent !important; }
    .info-panel p { font-size: 14px !important; line-height: 1.6 !important; color: rgba(255, 255, 255, 0.8) !important; }

    .controls {
        position: fixed !important;
        bottom: 20px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        background: rgba(0, 0, 0, 0.8) !important;
        border: 2px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 50px !important;
        padding: 15px 30px !important;
        z-index: 10000 !important;
        display: flex !important;
        gap: 20px !important;
        align-items: center !important;
    }

    .control-btn {
        background: linear-gradient(135deg, #4A90E2, #2E5C8A) !important;
        border: none !important;
        color: white !important;
        padding: 10px 20px !important;
        border-radius: 25px !important;
        cursor: pointer !important;
        font-size: 14px !important;
        font-weight: bold !important;
        transition: all 0.3s !important;
        box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3) !important;
    }

    .control-btn:hover { transform: translateY(-2px) !important; box-shadow: 0 6px 20px rgba(74, 144, 226, 0.5) !important; }

    .speed-label { color: white !important; font-size: 14px !important; }

    .planet-info {
        position: fixed !important;
        top: 50% !important;
        right: 20px !important;
        transform: translateY(-50%) !important;
        background: rgba(0, 0, 0, 0.9) !important;
        border: 2px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 20px !important;
        padding: 25px !important;
        color: white !important;
        z-index: 10000 !important;
        max-width: 250px !important;
        opacity: 0 !important;
        pointer-events: none !important;
        transition: opacity 0.3s !important;
    }

    .planet-info.active { opacity: 1 !important; pointer-events: auto !important; }
    .planet-info h2 { font-size: 20px !important; margin-bottom: 15px !important; color: #FDB813 !important; }
    .planet-info p { font-size: 13px !important; line-height: 1.6 !important; color: rgba(255, 255, 255, 0.8) !important; }

    .close-btn {
        position: absolute !important;
        top: 10px !important;
        right: 10px !important;
        background: rgba(255, 255, 255, 0.2) !important;
        border: none !important;
        color: white !important;
        width: 25px !important;
        height: 25px !important;
        border-radius: 50% !important;
        cursor: pointer !important;
        font-size: 16px !important;
    }

    .close-btn:hover { background: rgba(255, 255, 255, 0.3) !important; }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <div class="starfield" id="starfield"></div>
    <div class="info-panel">
        <h1>🌌 Tata Surya</h1>
        <p>Sistem tata surya kita terdiri dari Matahari dan 8 planet yang mengelilinginya. Klik pada planet untuk melihat informasi lebih detail!</p>
    </div>
    <div class="solar-system">
        <div class="sun" data-planet="sun"></div>
        <div class="orbit mercury-orbit"><div class="planet mercury" data-name="Merkurius" data-planet="mercury"></div></div>
        <div class="orbit venus-orbit"><div class="planet venus" data-name="Venus" data-planet="venus"></div></div>
        <div class="orbit earth-orbit"><div class="planet earth" data-name="Bumi" data-planet="earth"></div></div>
        <div class="orbit mars-orbit"><div class="planet mars" data-name="Mars" data-planet="mars"></div></div>
        <div class="orbit jupiter-orbit"><div class="planet jupiter" data-name="Jupiter" data-planet="jupiter"></div></div>
        <div class="orbit saturn-orbit"><div class="planet saturn" data-name="Saturnus" data-planet="saturn"></div></div>
        <div class="orbit uranus-orbit"><div class="planet uranus" data-name="Uranus" data-planet="uranus"></div></div>
        <div class="orbit neptune-orbit"><div class="planet neptune" data-name="Neptunus" data-planet="neptune"></div></div>
    </div>
    <div class="controls">
        <button class="control-btn" id="pauseBtn">⏸ Pause</button>
        <button class="control-btn" id="speedUpBtn">⚡ Percepat</button>
        <button class="control-btn" id="slowDownBtn">🐢 Perlambat</button>
        <span class="speed-label" id="speedLabel">Kecepatan: 1x</span>
    </div>
    <div class="planet-info" id="planetInfo">
        <button class="close-btn" id="closeInfoBtn">×</button>
        <h2 id="planetName"></h2>
        <p id="planetDesc"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const starfield = document.getElementById('starfield');
    if (starfield) {
        for (let i = 0; i < 200; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.width = Math.random() * 2 + 'px';
            star.style.height = star.style.width;
            star.style.animationDelay = Math.random() * 3 + 's';
            starfield.appendChild(star);
        }
        for (let i = 0; i < 5; i++) {
            const shootingStar = document.createElement('div');
            shootingStar.className = 'shooting-star';
            shootingStar.style.left = Math.random() * 100 + '%';
            shootingStar.style.top = Math.random() * 50 + '%';
            shootingStar.style.animationDelay = Math.random() * 5 + 's';
            starfield.appendChild(shootingStar);
        }
    }

    const planetData = {
        sun: { name: 'Matahari', desc: 'Matahari adalah bintang di pusat tata surya kita. Ini adalah bola gas panas yang sangat besar dengan diameter sekitar 1,4 juta kilometer. Matahari mengandung 99,86% massa total tata surya.' },
        mercury: { name: 'Merkurius', desc: 'Planet terkecil dan terdekat dengan Matahari. Permukaannya penuh dengan kawah dan suhu ekstrem dari -173°C hingga 427°C. Satu tahun di Merkurius hanya 88 hari Bumi.' },
        venus: { name: 'Venus', desc: 'Planet terpanas dalam tata surya dengan suhu permukaan 462°C. Atmosfernya sangat tebal dengan awan asam sulfat. Venus berputar berlawanan arah dengan planet lain.' },
        earth: { name: 'Bumi', desc: 'Planet rumah kita! Satu-satunya planet yang diketahui memiliki kehidupan. 71% permukaannya tertutup air. Memiliki satu satelit alami: Bulan.' },
        mars: { name: 'Mars', desc: 'Planet Merah yang terkenal dengan gunung berapi terbesar (Olympus Mons) dan ngarai terdalam (Valles Marineris) di tata surya. Memiliki dua bulan kecil: Phobos dan Deimos.' },
        jupiter: { name: 'Jupiter', desc: 'Planet terbesar dalam tata surya dengan massa 2,5 kali gabungan semua planet lainnya. Terkenal dengan Bintik Merah Besarnya, badai raksasa yang telah berlangsung ratusan tahun.' },
        saturn: { name: 'Saturnus', desc: 'Planet yang terkenal dengan cincinnya yang spektakuler, terdiri dari miliaran partikel es dan batu. Saturnus memiliki setidaknya 82 bulan yang diketahui.' },
        uranus: { name: 'Uranus', desc: 'Planet es raksasa yang berputar miring pada sisinya. Atmosfernya mengandung metana yang memberi warna biru kehijauan. Memiliki sistem cincin tipis.' },
        neptune: { name: 'Neptunus', desc: 'Planet terjauh dari Matahari dengan angin terkencang di tata surya, mencapai 2.100 km/jam. Warnanya biru cerah karena metana di atmosfernya.' }
    };

    let currentSpeed = 1, isPaused = false;
    const orbits = document.querySelectorAll('.orbit');
    
    document.getElementById('pauseBtn')?.addEventListener('click', function() {
        isPaused = !isPaused;
        orbits.forEach(o => o.style.animationPlayState = isPaused ? 'paused' : 'running');
        this.textContent = isPaused ? '▶ Play' : '⏸ Pause';
    });

    document.getElementById('speedUpBtn')?.addEventListener('click', () => {
        if (currentSpeed < 5) { currentSpeed += 0.5; updateSpeed(); }
    });

    document.getElementById('slowDownBtn')?.addEventListener('click', () => {
        if (currentSpeed > 0.5) { currentSpeed -= 0.5; updateSpeed(); }
    });

    function updateSpeed() {
        const durations = { 'mercury-orbit': 8, 'venus-orbit': 12, 'earth-orbit': 16, 'mars-orbit': 20, 'jupiter-orbit': 28, 'saturn-orbit': 35, 'uranus-orbit': 42, 'neptune-orbit': 50 };
        orbits.forEach(o => {
            for (let cn in durations) if (o.classList.contains(cn)) { o.style.animationDuration = (durations[cn] / currentSpeed) + 's'; break; }
        });
        document.getElementById('speedLabel').textContent = `Kecepatan: ${currentSpeed}x`;
    }

    document.querySelectorAll('[data-planet]').forEach(e => {
        e.addEventListener('click', function() {
            const data = planetData[this.dataset.planet];
            if (data) {
                document.getElementById('planetName').textContent = data.name;
                document.getElementById('planetDesc').textContent = data.desc;
                document.getElementById('planetInfo').classList.add('active');
            }
        });
    });

    document.getElementById('closeInfoBtn')?.addEventListener('click', () => {
        document.getElementById('planetInfo').classList.remove('active');
    });
</script>
@endpush
