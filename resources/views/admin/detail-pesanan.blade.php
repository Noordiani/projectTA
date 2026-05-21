<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Admin W ARENA</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0a0a; color: #fff; min-height: 100vh; }
        .bg-animation { position: fixed; inset: 0; z-index: -1; background: linear-gradient(45deg,#667eea,#764ba2,#f093fb,#f5576c); background-size: 400% 400%; animation: gradientShift 15s ease infinite; }
        @keyframes gradientShift { 0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%} }
        .header { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); padding: 1.5rem 2rem; display: flex; align-items: center; gap: 1rem; }
        .back-btn { background: rgba(255,255,255,0.2); border: none; color: white; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; transition: .3s; display: flex; align-items: center; justify-content: center; }
        .back-btn:hover { background: rgba(255,255,255,0.3); transform: translateX(-5px); }
        .container { max-width: 1200px; margin: auto; padding: 2rem; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .detail-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 16px; padding: 2rem; border: 1px solid rgba(255,255,255,0.2); }
        .card-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: .5rem; }
        .info-row { display: flex; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.1); padding: .5rem 0; }
        .info-label { color: rgba(255,255,255,0.7); }
        .info-value { font-weight: 600; }
        .status-badge { padding: .4rem 1rem; border-radius: 20px; font-weight: 600; text-transform: capitalize; }
        .status-pending { background: rgba(255,193,7,0.3); color:#ffd54f; }
        .status-confirmed { background: rgba(76,175,80,0.3); color:#81c784; }
        .status-cancelled { background: rgba(244,67,54,0.3); color:#e57373; }
        .bukti-section { grid-column: 1 / -1; }
        .bukti-container { text-align: center; background: rgba(0,0,0,0.3); border-radius: 12px; padding: 1rem; }
        .bukti-image { max-width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px; margin-bottom: 1rem; cursor: zoom-in; }
        .no-bukti { color: rgba(255,255,255,0.5); font-style: italic; padding: 2rem; }
        .action-buttons { margin-top: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .btn { width: 100%; padding: 1rem; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: .3s; font-size: 1rem; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-approve { background: linear-gradient(135deg,#4caf50,#66bb6a); color:#fff; }
        .btn-reject { background: linear-gradient(135deg,#f44336,#e57373); color:#fff; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }

        .zoom-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.95); display: none; align-items: center; justify-content: center; z-index: 9999; cursor: zoom-out; }
        .zoom-overlay.show { display: flex; }
        .zoom-image { max-width: 90%; max-height: 90vh; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 50px rgba(0,0,0,0.5); }

        .confirm-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 10000;
        }
        .confirm-overlay.show { display: flex; }

        .confirm-modal {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px; padding: 2.5rem;
            width: 90%; max-width: 420px; text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: popIn 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .confirm-icon {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 2rem;
        }

        .confirm-icon.approve { background: rgba(76,175,80,0.2); border: 2px solid rgba(76,175,80,0.5); color: #81c784; }
        .confirm-icon.reject { background: rgba(244,67,54,0.2); border: 2px solid rgba(244,67,54,0.5); color: #e57373; }

        .confirm-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.8rem; color: white; }
        .confirm-message { color: rgba(255,255,255,0.7); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem; }
        .confirm-buttons { display: flex; gap: 1rem; }

        .confirm-btn {
            flex: 1; padding: 0.9rem; border-radius: 12px;
            font-weight: 600; font-size: 0.95rem;
            cursor: pointer; transition: all 0.3s; border: none;
        }

        .confirm-btn-cancel { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; }
        .confirm-btn-cancel:hover { background: rgba(255,255,255,0.2); }
        .confirm-btn-approve { background: linear-gradient(135deg,#4caf50,#66bb6a); color: white; box-shadow: 0 4px 15px rgba(76,175,80,0.4); }
        .confirm-btn-approve:hover { transform: translateY(-2px); }
        .confirm-btn-reject { background: linear-gradient(135deg,#f44336,#e57373); color: white; box-shadow: 0 4px 15px rgba(244,67,54,0.4); }
        .confirm-btn-reject:hover { transform: translateY(-2px); }

        @media(max-width:768px){
            .detail-grid{grid-template-columns:1fr}
            .action-buttons{grid-template-columns:1fr}
            .bukti-image { max-height: 300px; }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <div class="header">
        <button class="back-btn" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1>Detail Pesanan #{{ $order->id }}</h1>
    </div>

    <div class="container">
        <div class="detail-grid">
            <div class="detail-card">
                <h2 class="card-title"><i class="fas fa-info-circle"></i> Informasi Pesanan</h2>
                <div class="info-row"><span class="info-label">Nomor Pesanan</span><span class="info-value">#{{ $order->id }}</span></div>
                <div class="info-row"><span class="info-label">Tanggal Booking</span><span class="info-value">{{ $order->date }}</span></div>
                <div class="info-row"><span class="info-label">Ruangan</span><span class="info-value">{{ $order->room->name ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Total Harga</span><span class="info-value">Rp {{ number_format($order->total_price,0,',','.') }}</span></div>
                <div class="info-row"><span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </span>
                </div>
            </div>

            <div class="detail-card">
                <h2 class="card-title"><i class="fas fa-user"></i> Informasi Customer</h2>
                <div class="info-row"><span class="info-label">Nama</span><span class="info-value">{{ $order->customer_name ?? $order->user->name ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Telepon</span><span class="info-value">{{ $order->customer_phone ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $order->user->email ?? '-' }}</span></div>
                <div class="info-row">
                    <span class="info-label">Tanggal Order</span>
                    <span class="info-value">{{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}</span>
                </div>
            </div>

            <div class="detail-card bukti-section">
                <h2 class="card-title"><i class="fas fa-receipt"></i> Bukti Pembayaran</h2>
                <div class="bukti-container">
                    @if($order->file)
                        <img src="{{ asset('storage/payment_proofs/' . $order->file) }}"
                             alt="Bukti Pembayaran"
                             class="bukti-image"
                             onclick="zoomImage(this.src)"
                             onerror="this.parentElement.innerHTML='<div class=\'no-bukti\'><i class=\'fas fa-exclamation-triangle\' style=\'font-size:3rem;margin-bottom:1rem;opacity:0.3;\'></i><p>Gagal memuat gambar bukti pembayaran</p></div>'">
                        <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                            <i class="fas fa-info-circle"></i> Klik gambar untuk memperbesar
                        </p>
                    @else
                        <div class="no-bukti">
                            <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>Customer belum mengupload bukti pembayaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($order->status === 'pending')
        <div class="action-buttons">
            <button class="btn btn-approve" onclick="showConfirm('approve')">
                <i class="fas fa-check-circle"></i> Setujui Pesanan
            </button>
            <button class="btn btn-reject" onclick="showConfirm('reject')">
                <i class="fas fa-times-circle"></i> Tolak Pesanan
            </button>
        </div>

        <form id="formApprove" action="{{ route('admin.pesanan.approve', $order->id) }}" method="POST" style="display:none;">
            @csrf
        </form>
        <form id="formReject" action="{{ route('admin.pesanan.reject', $order->id) }}" method="POST" style="display:none;">
            @csrf
        </form>
        @endif
    </div>

    <div class="zoom-overlay" id="zoomOverlay" onclick="closeZoom()">
        <img src="" alt="Zoomed" class="zoom-image" id="zoomImage">
    </div>

    <div class="confirm-overlay" id="confirmOverlay">
        <div class="confirm-modal">
            <div class="confirm-icon" id="confirmIcon">
                <i id="confirmIconInner" class="fas fa-check-circle"></i>
            </div>
            <div class="confirm-title" id="confirmTitle">Setujui Pesanan?</div>
            <div class="confirm-message" id="confirmMessage">Apakah kamu yakin ingin menyetujui pesanan ini?</div>
            <div class="confirm-buttons">
                <button class="confirm-btn confirm-btn-cancel" onclick="closeConfirm()">Batal</button>
                <button class="confirm-btn" id="confirmActionBtn" onclick="submitAction()">Ya, Setujui</button>
            </div>
        </div>
    </div>

    <script>
        let currentAction = null;

        function showConfirm(action) {
            currentAction = action;
            const icon = document.getElementById('confirmIcon');
            const iconInner = document.getElementById('confirmIconInner');
            const title = document.getElementById('confirmTitle');
            const message = document.getElementById('confirmMessage');
            const actionBtn = document.getElementById('confirmActionBtn');

            if (action === 'approve') {
                icon.className = 'confirm-icon approve';
                iconInner.className = 'fas fa-check-circle';
                title.textContent = 'Setujui Pesanan?';
                message.textContent = 'Apakah kamu yakin ingin menyetujui pesanan ini? Notifikasi akan dikirim ke customer.';
                actionBtn.className = 'confirm-btn confirm-btn-approve';
                actionBtn.textContent = 'Ya, Setujui';
            } else {
                icon.className = 'confirm-icon reject';
                iconInner.className = 'fas fa-times-circle';
                title.textContent = 'Tolak Pesanan?';
                message.textContent = 'Apakah kamu yakin ingin menolak pesanan ini? Tindakan ini tidak bisa dibatalkan.';
                actionBtn.className = 'confirm-btn confirm-btn-reject';
                actionBtn.textContent = 'Ya, Tolak';
            }

            document.getElementById('confirmOverlay').classList.add('show');
        }

        function closeConfirm() {
            document.getElementById('confirmOverlay').classList.remove('show');
            currentAction = null;
        }

        function submitAction() {
            if (currentAction === 'approve') document.getElementById('formApprove').submit();
            else if (currentAction === 'reject') document.getElementById('formReject').submit();
        }

        document.getElementById('confirmOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeConfirm();
        });

        function zoomImage(src) {
            document.getElementById('zoomImage').src = src;
            document.getElementById('zoomOverlay').classList.add('show');
        }

        function closeZoom() {
            document.getElementById('zoomOverlay').classList.remove('show');
        }
    </script>
</body>
</html>