<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Walk-in Booking</title>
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

        .sidebar-menu { flex: 1; padding: 1.5rem 0; }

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

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-logout {
            width: 100%; padding: 0.9rem;
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            border-radius: 12px; color: #e57373;
            font-size: 0.9rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            text-decoration: none;
        }

        .btn-logout:hover { background: rgba(244, 67, 54, 0.3); }

        .main-content { flex: 1; margin-left: 280px; display: flex; flex-direction: column; }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-title { font-size: 1.5rem; font-weight: 700; color: white; }
        .content-area { flex: 1; padding: 2rem; overflow-y: auto; }

        .walkin-container { max-width: 800px; margin: 0 auto; }

        .form-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 2rem; border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .section-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem; color: white; }

        .alert {
            padding: 1rem; border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .alert-success { background: rgba(76, 175, 80, 0.2); border: 1px solid rgba(76, 175, 80, 0.3); color: #81c784; }
        .alert-error { background: rgba(244, 67, 54, 0.2); border: 1px solid rgba(244, 67, 54, 0.3); color: #e57373; }

        .form-group { margin-bottom: 1.5rem; }

        .form-label {
            display: block; color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem; font-weight: 600; margin-bottom: 0.5rem;
        }

        .form-input, .form-select {
            width: 100%; padding: 0.9rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px; color: white;
            font-size: 0.95rem; transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .form-input::placeholder { color: rgba(255, 255, 255, 0.5); }
        .form-select option { background: #1a1a1a; color: white; }

        .time-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 0.8rem; margin-top: 0.5rem;
        }

        .time-slot {
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px; color: white;
            font-size: 0.85rem; text-align: center;
            cursor: pointer; transition: all 0.3s ease;
            position: relative;
        }

        .time-slot:hover:not(.booked) { background: rgba(255, 255, 255, 0.15); }

        .time-slot.selected {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: transparent; font-weight: 600;
        }

        .time-slot.booked {
            background: rgba(244, 67, 54, 0.3);
            border: 1px solid rgba(244, 67, 54, 0.5);
            color: rgba(255, 255, 255, 0.5);
            cursor: not-allowed; position: relative;
        }

        .time-slot.booked::after {
            content: '✕';
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.5rem; color: rgba(244, 67, 54, 0.8); font-weight: bold;
        }

        .info-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px; padding: 1rem;
            margin-bottom: 1rem;
            display: flex; gap: 1rem; align-items: center;
        }

        .info-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; }
        .info-color { width: 20px; height: 20px; border-radius: 5px; }
        .color-available { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .color-selected { background: linear-gradient(135deg, #667eea, #764ba2); }
        .color-booked { background: rgba(244, 67, 54, 0.3); border: 1px solid rgba(244, 67, 54, 0.5); }

        .btn-submit {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none; border-radius: 12px;
            color: white; font-size: 1rem; font-weight: 700;
            cursor: pointer; transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            margin-top: 1rem;
        }

        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(102, 126, 234, 0.6); }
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
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
                    <i class="fas fa-home menu-icon"></i>
                    <span class="menu-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.walkin') }}" class="menu-item active">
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
                <a href="{{ route('admin.logout') }}" 
                   class="btn-logout" 
                   onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1 class="header-title">Walk-in Booking</h1>
            </header>

            <div class="content-area">
                <div class="walkin-container">
                    <h2 class="section-title">Tambah Pesanan Walk-in</h2>
                    
                    @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                    @endif

                    <div class="form-card">
                        <div class="info-box">
                            <div class="info-item">
                                <div class="info-color color-available"></div>
                                <span>Tersedia</span>
                            </div>
                            <div class="info-item">
                                <div class="info-color color-selected"></div>
                                <span>Dipilih</span>
                            </div>
                            <div class="info-item">
                                <div class="info-color color-booked"></div>
                                <span>Sudah Dibooking</span>
                            </div>
                        </div>

                        <form id="walkinForm" method="POST" action="{{ route('admin.walkin.store') }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Nama Customer</label>
                                <input type="text" name="customer_name" class="form-input" placeholder="Masukkan nama customer" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="customer_phone" class="form-input" placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pilih Ruangan</label>
                                <select name="room_id" class="form-select" id="roomSelect" required>
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach($rooms ?? [] as $room)
                                    <option value="{{ $room->id }}" data-price="{{ $room->price }}">
                                        {{ $room->name }} - Rp {{ number_format($room->price, 0, ',', '.') }}/jam
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pilih Jam (Hari Ini) - Bisa pilih beberapa jam</label>
                                <div class="time-grid" id="timeSlots">
                                    @foreach($timeSlots ?? [] as $time)
                                    <div class="time-slot" 
                                         data-time-id="{{ $time->id }}"
                                         data-booked-rooms="{{ json_encode($bookedSlots->keys()->toArray() ?? []) }}"
                                         data-booked-times="{{ json_encode($bookedSlots->toArray() ?? []) }}">
                                        {{ \Carbon\Carbon::parse($time->time_slot)->format('H:i') }}
                                    </div>
                                    @endforeach
                                </div>
                                <input type="hidden" name="time_slots" id="selectedTimeSlots">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Total Harga</label>
                                <input type="text" id="totalPrice" class="form-input" value="Rp 0" readonly>
                                <input type="hidden" name="total_price" id="totalPriceValue">
                            </div>

                            <button type="submit" class="btn-submit">Simpan Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        let selectedSlots = [];
        let pricePerHour = 0;
        let currentRoomId = null;
        let bookedData = {};

        document.addEventListener('DOMContentLoaded', function() {
            const firstSlot = document.querySelector('.time-slot');
            if (firstSlot) {
                try {
                    bookedData = JSON.parse(firstSlot.dataset.bookedTimes || '{}');
                } catch (e) {
                    console.error('Error parsing booked data:', e);
                }
            }
        });

        document.getElementById('roomSelect')?.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            pricePerHour = parseInt(selectedOption.dataset.price) || 0;
            currentRoomId = this.value;
            selectedSlots = [];
            document.querySelectorAll('.time-slot.selected').forEach(slot => slot.classList.remove('selected'));
            updateBookedSlots();
            updateTotalPrice();
        });

        function updateBookedSlots() {
            document.querySelectorAll('.time-slot').forEach(slot => {
                const timeId = slot.dataset.timeId;
                slot.classList.remove('booked');
                if (currentRoomId && bookedData[currentRoomId]) {
                    if (bookedData[currentRoomId].includes(parseInt(timeId))) {
                        slot.classList.add('booked');
                    }
                }
            });
        }

        document.querySelectorAll('.time-slot').forEach(slot => {
            slot.addEventListener('click', function() {
                if (!currentRoomId) { alert('Pilih ruangan terlebih dahulu!'); return; }
                if (this.classList.contains('booked')) { alert('Jam ini sudah dibooking oleh customer lain!'); return; }
                const timeId = this.dataset.timeId;
                if (this.classList.contains('selected')) {
                    this.classList.remove('selected');
                    selectedSlots = selectedSlots.filter(id => id !== timeId);
                } else {
                    this.classList.add('selected');
                    selectedSlots.push(timeId);
                }
                document.getElementById('selectedTimeSlots').value = JSON.stringify(selectedSlots);
                updateTotalPrice();
            });
        });

        function updateTotalPrice() {
            const total = pricePerHour * selectedSlots.length;
            document.getElementById('totalPrice').value = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('totalPriceValue').value = total;
        }

        document.getElementById('walkinForm')?.addEventListener('submit', function(e) {
            if (!currentRoomId) { e.preventDefault(); alert('Pilih ruangan terlebih dahulu!'); return false; }
            if (selectedSlots.length === 0) { e.preventDefault(); alert('Pilih minimal 1 slot waktu!'); return false; }
        });
    </script>
</body>
</html>