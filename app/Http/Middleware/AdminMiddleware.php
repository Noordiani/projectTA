<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ========================================
    // MIDDLEWARE HELPER - IMPROVED VERSION
    // ========================================
    
    private function checkAdminAuth()
    {
        // Cek apakah session admin_id ada dan valid
        if (!session('admin_id') || !session('is_admin')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login sebagai admin terlebih dahulu');
        }
        return null;
    }

    // ========================================
    // DASHBOARD ADMIN
    // ========================================
    
    public function dashboard()
    {
        // Check if admin is logged in
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        // Ambil nama admin dari session untuk ditampilkan
        $adminName = session('admin_name', 'Admin');

        // DATA DUMMY untuk testing tampilan
        $bookingToday = 5;
        $bookingTomorrow = 8;

        // Dummy data pesanan
        $pesanan = collect([
            (object)[
                'pesanan_id' => 1,
                'user_id' => 1,
                'ruangan_id' => 1,
                'toke_date' => now()->format('Y-m-d'),
                'order_status' => 'pending',
                'total_price' => 150000,
                'created_at' => now(),
                'nama_ruangan' => 'PS5 VVIP Room 1',
                'tipe_ruangan' => 'VVIP',
                'customer_name' => 'John Doe',
                'jam_mulai' => '14:00',
                'jam_selesai' => '16:00',
                'booking_date_type' => 'today'
            ],
            (object)[
                'pesanan_id' => 2,
                'user_id' => 2,
                'ruangan_id' => 2,
                'toke_date' => now()->addDay()->format('Y-m-d'),
                'order_status' => 'approved',
                'total_price' => 200000,
                'created_at' => now(),
                'nama_ruangan' => 'PS5 VVIP Room 2',
                'tipe_ruangan' => 'VVIP',
                'customer_name' => 'Jane Smith',
                'jam_mulai' => '14:00',
                'jam_selesai' => '16:00',
                'booking_date_type' => 'tomorrow'
            ],
            (object)[
                'pesanan_id' => 3,
                'user_id' => 3,
                'ruangan_id' => 3,
                'toke_date' => now()->subDay()->format('Y-m-d'),
                'order_status' => 'completed',
                'total_price' => 100000,
                'created_at' => now()->subDay(),
                'nama_ruangan' => 'PS4 Regular Room 1',
                'tipe_ruangan' => 'Regular',
                'customer_name' => 'Bob Wilson',
                'jam_mulai' => '14:00',
                'jam_selesai' => '16:00',
                'booking_date_type' => 'other'
            ]
        ]);

        return view('admin.dashboard-admin', compact('pesanan', 'bookingToday', 'bookingTomorrow', 'adminName'));
    }

    // ========================================
    // KELOLA RUANGAN
    // ========================================
    
    public function kelolaRuangan()
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }
        
        // Ambil nama admin untuk ditampilkan
        $adminName = session('admin_name', 'Admin');
        
        // DATA DUMMY untuk testing tampilan
        $ruangan = collect([
            (object)[
                'ruangan_id' => 1,
                'nama_ruangan' => 'PS5 VVIP Room 3',
                'tipe_ruangan' => 'VVIP',
                'harga_per_jam' => 75000,
                'deskripsi' => 'Ruangan VVIP dengan PS5, TV 55 inch, AC, dan sofa nyaman',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            (object)[
                'ruangan_id' => 2,
                'nama_ruangan' => 'PS5 VVIP Room 1',
                'tipe_ruangan' => 'VVIP',
                'harga_per_jam' => 100000,
                'deskripsi' => 'Ruangan VVIP dengan PS5, TV 65 inch, AC double, sofa premium',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            (object)[
                'ruangan_id' => 3,
                'nama_ruangan' => 'PS4 Regular Room 1',
                'tipe_ruangan' => 'Regular',
                'harga_per_jam' => 50000,
                'deskripsi' => 'Ruangan regular dengan PS4, TV 43 inch, AC',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            (object)[
                'ruangan_id' => 4,
                'nama_ruangan' => 'PS5 VVIP Room 2',
                'tipe_ruangan' => 'VVIP',
                'harga_per_jam' => 75000,
                'deskripsi' => 'Ruangan VVIP dengan PS5, TV 55 inch, AC, dan sofa nyaman',
                'status' => 'maintenance',
                'created_at' => now(),
                'updated_at' => now()
            ],
            (object)[
                'ruangan_id' => 5,
                'nama_ruangan' => 'PS4 Regular Room 2',
                'tipe_ruangan' => 'Regular',
                'harga_per_jam' => 50000,
                'deskripsi' => 'Ruangan regular dengan PS4, TV 43 inch, AC',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        
        return view('admin.kelola-ruangan', compact('ruangan', 'adminName'));
    }

    // Alias untuk kelolaRuangan
    public function ruangan()
    {
        return $this->kelolaRuangan();
    }

    public function storeRuangan(Request $request)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Silakan login sebagai admin'
            ], 401);
        }

        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'tipe_ruangan' => 'required|in:Regular,VVIP',
            'harga_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:available,maintenance'
        ]);

        // Simulasi sukses tanpa database
        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil ditambahkan (DUMMY - Database belum aktif)',
            'data' => ['ruangan_id' => rand(6, 100)]
        ]);
    }

    public function updateRuangan(Request $request, $id)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Silakan login sebagai admin'
            ], 401);
        }

        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'tipe_ruangan' => 'required|in:Regular,VIP,VVIP',
            'harga_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:available,maintenance'
        ]);

        // Simulasi sukses tanpa database
        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil diupdate (DUMMY - Database belum aktif)'
        ]);
    }

    public function deleteRuangan($id)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Silakan login sebagai admin'
            ], 401);
        }

        // Simulasi sukses tanpa database
        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil dihapus (DUMMY - Database belum aktif)'
        ]);
    }

    // ========================================
    // KELOLA PESANAN
    // ========================================

    public function allPesanan()
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        // Ambil nama admin
        $adminName = session('admin_name', 'Admin');

        // DATA DUMMY pesanan
        $pesanan = collect([
            (object)[
                'pesanan_id' => 1,
                'user_id' => 1,
                'ruangan_id' => 1,
                'toke_date' => now()->format('Y-m-d'),
                'order_status' => 'pending',
                'total_price' => 150000,
                'payment_verified' => false,
                'created_at' => now(),
                'nama_ruangan' => 'PS5 VVIP Room 1',
                'customer_name' => 'John Doe'
            ],
            (object)[
                'pesanan_id' => 2,
                'user_id' => 2,
                'ruangan_id' => 2,
                'toke_date' => now()->addDay()->format('Y-m-d'),
                'order_status' => 'approved',
                'total_price' => 200000,
                'payment_verified' => true,
                'created_at' => now(),
                'nama_ruangan' => 'PS5 VVIP Room 2',
                'customer_name' => 'Jane Smith'
            ],
            (object)[
                'pesanan_id' => 3,
                'user_id' => 3,
                'ruangan_id' => 3,
                'toke_date' => now()->subDay()->format('Y-m-d'),
                'order_status' => 'completed',
                'total_price' => 100000,
                'payment_verified' => true,
                'created_at' => now()->subDay(),
                'nama_ruangan' => 'PS4 Regular Room 1',
                'customer_name' => 'Bob Wilson'
            ],
            (object)[
                'pesanan_id' => 4,
                'user_id' => 4,
                'ruangan_id' => 1,
                'toke_date' => now()->subDays(2)->format('Y-m-d'),
                'order_status' => 'rejected',
                'total_price' => 150000,
                'payment_verified' => false,
                'created_at' => now()->subDays(2),
                'nama_ruangan' => 'PS5 VVIP Room 1',
                'customer_name' => 'Alice Brown'
            ]
        ]);

        return view('admin.pesanan', compact('pesanan', 'adminName'));
    }

    public function detailPesanan($id)
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        // Ambil nama admin
        $adminName = session('admin_name', 'Admin');

        // DATA DUMMY detail pesanan
        $pesanan = (object)[
            'pesanan_id' => $id,
            'user_id' => 1,
            'ruangan_id' => 1,
            'toke_date' => now()->format('Y-m-d'),
            'order_status' => 'pending',
            'total_price' => 150000,
            'payment_verified' => false,
            'created_at' => now(),
            'nama_ruangan' => 'PS5 VVIP Room 1',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com'
        ];

        return view('admin.detail-pesanan', compact('pesanan', 'adminName'));
    }

    public function approvePesanan($id)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        return redirect()->back()->with('success', 'Pesanan berhasil disetujui (DUMMY - Database belum aktif)');
    }

    public function rejectPesanan($id)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        return redirect()->back()->with('success', 'Pesanan berhasil ditolak (DUMMY - Database belum aktif)');
    }

    public function verifyBukti($id)
    {
        // Cek admin auth dulu
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diverifikasi (DUMMY - Database belum aktif)');
    }
}