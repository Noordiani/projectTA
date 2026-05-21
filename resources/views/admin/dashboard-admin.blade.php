<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Dashboard Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%; z-index: -1;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            display: flex; flex-direction: column;
            position: fixed; left: 0; top: 0;
            height: 100vh; z-index: 100;
        }

        .sidebar-profile {
            padding: 2rem 1.5rem; text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-avatar {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 2rem; font-weight: 700;
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.4);
        }

        .profile-name { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.3rem; }
        .profile-role { font-size: 0.85rem; color: rgba(255, 255, 255, 0.7); }
        .sidebar-menu { flex: 1; padding: 1.5rem 0; overflow-y: auto; }

        .menu-item {
            padding: 1rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer; transition: all 0.3s ease;
            border-left: 3px solid transparent; text-decoration: none;
        }

        .menu-item:hover { background: rgba(255, 255, 255, 0.1); color: white; }
        .menu-item.active { background: rgba(255, 255, 255, 0.15); border-left-color: white; color: white; }
        .menu-icon { font-size: 1.3rem; width: 30px; text-align: center; }
        .menu-label { font-size: 0.95rem; font-weight: 600; }

        .sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid rgba(255, 255, 255, 0.2); }

        .btn-logout {
            width: 100%; padding: 0.9rem;
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            border-radius: 12px; color: #e57373;
            font-size: 0.9rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }

        .btn-logout:hover { background: rgba(244, 67, 54, 0.3); }

        .main-content { flex: 1; margin-left: 280px; display: flex; flex-direction: column; }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-title { font-size: 1.5rem; font-weight: 700; color: white; }
        .content-area { flex: 1; padding: 2rem; overflow-y: auto; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem; margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1.5rem; border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            text-align: center;
            border: 2px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative; overflow: hidden;
        }

        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4); }

        .stat-card.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.45), rgba(118, 75, 162, 0.45));
            border: 2px solid rgba(102, 126, 234, 0.9);
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.5), 0 0 0 1px rgba(102, 126, 234, 0.2);
        }

        .stat-card.active::after {
            content: '✦ Aktif';
            position: absolute; top: 10px; right: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; font-size: 0.68rem; font-weight: 700;
            padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;
        }

        .stat-card.tomorrow-active {
            background: linear-gradient(135deg, rgba(240, 147, 251, 0.35), rgba(245, 87, 108, 0.35));
            border: 2px solid rgba(240, 147, 251, 0.9);
            box-shadow: 0 8px 32px rgba(240, 147, 251, 0.5), 0 0 0 1px rgba(240, 147, 251, 0.2);
        }

        .stat-card.tomorrow-active::after {
            content: '✦ Aktif';
            position: absolute; top: 10px; right: 12px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white; font-size: 0.68rem; font-weight: 700;
            padding: 3px 10px; border-radius: 20px;
        }

        .stat-icon { font-size: 2rem; margin-bottom: 0.5rem; opacity: 0.8; }
        .stat-label { font-size: 0.85rem; color: rgba(255, 255, 255, 0.7); margin-bottom: 0.5rem; }
        .stat-value { font-size: 2rem; font-weight: 700; color: white; }

        .filter-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1rem; border-radius: 16px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .filter-tabs { display: flex; gap: 0.5rem; flex-wrap: wrap; }

        .filter-tab {
            padding: 0.6rem 1.2rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem; font-weight: 500;
            cursor: pointer; transition: all 0.3s ease;
        }

        .filter-tab:hover { background: rgba(255, 255, 255, 0.15); }
        .filter-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; border-color: transparent;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .section-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem; color: white; }

        .pesanan-list { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }

        .pesanan-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1.2rem; border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .pesanan-card:hover { transform: translateY(-2px); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4); }

        .pesanan-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 0.6rem;
        }

        .pesanan-label { font-size: 0.8rem; color: rgba(255, 255, 255, 0.7); font-weight: 500; }
        .pesanan-value { font-size: 0.85rem; color: white; font-weight: 600; text-align: right; }

        .status-badge { padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffd54f; border: 1px solid rgba(255, 193, 7, 0.3); }
        .status-confirmed { background: rgba(76, 175, 80, 0.2); color: #81c784; border: 1px solid rgba(76, 175, 80, 0.3); }
        .status-cancelled { background: rgba(244, 67, 54, 0.2); color: #e57373; border: 1px solid rgba(244, 67, 54, 0.3); }
        .status-completed { background: rgba(33, 150, 243, 0.2); color: #64b5f6; border: 1px solid rgba(33, 150, 243, 0.3); }

        .btn-detail {
            padding: 0.6rem 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; border: none; border-radius: 10px;
            font-size: 0.8rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s ease;
            width: 100%; margin-top: 0.8rem;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
            text-decoration: none; display: block; text-align: center;
        }

        .btn-detail:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5); }

        .empty-state {
            text-align: center; padding: 3rem 1rem;
            color: rgba(255, 255, 255, 0.6); grid-column: 1 / -1;
        }

        .empty-state i { font-size: 4rem; margin-bottom: 1rem; opacity: 0.5; }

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
            width: 90%; max-width: 400px; text-align: center;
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
            border: 2px solid rgba(244, 67, 54, 0.5); color: #e57373;
        }

        .confirm-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.8rem; color: white; }
        .confirm-message { color: rgba(255, 255, 255, 0.7); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem; }
        .confirm-buttons { display: flex; gap: 1rem; }

        .confirm-btn {
            flex: 1; padding: 0.9rem; border-radius: 12px;
            font-weight: 600; font-size: 0.95rem;
            cursor: pointer; transition: all 0.3s ease; border: none;
        }

        .confirm-btn-cancel {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2); color: white;
        }
        .confirm-btn-cancel:hover { background: rgba(255, 255, 255, 0.2); }

        .confirm-btn-logout {
            background: linear-gradient(135deg, #f44336, #e57373);
            color: white; box-shadow: 0 4px 15px rgba(244, 67, 54, 0.4);
            text-decoration: none;
            display: flex; align-items: center; justify-content: center;
        }
        .confirm-btn-logout:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(244, 67, 54, 0.5); }

        @media (max-width: 1024px) { .pesanan-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <div class="layout">
        <aside class="sidebar">
            <div class="sidebar-profile">
                <div class="profile-avatar">A</div>
                <div class="profile-name">Admin</div>
                <div class="profile-role">Administrator</div>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item active">
                    <i class="fas fa-home menu-icon"></i>
                    <span class="menu-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.walkin') }}" class="menu-item">
                    <i class="fas fa-walking menu-icon"></i>
                    <span class="menu-label">Walk-in</span>
                </a>
                <a href="{{ route('admin.ruangan') }}" class="menu-item">
                    <i class="fas fa-door-open menu-icon"></i>
                    <span class="menu-label">Kelola Ruangan</span>
                </a>
                <a href="{{ route('admin.histori-booking') }}" class="menu-item">
                    <i class="fas fa-clipboard-list menu-icon"></i>
                    <span class="menu-label">Histori Booking</span>
                </a>
                {{-- ✅ MENU KELOLA INFORMASI --}}
                <a href="{{ route('admin.kelola-informasi') }}" class="menu-item">
                    <i class="fas fa-edit menu-icon"></i>
                    <span class="menu-label">Kelola Informasi</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <button class="btn-logout" onclick="showLogoutConfirm()">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1 class="header-title">Dashboard Admin</h1>
            </header>

            <div class="content-area">

                <div class="stats-grid">
                    <div class="stat-card active" id="cardToday" onclick="switchView('today')">
                        <div class="stat-icon">📅</div>
                        <div class="stat-label">Booking Hari Ini</div>
                        <div class="stat-value">{{ $bookingToday ?? 0 }}</div>
                    </div>
                    <div class="stat-card" id="cardTomorrow" onclick="switchView('tomorrow')">
                        <div class="stat-icon">📆</div>
                        <div class="stat-label">Booking Besok</div>
                        <div class="stat-value">{{ $bookingTomorrow ?? 0 }}</div>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-tabs">
                        <button class="filter-tab active" data-status="all">
                            <i class="fas fa-list"></i> Semua
                        </button>
                        <button class="filter-tab" data-status="pending">
                            <i class="fas fa-clock"></i> Pending
                        </button>
                        <button class="filter-tab" data-status="confirmed">
                            <i class="fas fa-check-circle"></i> Disetujui
                        </button>
                        <button class="filter-tab" data-status="cancelled">
                            <i class="fas fa-times-circle"></i> Ditolak
                        </button>
                    </div>
                </div>

                <h2 class="section-title" id="sectionTitle">Pesanan Hari Ini</h2>

                <div class="pesanan-list" id="viewToday">
                    @forelse($orders ?? [] as $order)
                    <div class="pesanan-card" data-status="{{ $order->status }}">
                        <div class="pesanan-row">
                            <span class="pesanan-label">Nomor Pesanan</span>
                            <span class="pesanan-value">#{{ $order->id }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Ruangan</span>
                            <span class="pesanan-value">{{ $order->room->name ?? 'N/A' }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Tanggal Booking</span>
                            <span class="pesanan-value">{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Waktu</span>
                            <span class="pesanan-value">
                                @if($order->orderDetails->count() > 0)
                                    @php
                                        $times = $order->orderDetails->sortBy(fn($d) => $d->timeRoom->time_slot);
                                        $waktuMulai = \Carbon\Carbon::parse($times->first()->timeRoom->time_slot)->format('H:i');
                                        $waktuSelesai = \Carbon\Carbon::parse($times->last()->timeRoom->time_slot)->format('H:i');
                                    @endphp
                                    {{ $waktuMulai }} - {{ $waktuSelesai }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Nama Pelanggan</span>
                            <span class="pesanan-value">{{ $order->customer_name ?? $order->user->name ?? 'N/A' }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Total Harga</span>
                            <span class="pesanan-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Status Pesanan</span>
                            <span class="status-badge status-{{ $order->status }}">
                                @if($order->status == 'pending') Pending
                                @elseif($order->status == 'confirmed') Disetujui
                                @elseif($order->status == 'cancelled') Ditolak
                                @elseif($order->status == 'completed') Selesai
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('admin.order.show', $order->id) }}" class="btn-detail">
                            {{ $order->status == 'pending' ? 'Lihat Detail & Approve' : 'Lihat Detail' }}
                        </a>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada pesanan hari ini</p>
                    </div>
                    @endforelse
                </div>

                <div class="pesanan-list" id="viewTomorrow" style="display: none;">
                    @forelse($ordersTomorrow ?? [] as $order)
                    <div class="pesanan-card" data-status="{{ $order->status }}">
                        <div class="pesanan-row">
                            <span class="pesanan-label">Nomor Pesanan</span>
                            <span class="pesanan-value">#{{ $order->id }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Ruangan</span>
                            <span class="pesanan-value">{{ $order->room->name ?? 'N/A' }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Tanggal Booking</span>
                            <span class="pesanan-value">{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Waktu</span>
                            <span class="pesanan-value">
                                @if($order->orderDetails->count() > 0)
                                    @php
                                        $times = $order->orderDetails->sortBy(fn($d) => $d->timeRoom->time_slot);
                                        $waktuMulai = \Carbon\Carbon::parse($times->first()->timeRoom->time_slot)->format('H:i');
                                        $waktuSelesai = \Carbon\Carbon::parse($times->last()->timeRoom->time_slot)->format('H:i');
                                    @endphp
                                    {{ $waktuMulai }} - {{ $waktuSelesai }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Nama Pelanggan</span>
                            <span class="pesanan-value">{{ $order->customer_name ?? $order->user->name ?? 'N/A' }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Total Harga</span>
                            <span class="pesanan-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="pesanan-row">
                            <span class="pesanan-label">Status Pesanan</span>
                            <span class="status-badge status-{{ $order->status }}">
                                @if($order->status == 'pending') Pending
                                @elseif($order->status == 'confirmed') Disetujui
                                @elseif($order->status == 'cancelled') Ditolak
                                @elseif($order->status == 'completed') Selesai
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('admin.order.show', $order->id) }}" class="btn-detail">
                            {{ $order->status == 'pending' ? 'Lihat Detail & Approve' : 'Lihat Detail' }}
                        </a>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada pesanan besok</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </main>
    </div>

    <div class="confirm-overlay" id="logoutOverlay">
        <div class="confirm-modal">
            <div class="confirm-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="confirm-title">Logout?</div>
            <div class="confirm-message">Apakah kamu yakin ingin keluar dari dashboard admin?</div>
            <div class="confirm-buttons">
                <button class="confirm-btn confirm-btn-cancel" onclick="closeLogoutConfirm()">Batal</button>
                <a href="{{ route('admin.logout') }}" class="confirm-btn confirm-btn-logout">
                    <i class="fas fa-sign-out-alt" style="margin-right:6px;"></i> Ya, Logout
                </a>
            </div>
        </div>
    </div>

    <script>
        function switchView(view) {
            const cardToday    = document.getElementById('cardToday');
            const cardTomorrow = document.getElementById('cardTomorrow');
            const sectionTitle = document.getElementById('sectionTitle');
            const viewToday    = document.getElementById('viewToday');
            const viewTomorrow = document.getElementById('viewTomorrow');

            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            document.querySelector('.filter-tab[data-status="all"]').classList.add('active');

            if (view === 'today') {
                cardToday.classList.add('active');
                cardToday.classList.remove('tomorrow-active');
                cardTomorrow.classList.remove('active', 'tomorrow-active');
                sectionTitle.textContent = 'Pesanan Hari Ini';
                viewToday.style.display    = 'grid';
                viewTomorrow.style.display = 'none';
                viewToday.querySelectorAll('.pesanan-card').forEach(c => c.style.display = 'block');
            } else {
                cardTomorrow.classList.add('tomorrow-active');
                cardTomorrow.classList.remove('active');
                cardToday.classList.remove('active', 'tomorrow-active');
                sectionTitle.textContent = 'Pesanan Besok';
                viewToday.style.display    = 'none';
                viewTomorrow.style.display = 'grid';
                viewTomorrow.querySelectorAll('.pesanan-card').forEach(c => c.style.display = 'block');
            }
        }

        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                const status = this.dataset.status;
                const activeList = document.getElementById('viewTomorrow').style.display === 'grid'
                    ? document.getElementById('viewTomorrow')
                    : document.getElementById('viewToday');
                activeList.querySelectorAll('.pesanan-card').forEach(card => {
                    card.style.display = (status === 'all' || card.dataset.status === status) ? 'block' : 'none';
                });
            });
        });

        function showLogoutConfirm() {
            document.getElementById('logoutOverlay').classList.add('show');
        }

        function closeLogoutConfirm() {
            document.getElementById('logoutOverlay').classList.remove('show');
        }

        document.getElementById('logoutOverlay').addEventListener('click', function (e) {
            if (e.target === this) closeLogoutConfirm();
        });
    </script>
</body>
</html>