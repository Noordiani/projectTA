<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W ARENA - Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 380px;
            padding: 1.5rem;
            position: relative;
            border: 1px solid #e5e7eb;
        }

        /* Logo W ARENA */
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo img {
            width: 120px; /* Diperbesar seperti login */
            height: 120px;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        .logo h1 {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 0.8rem;
        }

        .form-group label {
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: #374151;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 0.6rem 0.9rem;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            font-size: 0.9rem;
            background: #fafafa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .register-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        .already-have-account {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }

        .already-have-account a {
            color: #667eea;
            text-decoration: none;
        }

        .already-have-account a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 1rem;
            }

            .logo h1 {
                font-size: 1.2rem;
            }

            .register-btn {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo dan judul di tengah -->
        <div class="logo">
            <img src="{{ asset('images/logoWArena.png') }}" alt="W ARENA Logo">
            <h1>W ARENA</h1>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="name">Nama</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Masukkan nama Anda"
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Masukkan email Anda"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password Anda"
                    required
                >
                @error('password')
                    <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    placeholder="Konfirmasi password Anda"
                    required
                >
                @error('password_confirmation')
                    <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="register-btn">Register</button>
        </form>

        <div class="already-have-account">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</body>
</html>