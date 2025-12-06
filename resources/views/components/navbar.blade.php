<nav class="navbar-custom">
    <div class="navbar-content-custom">
        <div class="navbar-brand-custom">
            <h1>🌌 Tata Surya</h1>
            <span class="tagline-custom">Penjelajah Galaksi</span>
        </div>
        <div class="navbar-links-custom">
            <a href="{{ route('planets.index') }}" class="nav-link-custom nav-icon-custom">
                <span class="emoji-custom">🪐</span>
                <span class="label-custom">Planet</span>
            </a>
            <a href="{{ route('planets.education') }}" class="nav-link-custom nav-icon-custom">
                <span class="emoji-custom">📚</span>
                <span class="label-custom">Edukasi</span>
            </a>
            <a href="{{ route('planets.interactive') }}" class="nav-link-custom nav-icon-custom">
                <span class="emoji-custom">🎮</span>
                <span class="label-custom">Interaktif</span>
            </a>
            <button class="nav-link-custom nav-icon-custom" onclick="toggleDarkMode()" style="background: none; border: none; cursor: pointer;">
                <span class="emoji-custom sun-icon-custom">☀️</span>
                <span class="emoji-custom moon-icon-custom" style="display:none;">🌙</span>
            </button>
            @auth
                <div class="nav-user-custom">
                    <span class="emoji-custom">👤</span>
                    <span class="username-custom">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-link-custom nav-logout-custom">
                        <span class="emoji-custom">🚪</span>
                        <span class="label-custom">Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link-custom nav-icon-custom">
                    <span class="emoji-custom">🔐</span>
                    <span class="label-custom">Masuk</span>
                </a>
            @endauth
        </div>
    </div>
</nav>

<style>
    /* Navbar Styling */
    .navbar-custom {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, rgba(30, 30, 60, 0.95) 0%, rgba(15, 15, 40, 0.95) 100%);
        backdrop-filter: blur(10px);
        border-bottom: 2px solid rgba(99, 102, 241, 0.5);
        z-index: 1000;
        padding: 0.75rem 0;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }

    .navbar-content-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-brand-custom {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .navbar-brand-custom h1 {
        font-size: 1.5rem;
        color: white;
        margin: 0;
        font-weight: bold;
    }

    .navbar-brand-custom .tagline-custom {
        color: #a78bfa;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .navbar-links-custom {
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }

    .nav-link-custom {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #e0e7ff;
        text-decoration: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        font-weight: 500;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .nav-link-custom:hover {
        background: rgba(99, 102, 241, 0.2);
        border-color: rgba(99, 102, 241, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .nav-icon-custom {
        flex-direction: column;
        gap: 0.25rem;
        font-size: 1.2rem;
    }

    .emoji-custom {
        font-size: 1.5rem;
    }

    .label-custom {
        font-size: 0.7rem;
        text-align: center;
        white-space: nowrap;
    }

    .nav-user-custom {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #fbbf24;
        padding: 0.5rem 1rem;
        background: rgba(251, 191, 36, 0.1);
        border-radius: 0.5rem;
        border: 1px solid rgba(251, 191, 36, 0.3);
        font-weight: 600;
    }

    .nav-user-custom .emoji-custom {
        font-size: 1.2rem;
    }

    .username-custom {
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .nav-logout-custom {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.3);
        color: #fca5a5;
    }

    .nav-logout-custom:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: rgba(239, 68, 68, 0.5);
    }
</style>

<script>
    function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('darkMode', isDark ? 'true' : 'false');
        
        const sunIcon = document.querySelector('.sun-icon-custom');
        const moonIcon = document.querySelector('.moon-icon-custom');
        if (sunIcon && moonIcon) {
            sunIcon.style.display = isDark ? 'none' : 'block';
            moonIcon.style.display = isDark ? 'block' : 'none';
        }
    }

    // Initialize dark mode on page load
    if (localStorage.getItem('darkMode') === 'true') {
        document.documentElement.classList.add('dark');
        const sunIcon = document.querySelector('.sun-icon-custom');
        const moonIcon = document.querySelector('.moon-icon-custom');
        if (sunIcon && moonIcon) {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        }
    }
</script>
