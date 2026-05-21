<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Pesanan Saya</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #7c3aed;
            min-height: 100vh;
            color: #1f2937;
            overflow-x: hidden;
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 2rem; }

        .header {
            background: white;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            position: relative;
        }

        .back-button {
            position: absolute;
            top: 1.5rem; left: 2rem;
            width: 48px; height: 48px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(124,58,237,0.3);
            cursor: pointer; z-index: 10;
        }

        .back-button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(124,58,237,0.4); }

        .header-content { text-align: center; }

        .page-title {
            font-size: 2rem; font-weight: 800;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle { font-size: 0.95rem; color: #6b7280; margin-top: 0.5rem; }

        .filter-tabs {
            display: flex; gap: 1rem;
            margin-bottom: 2rem;
            background: white;
            padding: 1rem;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .filter-tab {
            flex: 1; padding: 0.9rem 1.5rem;
            background: #f3f4f6; border: none;
            border-radius: 12px; color: #6b7280;
            font-size: 0.9rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease;
        }

        .filter-tab:hover { background: #e5e7eb; color: #7c3aed; }

        .filter-tab.active {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            box-shadow: 0 4px 16px rgba(124,58,237,0.3);
        }

        .pesanan-list { display: flex; flex-direction: column; gap: 1.5rem; }

        .pesanan-card {
            background: white;
            border-radius: 20px; padding: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .pesanan-card:hover { transform: translateY(-5px); box-shadow: 0 8px 32px rgba(0,0,0,0.15); }

        .pesanan-header {
            display: flex; justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .pesanan-info { flex: 1; }
        .booking-code { font-size: 0.85rem; color: #6b7280; margin-bottom: 0.5rem; font-weight: 500; }

        .ruangan-name { font-size: 1.5rem; font-weight: 800; margin-bottom: 0.6rem; color: #1f2937; }

        .booking-date {
            font-size: 0.9rem; color: #6b7280;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .status-badge {
            padding: 0.65rem 1.3rem; border-radius: 30px;
            font-size: 0.85rem; font-weight: 700;
            display: inline-flex; align-items: center; gap: 0.5rem;
            text-transform: capitalize;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .status-pending { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: white; }
        .status-confirmed { background: linear-gradient(135deg, #34d399, #10b981); color: white; }
        .status-cancelled { background: linear-gradient(135deg, #f87171, #ef4444); color: white; }
        .status-unpaid { background: linear-gradient(135deg, #94a3b8, #64748b); color: white; }

        .pesanan-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }

        .detail-item {
            background: #f9fafb; padding: 1.3rem;
            border-radius: 12px; border: 1px solid #e5e7eb;
        }

        .detail-label {
            font-size: 0.75rem; color: #6b7280;
            margin-bottom: 0.5rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .detail-value { font-size: 1.2rem; font-weight: 800; color: #1f2937; }

        .pesanan-actions {
            display: flex; gap: 1rem;
            flex-wrap: wrap;
            position: relative; z-index: 10;
        }

        .action-btn {
            padding: 1rem 2rem; border: none;
            border-radius: 12px; font-size: 0.9rem;
            font-weight: 700; cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex; align-items: center; gap: 0.6rem;
            text-decoration: none;
            position: relative; z-index: 100;
            pointer-events: auto;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        .btn-primary { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: white !important; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(124,58,237,0.4); }

        .btn-secondary { background: #f3f4f6; color: #6b7280 !important; border: 2px solid #e5e7eb; }
        .btn-secondary:hover { background: #e5e7eb; color: #7c3aed !important; border-color: #7c3aed; }

        .btn-success { background: linear-gradient(135deg, #34d399, #10b981); color: white !important; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(16,185,129,0.4); }

        /* Tombol Edit - warna orange */
        .btn-edit {
            background: linear-gradient(135deg, #fb923c, #f97316);
            color: white !important;
        }
        .btn-edit:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(249,115,22,0.4); }

        /* Info edit hint */
        .edit-hint {
            font-size: 0.75rem;
            color: #f97316;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
        }

        .empty-state {
            text-align: center; padding: 4rem 2rem;
            background: white; border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
        }

        .empty-icon { font-size: 5rem; color: #d1d5db; margin-bottom: 1.5rem; }
        .empty-text { font-size: 1.3rem; color: #6b7280; margin-bottom: 2rem; font-weight: 600; }

        .payment-status {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.6rem 1.1rem; border-radius: 10px;
            font-size: 0.85rem; font-weight: 700; border: 2px solid;
        }

        .payment-verified { color: #059669; background: #d1fae5; border-color: #6ee7b7; }
        .payment-pending { color: #d97706; background: #fef3c7; border-color: #fcd34d; }
        .payment-unpaid { color: #6b7280; background: #f3f4f6; border-color: #d1d5db; }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .page-title { font-size: 1.8rem; }
            .pesanan-header { flex-direction: column; gap: 1rem; }
            .pesanan-actions { flex-direction: column; }
            .action-btn { width: 100%; justify-content: center; }
            .filter-tabs { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('profile.user') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="header-content">
                <h1 class="page-title">Pesanan Saya</h1>
                <p class="page-subtitle">Kelola dan pantau status booking Anda</p>
            </div>
        </div>

        <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterPesanan('all')">
                <i class="fas fa-list"></i> Semua
            </button>
            <button class="filter-tab" onclick="filterPesanan('pending')">
                <i class="fas fa-clock"></i> Menunggu
            </button>
            <button class="filter-tab" onclick="filterPesanan('confirmed')">
                <i class="fas fa-check-circle"></i> Disetujui
            </button>
            <button class="filter-tab" onclick="filterPesanan('cancelled')">
                <i class="fas fa-times-circle"></i> Ditolak
            </button>
        </div>

        <div class="pesanan-list">
            @if($pesanan->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
                    <div class="empty-text">Belum ada pesanan</div>
                    <a href="{{ route('ruangan.regular') }}" class="action-btn btn-primary">
                        <i class="fas fa-plus"></i> Booking Sekarang
                    </a>
                </div>
            @else
                @foreach($pesanan as $order)
                <div class="pesanan-card" data-status="{{ $order->status }}">
                    <div class="pesanan-header">
                        <div class="pesanan-info">
                            <div class="booking-code">Kode Booking: #{{ $order->id }}</div>
                            <h3 class="ruangan-name">
                                @if($order->tipe_ruangan === 'VVIP')
                                    <i class="fas fa-crown" style="color:#fbbf24;"></i>
                                @else
                                    <i class="fas fa-gamepad" style="color:#7c3aed;"></i>
                                @endif
                                {{ $order->nama_ruangan }}
                            </h3>
                            <div class="booking-date">
                                <i class="fas fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($order->tanggal_booking)->locale('id')->isoFormat('D MMMM YYYY') }}
                                @if($order->waktu_mulai !== '-')
                                    | {{ $order->waktu_mulai }} - {{ $order->waktu_selesai }}
                                @endif
                            </div>

                            {{-- Hint edit hanya saat pending --}}
                            @if($order->status === 'pending')
                                <div class="edit-hint">
                                    <i class="fas fa-info-circle"></i>
                                    Pesanan ini masih bisa diedit selama menunggu verifikasi admin
                                </div>
                            @endif
                        </div>
                        <span class="status-badge status-{{ $order->status }}">
                            @if($order->status === 'pending')
                                <i class="fas fa-clock"></i> Menunggu
                            @elseif($order->status === 'confirmed')
                                <i class="fas fa-check-circle"></i> Disetujui
                            @elseif($order->status === 'cancelled')
                                <i class="fas fa-times-circle"></i> Ditolak
                            @else
                                <i class="fas fa-hourglass-half"></i> Belum Bayar
                            @endif
                        </span>
                    </div>

                    <div class="pesanan-details">
                        <div class="detail-item">
                            <div class="detail-label">Total Harga</div>
                            <div class="detail-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Durasi</div>
                            <div class="detail-value">{{ $order->durasi_jam }} Jam</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status Pembayaran</div>
                            @if($order->status === 'confirmed')
                                <div class="payment-status payment-verified">
                                    <i class="fas fa-check-circle"></i> Terverifikasi
                                </div>
                            @elseif($order->status === 'pending')
                                <div class="payment-status payment-pending">
                                    <i class="fas fa-clock"></i> Menunggu
                                </div>
                            @else
                                <div class="payment-status payment-unpaid">
                                    <i class="fas fa-times"></i> Belum Bayar
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="pesanan-actions">
                        @if($order->status === 'confirmed')
                            <a href="{{ route('struk.view', $order->id) }}" class="action-btn btn-success">
                                <i class="fas fa-receipt"></i> Lihat Struk Digital
                            </a>
                        @elseif($order->status === 'pending')
                            {{-- Tombol Edit (hanya saat pending) --}}
                            <a href="{{ route('pesanan.edit', $order->id) }}" class="action-btn btn-edit">
                                <i class="fas fa-edit"></i> Edit Pesanan
                            </a>
                            <button class="action-btn btn-secondary" onclick="alert('Menunggu verifikasi admin')">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </button>
                        @elseif($order->status === 'unpaid')
                            <button class="action-btn btn-primary" onclick="alert('Silakan lakukan pembayaran sebelum deadline')">
                                <i class="fas fa-credit-card"></i> Bayar Sekarang
                            </button>
                        @else
                            <a href="{{ route('ruangan.regular') }}" class="action-btn btn-primary">
                                <i class="fas fa-redo"></i> Booking Ulang
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>

    <script>
        function filterPesanan(status) {
            const tabs = document.querySelectorAll('.filter-tab');
            const cards = document.querySelectorAll('.pesanan-card');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            event.currentTarget.classList.add('active');
            
            cards.forEach(card => {
                if (status === 'all') {
                    card.style.display = 'block';
                } else {
                    card.style.display = card.dataset.status === status ? 'block' : 'none';
                }
            });
        }
    </script>
</body>
</html>