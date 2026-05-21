<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Kelola Informasi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; padding: 20px; color: #333;
        }

        .wrapper { max-width: 1100px; margin: 0 auto; }
        .page-header { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }

        .back-btn {
            background: rgba(255,255,255,0.25); border: none; color: white;
            width: 44px; height: 44px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none; transition: background .3s;
        }
        .back-btn:hover { background: rgba(255,255,255,0.4); }

        .page-title    { color: white; font-size: 1.7rem; font-weight: 700; }
        .page-subtitle { color: rgba(255,255,255,.75); font-size: .9rem; }

        .main-container {
            display: grid; grid-template-columns: 240px 1fr;
            background: white; border-radius: 20px; overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,.2); min-height: 600px;
        }

        .sidebar { background: #f8f9fa; border-right: 1.5px solid #eee; padding: 20px 0; }
        .tab-menu { display: flex; flex-direction: column; gap: 4px; }

        .tab-btn {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 22px; border: none; background: none;
            text-align: left; font-family: inherit; font-size: 0.92rem;
            font-weight: 600; color: #666; cursor: pointer;
            transition: all 0.3s; border-left: 4px solid transparent;
        }
        .tab-btn i { font-size: 1rem; width: 18px; }
        .tab-btn.active { background: #f0e6ff; color: #764ba2; border-left-color: #764ba2; }
        .tab-btn:hover:not(.active) { background: #fdfbff; color: #764ba2; }
        .tab-btn.tab-foto.active { background: #fff3e0; color: #e65100; border-left-color: #e65100; }
        .tab-btn.tab-foto:hover:not(.active) { background: #fff8f0; color: #e65100; }

        .content-area { padding: 32px; overflow-y: auto; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; animation: fadeIn 0.3s; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .section-label {
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: #764ba2; margin-bottom: 20px;
            padding-bottom: 8px; border-bottom: 2px solid #f0e6ff; display: block;
        }

        .section-label-foto {
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: #e65100; margin-bottom: 20px;
            padding-bottom: 8px; border-bottom: 2px solid #fff3e0; display: block;
        }

        .preview-badge {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.06em; padding: 3px 10px; border-radius: 20px;
            margin-left: 10px; vertical-align: middle;
        }
        .badge-dashboard { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .badge-inner     { background: #cce5ff; color: #004085; border: 1px solid #004085; }

        .alert-success {
            background: #d4edda; color: #155724; border: 1px solid #c3e6cb;
            padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;
            display: flex; align-items: center; gap: 8px;
        }
        .alert-error {
            background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;
            padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;
        }

        .field-group-divider { border: none; border-top: 1.5px dashed #e0e0e0; margin: 24px 0 20px; }

        .field-group-title {
            font-size: 0.78rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; color: #999; margin-bottom: 14px;
            display: flex; align-items: center; gap: 8px;
        }
        .field-group-title::after { content: ''; flex: 1; height: 1px; background: #eee; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: .875rem; font-weight: 600; color: #444; margin-bottom: 8px; }

        .form-group input,
        .form-group textarea {
            width: 100%; padding: 12px 15px;
            border: 1.5px solid #e2e8f0; border-radius: 12px;
            font-size: .95rem; font-family: inherit; background: #fafafa; transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #764ba2; background: white;
            box-shadow: 0 0 0 4px rgba(118,75,162,0.1); outline: none;
        }
        .form-group small { color: #888; font-size: 0.75rem; display: block; margin-top: 5px; }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; padding: 13px 28px; border-radius: 12px;
            font-weight: 700; cursor: pointer; box-shadow: 0 4px 15px rgba(118,75,162,0.3);
            transition: transform 0.2s; font-size: 0.92rem;
        }
        .btn-save:hover { transform: translateY(-2px); }

        /* ─── GALERI FOTO ─── */
        .foto-info-box {
            background: #fff8f0; border: 1px solid #ffcc80; border-radius: 12px;
            padding: 13px 16px; margin-bottom: 22px; font-size: 0.84rem; color: #6d4c00;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .foto-info-box i { margin-top: 2px; color: #e65100; flex-shrink: 0; }

        .foto-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 18px; margin-bottom: 24px;
        }

        .foto-card {
            border: 2px dashed #e0e0e0; border-radius: 14px;
            overflow: hidden; transition: border-color 0.3s; background: #fafafa;
        }
        .foto-card:hover { border-color: #e65100; }

        .foto-preview-wrap {
            position: relative; width: 100%; padding-top: 65%;
            background: #f0f0f0; overflow: hidden;
        }
        .foto-preview-wrap img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
        }
        .foto-placeholder {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 6px; color: #bbb;
        }
        .foto-placeholder i    { font-size: 1.8rem; }
        .foto-placeholder span { font-size: 0.72rem; }

        .foto-card-body { padding: 12px; }

        .foto-slot-label {
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; color: #e65100; margin-bottom: 8px;
        }

        .foto-actions { display: flex; gap: 7px; }

        .btn-upload-foto {
            flex: 1; background: #e65100; color: white; border: none;
            padding: 9px 0; border-radius: 8px; font-size: 0.8rem; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 5px;
        }
        .btn-upload-foto:hover { background: #bf360c; }

        .btn-delete-foto {
            background: #fff; color: #c62828; border: 1.5px solid #ef9a9a;
            padding: 9px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-delete-foto:hover { background: #ffebee; border-color: #c62828; }

        .file-input-hidden { display: none; }

        /* Card Tambah Foto */
        .foto-card-new {
            border: 2px dashed #ffcc80; border-radius: 14px;
            background: #fffaf5; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            min-height: 200px; padding: 16px; text-align: center; gap: 6px;
        }
        .foto-card-new p { font-size: 0.8rem; color: #bbb; }

        .btn-pilih-baru {
            background: linear-gradient(135deg, #e65100, #bf360c);
            color: white; border: none; padding: 11px 20px;
            border-radius: 10px; font-size: 0.85rem; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 12px rgba(230,81,0,0.25); transition: transform 0.2s;
            margin-top: 8px;
        }
        .btn-pilih-baru:hover { transform: translateY(-2px); }

        /* ─── MODAL HAPUS FOTO ─── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(8px);
            z-index: 9999; align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }

        .modal-box {
            background: #2d2d2d; border-radius: 20px; padding: 2.5rem;
            width: 90%; max-width: 380px; text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: popIn 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .modal-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: rgba(244,67,54,0.2);
            border: 2px solid rgba(244,67,54,0.5);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.2rem; font-size: 1.8rem; color: #e57373;
        }

        .modal-title { font-size: 1.3rem; font-weight: 700; color: white; margin-bottom: 0.7rem; }
        .modal-message { color: rgba(255,255,255,0.7); font-size: 0.9rem; line-height: 1.6; margin-bottom: 1.8rem; }

        .modal-buttons { display: flex; gap: 1rem; }

        .modal-btn {
            flex: 1; padding: 0.9rem; border-radius: 12px;
            font-weight: 600; font-size: 0.95rem; cursor: pointer; border: none;
            transition: all 0.3s;
        }
        .modal-btn-cancel {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); color: white;
        }
        .modal-btn-cancel:hover { background: rgba(255,255,255,0.2); }
        .modal-btn-hapus {
            background: linear-gradient(135deg, #f44336, #e57373);
            color: white; box-shadow: 0 4px 15px rgba(244,67,54,0.4);
        }
        .modal-btn-hapus:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(244,67,54,0.5); }

        @media (max-width: 768px) {
            .main-container { grid-template-columns: 1fr; }
            .sidebar { border-right: none; border-bottom: 1.5px solid #eee; }
            .foto-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="page-header">
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="page-title">Kelola Informasi Aplikasi</h1>
            <p class="page-subtitle">Pusat pengaturan konten teks untuk landing page customer</p>
        </div>
    </div>

    <div class="main-container">
        <aside class="sidebar">
            <nav class="tab-menu">
                <button class="tab-btn" onclick="showTab('vvip', this)">
                    <i class="fas fa-crown"></i> Ruangan VVIP
                </button>
                <button class="tab-btn" onclick="showTab('regular', this)">
                    <i class="fas fa-star"></i> Ruangan Regular
                </button>
                <button class="tab-btn" onclick="showTab('about', this)">
                    <i class="fas fa-info-circle"></i> Tentang W Arena
                </button>
                <button class="tab-btn tab-foto" onclick="showTab('carousel', this)">
                    <i class="fas fa-images"></i> Galeri Foto
                </button>
            </nav>
        </aside>

        <main class="content-area">

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
                </div>
            @endif

            <!-- ==================== PANEL VVIP ==================== -->
            <div id="panel-vvip" class="tab-panel">
                <form action="{{ route('admin.update-informasi') }}" method="POST">
                    @csrf
                    <span class="section-label">Informasi Ruangan VVIP</span>

                    <div class="field-group-title">
                        <i class="fas fa-th-large" style="color:#764ba2"></i>
                        Card di Halaman Dashboard
                        <span class="preview-badge badge-dashboard">Tampil di Dashboard</span>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Card VVIP</label>
                        <textarea name="vvip_card_description" rows="3">{{ $settings['vvip_card_description'] ?? '' }}</textarea>
                        <small>Teks pendek di bawah judul VVIP pada halaman utama customer.</small>
                    </div>

                    <hr class="field-group-divider">

                    <div class="field-group-title">
                        <i class="fas fa-door-open" style="color:#764ba2"></i>
                        Halaman Dalam Ruangan VVIP
                        <span class="preview-badge badge-inner">Tampil di /ruangan-vvip</span>
                    </div>
                    <div class="form-group">
                        <label>Judul Section</label>
                        <input type="text" name="vvip_title" value="{{ $settings['vvip_title'] ?? 'Ruangan VVIP' }}">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Fasilitas</label>
                        <textarea name="vvip_description" rows="4">{{ $settings['vvip_description'] ?? '' }}</textarea>
                        <small>Teks deskripsi fasilitas di bagian bawah halaman ruangan VVIP.</small>
                    </div>
                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Perubahan VVIP</button>
                </form>
            </div>

            <!-- ==================== PANEL REGULAR ==================== -->
            <div id="panel-regular" class="tab-panel">
                <form action="{{ route('admin.update-informasi') }}" method="POST">
                    @csrf
                    <span class="section-label">Informasi Ruangan Regular</span>

                    <div class="field-group-title">
                        <i class="fas fa-th-large" style="color:#764ba2"></i>
                        Card di Halaman Dashboard
                        <span class="preview-badge badge-dashboard">Tampil di Dashboard</span>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Card Regular</label>
                        <textarea name="regular_card_description" rows="3">{{ $settings['regular_card_description'] ?? '' }}</textarea>
                        <small>Teks pendek di bawah judul Regular pada halaman utama customer.</small>
                    </div>

                    <hr class="field-group-divider">

                    <div class="field-group-title">
                        <i class="fas fa-door-open" style="color:#764ba2"></i>
                        Halaman Dalam Ruangan Regular
                        <span class="preview-badge badge-inner">Tampil di /ruangan-regular</span>
                    </div>
                    <div class="form-group">
                        <label>Judul Section</label>
                        <input type="text" name="regular_title" value="{{ $settings['regular_title'] ?? 'Ruangan Regular' }}">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Fasilitas</label>
                        <textarea name="regular_description" rows="4">{{ $settings['regular_description'] ?? '' }}</textarea>
                        <small>Teks deskripsi fasilitas di bagian bawah halaman ruangan Regular.</small>
                    </div>
                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Perubahan Regular</button>
                </form>
            </div>

            <!-- ==================== PANEL TENTANG ==================== -->
            <div id="panel-about" class="tab-panel">
                <form action="{{ route('admin.update-informasi') }}" method="POST">
                    @csrf
                    <span class="section-label">Tentang W Arena</span>

                    <div class="field-group-title">
                        <i class="fas fa-info-circle" style="color:#764ba2"></i>
                        Kotak Info di Bawah Dashboard
                        <span class="preview-badge badge-dashboard">Tampil di Dashboard</span>
                    </div>
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="about_title" value="{{ $settings['about_title'] ?? 'Informasi W Arena!!' }}">
                        <small>Judul yang muncul di kotak bagian bawah dashboard customer.</small>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="about_description" rows="6">{{ $settings['about_description'] ?? '' }}</textarea>
                        <small>Teks deskripsi yang muncul di bawah judul pada dashboard customer.</small>
                    </div>
                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Informasi Umum</button>
                </form>
            </div>

            <!-- ==================== PANEL GALERI FOTO ==================== -->
            <div id="panel-carousel" class="tab-panel">
                <span class="section-label-foto">
                    <i class="fas fa-images"></i> Galeri Foto Dashboard
                </span>

                <div class="foto-info-box">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                        Upload foto-foto W Arena yang tampil bergerak otomatis di halaman utama customer.
                        Format: <strong>JPG, PNG, WebP</strong>. Maks <strong>3 MB</strong> per foto.
                        Disarankan rasio <strong>16:9</strong> atau landscape.
                    </div>
                </div>

                @php $totalFoto = (int) \App\Models\AppInfo::get('carousel_total', 3); @endphp

                <div class="foto-grid">

                    @for($i = 1; $i <= $totalFoto; $i++)
                    @php
                        $fotoFile = \App\Models\AppInfo::get('carousel_foto_' . $i, '');
                        $fotoUrl  = $fotoFile ? asset('storage/carousel/' . $fotoFile) : '';
                    @endphp
                    <div class="foto-card">
                        <div class="foto-preview-wrap" id="preview-wrap-{{ $i }}">
                            @if($fotoFile)
                                <img src="{{ $fotoUrl }}" alt="Foto {{ $i }}" id="preview-img-{{ $i }}">
                            @else
                                <div class="foto-placeholder" id="placeholder-{{ $i }}">
                                    <i class="fas fa-image"></i>
                                    <span>Belum ada foto</span>
                                </div>
                            @endif
                        </div>

                        <div class="foto-card-body">
                            <div class="foto-slot-label">Foto {{ $i }}</div>

                            <div class="foto-actions">
                                <label class="btn-upload-foto" for="file-input-{{ $i }}">
                                    <i class="fas fa-upload"></i>
                                    {{ $fotoFile ? 'Ganti Foto' : 'Pilih Foto' }}
                                </label>

                                @if($fotoFile)
                                {{-- Tombol hapus pakai modal --}}
                                <button type="button" class="btn-delete-foto"
                                    onclick="confirmHapusFoto({{ $i }})">
                                    <i class="fas fa-trash"></i>
                                </button>

                                {{-- Form hapus tersembunyi --}}
                                <form action="{{ route('admin.delete-carousel') }}" method="POST"
                                      id="hapus-form-{{ $i }}" style="display:none">
                                    @csrf
                                    <input type="hidden" name="slot" value="{{ $i }}">
                                </form>
                                @endif
                            </div>

                            {{-- Form upload foto --}}
                            <form action="{{ route('admin.upload-carousel') }}" method="POST"
                                  enctype="multipart/form-data" id="upload-form-{{ $i }}">
                                @csrf
                                <input type="hidden" name="slot" value="{{ $i }}">
                                <input type="file" name="foto" id="file-input-{{ $i }}"
                                       class="file-input-hidden" accept="image/*"
                                       onchange="previewAndSubmit({{ $i }}, this)">
                            </form>
                        </div>
                    </div>
                    @endfor

                    {{-- Card Tambah Foto Baru --}}
                    <div class="foto-card-new">
                        <i class="fas fa-plus-circle" style="font-size:2.2rem; color:#ffcc80;"></i>
                        <p>Tambah foto baru ke galeri</p>
                        <form action="{{ route('admin.upload-carousel') }}" method="POST"
                              enctype="multipart/form-data" id="upload-form-new">
                            @csrf
                            <input type="hidden" name="slot" value="{{ $totalFoto + 1 }}">
                            <input type="hidden" name="is_new" value="1">
                            <input type="file" name="foto" id="file-input-new"
                                   class="file-input-hidden" accept="image/*"
                                   onchange="document.getElementById('upload-form-new').submit()">
                            <label for="file-input-new" class="btn-pilih-baru">
                                <i class="fas fa-upload"></i> Pilih & Upload Foto
                            </label>
                        </form>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

<!-- ==================== MODAL HAPUS FOTO ==================== -->
<div class="modal-overlay" id="modalHapusFoto">
    <div class="modal-box">
        <div class="modal-icon">
            <i class="fas fa-trash"></i>
        </div>
        <div class="modal-title">Hapus Foto?</div>
        <div class="modal-message">
            Apakah kamu yakin ingin menghapus foto ini?<br>
        </div>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="tutupModal()">Batal</button>
            <button class="modal-btn modal-btn-hapus" onclick="submitHapus()">
                <i class="fas fa-trash" style="margin-right:6px;"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let _slotHapus = null;

    function confirmHapusFoto(slot) {
        _slotHapus = slot;
        document.getElementById('modalHapusFoto').classList.add('show');
    }

    function tutupModal() {
        document.getElementById('modalHapusFoto').classList.remove('show');
        _slotHapus = null;
    }

    function submitHapus() {
        if (_slotHapus) {
            document.getElementById('hapus-form-' + _slotHapus).submit();
        }
    }

    // Tutup modal kalau klik di luar
    document.getElementById('modalHapusFoto').addEventListener('click', function(e) {
        if (e.target === this) tutupModal();
    });

    function showTab(panelId, btn) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('panel-' + panelId).classList.add('active');
        btn.classList.add('active');
    }

    function previewAndSubmit(slot, input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const wrap = document.getElementById('preview-wrap-' + slot);
            const ph   = document.getElementById('placeholder-' + slot);
            if (ph) ph.remove();
            let img = document.getElementById('preview-img-' + slot);
            if (!img) {
                img = document.createElement('img');
                img.id = 'preview-img-' + slot;
                if (wrap) wrap.appendChild(img);
            }
            img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        document.getElementById('upload-form-' + slot).submit();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const buttons   = document.querySelectorAll('.tab-btn');
        const activeTab = "{{ session('active_tab', '') }}";

        if (activeTab === 'carousel') {
            showTab('carousel', buttons[3]);
            return;
        }

        @if(session('success'))
            @php $old = session()->getOldInput(); @endphp
            @if(isset($old['vvip_title']) || isset($old['vvip_card_description']))
                showTab('vvip', buttons[0]);
            @elseif(isset($old['regular_title']) || isset($old['regular_card_description']))
                showTab('regular', buttons[1]);
            @elseif(isset($old['about_title']))
                showTab('about', buttons[2]);
            @else
                showTab('vvip', buttons[0]);
            @endif
        @else
            showTab('vvip', buttons[0]);
        @endif
    });
</script>

</body>
</html>