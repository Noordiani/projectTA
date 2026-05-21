<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Edit Pesanan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #7c3aed;
            min-height: 100vh;
            padding: 2rem;
            color: #1f2937;
        }

        .container { max-width: 700px; margin: 0 auto; }

        /* Header */
        .header {
            background: white;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            position: relative;
            text-align: center;
        }

        .back-button {
            position: absolute;
            top: 1.5rem; left: 2rem;
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; color: white;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(124,58,237,0.3);
        }

        .back-button:hover { transform: translateY(-2px); }

        .page-title {
            font-size: 1.8rem; font-weight: 800;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle { font-size: 0.9rem; color: #6b7280; margin-top: 4px; }

        /* Info Card */
        .info-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            border-left: 5px solid #7c3aed;
        }

        .info-card-title {
            font-size: 0.75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            color: #7c3aed; margin-bottom: 10px;
        }

        .info-row {
            display: flex; justify-content: space-between;
            align-items: center; padding: 6px 0;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.9rem;
        }

        .info-row:last-child { border-bottom: none; }
        .info-row span:first-child { color: #6b7280; }
        .info-row span:last-child { font-weight: 700; color: #1f2937; }

        /* Warning box */
        .warning-box {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 1.5rem;
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 0.85rem; color: #92400e;
        }

        .warning-box i { color: #f59e0b; margin-top: 2px; flex-shrink: 0; }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1rem; font-weight: 700;
            color: #1f2937; margin-bottom: 1.5rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #f3f4f6;
            display: flex; align-items: center; gap: 8px;
        }

        .section-title i { color: #7c3aed; }

        .form-group { margin-bottom: 1.5rem; }

        .form-group label {
            display: block;
            font-size: 0.875rem; font-weight: 600;
            color: #374151; margin-bottom: 8px;
        }

        .form-group input[type="date"] {
            width: 100%; padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px; font-size: 0.95rem;
            font-family: inherit; background: #fafafa;
            transition: all 0.3s; color: #1f2937;
        }

        .form-group input[type="date"]:focus {
            border-color: #7c3aed; background: white;
            box-shadow: 0 0 0 4px rgba(124,58,237,0.1);
            outline: none;
        }

        .form-group small { color: #6b7280; font-size: 0.75rem; margin-top: 5px; display: block; }

        /* Time Slots Grid */
        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .time-slot-btn {
            padding: 12px 8px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: #fafafa;
            font-size: 0.85rem; font-weight: 600;
            color: #6b7280; cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .time-slot-btn:hover:not(.booked) {
            border-color: #7c3aed;
            color: #7c3aed;
            background: #f5f3ff;
        }

        .time-slot-btn.selected {
            border-color: #7c3aed;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            box-shadow: 0 4px 12px rgba(124,58,237,0.3);
        }

        .time-slot-btn.booked {
            border-color: #fee2e2;
            background: #fef2f2;
            color: #fca5a5;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        .slots-info {
            display: flex; gap: 16px;
            margin-top: 12px; flex-wrap: wrap;
        }

        .slot-legend {
            display: flex; align-items: center; gap: 6px;
            font-size: 0.75rem; color: #6b7280;
        }

        .legend-dot {
            width: 12px; height: 12px; border-radius: 3px;
        }

        .legend-available { background: #fafafa; border: 2px solid #e5e7eb; }
        .legend-selected { background: linear-gradient(135deg, #7c3aed, #6d28d9); }
        .legend-booked { background: #fef2f2; border: 2px solid #fee2e2; }

        /* Selected summary */
        .selected-summary {
            background: #f5f3ff;
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 12px;
            font-size: 0.85rem;
            color: #5b21b6;
            display: none;
        }

        .selected-summary.show { display: block; }
        .selected-summary strong { font-weight: 700; }

        /* Buttons */
        .btn-row {
            display: flex; gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            flex: 1; padding: 14px 24px;
            border: none; border-radius: 12px;
            font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: all 0.3s;
            display: flex; align-items: center;
            justify-content: center; gap: 8px;
            text-decoration: none;
        }

        .btn-save {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            box-shadow: 0 4px 16px rgba(124,58,237,0.3);
        }

        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(124,58,237,0.4); }
        .btn-save:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        .btn-cancel {
            background: #f3f4f6; color: #6b7280;
            border: 2px solid #e5e7eb;
        }

        .btn-cancel:hover { background: #e5e7eb; color: #374151; }

        /* Alert */
        .alert {
            padding: 12px 16px; border-radius: 10px;
            margin-bottom: 1.5rem; font-size: 0.9rem;
            display: flex; align-items: center; gap: 10px;
        }

        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        @media (max-width: 600px) {
            body { padding: 1rem; }
            .time-slots-grid { grid-template-columns: repeat(3, 1fr); }
            .btn-row { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header -->
        <div class="header">
            <a href="{{ route('pesanan.user') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="page-title">Edit Pesanan</h1>
            <p class="page-subtitle">Ubah tanggal atau jam booking kamu</p>
        </div>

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

        <!-- Info pesanan saat ini -->
        <div class="info-card">
            <div class="info-card-title"><i class="fas fa-info-circle"></i> Info Pesanan Saat Ini</div>
            <div class="info-row">
                <span>Kode Booking</span>
                <span>#{{ $order->id }}</span>
            </div>
            <div class="info-row">
                <span>Ruangan</span>
                <span>{{ $order->nama_ruangan }}</span>
            </div>
            <div class="info-row">
                <span>Tanggal</span>
                <span>{{ \Carbon\Carbon::parse($order->date)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
            </div>
            <div class="info-row">
                <span>Jam</span>
                <span>{{ implode(', ', $currentTimes) }}</span>
            </div>
            <div class="info-row">
                <span>Total Harga</span>
                <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Warning -->
        <div class="warning-box">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                Perubahan hanya bisa dilakukan selama status pesanan masih <strong>Menunggu</strong>.
                Setelah admin menyetujui atau menolak pesanan, edit tidak bisa dilakukan lagi.
            </div>
        </div>

        <!-- Form Edit -->
        <form action="{{ route('pesanan.update', $order->id) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="form-card">
                <!-- Tanggal -->
                <div class="section-title">
                    <i class="fas fa-calendar-alt"></i> Ubah Tanggal
                </div>

                <div class="form-group">
                    <label>Tanggal Booking Baru</label>
                    <input
                        type="date"
                        name="booking_date"
                        id="bookingDate"
                        value="{{ $order->date }}"
                        min="{{ date('Y-m-d') }}"
                        required
                        onchange="loadAvailability()"
                    >
                    <small>Pilih tanggal yang tersedia untuk ruangan ini.</small>
                </div>
            </div>

            <div class="form-card">
                <!-- Jam -->
                <div class="section-title">
                    <i class="fas fa-clock"></i> Ubah Jam Booking
                </div>

                <div class="form-group">
                    <label>Pilih Jam <span id="slotCount" style="color:#7c3aed;"></span></label>

                    <div class="time-slots-grid" id="timeSlotsGrid">
                        @foreach($timeSlots as $slot)
                            @php
                                $timeFormatted = substr($slot->time_slot, 0, 5);
                                $isBooked = in_array($slot->time_slot, $bookedTimes) && !in_array($slot->time_slot, $currentTimeSlots);
                                $isCurrent = in_array($slot->time_slot, $currentTimeSlots);
                            @endphp
                            <button
                                type="button"
                                class="time-slot-btn {{ $isBooked ? 'booked' : '' }} {{ $isCurrent ? 'selected' : '' }}"
                                data-time="{{ $timeFormatted }}"
                                data-slot-id="{{ $slot->id }}"
                                onclick="{{ $isBooked ? '' : 'toggleSlot(this)' }}"
                            >
                                {{ $timeFormatted }}
                            </button>
                        @endforeach
                    </div>

                    <div class="slots-info">
                        <div class="slot-legend">
                            <div class="legend-dot legend-available"></div> Tersedia
                        </div>
                        <div class="slot-legend">
                            <div class="legend-dot legend-selected"></div> Dipilih
                        </div>
                        <div class="slot-legend">
                            <div class="legend-dot legend-booked"></div> Sudah Dibooking
                        </div>
                    </div>

                    <div class="selected-summary" id="selectedSummary"></div>

                    <!-- Hidden input untuk jam terpilih -->
                    <input type="hidden" name="selected_times" id="selectedTimesInput">
                </div>
            </div>

            <div class="btn-row">
                <a href="{{ route('pesanan.user') }}" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-save" id="saveBtn">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

    <script>
        // Inisialisasi slot yang sudah dipilih dari data saat ini
        let selectedSlots = [];

        document.addEventListener('DOMContentLoaded', function () {
            // Set selected dari current times
            document.querySelectorAll('.time-slot-btn.selected').forEach(btn => {
                selectedSlots.push(btn.dataset.time);
            });
            updateSummary();
        });

        function toggleSlot(btn) {
            const time = btn.dataset.time;

            if (btn.classList.contains('selected')) {
                btn.classList.remove('selected');
                selectedSlots = selectedSlots.filter(t => t !== time);
            } else {
                btn.classList.add('selected');
                selectedSlots.push(time);
            }

            updateSummary();
        }

        function updateSummary() {
            const summary = document.getElementById('selectedSummary');
            const saveBtn = document.getElementById('saveBtn');
            const slotCount = document.getElementById('slotCount');
            const input = document.getElementById('selectedTimesInput');

            // Sort jam
            selectedSlots.sort();

            // Update hidden input (JSON array)
            input.value = JSON.stringify(selectedSlots);

            if (selectedSlots.length === 0) {
                summary.classList.remove('show');
                slotCount.textContent = '';
                saveBtn.disabled = true;
            } else {
                const hargaPerJam = {{ $order->total_price / max(count($currentTimes), 1) }};
                const totalHarga = hargaPerJam * selectedSlots.length;

                summary.classList.add('show');
                summary.innerHTML = `
                    <strong>Jam dipilih (${selectedSlots.length} jam):</strong> ${selectedSlots.join(', ')}<br>
                    <strong>Estimasi Total:</strong> Rp ${totalHarga.toLocaleString('id-ID')}
                `;
                slotCount.textContent = `(${selectedSlots.length} jam dipilih)`;
                saveBtn.disabled = false;
            }
        }

        // Load ulang availability saat tanggal berubah
        function loadAvailability() {
            const date = document.getElementById('bookingDate').value;
            const roomId = {{ $order->room_id }};
            const orderId = {{ $order->id }};

            if (!date) return;

            fetch(`/ruangan/availability/${roomId}?date=${date}&exclude_order=${orderId}`)
                .then(res => res.json())
                .then(data => {
                    const bookedTimes = data.booked_times || [];
                    const currentSelected = [...selectedSlots];

                    document.querySelectorAll('.time-slot-btn').forEach(btn => {
                        const time = btn.dataset.time;
                        const timeWithSeconds = time + ':00';

                        btn.classList.remove('booked', 'selected');
                        btn.onclick = () => toggleSlot(btn);

                        if (bookedTimes.includes(time) || bookedTimes.includes(timeWithSeconds)) {
                            btn.classList.add('booked');
                            btn.onclick = null;
                            // Hapus dari selected jika sudah dibooking orang lain
                            selectedSlots = selectedSlots.filter(t => t !== time);
                        } else if (currentSelected.includes(time)) {
                            btn.classList.add('selected');
                        }
                    });

                    updateSummary();
                })
                .catch(err => console.error('Error loading availability:', err));
        }

        // Validasi sebelum submit
        document.getElementById('editForm').addEventListener('submit', function (e) {
            if (selectedSlots.length === 0) {
                e.preventDefault();
                alert('Pilih minimal 1 jam booking!');
            }
        });
    </script>
</body>
</html>