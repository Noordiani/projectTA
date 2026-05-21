<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>Detail Ruangan - W ARENA</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; color: #333; padding: 20px;
        }

        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); 
            overflow: hidden; 
            display: flex;
            min-height: 80vh; 
        }

        .left-panel {  
            flex: 1; 
            display: flex; 
            flex-direction: column; 
        }

        .right-panel {
             width: 420px; 
             border-left: 1px solid #eee; 
             display: flex; 
             flex-direction: column; 
        }
        
        .header { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 30px; 
            display: flex;
            align-items: center; 
            gap: 20px; 
        }

        .back-btn { 
            background: rgba(255,255,255,0.2); 
            border: none; 
            color: white; 
            width: 50px; 
            height: 50px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            cursor: pointer; 
            transition: all 0.3s ease; 
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-5px);
        }

        .header-title { 
            font-size: 2rem; 
            font-weight: 700; 
        }

        .edit-mode-badge {
            background: rgba(255, 152, 0, 0.9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .room-image { 
            width: 100%; 
            height: 400px; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-bottom: 1px solid #eee;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-image i {
            font-size: 5rem; 
            color: #999; 
        }

        .room-info { 
            padding: 30px; 
            border-bottom: 1px solid #eee; 
        }

        .room-title { 
            font-size: 1.8rem; 
            font-weight: 700; 
            color: #333; 
            margin-bottom: 8px; 
        }

        .room-subtitle { 
            color: #666; 
            font-size: 1rem; 
            margin-bottom: 15px; 
        }

        .room-price { 
            font-size: 1.4rem; 
            font-weight: 600; 
            color: #667eea; 
        }

        .description { 
            padding: 30px; 
            flex: 1; 
        }

        .section-title { 
            font-size: 1.1rem; 
            font-weight: 600; 
            margin-bottom: 15px; 
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .description-text { 
            color: #666; 
            line-height: 1.6; 
        }

        .date-selection {
            padding: 25px;
            background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
            border-bottom: 2px solid #e8eaf6;
        }

        .quick-date-buttons {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        .quick-date-btn {
            padding: 12px 15px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            color: #666;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .quick-date-btn i {
            font-size: 1.2rem;
            color: #667eea;
        }

        .quick-date-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .quick-date-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .quick-date-btn.active i {
            color: white;
        }

        .custom-date-wrapper {
            display: none;
            margin-top: 10px;
        }

        .custom-date-wrapper.show {
            display: block;
        }

        .date-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: Arial, sans-serif;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #333;
        }

        .date-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .date-input:hover {
            border-color: #667eea;
        }

        .selected-date-display {
            margin-top: 15px;
            padding: 12px 15px;
            background: white;
            border-radius: 10px;
            border-left: 4px solid #667eea;
            font-size: 0.9rem;
            color: #666;
        }

        .selected-date-display strong {
            color: #667eea;
            font-weight: 600;
        }

        .time-selection {
            padding: 25px;
        }

        .time-legend { 
            display: flex; 
            gap: 20px; 
            justify-content: center; 
            margin-bottom: 20px; 
            font-size: 0.85rem; 
        }

        .legend-item { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }

        .legend-color { 
            width: 16px; 
            height: 16px; 
            border-radius: 4px; 
        }

        .legend-available { 
            background: #4caf50; 
        }

        .legend-booked { 
            background: #f44336; 
        }

        .time-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 10px; 
            margin-bottom: 25px; 
            min-height: 200px;
        }

        .time-slot { 
            padding: 15px 10px; 
            text-align: center; 
            border-radius: 10px; 
            font-size: 0.95rem; 
            font-weight: 500; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            border: 2px solid transparent; 
            min-height: 50px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }

        .time-slot.available { 
            background: #e8f5e9; 
            color: #2e7d32; 
            border-color: #4caf50; 
        }

        .time-slot.available:hover { 
            background: #4caf50; 
            color: white; 
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        .time-slot.booked { 
            background: #ffebee; 
            color: #c62828; 
            border-color: #f44336; 
            cursor: not-allowed; 
            opacity: 0.6;
        }

        .time-slot.selected { 
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: white; 
            border-color: #667eea; 
            transform: scale(0.98); 
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .loading-state {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: #667eea;
            font-size: 1.1rem;
            grid-column: 1 / -1;
        }

        .loading-state i {
            margin-right: 10px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .selected-times { 
            background: #f8f9ff; 
            padding: 15px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            border-left: 4px solid #667eea; 
            display: none; 
        }

        .selected-times.show { 
            display: block; 
        }

        .selected-times-title { 
            font-size: 0.95rem; 
            font-weight: 600; 
            color: #333; 
            margin-bottom: 10px; 
        }

        .selected-times-list { 
            display: flex; 
            flex-wrap: wrap;
            gap: 8px; 
        }

        .selected-time-chip { 
            background: #667eea; 
            color: white; 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-size: 0.85rem; 
            font-weight: 500; 
            display: flex; 
            align-items: center; 
            gap: 5px; 
        }

        .selected-time-chip .remove-btn { 
            background: rgba(255,255,255,0.3); 
            border: none; 
            color: white; 
            width: 18px; 
            height: 18px; 
            border-radius: 50%; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 12px; 
        }

        .booking-summary { 
            background: #f0f4ff; 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            display: none; 
        }

        .booking-summary.show { 
            display: block; 
        }

        .summary-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 5px; 
            font-size: 0.9rem; 
        }

        .summary-row.total { 
            font-weight: 600; 
            font-size: 1rem; 
            color: #333; 
            border-top: 1px solid #ddd; 
            padding-top: 10px; 
            margin-top: 10px; 
        }

        .book-section-inline { 
            margin-top: 20px; 
            padding-top: 20px; 
            border-top: 1px solid #eee; 
        }

        .book-btn { 
            width: 100%; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            border: none; 
            padding: 15px; 
            border-radius: 12px; 
            font-size: 1rem; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 8px; 
        }

        .book-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .book-btn:disabled { 
            background: #ccc; 
            cursor: not-allowed; 
        }

        .book-btn.update-mode {
            background: linear-gradient(135deg, #ff9800, #f57c00);
        }

        .book-btn.update-mode:hover:not(:disabled) {
            box-shadow: 0 6px 20px rgba(255, 152, 0, 0.4);
        }

        /* PAYMENT MODAL */
        .payment-modal-overlay { 
            position: fixed; 
            top: 0; left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.7); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            z-index: 1000; 
        }

        .payment-modal { 
            background: white; 
            border-radius: 15px; 
            width: 90%; 
            max-width: 600px; 
            max-height: 90vh; 
            overflow-y: auto; 
        }

        .modal-header { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 20px; 
            border-radius: 15px 15px 0 0; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }

        .modal-close { 
            background: none; 
            border: none; 
            color: white; 
            font-size: 1.5rem; 
            cursor: pointer; 
        }
        
        .booking-details { 
            padding: 20px; 
            background: #f8f9ff; 
            margin: 20px; 
            border-radius: 10px; 
        }

        .payment-methods { 
            padding: 0 20px 20px; 
        }

        .payment-option { 
            display: flex; 
            align-items: center; 
            padding: 20px; 
            border: 2px solid #eee; 
            border-radius: 10px; 
            margin-bottom: 15px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
        }
        
        .payment-option:hover, .payment-option.selected { 
            border-color: #667eea; 
            background: #f8f9ff; 
        }

        .payment-icon { 
            width: 50px; 
            height: 50px; 
            background: #667eea; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 1.2rem; 
            margin-right: 15px; 
        }

        .payment-info { 
            flex: 1; 
        }

        .payment-content { 
            padding: 20px; 
            min-height: 250px; 
        }

        .transfer-section { 
            text-align: center; 
            padding: 20px; 
        }

        .bank-account { 
            background: #f8f9ff; 
            border: 2px solid #667eea; 
            border-radius: 10px; 
            padding: 20px; 
            margin: 20px 0; 
        }

        .account-number { 
            font-size: 1.5rem; 
            font-weight: bold; 
            color: #667eea; 
            margin: 10px 0; 
            letter-spacing: 2px; 
        }

        .copy-btn { 
            background: #667eea; 
            color: white; 
            border: none; 
            padding: 8px 15px; 
            border-radius: 5px; 
            cursor: pointer; 
        }

        .upload-section { 
            margin-top: 20px; 
            padding: 20px; 
            border-top: 1px solid #eee; 
        }

        /* ✅ FIXED: upload area sekarang menampung preview di dalamnya */
        .upload-area { 
            border: 2px dashed #ccc; 
            border-radius: 10px; 
            padding: 30px; 
            text-align: center; 
            cursor: pointer; 
            transition: all 0.3s ease;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .upload-area:hover { 
            border-color: #667eea; 
            background: #f8f9ff; 
        }

        .upload-area i { 
            font-size: 2rem; 
            color: #667eea; 
            margin-bottom: 10px; 
        }

        /* ✅ Preview gambar di dalam upload area */
        .uploaded-proof { 
            display: none;
            width: 100%;
        }
        
        .uploaded-proof.show { 
            display: block; 
        }

        .uploaded-proof img { 
            max-width: 100%; 
            max-height: 200px; 
            border-radius: 10px; 
            object-fit: contain;
        }

        .payment-buttons { 
            padding: 0 20px 20px; 
            display: flex; 
            gap: 10px; 
        }

        .btn-cancel { 
            flex: 1; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 8px; 
            background: white; 
            cursor: pointer; 
        }

        .btn-confirm { 
            flex: 1; 
            padding: 12px; 
            border: none; 
            border-radius: 8px; 
            background: #667eea; 
            color: white; 
            cursor: pointer; 
            font-weight: 500; 
        }

        .btn-confirm:disabled { 
            background: #ccc; 
            cursor: not-allowed; 
        }

        .alert { 
            position: fixed; 
            bottom: 30px; 
            left: 50%; 
            transform: translateX(-50%); 
            padding: 15px 20px; 
            border-radius: 12px; 
            font-weight: 500; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            z-index: 9999; 
        }

        .alert.alert-success { 
            background: rgba(72, 187, 120, 0.9); 
            color: white; 
        }

        .alert.alert-error { 
            background: rgba(245, 101, 101, 0.9); 
            color: white; 
        }

        @media (max-width: 768px) { 
            .container { 
                flex-direction: column; 
                margin: 10px; 
            } 
            .right-panel { 
                width: 100%; 
                border-left: none; 
                border-top: 1px solid #eee; 
            }
            .time-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .room-image {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="header">
                <button class="back-btn" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
                <div class="header-title">{{ $room->name }}</div>
                @if(isset($editMode) && $editMode)
                    <div class="edit-mode-badge">
                        <i class="fas fa-edit"></i>
                        <span>Mode Edit</span>
                    </div>
                @endif
            </div>
            <div class="room-image">
                @if($room->image)
                    <img src="{{ asset('storage/rooms/' . $room->image) }}" alt="{{ $room->name }}">
                @else
                    <i class="fas fa-image"></i>
                @endif
            </div>
            <div class="room-info">
                <div class="room-title">{{ $room->name }}</div>
                <div class="room-subtitle">{{ $room->typeRoom->name ?? 'Regular' }} - Sewa per Jam</div>
                <div class="room-price">Rp {{ number_format($room->price, 0, ',', '.') }} / jam</div>
            </div>
            <div class="description">
                <div class="description-text">
                    @if($room->description)
                        {{ $room->description }}
                    @else
                    @endif
                </div>
            </div>
        </div>
        
        <div class="right-panel">
            <div class="date-selection">
                <div class="section-title">
                    <i class="fas fa-calendar-alt"></i> Pilih Tanggal Booking
                </div>
                
                <div class="quick-date-buttons">
                    <button class="quick-date-btn active" onclick="selectQuickDate('today', event)">
                        <i class="fas fa-calendar-day"></i>
                        <span>Hari Ini</span>
                    </button>
                    <button class="quick-date-btn" onclick="selectQuickDate('tomorrow', event)">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Besok</span>
                    </button>
                    <button class="quick-date-btn" onclick="selectQuickDate('custom', event)">
                        <i class="fas fa-calendar-week"></i>
                        <span>Pilih Tanggal</span>
                    </button>
                </div>

                <div class="custom-date-wrapper" id="customDateWrapper">
                    <input type="date" 
                           class="date-input" 
                           id="bookingDate" 
                           onchange="updateBookingDate()"
                           min="">
                </div>

                <div class="selected-date-display" id="selectedDateDisplay">
                    <strong>📅 Tanggal:</strong> <span id="selectedDateText">Hari Ini</span>
                </div>
            </div>

            <div class="time-selection">
                <div class="section-title">
                    <i class="fas fa-clock"></i> Pilih Jam Sewa (09:00 - 00:00)
                </div>
                <div class="time-legend">
                    <div class="legend-item"><div class="legend-color legend-available"></div><span>Tersedia</span></div>
                    <div class="legend-item"><div class="legend-color legend-booked"></div><span>Sudah Dipesan</span></div>
                </div>
                <div class="time-grid" id="timeGrid">
                    <div class="loading-state">
                        <i class="fas fa-spinner"></i> Memuat jam tersedia...
                    </div>
                </div>
                <div class="selected-times" id="selectedTimesDisplay">
                    <div class="selected-times-title">Jam yang dipilih:</div>
                    <div class="selected-times-list" id="selectedTimesList"></div>
                </div>
                <div class="booking-summary" id="bookingSummary">
                    <div class="summary-row"><span>Jumlah jam:</span><span id="totalHours">0 jam</span></div>
                    <div class="summary-row"><span>Harga per jam:</span><span>Rp {{ number_format($room->price, 0, ',', '.') }}</span></div>
                    <div class="summary-row total"><span>Total:</span><span id="totalPrice">Rp 0</span></div>
                </div>
                <div class="book-section-inline">
                    <button class="book-btn" id="bookBtn" disabled onclick="handleBookingAction()">
                        <i class="fas fa-calendar-check"></i>
                        <span id="bookBtnText">Pesan Sekarang</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const roomData = {
            id: {{ $room->id }},
            name: "{{ $room->name }}",
            price: {{ $room->price }},
            type: "{{ $roomType }}"
        };

        const editMode = {{ isset($editMode) && $editMode ? 'true' : 'false' }};
        const editData = editMode ? @json($editData ?? null) : null;

        let selectedBookingDate = null;
        let selectedTimes = [];
        let availableTimes = [];
        let bookedTimes = [];
        let selectedPaymentMethod = null;
        let uploadedProof = null;

        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('bookingDate');
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;

            if (editMode && editData) {
                selectedBookingDate = editData.booking_date;
                dateInput.value = editData.booking_date;
                selectQuickDate('custom', { target: document.querySelector('.quick-date-btn:last-child') });
                updateDateDisplay('custom');
                const bookBtn = document.getElementById('bookBtn');
                const bookBtnText = document.getElementById('bookBtnText');
                bookBtn.classList.add('update-mode');
                bookBtnText.textContent = 'Update Pesanan';
                loadAvailableTimes().then(() => {
                    if (editData.selected_times && editData.selected_times.length > 0) {
                        editData.selected_times.forEach(time => {
                            const timeSlot = document.querySelector(`[data-time="${time}"]`);
                            if (timeSlot && timeSlot.classList.contains('available')) {
                                selectedTimes.push(time);
                                timeSlot.classList.add('selected');
                            }
                        });
                        selectedTimes.sort();
                        updateSelectedTimesDisplay();
                        updateBookingSummary();
                        bookBtn.disabled = false;
                    }
                });
            } else {
                dateInput.value = today;
                selectedBookingDate = today;
                updateDateDisplay('today');
                loadAvailableTimes();
            }
        });

        function selectQuickDate(type, event) {
            document.querySelectorAll('.quick-date-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('.quick-date-btn').classList.add('active');

            const customWrapper = document.getElementById('customDateWrapper');
            const dateInput = document.getElementById('bookingDate');

            if (type === 'today') {
                const today = new Date();
                selectedBookingDate = today.toISOString().split('T')[0];
                customWrapper.classList.remove('show');
                updateDateDisplay('today');
            } else if (type === 'tomorrow') {
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                selectedBookingDate = tomorrow.toISOString().split('T')[0];
                customWrapper.classList.remove('show');
                updateDateDisplay('tomorrow');
            } else if (type === 'custom') {
                customWrapper.classList.add('show');
                if (dateInput.value) {
                    selectedBookingDate = dateInput.value;
                    updateDateDisplay('custom');
                }
            }
            
            if (!editMode) resetSelectedTimes();
            loadAvailableTimes();
        }

        function updateBookingDate() {
            const dateInput = document.getElementById('bookingDate').value;
            if (!dateInput) { selectedBookingDate = null; return; }
            selectedBookingDate = dateInput;
            updateDateDisplay('custom');
            if (!editMode) resetSelectedTimes();
            loadAvailableTimes();
        }

        function updateDateDisplay(type) {
            const dateTextEl = document.getElementById('selectedDateText');
            if (!selectedBookingDate) { dateTextEl.textContent = 'Belum dipilih'; return; }
            const date = new Date(selectedBookingDate + 'T00:00:00');
            const formatted = date.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            if (type === 'today') dateTextEl.textContent = 'Hari Ini - ' + formatted;
            else if (type === 'tomorrow') dateTextEl.textContent = 'Besok - ' + formatted;
            else dateTextEl.textContent = formatted;
        }

        async function loadAvailableTimes() {
            const timeGrid = document.getElementById('timeGrid');
            timeGrid.innerHTML = '<div class="loading-state"><i class="fas fa-spinner"></i> Memuat jam tersedia...</div>';

            try {
                const response = await fetch(`/ruangan/availability/${roomData.id}?date=${selectedBookingDate}`);
                if (!response.ok) throw new Error('API endpoint not found');
                const data = await response.json();
                availableTimes = data.available_times || [];
                bookedTimes = data.booked_times || [];
                const allTimes = ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00','23:00','00:00'];
                renderTimeSlots(allTimes);
            } catch (error) {
                const allTimes = ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00','23:00','00:00'];
                availableTimes = allTimes;
                bookedTimes = [];
                renderTimeSlots(allTimes);
            }
        }

        function renderTimeSlots(allTimes) {
            const timeGrid = document.getElementById('timeGrid');
            timeGrid.innerHTML = '';
            allTimes.forEach(time => {
                const slot = document.createElement('div');
                slot.className = 'time-slot';
                slot.dataset.time = time;
                if (bookedTimes.includes(time)) {
                    slot.classList.add('booked');
                    slot.textContent = time.replace(':', '.');
                } else {
                    slot.classList.add('available');
                    slot.textContent = time.replace(':', '.');
                    slot.onclick = function() { toggleTime(this, time); };
                }
                timeGrid.appendChild(slot);
            });
        }

        function resetSelectedTimes() {
            selectedTimes.forEach(time => {
                const timeSlot = document.querySelector(`[data-time="${time}"]`);
                if (timeSlot) timeSlot.classList.remove('selected');
            });
            selectedTimes = [];
            updateSelectedTimesDisplay();
            updateBookingSummary();
            document.getElementById('bookBtn').disabled = true;
        }

        function toggleTime(element, time) {
            if (!selectedBookingDate) { showAlert('Pilih tanggal booking terlebih dahulu!', 'error'); return; }
            if (element.classList.contains('booked')) { showAlert('Jam ini sudah dipesan!', 'error'); return; }
            const timeIndex = selectedTimes.indexOf(time);
            if (timeIndex > -1) {
                selectedTimes.splice(timeIndex, 1);
                element.classList.remove('selected');
            } else {
                selectedTimes.push(time);
                element.classList.add('selected');
            }
            selectedTimes.sort();
            updateSelectedTimesDisplay();
            updateBookingSummary();
            document.getElementById('bookBtn').disabled = selectedTimes.length === 0;
        }

        function updateSelectedTimesDisplay() {
            const display = document.getElementById('selectedTimesDisplay');
            const list = document.getElementById('selectedTimesList');
            if (selectedTimes.length === 0) { display.classList.remove('show'); return; }
            display.classList.add('show');
            list.innerHTML = selectedTimes.map(time => `
                <div class="selected-time-chip">
                    ${time}<button class="remove-btn" onclick="removeTime('${time}')" type="button">×</button>
                </div>
            `).join('');
        }

        function updateBookingSummary() {
            const summary = document.getElementById('bookingSummary');
            const totalHours = document.getElementById('totalHours');
            const totalPrice = document.getElementById('totalPrice');
            if (selectedTimes.length === 0) { summary.classList.remove('show'); return; }
            summary.classList.add('show');
            totalHours.textContent = `${selectedTimes.length} jam`;
            const total = selectedTimes.length * roomData.price;
            totalPrice.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        function removeTime(time) {
            const element = document.querySelector(`[data-time="${time}"]`);
            if (element) toggleTime(element, time);
        }

        function handleBookingAction() {
            if (editMode) confirmUpdateBooking();
            else showPaymentModal();
        }

        async function confirmUpdateBooking() {
            if (!selectedBookingDate) { showAlert('Pilih tanggal booking terlebih dahulu!', 'error'); return; }
            if (selectedTimes.length === 0) { showAlert('Silakan pilih jam terlebih dahulu', 'error'); return; }
            const totalPrice = selectedTimes.length * roomData.price;
            const formData = new FormData();
            formData.append('booking_date', selectedBookingDate);
            formData.append('selected_times', JSON.stringify(selectedTimes));
            formData.append('total_price', totalPrice);
            formData.append('payment_method', 'bayar-sekarang');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (csrfToken) formData.append('_token', csrfToken);
            try {
                const response = await fetch(`/ruangan/booking/update/${editData.order_id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken || '' },
                    body: formData
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    showAlert('Pesanan berhasil diperbarui!', 'success');
                    setTimeout(() => { window.location.href = '/pesanan'; }, 1500);
                } else {
                    throw new Error(result.message || 'Update gagal');
                }
            } catch (error) {
                showAlert('Error: ' + error.message, 'error');
            }
        }

        function showPaymentModal() {
            if (!selectedBookingDate) { showAlert('Pilih tanggal booking terlebih dahulu!', 'error'); return; }
            if (selectedTimes.length === 0) { showAlert('Silakan pilih jam terlebih dahulu', 'error'); return; }
            const totalPrice = selectedTimes.length * roomData.price;
            const timesList = selectedTimes.join(', ');
            const dateFormatted = new Date(selectedBookingDate + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            const modalHTML = `
                <div class="payment-modal-overlay" id="paymentModal">
                    <div class="payment-modal">
                        <div class="modal-header">
                            <h3>Pilih Metode Pembayaran</h3>
                            <button class="modal-close" onclick="closePaymentModal()">&times;</button>
                        </div>
                        <div class="booking-details">
                            <h4>Detail Booking:</h4>
                            <p><strong>Tanggal:</strong> ${dateFormatted}</p>
                            <p><strong>Ruangan:</strong> ${roomData.name}</p>
                            <p><strong>Jam:</strong> ${timesList}</p>
                            <p><strong>Total:</strong> Rp ${totalPrice.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="payment-methods">
                            <div class="payment-option" data-method="bayar-sekarang" onclick="selectPaymentMethod('bayar-sekarang')">
                                <div class="payment-icon"><i class="fas fa-credit-card"></i></div>
                                <div class="payment-info">
                                    <h4>Bayar Sekarang</h4>
                                    <p>Transfer Bank Manual</p>
                                    <small>Upload bukti pembayaran</small>
                                </div>
                            </div>
                        </div>
                        <div class="payment-buttons">
                            <button class="btn-cancel" onclick="closePaymentModal()">Batal</button>
                            <button class="btn-confirm" id="confirmPayment" onclick="processPayment()" disabled>Konfirmasi</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }

        function closePaymentModal() {
            const modal = document.getElementById('paymentModal');
            if (modal) modal.remove();
            selectedPaymentMethod = null;
        }

        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
            document.querySelector(`[data-method="${method}"]`).classList.add('selected');
            document.getElementById('confirmPayment').disabled = false;
        }

        function processPayment() {
            if (!selectedPaymentMethod) return;
            if (selectedPaymentMethod === 'bayar-sekarang') showPaymentGateway();
            else confirmBooking('bayar-nanti');
        }

        function showPaymentGateway() {
            const totalPrice = selectedTimes.length * roomData.price;
            const gatewayHTML = `
                <div class="payment-modal-overlay" id="paymentGateway">
                    <div class="payment-modal">
                        <div class="modal-header">
                            <h3>Pembayaran</h3>
                            <button class="modal-close" onclick="closePaymentGateway()">&times;</button>
                        </div>
                        <div class="payment-content">
                            <div class="transfer-section">
                                <div class="bank-account">
                                    <p><strong>Bank BCA</strong></p>
                                    <p class="account-number">1234567890</p>
                                    <p>a.n. W ARENA GAMING</p>
                                    <button class="copy-btn" onclick="copyAccount()">Salin Nomor</button>
                                </div>
                                <p><strong>Total: Rp ${totalPrice.toLocaleString('id-ID')}</strong></p>
                            </div>
                        </div>
                        <div class="upload-section">
                            <h4>Upload Bukti Pembayaran:</h4>
                            <div class="upload-area" id="uploadArea" onclick="document.getElementById('proofFile').click()">
                                <div id="uploadDefault">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Klik untuk upload bukti</p>
                                </div>
                                <div class="uploaded-proof" id="uploadedProof">
                                    <img id="proofPreview" src="" alt="Bukti Pembayaran">
                                    <br>
                                    <button onclick="event.stopPropagation(); removeProof()" style="background:#f44336;color:white;border:none;padding:6px 14px;border-radius:6px;margin-top:10px;cursor:pointer;font-weight:600;">Hapus</button>
                                </div>
                                <input type="file" id="proofFile" accept="image/*" onchange="handleUpload(this)" style="display:none;">
                            </div>
                        </div>
                        <div class="payment-buttons">
                            <button class="btn-cancel" onclick="closePaymentGateway()">Kembali</button>
                            <button class="btn-confirm" id="confirmUpload" onclick="confirmBooking('bayar-sekarang')" disabled>Konfirmasi Pembayaran</button>
                        </div>
                    </div>
                </div>
            `;
            closePaymentModal();
            document.body.insertAdjacentHTML('beforeend', gatewayHTML);
        }

        function closePaymentGateway() {
            const modal = document.getElementById('paymentGateway');
            if (modal) modal.remove();
        }

        function copyAccount() {
            navigator.clipboard.writeText('1234567890');
            showAlert('Nomor rekening disalin!', 'success');
        }

        // ✅ FIXED: gambar preview tampil di dalam kotak garis putus-putus
        function handleUpload(input) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('proofPreview').src = e.target.result;
                    document.getElementById('uploadedProof').classList.add('show');
                    document.getElementById('uploadDefault').style.display = 'none';
                    document.getElementById('confirmUpload').disabled = false;
                    uploadedProof = file;
                };
                reader.readAsDataURL(file);
            }
        }

        function removeProof() {
            document.getElementById('uploadedProof').classList.remove('show');
            document.getElementById('uploadDefault').style.display = 'block';
            document.getElementById('confirmUpload').disabled = true;
            document.getElementById('proofFile').value = '';
            uploadedProof = null;
        }

        async function confirmBooking(method) {
            const totalPrice = selectedTimes.length * roomData.price;
            const formData = new FormData();
            formData.append('booking_date', selectedBookingDate);
            formData.append('selected_times', JSON.stringify(selectedTimes));
            formData.append('total_price', totalPrice);
            formData.append('payment_method', method);
            if (method === 'bayar-sekarang' && uploadedProof) formData.append('payment_proof', uploadedProof);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (csrfToken) formData.append('_token', csrfToken);
            try {
                const response = await fetch(`/ruangan/${roomData.id}/book`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken || '' },
                    body: formData
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    selectedTimes.forEach(time => {
                        const timeSlot = document.querySelector(`[data-time="${time}"]`);
                        if (timeSlot) {
                            timeSlot.classList.remove('available', 'selected');
                            timeSlot.classList.add('booked');
                            timeSlot.onclick = null;
                        }
                    });
                    selectedTimes = [];
                    updateSelectedTimesDisplay();
                    updateBookingSummary();
                    document.getElementById('bookBtn').disabled = true;
                    closePaymentModal();
                    closePaymentGateway();
                    showAlert(`Booking berhasil!`, 'success');
                    setTimeout(() => { loadAvailableTimes(); }, 1000);
                } else {
                    throw new Error(result.message || 'Booking gagal');
                }
            } catch (error) {
                showAlert('Error: ' + error.message, 'error');
            }
        }

        function showAlert(message, type) {
            const existingAlert = document.querySelector('.alert');
            if (existingAlert) existingAlert.remove();
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 5000);
        }

        function goBack() {
            @if(isset($roomType))
                window.location.href = "{{ route('ruangan.' . $roomType) }}";
            @else
                window.history.back();
            @endif
        }
    </script>
</body>
</html>