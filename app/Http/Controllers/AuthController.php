<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller
{

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            

            // FIX: CEK ROLE DAN SET SESSION SESUAI ROLE
           
            if ($user->roles == 'admin') {
                // Set session khusus admin
                session([
                    'admin_id' => $user->id,
                    'admin_name' => $user->name,
                    'admin_email' => $user->email,
                    'is_admin' => true
                ]);
                
                return redirect('/admin/dashboard')->with('success', 'Selamat datang Admin ' . $user->name . '!');
            } else {
                // Set session untuk customer
                session([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'user_verified' => $user->email_verified_at !== null
                ]);
                
                return redirect()->route('dashboard')->with('success', 'Login berhasil!');
            }
        }

        return redirect()->back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->withInput();
    }


    public function showRegister()
    {
        return view('register');
    }


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create new user (default role: customer)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'roles' => 'customer', // Default role customer
                'email_verified_at' => now() // Auto-verify untuk sekarang
            ]);

            // Auto login after registration
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_verified' => true
            ]);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di W ARENA.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat registrasi'])
                ->withInput();
        }
    }


    public function showForgotPassword()
    {
        return view('forgot-password');
    }

  
    public function sendResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak ditemukan dalam sistem kami'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $resetCode = sprintf('%06d', mt_rand(100000, 999999));
            $email = $request->email;
            
    
            DB::table('password_resets')->updateOrInsert(
                ['email' => $email],
                [
                    'email' => $email,
                    'token' => $resetCode,
                    'created_at' => now()
                ]
            );

           
            $this->sendResetEmail($email, $resetCode);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kode reset password telah dikirim ke email Anda'
                ]);
            }

            return redirect()->route('password.reset', ['email' => $email])
                ->with('success', 'Kode reset password telah dikirim ke email Anda');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengirim email'
                ]);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengirim email');
        }
    }


    public function showResetPassword(Request $request)
    {
        $email = $request->get('email');
        
        if (!$email) {
            return redirect()->route('password.forgot')
                ->with('error', 'Session expired. Silakan request reset password lagi.');
        }

        return view('reset-password', compact('email'));
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'reset_code' => 'required|digits:6',
            'new_password' => 'required|string|min:8|confirmed'
        ], [
            'email.exists' => 'Email tidak ditemukan',
            'reset_code.required' => 'Kode reset harus diisi',
            'reset_code.digits' => 'Kode reset harus 6 digit',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Check if reset code is valid
            $resetRecord = DB::table('password_resets')
                ->where('email', $request->email)
                ->where('token', $request->reset_code)
                ->where('created_at', '>', Carbon::now()->subMinutes(15))
                ->first();

            if (!$resetRecord) {
                return redirect()->back()
                    ->with('error', 'Kode reset tidak valid atau sudah expired')
                    ->withInput();
            }

            // Update user password
            User::where('email', $request->email)
                ->update(['password' => Hash::make($request->new_password)]);

            // Delete used reset code
            DB::table('password_resets')->where('email', $request->email)->delete();

            return redirect()->route('login')
                ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat reset password')
                ->withInput();
        }
    }

    public function showVerify()
    {
        return view('verify');
    }


    public function resendVerification(Request $request)
    {
        $email = session('user_email');
        
        if (!$email) {
            return redirect()->route('login')
                ->with('error', 'Session expired. Silakan login kembali.');
        }


        $token = base64_encode($email . '|' . now()->timestamp);
        $this->sendVerificationEmail($email, $token);

        return redirect()->back()
            ->with('success', 'Email verifikasi telah dikirim ulang');
    }

    public function verifyEmail($token)
    {
        try {
            $decoded = base64_decode($token);
            list($email, $timestamp) = explode('|', $decoded);

            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update(['email_verified_at' => now()]);
                session(['user_verified' => true]);
                
                return redirect()->route('dashboard')
                    ->with('success', 'Email berhasil diverifikasi!');
            }
        } catch (\Exception $e) {
        }

        return redirect()->route('login')
            ->with('error', 'Link verifikasi tidak valid');
    }


   public function dashboard()
{
    if (!session('user_id')) {
        return redirect()->route('login')
            ->with('error', 'Silakan login terlebih dahulu');
    }

    $userName = session('user_name', 'User');
    $userEmail = session('user_email', '');
    $userVerified = session('user_verified', false);
    $settings = \App\Models\AppInfo::pluck('value', 'key'); 

    return view('dashboard', compact('userName', 'userEmail', 'userVerified', 'settings')); 
}

    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'user_name', 'user_email', 'user_verified']);
        $request->session()->regenerate();

        return redirect()->route('login')
            ->with('success', 'Anda telah logout');
    }

    public function showUserProfile()
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = session('user_id');
        $userName = session('user_name', 'User');
        $userEmail = session('user_email', '');

        // AMBIL DATA USER DARI DATABASE (termasuk profile_photo)
        $userData = User::find($userId);
        
        $user = (object) [
            'id' => $userId,
            'name' => $userName,
            'email' => $userEmail,
            'profile_photo' => $userData->profile_photo ?? null
        ];

        try {
            // UPDATED: Query ke table order (bukan pesanan)
            $totalBookings = DB::table('order')
                ->where('user_id', $userId)
                ->count();

            $activeBookings = DB::table('order')
                ->where('user_id', $userId)
                ->whereIn('status', ['confirmed', 'pending'])
                ->where('date', '>=', now()->format('Y-m-d'))
                ->count();

        } catch (\Exception $e) {
            $totalBookings = 0;
            $activeBookings = 0;
        }

        return view('profile-user', compact('user', 'userName', 'userEmail', 'totalBookings', 'activeBookings'));
    }


    public function showKategoriPesanan()
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        return redirect()->route('dashboard')
            ->with('info', 'Pilih kategori ruangan yang Anda inginkan');
    }


    /**
     * Show user's bookings (FIXED - DATABASE REAL)
     */
    public function showMyBookings()
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = session('user_id');
        $userName = session('user_name', 'User');
        $userEmail = session('user_email', '');

        try {
            // Ambil semua order milik user ini
            $orders = DB::table('order')
                ->join('room', 'order.room_id', '=', 'room.id')
                ->leftJoin('type_room', 'room.type_room_id', '=', 'type_room.id')
                ->where('order.user_id', $userId)
                ->select(
                    'order.id',
                    'order.room_id',
                    'order.date as tanggal_booking',
                    'order.total_price',
                    'order.status',
                    'order.file as bukti_pembayaran',
                    'order.created_at',
                    'room.name as nama_ruangan',
                    'room.price as harga_per_jam',
                    'type_room.name as tipe_ruangan'
                )
                ->orderBy('order.created_at', 'desc')
                ->get();

            // Ambil jam booking untuk setiap order
            foreach ($orders as $order) {
                // Ambil semua jam yang dibooking
                $times = DB::table('order_detail')
                    ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
                    ->where('order_detail.order_id', $order->id)
                    ->pluck('time_room.time_slot')
                    ->map(function($time) {
                        return substr($time, 0, 5); // 09:00:00 -> 09:00
                    })
                    ->toArray();
                
                // Tambahkan data jam ke object order
                $order->jam_booking = $times;
                $order->durasi_jam = count($times);
                
                // Format jam untuk tampilan (09:00 - 11:00)
                if (count($times) > 0) {
                    $order->waktu_mulai = $times[0];
                    $order->waktu_selesai = $times[count($times) - 1];
                } else {
                    $order->waktu_mulai = '-';
                    $order->waktu_selesai = '-';
                }
            }

            return view('pesanan', [
                'pesanan' => $orders,
                'userName' => $userName,
                'userEmail' => $userEmail
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching bookings: ' . $e->getMessage());
            
            return view('pesanan', [
                'pesanan' => collect([]),
                'userName' => $userName,
                'userEmail' => $userEmail
            ]);
        }
    }

    /**
     * Show halaman edit pesanan (hanya status pending)
     */
    public function showEditPesanan($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
 
        $order = DB::table('order')
            ->join('room', 'order.room_id', '=', 'room.id')
            ->leftJoin('type_room', 'room.type_room_id', '=', 'type_room.id')
            ->where('order.id', $id)
            ->where('order.user_id', session('user_id'))
            ->select(
                'order.*',
                'room.name as nama_ruangan',
                'room.price as harga_per_jam',
                'type_room.name as tipe_ruangan'
            )
            ->first();
 
        if (!$order) {
            return redirect()->route('pesanan.user')->with('error', 'Pesanan tidak ditemukan.');
        }
 
        // Hanya bisa edit jika status pending
        if ($order->status !== 'pending') {
            return redirect()->route('pesanan.user')->with('error', 'Pesanan ini tidak bisa diedit karena sudah ' . $order->status . '.');
        }
 
        // Ambil semua time slot
        $timeSlots = DB::table('time_room')->orderBy('time_slot')->get();
 
        // Ambil jam yang sudah dibooking untuk ruangan ini di tanggal yang sama
        // (kecuali order ini sendiri)
        $bookedTimes = DB::table('order')
            ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
            ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
            ->where('order.room_id', $order->room_id)
            ->where('order.date', $order->date)
            ->where('order.id', '!=', $id)
            ->whereIn('order.status', ['pending', 'confirmed', 'unpaid'])
            ->pluck('time_room.time_slot')
            ->toArray();
 
        // Ambil jam yang dipesan di order ini (untuk ditampilkan sebagai sudah dipilih)
        $currentTimeSlots = DB::table('order_detail')
            ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
            ->where('order_detail.order_id', $id)
            ->pluck('time_room.time_slot')
            ->toArray();
 
        // Format jam untuk display (09:00 bukan 09:00:00)
        $currentTimes = array_map(fn($t) => substr($t, 0, 5), $currentTimeSlots);
 
        return view('edit-pesanan', compact('order', 'timeSlots', 'bookedTimes', 'currentTimeSlots', 'currentTimes'));
    }
 
    /**
     * Proses update pesanan (tanggal & jam)
     */
    public function updatePesanan(Request $request, $id)
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
 
        $order = DB::table('order')
            ->where('id', $id)
            ->where('user_id', session('user_id'))
            ->first();
 
        if (!$order) {
            return redirect()->route('pesanan.user')->with('error', 'Pesanan tidak ditemukan.');
        }
 
        // Hanya bisa update jika masih pending
        if ($order->status !== 'pending') {
            return redirect()->route('pesanan.user')->with('error', 'Pesanan ini tidak bisa diedit.');
        }
 
        $request->validate([
            'booking_date'   => 'required|date',
            'selected_times' => 'required|string',
        ]);
 
        $selectedTimes = json_decode($request->input('selected_times'), true);
 
        if (!is_array($selectedTimes) || count($selectedTimes) === 0) {
            return redirect()->back()->with('error', 'Pilih minimal 1 jam booking!');
        }
 
        // Cek ketersediaan jam di tanggal baru (kecuali order ini sendiri)
        foreach ($selectedTimes as $time) {
            $timeWithSeconds = strlen($time) === 5 ? $time . ':00' : $time;
 
            $timeRoom = DB::table('time_room')->where('time_slot', $timeWithSeconds)->first();
 
            if (!$timeRoom) {
                return redirect()->back()->with('error', "Jam {$time} tidak valid.");
            }
 
            $conflict = DB::table('order')
                ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
                ->where('order.room_id', $order->room_id)
                ->where('order.date', $request->booking_date)
                ->where('order.id', '!=', $id)
                ->where('order_detail.time_room_id', $timeRoom->id)
                ->whereIn('order.status', ['pending', 'confirmed', 'unpaid'])
                ->exists();
 
            if ($conflict) {
                return redirect()->back()->with('error', "Jam {$time} sudah dibooking orang lain di tanggal tersebut. Silakan pilih jam lain.");
            }
        }
 
        // Hitung total harga baru
        $pricePerHour = DB::table('room')->where('id', $order->room_id)->value('price');
        $totalPrice   = $pricePerHour * count($selectedTimes);
 
        DB::beginTransaction();
 
        try {
            // Update tanggal & total harga di tabel order
            DB::table('order')->where('id', $id)->update([
                'date'        => $request->booking_date,
                'total_price' => $totalPrice,
                'updated_at'  => now(),
            ]);
 
            // Hapus order_detail lama
            DB::table('order_detail')->where('order_id', $id)->delete();
 
            // Insert order_detail baru
            foreach ($selectedTimes as $time) {
                $timeWithSeconds = strlen($time) === 5 ? $time . ':00' : $time;
                $timeRoom = DB::table('time_room')->where('time_slot', $timeWithSeconds)->first();
 
                DB::table('order_detail')->insert([
                    'order_id'    => $id,
                    'time_room_id' => $timeRoom->id,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
 
            DB::commit();
 
            return redirect()->route('pesanan.user')->with('success', 'Pesanan berhasil diperbarui!');
 
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update pesanan error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    /**
     * Show struk digital (UPDATED - DATABASE REAL)
     */
    public function showStruk($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $userName = session('user_name', 'Guest');
        $userEmail = session('user_email', '');
        
        try {
            // AMBIL DATA BOOKING DARI DATABASE
            $booking = DB::table('order')
                ->join('room', 'order.room_id', '=', 'room.id')
                ->leftJoin('type_room', 'room.type_room_id', '=', 'type_room.id')
                ->leftJoin('users', 'order.user_id', '=', 'users.id')
                ->where('order.id', $id)
                ->where('order.user_id', session('user_id'))
                ->select(
                    'order.id',
                    'order.customer_name',
                    'order.date',
                    'order.total_price',
                    'order.status',
                    'room.name as room_name',
                    'room.price as price_per_hour',
                    'type_room.name as room_type',
                    'users.email as user_email'
                )
                ->first();
            
            if (!$booking) {
                return redirect()->route('pesanan.user')->with('error', 'Struk tidak ditemukan');
            }
            
            // AMBIL JAM BOOKING dari order_detail
            $times = DB::table('order_detail')
                ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
                ->where('order_detail.order_id', $id)
                ->orderBy('time_room.time_slot')
                ->pluck('time_room.time_slot')
                ->map(function($time) {
                    return substr($time, 0, 5);
                })
                ->toArray();
            
            // GENERATE BOOKING CODE
            $bookingCode = '#WA' . date('Y') . str_pad($booking->id, 4, '0', STR_PAD_LEFT);
            
            // HITUNG DURASI
            $durasi = count($times);
            
            // FORMAT JAM
            $waktuMulai = count($times) > 0 ? $times[0] : '-';
            $waktuSelesai = count($times) > 0 ? $times[count($times) - 1] : '-';
            
            // FORMAT TANGGAL
            $tanggalBooking = date('d F Y', strtotime($booking->date));
            
            // CONVERT STATUS
            $statusText = 'Pending Pembayaran';
            if ($booking->status === 'confirmed') {
                $statusText = 'Pembayaran Terverifikasi';
            } elseif ($booking->status === 'completed') {
                $statusText = 'Selesai';
            } elseif ($booking->status === 'cancelled') {
                $statusText = 'Dibatalkan';
            }
            
            return view('struk-digital', compact('userName', 'userEmail', 'booking', 'bookingCode', 'tanggalBooking', 'waktuMulai', 'waktuSelesai', 'durasi', 'statusText', 'times'));
            
        } catch (\Exception $e) {
            Log::error('Error loading struk: ' . $e->getMessage());
            return redirect()->route('pesanan.user')->with('error', 'Gagal memuat struk');
        }
    }


    public function updateProfile(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . session('user_id'),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500'
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan user lain'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            User::where('id', session('user_id'))
                ->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'updated_at' => now()
                ]);

            session([
                'user_name' => $request->name,
                'user_email' => $request->email
            ]);

            return redirect()->back()
                ->with('success', 'Profil berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil');
        }
    }


    public function changePassword(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed'
        ], [
            'current_password.required' => 'Password lama harus diisi',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password baru minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $user = User::find(session('user_id'));
            
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->with('error', 'Password lama tidak benar');
            }

            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return redirect()->back()
                ->with('success', 'Password berhasil diubah');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengubah password');
        }
    }

    /**
     * Upload profile photo - FIXED: Upload ke public/storage/profile_photos/
     */
    public function uploadProfilePhoto(Request $request)
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            $userId = session('user_id');
            $user = User::find($userId);

            // Hapus foto lama jika ada
            if ($user->profile_photo && file_exists(public_path('storage/profile_photos/' . $user->profile_photo))) {
                unlink(public_path('storage/profile_photos/' . $user->profile_photo));
            }

            // Upload foto baru ke public/storage/profile_photos/
            $file = $request->file('profile_photo');
            $filename = 'profile_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Buat folder jika belum ada
            if (!file_exists(public_path('storage/profile_photos'))) {
                mkdir(public_path('storage/profile_photos'), 0777, true);
            }
            
            // Pindahkan file ke public/storage/profile_photos/
            $file->move(public_path('storage/profile_photos'), $filename);

            // Update database dengan error checking
            $updated = $user->update([
                'profile_photo' => $filename,
                'updated_at' => now()
            ]);

            // Refresh user data dari database
            $user->refresh();

            // Log untuk debugging
            Log::info('Upload photo debug:', [
                'user_id' => $userId,
                'filename' => $filename,
                'updated' => $updated,
                'profile_photo_after' => $user->profile_photo
            ]);

            // Cek apakah benar-benar tersimpan
            if (!$user->profile_photo) {
                throw new \Exception('Database update failed - profile_photo still NULL');
            }

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diupdate',
                'filename' => $filename,
                'debug' => [
                    'saved_to_db' => $user->profile_photo,
                    'expected' => $filename
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error uploading profile photo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload foto: ' . $e->getMessage()
            ], 500);
        }
    }

    private function sendResetEmail($email, $resetCode)
    {
        Log::info("Reset code for {$email}: {$resetCode}");
        return true;
    }


    private function sendVerificationEmail($email, $token)
    {
        $verificationUrl = route('verification.verify', $token);
        Log::info("Verification URL for {$email}: {$verificationUrl}");
        return true;
    }


    public function sendResetCodeAPI(Request $request)
    {
        return $this->sendResetCode($request);
    }


    public function verifyResetCodeAPI(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'reset_code' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->reset_code)
            ->where('created_at', '>', Carbon::now()->subMinutes(15))
            ->first();

        return response()->json([
            'success' => $resetRecord ? true : false,
            'message' => $resetRecord ? 'Kode valid' : 'Kode tidak valid atau expired'
        ]);
    }   
}