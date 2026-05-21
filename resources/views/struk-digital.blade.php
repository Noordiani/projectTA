<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Struk Digital</title>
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
            background: #0a0a0a;
            min-height: 100vh;
            color: #ffffff;
            overflow-x: hidden;
            padding: 2rem;
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .btn-download {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-share {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
            box-shadow: 0 4px 16px rgba(76, 175, 80, 0.3);
        }

        .btn-share:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.5);
        }

        /* Struk Container */
        .struk-container {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            color: #333;
        }

        /* Header */
        .struk-header {
            text-align: center;
            padding-bottom: 2rem;
            border-bottom: 2px dashed #ddd;
            margin-bottom: 2rem;
        }

        .logo-section {
            margin-bottom: 1.5rem;
        }

        .logo-text {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .logo-subtitle {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.3rem;
        }

        .struk-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .booking-code {
            font-size: 1.2rem;
            font-weight: 600;
            color: #667eea;
            font-family: 'Courier New', monospace;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.5rem;
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 1rem;
        }

        /* Info Section */
        .info-section {
            margin-bottom: 2rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .info-value {
            font-size: 1rem;
            color: #333;
            font-weight: 600;
            text-align: right;
        }

        .room-name {
            font-size: 1.5rem;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Total Section */
        .total-section {
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            padding: 1.5rem;
            border-radius: 16px;
            margin: 2rem 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .total-value {
            font-size: 2rem;
            font-weight: 800;
            color: #667eea;
        }

        /* QR Code Section */
        .qr-section {
            text-align: center;
            padding: 2rem 0;
            border-top: 2px dashed #ddd;
            margin-top: 2rem;
        }

        .qr-code {
            width: 150px;
            height: 150px;
            margin: 0 auto 1rem;
            background: white;
            border: 3px solid #667eea;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .qr-text {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .qr-code-value {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            color: #333;
            font-weight: 600;
        }

        /* Footer */
        .struk-footer {
            text-align: center;
            padding-top: 2rem;
            border-top: 2px dashed #ddd;
            margin-top: 2rem;
        }

        .footer-text {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.6;
        }

        .footer-contact {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #333;
            font-weight: 600;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }
            .bg-animation {
                display: none;
            }
            .action-buttons {
                display: none;
            }
            .struk-container {
                box-shadow: none;
                padding: 2rem;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            .struk-container {
                padding: 2rem 1.5rem;
            }
            .action-buttons {
                flex-direction: column;
            }
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <div class="container">
        <div class="action-buttons">
            <a href="{{ route('pesanan.user') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <button class="btn btn-download" onclick="downloadStruk()">
                <i class="fas fa-download"></i>
                Download Struk
            </button>
        </div>

        <div class="struk-container" id="strukContent">
            <!-- Header -->
            <div class="struk-header">
                <div class="logo-section">
                    <div class="logo-text">W ARENA</div>
                    <div class="logo-subtitle">Premium Room Management System</div>
                </div>
                <h2 class="struk-title">BUKTI PEMBAYARAN</h2>
                <div class="booking-code">{{ $bookingCode }}</div>
                <div class="status-badge">
                    <i class="fas fa-check-circle"></i>
                    {{ $statusText }}
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label">Tanggal Booking</span>
                    <span class="info-value">{{ $tanggalBooking }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Waktu</span>
                    <span class="info-value">{{ $waktuMulai }} - {{ $waktuSelesai }} WIB</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ruangan</span>
                    <span class="room-name">
                        @if($booking->room_type === 'VVIP')
                            <i class="fas fa-crown" style="color: #ffd700;"></i>
                        @else
                            <i class="fas fa-gamepad" style="color: #667eea;"></i>
                        @endif
                        {{ $booking->room_name }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Pemesan</span>
                    <span class="info-value">{{ $booking->customer_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $booking->user_email ?? $userEmail }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Durasi</span>
                    <span class="info-value">{{ $durasi }} Jam</span>
                </div>
            </div>

            <!-- Total Section -->
            <div class="total-section">
                <div class="total-row">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="struk-footer">
                <p class="footer-text">
                    Terima kasih telah menggunakan layanan W ARENA.<br>
                    Simpan struk ini sebagai bukti pembayaran yang sah.
                </p>
                <div class="footer-contact">
                    <i class="fas fa-phone"></i> +62 812 3456 7890 | 
                    <i class="fas fa-envelope"></i> info@warena.com
                </div>
                <p class="footer-text" style="margin-top: 1rem; font-size: 0.75rem;">
                    Dicetak pada: {{ date('d F Y H:i:s') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Library untuk screenshot -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <script>
        function downloadStruk() {
            const strukContent = document.getElementById('strukContent');
            const bookingCode = '{{ str_replace("#", "", $bookingCode) }}';
            
            // Show loading
            const downloadBtn = document.querySelector('.btn-download');
            const originalText = downloadBtn.innerHTML;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengunduh...';
            downloadBtn.disabled = true;
            
            // Generate screenshot
            html2canvas(strukContent, {
                scale: 2, // Quality tinggi
                backgroundColor: '#ffffff',
                logging: false
            }).then(canvas => {
                // Convert canvas to image
                const link = document.createElement('a');
                link.download = `Struk-${bookingCode}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                // Restore button
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
                
                // Success notification
                alert('Struk berhasil didownload ke folder Downloads!');
            }).catch(error => {
                console.error('Error downloading struk:', error);
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
                alert('Gagal mendownload struk. Silakan coba lagi.');
            });
        }

        function shareStruk() {
            // Web Share API
            if (navigator.share) {
                navigator.share({
                    title: 'Struk W ARENA - {{ $bookingCode }}',
                    text: 'Bukti pembayaran booking ruangan W ARENA',
                    url: window.location.href
                }).then(() => {
                    console.log('Berhasil dibagikan');
                }).catch((error) => {
                    console.log('Error sharing:', error);
                });
            } else {
                // Fallback: Copy link
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    alert('Link struk berhasil dicopy!');
                });
            }
        }

        // Print-friendly
        window.addEventListener('beforeprint', function() {
            document.body.style.background = 'white';
        });

        window.addEventListener('afterprint', function() {
            document.body.style.background = '';
        });
    </script>
</body>
</html>