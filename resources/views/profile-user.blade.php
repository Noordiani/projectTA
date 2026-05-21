<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>W ARENA - Profil User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #7c3aed;
            min-height: 100vh;
            color: #1f2937;
        }

        .main-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Profile Header - White Card */
        .profile-header {
            text-align: center;
            background: white;
            border-radius: 20px;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .back-button {
            position: absolute;
            top: 1.5rem;
            left: 2rem;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
        }

        .profile-avatar-large {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            font-weight: bold;
            margin: 0 auto 1.5rem;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 5px solid #f3f4f6;
            overflow: hidden;
            color: white;
            box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);
        }

        .profile-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar-large:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 32px rgba(124, 58, 237, 0.4);
        }

        .camera-overlay {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .profile-avatar-large:hover .camera-overlay {
            transform: scale(1.1);
            background: #f3f4f6;
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .profile-email {
            color: #6b7280;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Menu Container - White Card */
        .menu-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.1);
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem 2rem;
            background: white;
            border-bottom: 2px solid #f3f4f6;
            text-decoration: none;
            color: #1f2937;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item:hover {
            background: #f9fafb;
            transform: translateX(10px);
            padding-left: 2.5rem;
        }

        .menu-item.logout:hover {
            background: #fee2e2;
            color: #ef4444;
        }

        .menu-icon {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .menu-text {
            flex: 1;
        }

        .menu-arrow {
            font-size: 1.2rem;
            color: #9ca3af;
            transition: all 0.3s ease;
        }

        .menu-item:hover .menu-arrow {
            color: #7c3aed;
            transform: translateX(5px);
        }

        .menu-item.logout:hover .menu-arrow {
            color: #ef4444;
        }

        /* MODAL UPLOAD */
        .upload-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .upload-modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            color: #1f2937;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #9ca3af;
            transition: all 0.3s ease;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .modal-close:hover {
            background: #f3f4f6;
            color: #1f2937;
        }

        .upload-area {
            border: 3px dashed #7c3aed;
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            background: #f9fafb;
        }

        .upload-area:hover {
            background: #f3f4f6;
            border-color: #6d28d9;
        }

        .upload-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .upload-area p {
            color: #6b7280;
            margin: 0.5rem 0;
        }

        .upload-area strong {
            color: #1f2937;
            font-size: 1.1rem;
        }

        .preview-container {
            display: none;
            margin-bottom: 1rem;
        }

        .preview-container.show {
            display: block;
        }

        .preview-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
            display: block;
            border: 4px solid #7c3aed;
            box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
        }

        .modal-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #6b7280;
        }

        .btn-cancel:hover {
            background: #e5e7eb;
        }

        .btn-upload {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
        }

        .btn-upload:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-upload:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(124, 58, 237, 0.5);
        }

        /* Alert Notifications */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: white;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .alert-success {
            background: linear-gradient(135deg, #34d399, #10b981);
        }

        .alert-error {
            background: linear-gradient(135deg, #f87171, #ef4444);
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }
            
            .profile-header {
                padding: 2rem 1rem;
            }
            
            .profile-name {
                font-size: 1.6rem;
            }

            .profile-avatar-large {
                width: 120px;
                height: 120px;
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="profile-header">
            <a href="/dashboard" class="back-button">←</a>
            
            <div class="profile-avatar-large" onclick="openUploadModal()">
                @if(isset($user->profile_photo) && $user->profile_photo)
                    <img src="{{ asset('storage/profile_photos/' . $user->profile_photo) }}" alt="Profile Photo">
                @else
                    {{ strtoupper(substr($userName, 0, 1)) }}
                @endif
                <div class="camera-overlay">📷</div>
            </div>
            
            <h2 class="profile-name">{{ $userName }}</h2>
            <p class="profile-email">{{ $userEmail }}</p>
        </div>

        <div class="menu-container">
            <a href="/kategori-pesanan" class="menu-item">
                <div class="menu-icon">📋</div>
                <div class="menu-text">Dashboard</div>
                <div class="menu-arrow">→</div>
            </a>
            
            <a href="/pesanan" class="menu-item">
                <div class="menu-icon">📝</div>
                <div class="menu-text">Pesanan</div>
                <div class="menu-arrow">→</div>
            </a>
            
            <a href="#" onclick="logout()" class="menu-item logout">
                <div class="menu-icon">🚪</div>
                <div class="menu-text">Logout</div>
                <div class="menu-arrow">→</div>
            </a>
        </div>
    </div>

    <!-- MODAL UPLOAD -->
    <div class="upload-modal" id="uploadModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Upload Foto Profil</h3>
                <button class="modal-close" onclick="closeUploadModal()">&times;</button>
            </div>

            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                <div class="upload-icon">📷</div>
                <p><strong>Klik untuk upload foto</strong></p>
                <p style="font-size: 0.85rem;">JPG, PNG, max 2MB</p>
                <input type="file" id="fileInput" accept="image/*" style="display: none;" onchange="previewImage(this)">
            </div>

            <div class="preview-container" id="previewContainer">
                <img id="previewImg" class="preview-image" src="" alt="Preview">
            </div>

            <div class="modal-buttons">
                <button class="modal-btn btn-cancel" onclick="closeUploadModal()">Batal</button>
                <button class="modal-btn btn-upload" id="uploadBtn" onclick="uploadPhoto()" disabled>Upload</button>
            </div>
        </div>
    </div>

    <script>
        let selectedFile = null;

        function openUploadModal() {
            document.getElementById('uploadModal').classList.add('show');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('show');
            document.getElementById('fileInput').value = '';
            document.getElementById('previewContainer').classList.remove('show');
            document.getElementById('uploadBtn').disabled = true;
            selectedFile = null;
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validasi ukuran (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('Ukuran foto maksimal 2MB!', 'error');
                    return;
                }

                // Validasi tipe file
                if (!file.type.match('image.*')) {
                    showAlert('File harus berupa gambar!', 'error');
                    return;
                }

                selectedFile = file;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('previewContainer').classList.add('show');
                    document.getElementById('uploadBtn').disabled = false;
                };
                reader.readAsDataURL(file);
            }
        }

        async function uploadPhoto() {
            if (!selectedFile) return;

            const uploadBtn = document.getElementById('uploadBtn');
            uploadBtn.disabled = true;
            uploadBtn.textContent = 'Uploading...';

            const formData = new FormData();
            formData.append('profile_photo', selectedFile);

            try {
                const response = await fetch('/profile/upload-photo', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('Foto profil berhasil diupdate!', 'success');
                    closeUploadModal();
                    
                    // Reload halaman setelah 1 detik
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert(result.message || 'Gagal upload foto', 'error');
                    uploadBtn.disabled = false;
                    uploadBtn.textContent = 'Upload';
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan saat upload', 'error');
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Upload';
            }
        }

        function showAlert(message, type) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            document.body.appendChild(alert);

            setTimeout(() => {
                alert.remove();
            }, 3000);
        }

        function logout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                window.location.href = '/logout';
            }
        }

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeUploadModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('uploadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUploadModal();
            }
        });
    </script>
</body>
</html>