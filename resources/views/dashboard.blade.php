<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            color: #ffffff;
            overflow-x: hidden;
        }

        .bg-animation {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 20%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 118, 117, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(0.5deg); }
            66% { transform: translateY(15px) rotate(-0.5deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .user-profile {
            position: absolute;
            top: 1.5rem; right: 2rem;
            display: flex; align-items: center; gap: 12px;
            cursor: pointer;
            padding: 0.8rem 1.2rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .user-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1.1rem;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }

        .user-profile:hover .user-avatar { transform: scale(1.1); box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6); }
        .user-name { font-weight: 600; font-size: 1rem; color: white; margin-right: 4px; }
        .dropdown-arrow { font-size: 0.8rem; opacity: 0.8; transition: transform 0.3s ease; }
        .user-profile:hover .dropdown-arrow { transform: rotate(180deg); }

        .brand-section {
            text-align: center;
            display: flex; align-items: center; justify-content: center;
            margin-top: 1rem;
        }

        .brand-logo {
            font-size: 3rem; font-weight: 800;
            color: #ffffff;
            letter-spacing: -2px;
        }

        .main-content { flex: 1; display: flex; flex-direction: column; justify-content: center; gap: 2rem; }
        .welcome-section { text-align: center; margin-bottom: 1rem; }

        .welcome-title {
            font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff, #e0e0e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-subtitle { font-size: 1.2rem; opacity: 0.8; font-weight: 400; }

        /* ===================== CATEGORIES ===================== */
        .categories { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 0; }

        .category-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 32px; padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .category-card::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .category-card:hover::before { left: 100%; }
        .category-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4); }

        .vvip-card { background: linear-gradient(135deg, rgba(255, 107, 107, 0.2), rgba(238, 90, 36, 0.2)); border: 1px solid rgba(255, 107, 107, 0.3); }
        .regular-card { background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2)); border: 1px solid rgba(102, 126, 234, 0.3); }

        .category-icon { width: 80px; height: 80px; border-radius: 24px; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; }
        .vvip-card .category-icon { background: linear-gradient(135deg, #ff6b6b, #ee5a24); box-shadow: 0 8px 32px rgba(255, 107, 107, 0.4); }
        .regular-card .category-icon { background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 8px 32px rgba(102, 126, 234, 0.4); }

        .category-title { font-size: 2rem; font-weight: 700; text-align: center; margin-bottom: 1rem; }
        .category-description { text-align: center; font-size: 1rem; opacity: 0.9; line-height: 1.6; margin-bottom: 2rem; }

        .category-button { width: 100%; padding: 1rem 2rem; border: none; border-radius: 16px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .vvip-card .category-button { background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; box-shadow: 0 4px 20px rgba(255, 107, 107, 0.4); }
        .regular-card .category-button { background: linear-gradient(135deg, #667eea, #764ba2); color: white; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4); }
        .category-button:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3); }

        /* ===================== MARQUEE FOTO ===================== */
        .marquee-section { width: 100%; }

        .marquee-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.45);
            text-align: center;
            margin-bottom: 14px;
        }

        .marquee-wrapper {
            overflow: hidden;
            border-radius: 20px;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 7%, black 93%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, black 7%, black 93%, transparent 100%);
        }

        .marquee-track {
            display: flex;
            gap: 18px;
            width: max-content;
            animation: marqueeScroll 18s linear infinite;
        }

        .marquee-track:hover { animation-play-state: paused; }

        .marquee-foto {
            flex-shrink: 0;
            width: 300px;
            height: 190px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
        }

        .marquee-foto img {
            width: 100%; height: 100%;
            object-fit: cover; object-position: center;
            display: block; transition: transform 0.5s ease;
        }

        .marquee-foto:hover img { transform: scale(1.06); }

        @keyframes marqueeScroll {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ===================== MAPS SECTION ===================== */
        .maps-section { width: 100%; }

        .maps-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .maps-header {
            padding: 1.4rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-wrap: wrap;
            gap: 12px;
        }

        .maps-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .maps-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #34a853, #0f9d58);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: white;
            box-shadow: 0 4px 16px rgba(52, 168, 83, 0.4);
            flex-shrink: 0;
        }

        .maps-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
        }

        .maps-subtitle {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.55);
            margin-top: 2px;
        }

        .maps-open-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #34a853, #0f9d58);
            color: white;
            text-decoration: none;
            padding: 0.65rem 1.3rem;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(52, 168, 83, 0.35);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .maps-open-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 168, 83, 0.5);
            color: white;
        }

        .maps-embed {
            width: 100%;
            height: 320px;
            border: none;
            display: block;
        }

        /* ===================== ABOUT ===================== */
        .about-section { margin: 0 auto; width: 100%; }

        .about-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 24px; padding: 2.5rem 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
        }

        .about-title { font-size: 1.5rem; font-weight: 700; color: #ffffff; margin-bottom: 1rem; }
        .about-description { font-size: 1rem; color: rgba(255, 255, 255, 0.8); line-height: 1.8; }

        .bottom-section { display: flex; justify-content: center; margin-top: 2rem; }

        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; padding: 1rem 2rem; border-radius: 16px;
            font-size: 1rem; font-weight: 500; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; gap: 8px;
        }

        .logout-btn:hover { background: rgba(255, 0, 0, 0.1); border-color: rgba(255, 0, 0, 0.3); transform: translateY(-2px); }

        .animate-in { opacity: 0; transform: translateY(30px); animation: slideIn 0.8s ease forwards; }
        .animate-in:nth-child(1) { animation-delay: 0.1s; }
        .animate-in:nth-child(2) { animation-delay: 0.2s; }
        .animate-in:nth-child(3) { animation-delay: 0.3s; }
        .animate-in:nth-child(4) { animation-delay: 0.4s; }
        .animate-in:nth-child(5) { animation-delay: 0.5s; }
        .animate-in:nth-child(6) { animation-delay: 0.6s; }
        .animate-in:nth-child(7) { animation-delay: 0.7s; }
        @keyframes slideIn { to { opacity: 1; transform: translateY(0); } }

        .alert {
            position: fixed; bottom: 30px; left: 50%;
            transform: translateX(-50%);
            padding: 15px 20px; border-radius: 12px; font-weight: 500;
            display: flex; align-items: center; gap: 10px;
            z-index: 9999; min-width: 300px; max-width: 500px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.5s ease;
        }

        .alert.alert-success { background: rgba(116, 171, 255, 0.9); color: white; }
        .alert.alert-error { background: rgba(245, 101, 101, 0.9); color: white; border-left: 4px solid #f56565; }
        .alert.alert-info { background: rgba(66, 153, 225, 0.9); color: white; border-left: 4px solid #4299e1; }
        .alert.fade-out { opacity: 0; transform: translateX(-50%) translateY(100px); }

        .confirm-overlay {
            position: fixed; inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 10000;
        }
        .confirm-overlay.show { display: flex; }

        .confirm-modal {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px; padding: 2.5rem;
            width: 90%; max-width: 400px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: popIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .confirm-icon {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 2rem;
            background: rgba(244, 67, 54, 0.2);
            border: 2px solid rgba(244, 67, 54, 0.5);
            color: #e57373;
        }

        .confirm-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.8rem; color: white; }
        .confirm-message { color: rgba(255, 255, 255, 0.7); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem; }
        .confirm-buttons { display: flex; gap: 1rem; }

        .confirm-btn { flex: 1; padding: 0.9rem; border-radius: 12px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s ease; border: none; }
        .confirm-btn-cancel { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; }
        .confirm-btn-cancel:hover { background: rgba(255, 255, 255, 0.2); }
        .confirm-btn-logout { background: linear-gradient(135deg, #f44336, #e57373); color: white; box-shadow: 0 4px 15px rgba(244, 67, 54, 0.4); }
        .confirm-btn-logout:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(244, 67, 54, 0.5); }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .categories { grid-template-columns: 1fr; gap: 1.5rem; }
            .welcome-title { font-size: 2rem; }
            .brand-logo { font-size: 2rem; }
            .user-profile { position: static; margin: 0 auto 1rem; width: fit-content; }
            .user-name { display: none; }
            .brand-section { margin-top: 0; }
            .header { text-align: center; }
            .about-card { padding: 1.5rem; }
            .marquee-foto { width: 220px; height: 140px; }
            .maps-embed { height: 220px; }
            .maps-header { padding: 1rem 1.2rem; }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @if(session('info'))
    <div class="alert alert-info"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>
    @endif

    <div class="container">
        <header class="header animate-in">
            <div class="user-profile" onclick="goToProfile()">
                <div class="user-avatar">
                    {{ strtoupper(substr($userName ?? session('user_name', 'U'), 0, 1)) }}
                </div>
                <span class="user-name">{{ $userName ?? session('user_name', 'User') }}</span>
                <i class="fas fa-chevron-down dropdown-arrow"></i>
            </div>
            <div class="brand-section">
                <div class="brand-logo">W ARENA</div>
            </div>
        </header>

        <main class="main-content">

            {{-- 1. WELCOME --}}
            <section class="welcome-section animate-in">
                <h1 class="welcome-title">Selamat Datang, {{ $userName ?? session('user_name', 'User') }}!</h1>
                <p class="welcome-subtitle">Pilih kategori ruangan sesuai kebutuhan Anda</p>
            </section>

            {{-- 2. KARTU VVIP & REGULAR --}}
            <section class="categories animate-in">
                <div class="category-card vvip-card" onclick="goToCategory('vvip')">
                    <div class="category-icon"><i class="fas fa-crown"></i></div>
                    <h2 class="category-title">VVIP</h2>
                    <p class="category-description">
                        {{ $settings['vvip_card_description'] ?? 'Ruangan premium dengan fasilitas lengkap, pelayanan eksklusif, dan kenyamanan maksimal untuk acara penting Anda.' }}
                    </p>
                    <button class="category-button">
                        Explore VVIP Rooms <i class="fas fa-arrow-right" style="margin-left:8px"></i>
                    </button>
                </div>
                <div class="category-card regular-card" onclick="goToCategory('regular')">
                    <div class="category-icon"><i class="fas fa-gamepad"></i></div>
                    <h2 class="category-title">Regular</h2>
                    <p class="category-description">
                        {{ $settings['regular_card_description'] ?? 'Ruangan standar dengan fasilitas lengkap dan harga terjangkau, perfect untuk gaming session sehari-hari.' }}
                    </p>
                    <button class="category-button">
                        Browse Regular Rooms <i class="fas fa-arrow-right" style="margin-left:8px"></i>
                    </button>
                </div>
            </section>

            {{-- 3. FOTO GALERI --}}
            @php
                $totalFoto = (int) \App\Models\AppInfo::get('carousel_total', 3);
                $galeris = [];
                for ($i = 1; $i <= $totalFoto; $i++) {
                    $foto = \App\Models\AppInfo::get('carousel_foto_' . $i, '');
                    if ($foto) {
                        $galeris[] = ['url' => asset('storage/carousel/' . $foto)];
                    }
                }
            @endphp

            @if(count($galeris) > 0)
            <section class="marquee-section animate-in">
                <p class="marquee-label"><i class="fas fa-images" style="margin-right:6px"></i>Galeri W Arena</p>
                <div class="marquee-wrapper">
                    <div class="marquee-track">
                        @foreach($galeris as $foto)
                        <div class="marquee-foto">
                            <img src="{{ $foto['url'] }}" alt="Foto W Arena">
                        </div>
                        @endforeach
                        @foreach($galeris as $foto)
                        <div class="marquee-foto">
                            <img src="{{ $foto['url'] }}" alt="Foto W Arena">
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            {{-- 4. LOKASI W ARENA (MAPS) --}}
            <section class="maps-section animate-in">
                <div class="maps-card">
                    <div class="maps-header">
                        <div class="maps-header-left">
                            <div class="maps-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <div class="maps-title">Lokasi W Arena</div>
                                <div class="maps-subtitle">Jl. A. Yani Km. 5, Banjarmasin</div>
                            </div>
                        </div>
                        <a href="https://www.google.com/maps/place/W+Arena/@-3.3025547,114.6068288,754m/data=!3m2!1e3!4b1!4m6!3m5!1s0x2de423855a46e917:0xef3987e0b4481258!8m2!3d-3.3025601!4d114.6094037!16s%2Fg%2F11vz2m4kyz?entry=ttu&g_ep=EgoyMDI2MDUxMy4wIKXMDSoASAFQAw%3D%3D"
                           target="_blank" rel="noopener noreferrer" class="maps-open-btn">
                            <i class="fas fa-external-link-alt"></i>
                            Buka di Google Maps
                        </a>
                    </div>
                    <iframe
                        class="maps-embed"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d982.0856!2d114.6068288!3d-3.3025547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de423855a46e917%3A0xef3987e0b4481258!2sW%20Arena!5e0!3m2!1sid!2sid!4v1"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </section>

            {{-- 5. INFORMASI W ARENA --}}
            <section class="about-section animate-in">
                <div class="about-card">
                    <h3 class="about-title">
                        {{ $settings['about_title'] ?? 'Informasi W Arena!!' }}
                    </h3>
                    <p class="about-description">
                        {{ $settings['about_description'] ?? 'W Arena adalah tempat gaming terbaik dengan fasilitas modern, ruangan nyaman, dan pengalaman bermain yang tak terlupakan.' }}
                    </p>
                </div>
            </section>

        </main>

        <div class="bottom-section animate-in">
            <button class="logout-btn" onclick="showLogoutConfirm()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>
    </div>

    <div class="confirm-overlay" id="logoutOverlay">
        <div class="confirm-modal">
            <div class="confirm-icon"><i class="fas fa-sign-out-alt"></i></div>
            <div class="confirm-title">Logout?</div>
            <div class="confirm-message">Apakah kamu yakin ingin keluar dari W Arena?</div>
            <div class="confirm-buttons">
                <button class="confirm-btn confirm-btn-cancel" onclick="closeLogoutConfirm()">Batal</button>
                <button class="confirm-btn confirm-btn-logout" onclick="window.location.href='/logout'">
                    <i class="fas fa-sign-out-alt" style="margin-right:6px;"></i> Ya, Logout
                </button>
            </div>
        </div>
    </div>

    <script>
        function showLogoutConfirm() { document.getElementById('logoutOverlay').classList.add('show'); }
        function closeLogoutConfirm() { document.getElementById('logoutOverlay').classList.remove('show'); }
        document.getElementById('logoutOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeLogoutConfirm();
        });

        function goToProfile() {
            document.querySelector('.user-profile').style.transform = 'scale(0.95)';
            setTimeout(() => { window.location.href = "{{ route('profile.user') }}"; }, 150);
        }

        function goToCategory(type) {
            event.currentTarget.style.transform = 'scale(0.95)';
            setTimeout(() => {
                window.location.href = type === 'vvip'
                    ? "{{ route('ruangan.vvip') }}"
                    : "{{ route('ruangan.regular') }}";
            }, 200);
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.animate-in').forEach(function(el, i) {
                el.style.animationDelay = (i * 0.1) + 's';
            });
            setTimeout(function() {
                document.querySelectorAll('.alert').forEach(function(a) {
                    a.classList.add('fade-out');
                    setTimeout(function() { a.remove(); }, 500);
                });
            }, 5000);
        });

        document.addEventListener('mousemove', function(e) {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            document.querySelector('.bg-animation').style.transform =
                'translate(' + (x * 20) + 'px, ' + (y * 20) + 'px)';
        });
    </script>
</body>
</html>