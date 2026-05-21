<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruangan Regular - W ARENA</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            min-height: 100vh;
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
            font-size: 1.2rem;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-2px);
        }

        .header-title {
            font-size: 2rem;
            font-weight: 700;
        }

        .header-user {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Content */
        .content {
            padding: 40px;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Rooms Grid */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .room-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            text-decoration: none;
            color: inherit;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: #3b82f6;
            text-decoration: none;
            color: inherit;
        }

        .room-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-image i {
            font-size: 3rem;
            color: #3b82f6;
        }

        .room-status {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            z-index: 10;
        }

        .room-status.booked {
            background: #f44336;
        }

        .room-status.maintenance {
            background: #ff9800;
        }

        .room-info {
            padding: 20px;
        }

        .room-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .room-subtitle {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .room-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #3b82f6;
            margin-bottom: 15px;
        }

        .room-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .feature-tag {
            background: #dbeafe;
            color: #3b82f6;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .room-actions {
            display: flex;
            gap: 10px;
        }

        .btn-description {
            width: 100%;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-description:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        /* Alert Messages */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #333;
        }

        .empty-state p {
            font-size: 0.95rem;
            color: #666;
        }

        /* Facilities Section */
        .facilities-section {
            background: #eff6ff;
            margin: 40px -40px 0 -40px;
            padding: 40px;
        }

        .facilities-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
        }

        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .facilities-column {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .facility-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            color: #333;
            font-size: 0.9rem;
        }

        .facility-item i {
            color: #3b82f6;
            width: 20px;
        }

        /* Loading State */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .loading i {
            font-size: 2rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .header {
                padding: 20px;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .header-user {
                font-size: 0.8rem;
            }

            .content {
                padding: 20px;
            }

            .rooms-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .facilities-section {
                margin: 30px -20px 0 -20px;
                padding: 30px 20px;
            }

            .facilities-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <button class="back-btn" onclick="goBack()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">Ruangan Regular</div>
            <a href="{{ route('profile.user') }}" class="header-user" style="text-decoration: none; color: white; cursor: pointer;">
    <div class="user-avatar">
        <i class="fas fa-user"></i>
    </div>
    <span>{{ $userName ?? 'User' }}</span>
</a>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Alert Messages -->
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

            @if(session('info'))
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> {{ session('info') }}
                </div>
            @endif

            <!-- Rooms Grid -->
            @if(isset($rooms) && count($rooms) > 0)
                <div class="rooms-grid">
                    @foreach($rooms as $room)
                        <a href="{{ route('ruangan.detail', $room->id) }}" class="room-card">
                            <div class="room-image">
                                @if($room->image)
                                    <img src="{{ asset('storage/rooms/' . $room->image) }}" alt="{{ $room->name }}">
                                @else
                                    <i class="fas fa-gamepad"></i>
                                @endif
                                <div class="room-status {{ strtolower($room->status) == 'booked' ? 'booked' : (strtolower($room->status) == 'maintenance' ? 'maintenance' : '') }}">
                                    @if(strtolower($room->status) == 'available')
                                        Tersedia
                                    @elseif(strtolower($room->status) == 'booked')
                                        Terisi
                                    @elseif(strtolower($room->status) == 'maintenance')
                                        Maintenance
                                    @else
                                        {{ ucfirst($room->status) }}
                                    @endif
                                </div>
                            </div>
                            <div class="room-info">
                                <h3 class="room-name">{{ $room->name }}</h3>
                                <p class="room-subtitle">Sewa per Jam</p>
                                <p class="room-price">Rp {{ number_format($room->price, 0, ',', '.') }} / jam</p>
                                
                                <div class="room-actions">
                                    <button class="btn-description" onclick="event.preventDefault(); window.location.href='{{ route('ruangan.detail', $room->id) }}'">
                                        <i class="fas fa-info-circle"></i> Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum Ada Ruangan Regular</h3>
                    <p>Saat ini belum ada ruangan regular yang tersedia. Silakan cek kembali nanti.</p>
                </div>
            @endif
        </div>

        <!-- Facilities Section -->
<div class="facilities-section">
    <h2 class="facilities-title">{{ $settings['regular_title'] ?? '⭐ Fasilitas Ruangan Regular' }}</h2>
    <div style="max-width: 700px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 3px 15px rgba(0,0,0,0.1); text-align: center;">
        <p style="font-size: 1rem; color: #555; line-height: 1.8;">
            {{ $settings['regular_description'] ?? '' }}
        </p>
    </div>
</div>

    <script>
        function goBack() {
            window.location.href = "{{ route('dashboard') }}";
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Regular rooms page loaded');
            
            // Auto hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                });
            }, 5000);
        });

        // Prevent double click
        let isNavigating = false;
        document.querySelectorAll('.room-card, .btn-description').forEach(function(element) {
            element.addEventListener('click', function(e) {
                if (isNavigating) {
                    e.preventDefault();
                    return;
                }
                isNavigating = true;
                setTimeout(function() {
                    isNavigating = false;
                }, 1000);
            });
        });
    </script>
</body>
</html>