<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ruangan - Admin W ARENA</title>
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
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.2);
            display: flex; flex-direction: column;
            position: fixed; left: 0; top: 0;
            height: 100vh; z-index: 100;
        }

        .sidebar-profile {
            padding: 2rem 1.5rem; text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .profile-avatar {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 2rem; font-weight: 700;
            box-shadow: 0 8px 32px rgba(102,126,234,0.4);
        }

        .profile-name { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.3rem; }
        .profile-role { font-size: 0.85rem; color: rgba(255,255,255,0.7); }
        .sidebar-menu { flex: 1; padding: 1.5rem 0; overflow-y: auto; }

        .menu-item {
            padding: 1rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
            color: rgba(255,255,255,0.8);
            cursor: pointer; transition: all 0.3s ease;
            border-left: 3px solid transparent; text-decoration: none;
        }

        .menu-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu-item.active { background: rgba(255,255,255,0.15); border-left-color: white; color: white; }
        .menu-icon { font-size: 1.3rem; width: 30px; text-align: center; }
        .menu-label { font-size: 0.95rem; font-weight: 600; }

        .sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.2); }

        .btn-logout {
            width: 100%; padding: 0.9rem;
            background: rgba(244,67,54,0.2);
            border: 1px solid rgba(244,67,54,0.3);
            border-radius: 12px; color: #e57373;
            font-size: 0.9rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            text-decoration: none;
        }

        .btn-logout:hover { background: rgba(244,67,54,0.3); }

        .main-content { flex: 1; margin-left: 280px; display: flex; flex-direction: column; }

        .header {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .header-title { font-size: 1.5rem; font-weight: 700; color: white; }

        .add-btn {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0.75rem 1.5rem; border-radius: 10px;
            color: white; cursor: pointer;
            font-size: 0.95rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.5rem;
            transition: all 0.3s;
        }

        .add-btn:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); }

        .content-area { flex: 1; padding: 2rem; overflow-y: auto; }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .room-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-radius: 15px; padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s;
        }

        .room-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.4); }

        .room-icon {
            width: 100%; height: 200px;
            background: linear-gradient(135deg, rgba(102,126,234,0.3), rgba(118,75,162,0.3));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1rem; overflow: hidden;
        }

        .room-icon i { font-size: 5rem; color: rgba(255,255,255,0.3); }
        .room-icon img { width: 100%; height: 100%; object-fit: cover; }

        .room-name { font-size: 2rem; font-weight: bold; text-align: center; color: white; margin-bottom: 0.5rem; }
        .room-type { text-align: center; color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-bottom: 0.5rem; }
        .room-price { text-align: center; font-size: 1.2rem; font-weight: bold; color: #81c784; margin-bottom: 0.5rem; }

        .room-status {
            text-align: center; padding: 0.5rem;
            border-radius: 5px; font-weight: 600; margin-bottom: 1rem;
        }

        .status-available { background: rgba(76,175,80,0.2); color: #81c784; border: 1px solid rgba(76,175,80,0.3); }
        .status-unavailable { background: rgba(244,67,54,0.2); color: #e57373; border: 1px solid rgba(244,67,54,0.3); }

        .action-buttons { display: flex; gap: 0.5rem; margin-bottom: 0.5rem; }

        .btn {
            flex: 1; padding: 0.75rem; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }

        .btn-view { background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; width: 100%; margin-bottom: 0.5rem; }
        .btn-view:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(59,130,246,0.4); }
        .btn-edit { background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; }
        .btn-edit:hover { transform: translateY(-2px); }
        .btn-delete { background: linear-gradient(135deg, #ef4444, #f87171); color: white; }
        .btn-delete:hover { transform: translateY(-2px); }

        .alert { padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .alert-success { background: rgba(76,175,80,0.2); border: 1px solid rgba(76,175,80,0.3); color: #81c784; }
        .alert-error { background: rgba(244,67,54,0.2); border: 1px solid rgba(244,67,54,0.3); color: #e57373; }

        .modal-overlay {
            display: none; position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
            z-index: 9999; overflow-y: auto; padding: 2rem;
            align-items: flex-start; justify-content: center;
        }

        .modal-overlay.active { display: flex; }

        .modal-container {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 2rem;
            width: 100%; max-width: 600px;
            margin: auto;
        }

        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 2rem;
        }

        .modal-header h2 { color: white; font-size: 1.5rem; display: flex; align-items: center; gap: 0.75rem; }

        .close-btn {
            background: rgba(255,255,255,0.2); border: none;
            width: 40px; height: 40px; border-radius: 50%;
            color: white; font-size: 1.2rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.3s;
        }

        .close-btn:hover { background: rgba(255,255,255,0.3); transform: rotate(90deg); }

        .form-group { margin-bottom: 1.5rem; }

        .form-group label {
            display: block; margin-bottom: 0.5rem;
            color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%; padding: 0.75rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px; color: white; font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.15);
        }

        .form-group input::placeholder { color: rgba(255,255,255,0.5); }
        .form-group select option { background: #1a1a1a; color: white; }
        .form-group input[type="file"] { padding: 0.5rem; }

        /* Wrapper input harga dengan prefix Rp */
        .price-input-wrap {
            display: flex; align-items: center;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px; overflow: hidden;
            transition: all 0.3s;
        }
        .price-input-wrap:focus-within {
            border-color: rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.15);
        }
        .price-prefix {
            padding: 0.75rem 0.75rem;
            color: rgba(255,255,255,0.6);
            font-weight: 600; font-size: 0.95rem;
            border-right: 1px solid rgba(255,255,255,0.2);
            white-space: nowrap;
        }
        .price-input-wrap input {
            border: none !important; background: transparent !important;
            border-radius: 0 !important; flex: 1;
        }
        .price-input-wrap input:focus {
            box-shadow: none !important;
        }

        .submit-btn {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none; border-radius: 10px;
            color: white; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
        }

        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,0.5); }

        .image-preview-wrap { margin-top: 1rem; text-align: center; display: none; }
        .image-preview-wrap img { max-width: 100%; max-height: 200px; border-radius: 10px; object-fit: cover; }

        .current-image-wrap {
            margin-bottom: 0.75rem;
            display: flex; align-items: center; gap: 10px;
        }
        .current-image-wrap img {
            width: 60px; height: 60px; border-radius: 8px; object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .current-image-wrap span { font-size: 0.8rem; color: rgba(255,255,255,0.6); }

        .loading, .empty-state {
            text-align: center; padding: 3rem;
            color: rgba(255,255,255,0.6); font-size: 1.1rem;
        }
        .loading i, .empty-state i { font-size: 3rem; margin-bottom: 1rem; display: block; }

        .confirm-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 99999;
        }
        .confirm-overlay.show { display: flex; }

        .confirm-modal {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(30px);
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
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 2rem;
        }
        .confirm-icon-delete { background: rgba(239,68,68,0.2); border: 2px solid rgba(239,68,68,0.4); color: #e57373; }
        .confirm-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.8rem; color: white; }
        .confirm-message { color: rgba(255,255,255,0.7); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem; }
        .confirm-buttons { display: flex; gap: 1rem; }

        .confirm-btn {
            flex: 1; padding: 0.9rem; border-radius: 12px;
            font-weight: 600; font-size: 0.95rem;
            cursor: pointer; transition: all 0.3s; border: none;
        }
        .confirm-btn-cancel {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); color: white;
        }
        .confirm-btn-cancel:hover { background: rgba(255,255,255,0.2); }
        .confirm-btn-delete {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: white; box-shadow: 0 4px 15px rgba(239,68,68,0.3);
        }
        .confirm-btn-delete:hover { transform: translateY(-2px); }

        body.modal-open { overflow: hidden; }

        @media (max-width: 768px) {
            .rooms-grid { grid-template-columns: 1fr; }
        }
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
                <a href="{{ route('admin.walkin') }}" class="menu-item">
                    <i class="fas fa-walking menu-icon"></i>
                    <span class="menu-label">Walk-in</span>
                </a>
                <a href="{{ route('admin.ruangan') }}" class="menu-item active">
                    <i class="fas fa-door-open menu-icon"></i>
                    <span class="menu-label">Kelola Ruangan</span>
                </a>
                <a href="{{ route('admin.histori-booking') }}" class="menu-item">
                    <i class="fas fa-clipboard-list menu-icon"></i>
                    <span class="menu-label">Histori Booking</span>
                </a>
                <a href="{{ route('admin.kelola-informasi') }}" class="menu-item">
                    <i class="fas fa-edit menu-icon"></i>
                    <span class="menu-label">Kelola Informasi</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('admin.logout') }}" class="btn-logout"
                   onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1 class="header-title">Kelola Ruangan</h1>
                <button class="add-btn" onclick="openTambahModal()">
                    <i class="fas fa-plus"></i> Tambah Ruangan
                </button>
            </header>

            <div class="content-area">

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

                @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin-left:1.5rem; margin-top:0.5rem;">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="rooms-grid">
                    @forelse($rooms as $room)
                    <div class="room-card">
                        <div class="room-icon">
                            @if($room->image)
                                <img src="{{ asset('storage/rooms/' . $room->image) }}" alt="{{ $room->name }}">
                            @else
                                <i class="fas fa-door-open"></i>
                            @endif
                        </div>
                        <div class="room-name">{{ $room->name }}</div>
                        <div class="room-type">Tipe: {{ $room->typeRoom->name ?? 'N/A' }}</div>
                        <div class="room-price">Rp {{ number_format($room->price, 0, ',', '.') }} / jam</div>
                        <div class="room-status {{ $room->status == 'available' ? 'status-available' : 'status-unavailable' }}">
                            {{ $room->status }}
                        </div>

                        <button class="btn btn-view" onclick="lihatJadwal({{ $room->id }})">
                            <i class="fas fa-eye"></i> Lihat Pesanan
                        </button>

                        <div class="action-buttons">
                            <button class="btn btn-edit"
                                onclick="openEditModal(
                                    {{ $room->id }},
                                    '{{ addslashes($room->name) }}',
                                    {{ $room->type_room_id }},
                                    {{ $room->price }},
                                    '{{ $room->status }}',
                                    '{{ $room->image ?? '' }}'
                                )">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-delete"
                                onclick="showDeleteConfirm({{ $room->id }}, '{{ addslashes($room->name) }}')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>

                        <form id="deleteForm{{ $room->id }}"
                              action="{{ route('admin.ruangan.delete', $room->id) }}"
                              method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                    @empty
                    <div class="empty-state" style="grid-column:1/-1;">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada ruangan. Klik "Tambah Ruangan" untuk menambah!</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </main>
    </div>

    <!-- ==================== MODAL TAMBAH RUANGAN ==================== -->
    <div class="modal-overlay" id="modalTambah">
        <div class="modal-container">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle"></i> Tambah Ruangan Baru</h2>
                <button class="close-btn" onclick="closeTambahModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.ruangan.store') }}" method="POST" enctype="multipart/form-data"
                  onsubmit="stripDots('priceTambahDisplay', 'priceTambah')">
                @csrf

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Foto Ruangan</label>
                    <input type="file" name="image" accept="image/*"
                           onchange="previewImage(event, 'previewTambah', 'previewWrapTambah')">
                    <div class="image-preview-wrap" id="previewWrapTambah">
                        <img id="previewTambah" src="" alt="Preview">
                    </div>
                    <small style="color:rgba(255,255,255,0.5);display:block;margin-top:0.5rem;">Format: JPG, PNG (Max: 2MB)</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Tipe Ruangan</label>
                    <select name="type_room_id" required>
                        <option value="">Pilih Tipe Ruangan</option>
                        @foreach($typeRooms ?? [] as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-door-open"></i> Nama Ruangan</label>
                    <input type="text" name="name" placeholder="Contoh: A, B, C, dll" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill"></i> Harga per Jam</label>
                    <div class="price-input-wrap">
                        <span class="price-prefix">Rp</span>
                        {{-- Input tampilan dengan titik ribuan --}}
                        <input type="text" id="priceTambahDisplay"
                               placeholder="Contoh: 25.000"
                               oninput="formatHarga(this)"
                               autocomplete="off">
                        {{-- Input hidden yang dikirim ke server (tanpa titik) --}}
                        <input type="hidden" name="price" id="priceTambah">
                    </div>
                    <small style="color:rgba(255,255,255,0.5);display:block;margin-top:0.4rem;">Ketik angka saja, titik ribuan otomatis.</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-toggle-on"></i> Status</label>
                    <select name="status" required>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> Simpan Ruangan
                </button>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL EDIT RUANGAN ==================== -->
    <div class="modal-overlay" id="modalEdit">
        <div class="modal-container">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Ruangan</h2>
                <button class="close-btn" onclick="closeEditModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="formEdit" action="" method="POST" enctype="multipart/form-data"
                  onsubmit="stripDots('priceEditDisplay', 'priceEdit')">
                @csrf

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Foto Ruangan</label>
                    <div class="current-image-wrap" id="currentImageWrap" style="display:none;">
                        <img id="currentImage" src="" alt="Foto saat ini">
                        <span>Foto saat ini — upload baru untuk mengganti</span>
                    </div>
                    <input type="file" name="image" id="imageEdit" accept="image/*"
                           onchange="previewImage(event, 'previewEdit', 'previewWrapEdit')">
                    <div class="image-preview-wrap" id="previewWrapEdit">
                        <img id="previewEdit" src="" alt="Preview">
                    </div>
                    <small style="color:rgba(255,255,255,0.5);display:block;margin-top:0.5rem;">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Tipe Ruangan</label>
                    <select name="type_room_id" id="editTypeRoom" required>
                        <option value="">Pilih Tipe Ruangan</option>
                        @foreach($typeRooms ?? [] as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-door-open"></i> Nama Ruangan</label>
                    <input type="text" name="name" id="editName" placeholder="Contoh: A, B, C, dll" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill"></i> Harga per Jam</label>
                    <div class="price-input-wrap">
                        <span class="price-prefix">Rp</span>
                        {{-- Input tampilan dengan titik ribuan --}}
                        <input type="text" id="priceEditDisplay"
                               placeholder="Contoh: 25.000"
                               oninput="formatHarga(this)"
                               autocomplete="off">
                        {{-- Input hidden yang dikirim ke server (tanpa titik) --}}
                        <input type="hidden" name="price" id="priceEdit">
                    </div>
                    <small style="color:rgba(255,255,255,0.5);display:block;margin-top:0.4rem;">Ketik angka saja, titik ribuan otomatis.</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-toggle-on"></i> Status</label>
                    <select name="status" id="editStatus" required>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn" style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL LIHAT JADWAL ==================== -->
    <div class="modal-overlay" id="modalJadwal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-calendar-alt"></i> Jadwal Booking</h2>
                <button class="close-btn" onclick="closeJadwalModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="jadwalContent">
                <div class="loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Memuat data...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== CONFIRM DELETE MODAL ==================== -->
    <div class="confirm-overlay" id="deleteOverlay">
        <div class="confirm-modal">
            <div class="confirm-icon confirm-icon-delete">
                <i class="fas fa-trash"></i>
            </div>
            <div class="confirm-title">Hapus Ruangan?</div>
            <div class="confirm-message" id="deleteMessage">Apakah kamu yakin ingin menghapus ruangan ini?</div>
            <div class="confirm-buttons">
                <button class="confirm-btn confirm-btn-cancel" onclick="closeDeleteConfirm()">Batal</button>
                <button class="confirm-btn confirm-btn-delete" onclick="submitDelete()">
                    <i class="fas fa-trash" style="margin-right:6px;"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        // ─── FORMAT HARGA ───
        // Tampilkan dengan titik ribuan di input display
        function formatHarga(input) {
            let raw = input.value.replace(/\D/g, ''); // hanya angka
            input.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // tambah titik
        }

        // Sebelum submit: salin nilai tanpa titik ke hidden input
        function stripDots(displayId, hiddenId) {
            const display = document.getElementById(displayId);
            const hidden  = document.getElementById(hiddenId);
            hidden.value  = display.value.replace(/\./g, '');
        }

        // ─── DELETE ───
        let deleteRoomId = null;

        function showDeleteConfirm(roomId, roomName) {
            deleteRoomId = roomId;
            document.getElementById('deleteMessage').textContent =
                `Apakah kamu yakin ingin menghapus ruangan "${roomName}"? Tindakan ini tidak bisa dibatalkan.`;
            document.getElementById('deleteOverlay').classList.add('show');
        }

        function closeDeleteConfirm() {
            document.getElementById('deleteOverlay').classList.remove('show');
            deleteRoomId = null;
        }

        function submitDelete() {
            if (deleteRoomId) document.getElementById('deleteForm' + deleteRoomId).submit();
        }

        document.getElementById('deleteOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteConfirm();
        });

        // ─── TAMBAH ───
        function openTambahModal() {
            // Reset form
            document.getElementById('priceTambahDisplay').value = '';
            document.getElementById('priceTambah').value = '';
            document.getElementById('modalTambah').classList.add('active');
            document.body.classList.add('modal-open');
        }

        function closeTambahModal() {
            document.getElementById('modalTambah').classList.remove('active');
            document.body.classList.remove('modal-open');
        }

        // ─── EDIT ───
        function openEditModal(id, name, typeRoomId, price, status, image) {
            document.getElementById('formEdit').action = `/admin/ruangan/update/${id}`;

            document.getElementById('editName').value   = name;
            document.getElementById('editStatus').value = status;
            document.getElementById('editTypeRoom').value = typeRoomId;

            // Format harga dengan titik ribuan untuk display
            const priceFormatted = price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            document.getElementById('priceEditDisplay').value = priceFormatted;
            document.getElementById('priceEdit').value = price;

            // Foto saat ini
            const currentWrap = document.getElementById('currentImageWrap');
            const currentImg  = document.getElementById('currentImage');
            if (image) {
                currentImg.src = `/storage/rooms/${image}`;
                currentWrap.style.display = 'flex';
            } else {
                currentWrap.style.display = 'none';
            }

            document.getElementById('previewWrapEdit').style.display = 'none';
            document.getElementById('imageEdit').value = '';

            document.getElementById('modalEdit').classList.add('active');
            document.body.classList.add('modal-open');
        }

        function closeEditModal() {
            document.getElementById('modalEdit').classList.remove('active');
            document.body.classList.remove('modal-open');
        }

        // ─── JADWAL ───
        function lihatJadwal(roomId) {
            const modal   = document.getElementById('modalJadwal');
            const content = document.getElementById('jadwalContent');
            modal.classList.add('active');
            document.body.classList.add('modal-open');
            content.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i><p>Memuat data...</p></div>';

            fetch(`/admin/ruangan/jadwal/${roomId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('modalTitle').innerHTML =
                            `<i class="fas fa-calendar-alt"></i> ${data.room.name} - ${data.room.type_room?.name ?? ''}`;

                        if (data.bookings.length === 0) {
                            content.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>Belum ada booking hari ini</p></div>';
                        } else {
                            let html = '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem;">';
                            data.bookings.forEach(b => {
                                html += `
                                    <div style="background:rgba(255,255,255,0.1);padding:1.2rem;border-radius:12px;border:1px solid rgba(255,255,255,0.2);">
                                        <div style="margin-bottom:0.6rem;"><i class="fas fa-user" style="color:#a78bfa;margin-right:0.5rem;"></i><strong>Nama:</strong> ${b.customer_name}</div>
                                        <div style="margin-bottom:0.6rem;"><i class="fas fa-phone" style="color:#f472b6;margin-right:0.5rem;"></i><strong>Telp:</strong> ${b.customer_phone}</div>
                                        <div style="margin-bottom:0.6rem;"><i class="fas fa-calendar" style="color:#34d399;margin-right:0.5rem;"></i><strong>Tanggal:</strong> ${b.date}</div>
                                        <div style="background:linear-gradient(135deg,#667eea,#764ba2);color:white;padding:0.6rem;border-radius:8px;text-align:center;font-weight:bold;">
                                            <i class="fas fa-clock" style="margin-right:0.4rem;"></i>${b.time}
                                        </div>
                                    </div>`;
                            });
                            html += '</div>';
                            content.innerHTML = html;
                        }
                    }
                })
                .catch(() => {
                    content.innerHTML = '<div class="empty-state" style="color:#e57373;"><i class="fas fa-exclamation-triangle"></i><p>Gagal memuat data!</p></div>';
                });
        }

        function closeJadwalModal() {
            document.getElementById('modalJadwal').classList.remove('active');
            document.body.classList.remove('modal-open');
        }

        // ─── PREVIEW GAMBAR ───
        function previewImage(event, previewId, wrapId) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                    document.getElementById(wrapId).style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                document.getElementById(wrapId).style.display = 'none';
            }
        }

        // ─── ESC CLOSE ───
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTambahModal();
                closeEditModal();
                closeJadwalModal();
                closeDeleteConfirm();
            }
        });
    </script>
</body>
</html>