<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Histori Booking</title>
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

        /* ===== SIDEBAR ===== */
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
            transition: all 0.3s ease;
            border-left: 3px solid transparent; text-decoration: none;
        }

        .menu-item:hover { background: rgba(255, 255, 255, 0.1); color: white; }
        .menu-item.active { background: rgba(255, 255, 255, 0.15); border-left-color: white; color: white; }
        .menu-icon { font-size: 1.1rem; width: 24px; text-align: center; }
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

        /* ===== MAIN ===== */
        .main-content { flex: 1; margin-left: 280px; display: flex; flex-direction: column; }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            position: sticky; top: 0; z-index: 50;
        }

        .header-title { font-size: 1.5rem; font-weight: 700; color: white; }
        .content-area { flex: 1; padding: 2rem; overflow-y: auto; }

        /* ===== FILTER ===== */
        .filter-bar {
            display: flex; gap: 10px; flex-wrap: wrap;
            margin-bottom: 20px; align-items: center;
        }

        .filter-bar input,
        .filter-bar select {
            padding: 9px 14px; border-radius: 10px;
            border: none; background: rgba(255,255,255,0.88);
            font-size: 13px; color: #4b1e8f; outline: none;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
        }

        .btn-filter {
            padding: 9px 20px; border-radius: 10px; border: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
        }

        .btn-filter:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(102,126,234,0.4); }

        .btn-reset {
            padding: 9px 18px; border-radius: 10px;
            background: rgba(255,255,255,0.2);
            color: white; font-size: 13px; font-weight: 600;
            text-decoration: none; display: flex; align-items: center; gap: 6px;
            border: 1px solid rgba(255,255,255,0.3); transition: all 0.3s;
        }

        .btn-reset:hover { background: rgba(255,255,255,0.3); }

        /* ===== SUMMARY CARDS ===== */
        .summary-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 14px; margin-bottom: 22px;
        }

        .summary-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px; padding: 18px 20px;
            color: white; text-align: center;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        .summary-card:hover { background: rgba(255,255,255,0.18); transform: translateY(-2px); }
        .summary-card .s-label { font-size: 12px; opacity: 0.8; margin-bottom: 8px; letter-spacing: 0.5px; }
        .summary-card .s-value { font-size: 22px; font-weight: 700; }
        .summary-card .s-value.small { font-size: 17px; }

        /* ===== TABLE CARD ===== */
        .table-card {
            background: white; border-radius: 16px;
            overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        }

        .table-header {
            padding: 16px 20px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(192,132,252,0.25);
        }

        .table-header-title { font-weight: 700; color: #6d28d9; font-size: 15px; }

        .btn-export {
            padding: 7px 16px; border-radius: 8px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; font-size: 12px; font-weight: 600;
            text-decoration: none; display: flex; align-items: center; gap: 6px;
            transition: all 0.3s;
        }

        .btn-export:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(102,126,234,0.4); }

        .table-scroll-wrapper {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 520px;
        }

        .table-scroll-wrapper::-webkit-scrollbar { width: 6px; height: 6px; }
        .table-scroll-wrapper::-webkit-scrollbar-track { background: #f3e8ff; }
        .table-scroll-wrapper::-webkit-scrollbar-thumb { background: #c084fc; border-radius: 10px; }
        .table-scroll-wrapper::-webkit-scrollbar-thumb:hover { background: #9333ea; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }

        thead tr { background: #f3e8ff; }

        th {
            padding: 12px 16px; text-align: left;
            color: #6d28d9; font-weight: 700;
            font-size: 11px; text-transform: uppercase;
            letter-spacing: 0.6px; white-space: nowrap;
            position: sticky; top: 0; z-index: 2;
            background: #f3e8ff;
            box-shadow: 0 1px 0 rgba(192,132,252,0.35);
        }

        tbody tr { border-bottom: 1px solid rgba(192,132,252,0.1); transition: background 0.2s; }
        tbody tr:hover { background: rgba(139,92,246,0.04); }

        td { padding: 12px 16px; color: #3b0764; vertical-align: middle; }

        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
            white-space: nowrap;
        }

        .badge-vvip     { background: #f3e8ff; color: #7c3aed; }
        .badge-reguler  { background: #fce7f3; color: #be185d; }
        .badge-confirmed{ background: #d1fae5; color: #065f46; }
        .badge-pending  { background: #fef3c7; color: #92400e; }
        .badge-cancelled{ background: #fee2e2; color: #991b1b; }

        .total-row td {
            padding: 14px 16px; font-weight: 700;
            color: #4c1d95; background: #ede9fe;
            border-top: 2px solid rgba(192,132,252,0.35);
            position: sticky; bottom: 0; z-index: 2;
        }

        .empty-cell {
            padding: 50px 16px; text-align: center;
            color: #9ca3af; font-size: 14px;
        }

        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 18px; flex-wrap: wrap; gap: 12px;
        }

        .pagination-info { font-size: 13px; color: rgba(255,255,255,0.7); }
        .pagination-links { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }

        .page-btn {
            min-width: 36px; height: 36px; padding: 0 10px;
            border-radius: 8px; border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.1); color: white;
            font-size: 13px; font-weight: 500; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.2s; line-height: 1;
        }

        .page-btn:hover:not(.disabled):not(.active) { background: rgba(255,255,255,0.2); }
        .page-btn.active { background: linear-gradient(135deg, #667eea, #764ba2); border-color: transparent; font-weight: 700; }
        .page-btn.disabled { opacity: 0.35; cursor: not-allowed; pointer-events: none; }

        /* ===== CONFIRM MODAL ===== */
        .confirm-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 10000;
        }
        .confirm-overlay.show { display: flex; }

        .confirm-modal {
            background: rgba(255,255,255,0.1); backdrop-filter: blur(30px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px; padding: 2.5rem;
            width: 90%; max-width: 400px; text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: popIn 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .confirm-icon {
            width: 72px; height: 72px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 1.8rem;
            background: rgba(244,67,54,0.2);
            border: 2px solid rgba(244,67,54,0.4); color: #e57373;
        }

        .confirm-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.7rem; color: white; }
        .confirm-message { color: rgba(255,255,255,0.7); font-size: 0.9rem; line-height: 1.6; margin-bottom: 1.8rem; }
        .confirm-buttons { display: flex; gap: 1rem; }

        .confirm-btn {
            flex: 1; padding: 0.85rem; border-radius: 12px;
            font-weight: 600; font-size: 0.9rem;
            cursor: pointer; transition: all 0.3s; border: none;
        }

        .confirm-btn-cancel {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); color: white;
        }
        .confirm-btn-cancel:hover { background: rgba(255,255,255,0.2); }

        .confirm-btn-logout {
            background: linear-gradient(135deg, #f44336, #e57373);
            color: white; text-decoration: none;
            display: flex; align-items: center; justify-content: center;
        }
        .confirm-btn-logout:hover { transform: translateY(-1px); }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <div class="layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-profile">
                <div class="profile-avatar">A</div>
                <div class="profile-name">Admin</div>
                <div class="profile-role">Administrator</div>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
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
                <a href="{{ route('admin.histori-booking') }}" class="menu-item active">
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
                    Keluar
                </button>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="main-content">
            <header class="header">
                <h1 class="header-title">
                    <i class="fas fa-clipboard-list" style="margin-right:10px; opacity:0.8;"></i>
                    Histori Booking
                </h1>
                <span style="font-size:13px; color:rgba(255,255,255,0.6);">
                    Data per: {{ now()->locale('id')->translatedFormat('d F Y') }}
                </span>
            </header>

            <div class="content-area">

                @if(session('info'))
                <div style="background:rgba(255,255,255,0.12); color:white; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; border:1px solid rgba(255,255,255,0.25);">
                    <i class="fas fa-info-circle"></i> {{ session('info') }}
                </div>
                @endif

                {{-- FILTER BAR --}}
                <form method="GET" action="{{ route('admin.histori-booking') }}" class="filter-bar" id="filterForm">

                    <input
                        type="month"
                        name="bulan"
                        value="{{ $bulan }}"
                        title="Filter Bulan"
                        min="2020-01"
                        max="2030-12"
                        onchange="submitFilter()"
                    >

                    <select name="jenis" onchange="submitFilter()">
                        <option value="">Semua Jenis</option>
                        <option value="VVIP"    {{ $jenis == 'VVIP'    ? 'selected' : '' }}>VVIP</option>
                        <option value="REGULER" {{ $jenis == 'REGULER' ? 'selected' : '' }}>REGULER</option>
                    </select>

                    <select name="status" onchange="submitFilter()">
                        <option value="">Semua Status</option>
                        <option value="confirmed"  {{ $status == 'confirmed'  ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="pending"    {{ $status == 'pending'    ? 'selected' : '' }}>Menunggu</option>
                        <option value="cancelled"  {{ $status == 'cancelled'  ? 'selected' : '' }}>Dibatalkan</option>
                    </select>

                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filter
                    </button>

                    <a href="{{ route('admin.histori-booking') }}" class="btn-reset">
                        <i class="fas fa-rotate-left"></i> Reset
                    </a>
                </form>

                {{-- SUMMARY CARDS --}}
                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="s-label">📦 Total Booking</div>
                        <div class="s-value">{{ $totalBooking }}</div>
                    </div>
                    <div class="summary-card">
                        <div class="s-label">📅 Total Hari</div>
                        <div class="s-value">{{ $totalHari }}</div>
                    </div>
                    <div class="summary-card">
                        <div class="s-label">💰 Total Pendapatan (Dikonfirmasi)</div>
                        <div class="s-value small">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>

                {{-- TABLE CARD --}}
                <div class="table-card">
                    <div class="table-header">
                        <span class="table-header-title">
                            <i class="fas fa-table" style="margin-right:6px;"></i>
                            Rekap Pesanan
                            @if($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan))
                                <span style="font-size:12px; font-weight:400; color:#9ca3af; margin-left:4px;">
                                    — {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y') }}
                                </span>
                            @else
                                <span style="font-size:12px; font-weight:400; color:#9ca3af; margin-left:4px;">
                                    — Semua Periode
                                </span>
                            @endif
                            <span style="font-size:12px; font-weight:400; color:#9ca3af; margin-left:8px;">
                                {{ $orders->total() }} data ditemukan
                            </span>
                        </span>
                        <a href="{{ route('admin.histori-booking.export', request()->query()) }}" class="btn-export">
                            <i class="fas fa-file-pdf"></i> Ekspor PDF
                        </a>
                    </div>

                    <div class="table-scroll-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pelanggan</th>
                                    <th>Ruangan</th>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $index => $order)
                                <tr>
                                    <td style="color:#9ca3af; font-size:12px;">
                                        {{ ($orders->currentPage() - 1) * $orders->perPage() + $index + 1 }}
                                    </td>
                                    <td>
                                        <div style="font-weight:600; color:#1f2937;">
                                            {{ $order->customer_name ?? ($order->user->name ?? '-') }}
                                        </div>
                                        @if(!empty($order->customer_phone))
                                        <div style="font-size:11px; color:#9ca3af; margin-top:2px;">
                                            {{ $order->customer_phone }}
                                        </div>
                                        @endif
                                    </td>
                                    <td style="font-weight:600; color:#1f2937;">
                                        {{ $order->room->name ?? '-' }}
                                    </td>
                                    <td>
                                        @php $tipe = strtoupper($order->room->typeRoom->name ?? ''); @endphp
                                        @if($tipe == 'VVIP')
                                            <span class="badge badge-vvip">VVIP</span>
                                        @else
                                            <span class="badge badge-reguler">REGULER</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight:500; color:#1f2937;">
                                            {{ \Carbon\Carbon::parse($order->date)->locale('id')->translatedFormat('d M Y') }}
                                        </div>
                                        <div style="font-size:11px; color:#9ca3af; margin-top:2px;">
                                            {{ \Carbon\Carbon::parse($order->date)->locale('id')->translatedFormat('l') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($order->status == 'confirmed')
                                            <span class="badge badge-confirmed">✓ Dikonfirmasi</span>
                                        @elseif($order->status == 'pending')
                                            <span class="badge badge-pending">⏳ Menunggu</span>
                                        @else
                                            <span class="badge badge-cancelled">✕ Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td style="font-weight:700; color:#059669;">
                                        Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="empty-cell">
                                        <div style="font-size:2.5rem; margin-bottom:12px; opacity:0.3;">📭</div>
                                        Tidak ada data histori booking untuk periode ini
                                    </td>
                                </tr>
                                @endforelse

                                @if($orders->count() > 0)
                                <tr class="total-row">
                                    <td colspan="6" style="text-align:right;">
                                        Total Pendapatan (Dikonfirmasi)
                                    </td>
                                    <td>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                @if($orders->hasPages())
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Menampilkan <strong>{{ $orders->firstItem() }}</strong>–<strong>{{ $orders->lastItem() }}</strong>
                        dari <strong>{{ $orders->total() }}</strong> data
                    </div>

                    <div class="pagination-links">
                        @if($orders->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-left" style="font-size:10px;"></i>
                            </span>
                        @else
                            <a href="{{ $orders->previousPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-left" style="font-size:10px;"></i>
                            </a>
                        @endif

                        @php
                            $current = $orders->currentPage();
                            $last    = $orders->lastPage();
                            $start   = max(1, $current - 2);
                            $end     = min($last, $current + 2);
                        @endphp

                        @if($start > 1)
                            <a href="{{ $orders->url(1) }}" class="page-btn">1</a>
                            @if($start > 2)
                                <span class="page-btn disabled" style="border:none; background:none;">…</span>
                            @endif
                        @endif

                        @for($p = $start; $p <= $end; $p++)
                            @if($p == $current)
                                <span class="page-btn active">{{ $p }}</span>
                            @else
                                <a href="{{ $orders->url($p) }}" class="page-btn">{{ $p }}</a>
                            @endif
                        @endfor

                        @if($end < $last)
                            @if($end < $last - 1)
                                <span class="page-btn disabled" style="border:none; background:none;">…</span>
                            @endif
                            <a href="{{ $orders->url($last) }}" class="page-btn">{{ $last }}</a>
                        @endif

                        @if($orders->hasMorePages())
                            <a href="{{ $orders->nextPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-right" style="font-size:10px;"></i>
                            </a>
                        @else
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-right" style="font-size:10px;"></i>
                            </span>
                        @endif
                    </div>
                </div>
                @endif

            </div>
        </main>
    </div>

    <!-- MODAL KONFIRMASI KELUAR -->
    <div class="confirm-overlay" id="logoutOverlay">
        <div class="confirm-modal">
            <div class="confirm-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="confirm-title">Keluar?</div>
            <div class="confirm-message">Apakah kamu yakin ingin keluar dari dashboard admin?</div>
            <div class="confirm-buttons">
                <button class="confirm-btn confirm-btn-cancel" onclick="closeLogoutConfirm()">Batal</button>
                <a href="{{ route('admin.logout') }}" class="confirm-btn confirm-btn-logout">
                    <i class="fas fa-sign-out-alt" style="margin-right:6px;"></i> Ya, Keluar
                </a>
            </div>
        </div>
    </div>

    <script>
        function submitFilter() {
            document.getElementById('filterForm').submit();
        }

        function showLogoutConfirm() {
            document.getElementById('logoutOverlay').classList.add('show');
        }
        function closeLogoutConfirm() {
            document.getElementById('logoutOverlay').classList.remove('show');
        }
        document.getElementById('logoutOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeLogoutConfirm();
        });
    </script>
</body>
</html>