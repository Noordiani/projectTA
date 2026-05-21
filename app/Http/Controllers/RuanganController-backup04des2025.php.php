<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Room;

class RuanganController extends Controller
{
    /**
     * Check if user is logged in
     */
    private function checkAuth()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        return null;
    }

    /**
     * Get user data from session
     */
    private function getUserData()
    {
        return [
            'userName' => session('user_name', 'User'),
            'userEmail' => session('user_email', ''),
            'userId' => session('user_id')
        ];
    }

    /**
     * Show regular rooms page
     * UPDATED: Ambil dari database (auto sync dengan admin)
     */
    public function regular()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get user data
        $userData = $this->getUserData();

        // AMBIL DARI DATABASE - Auto sync dengan admin!
        $rooms = Room::with('typeRoom')
            ->whereHas('typeRoom', function($query) {
                $query->where('name', 'REGULER');
            })
            ->where('status', 'available')
            ->get();

        return view('ruangan.regular', array_merge($userData, [
            'rooms' => $rooms
        ]));
    }

    /**
     * Show VVIP rooms page
     * UPDATED: Ambil dari database (auto sync dengan admin)
     */
    public function vvip()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get user data
        $userData = $this->getUserData();

        // AMBIL DARI DATABASE - Auto sync dengan admin!
        $rooms = Room::with('typeRoom')
            ->whereHas('typeRoom', function($query) {
                $query->where('name', 'VVIP');
            })
            ->where('status', 'available')
            ->get();

        return view('ruangan.vvip', array_merge($userData, [
            'rooms' => $rooms
        ]));
    }

    /**
     * Show room detail for booking
     * UPDATED: Ambil dari database
     */
    public function detail($id)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get user data
        $userData = $this->getUserData();
       
        // AMBIL DARI DATABASE
        $room = Room::with('typeRoom')->find($id);

        // Jika ruangan tidak ditemukan
        if (!$room) {
            return redirect()->route('ruangan.regular')->with('error', 'Ruangan tidak ditemukan');
        }

        // Tentukan room type untuk navigasi back button
        $roomType = $room->typeRoom->name === 'VVIP' ? 'vvip' : 'regular';

        // Kirim data ke view
        return view('ruangan.detail', array_merge($userData, [
            'room' => $room,
            'roomType' => $roomType
        ]));
    }

    
    public function booking(Request $request)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $roomType = $request->get('type', 'regular');
        $userData = $this->getUserData();
        $userData['roomType'] = $roomType;

        return view('ruangan.booking', $userData);
    }

    /**
     * Process room booking
     */
    public function store(Request $request)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Validate request
        $request->validate([
            'room_type' => 'required|in:regular,vvip',
            'booking_date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'purpose' => 'required|string|max:255'
        ]);

        // TODO: Save booking to database
        
        return redirect()->route('dashboard')->with('success', 'Booking ruangan berhasil!');
    }

    /**
     * Show user's bookings
     * UPDATED: Ambil dari database REAL
     */
    public function myBookings()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get user data
        $userData = $this->getUserData();

        // AMBIL DARI DATABASE
        $bookingsRaw = DB::table('order')
            ->join('room', 'order.room_id', '=', 'room.id')
            ->where('order.user_id', session('user_id'))
            ->select(
                'order.*',
                'room.name as room_name',
                'room.image as room_image'
            )
            ->orderBy('order.created_at', 'desc')
            ->get();

        // Convert ke array dan ambil jam booking untuk setiap order
        $bookings = $bookingsRaw->map(function($booking) {
            $times = DB::table('order_detail')
                ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
                ->where('order_detail.order_id', $booking->id)
                ->pluck('time_room.time_slot')
                ->map(function($time) {
                    return substr($time, 0, 5); // 09:00:00 -> 09:00
                })
                ->toArray();
            
            // Convert object ke array dan tambahkan booking_times
            $bookingArray = (array) $booking;
            $bookingArray['booking_times'] = $times;
            
            return (object) $bookingArray;
        });

        $userData['bookings'] = $bookings;

        return view('ruangan.my-bookings', $userData);
    }

    /**
     * Handle booking submission dari detail page
     * UPDATED: Save ke database REAL (order + order_detail)
     */
    public function bookRoom(Request $request, $id)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        // Validate booking data
        $validated = $request->validate([
            'booking_date' => 'required|date',
            'selected_times' => 'required|array|min:1',
            'selected_times.*' => 'required|string',
            'total_price' => 'required|numeric',
            'payment_method' => 'required|in:bayar-sekarang,bayar-nanti'
        ]);

        // Get room
        $room = Room::find($id);
        if (!$room) {
            return response()->json(['success' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
        }

        // Get user data
        $userData = $this->getUserData();

        try {
            // Convert time format (09:00 -> 09:00:00) dan get time_room_id
            $timeRoomIds = [];
            foreach ($validated['selected_times'] as $time) {
                // Tambahkan :00 jika belum ada detik
                $timeWithSeconds = strlen($time) === 5 ? $time . ':00' : $time;
                
                // Cari time_room_id dari time_room table
                $timeRoom = DB::table('time_room')
                    ->where('time_slot', $timeWithSeconds)
                    ->first();
                    
                if (!$timeRoom) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Jam {$time} tidak valid"
                    ], 422);
                }
                
                // Cek apakah jam sudah dibooking (prevent double booking)
                $exists = DB::table('order')
                    ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
                    ->where('order.room_id', $id)
                    ->where('order.date', $validated['booking_date'])
                    ->where('order_detail.time_room_id', $timeRoom->id)
                    ->whereIn('order.status', ['pending', 'confirmed'])
                    ->exists();
                    
                if ($exists) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Jam {$time} sudah dibooking oleh user lain"
                    ], 422);
                }
                
                $timeRoomIds[] = $timeRoom->id;
            }

            // Step 1: Insert ke table ORDER
            $orderId = DB::table('order')->insertGetId([
                'user_id' => session('user_id'),
                'customer_name' => $userData['userName'],
                'customer_phone' => session('user_phone', '-'),
                'room_id' => $id,
                'date' => $validated['booking_date'],
                'total_price' => $validated['total_price'],
                'status' => $validated['payment_method'] === 'bayar-sekarang' ? 'pending' : 'unpaid',
                'file' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Step 2: Insert ke table ORDER_DETAIL (1 row per jam)
            foreach ($timeRoomIds as $timeRoomId) {
                DB::table('order_detail')->insert([
                    'order_id' => $orderId,
                    'time_room_id' => $timeRoomId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil!',
                'booking' => [
                    'order_id' => $orderId,
                    'room_name' => $room->name,
                    'date' => $validated['booking_date'],
                    'times' => $validated['selected_times'],
                    'total' => $validated['total_price']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan booking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check room availability untuk jam tertentu
     * UPDATED: Ambil dari database REAL (NO DUMMY!)
     */
    public function checkAvailability($id, Request $request)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return response()->json(['error' => 'Unauthorized'], 401);

        $date = $request->get('date', date('Y-m-d'));
        
        // AMBIL DARI DATABASE - Jam yang sudah dibooking
        $bookedTimeRoomIds = DB::table('order')
            ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
            ->where('order.room_id', $id)
            ->where('order.date', $date)
            ->whereIn('order.status', ['pending', 'confirmed'])
            ->pluck('order_detail.time_room_id')
            ->toArray();
        
        // Ambil time_slot yang sudah dibooking
        $bookedTimes = DB::table('time_room')
            ->whereIn('id', $bookedTimeRoomIds)
            ->pluck('time_slot')
            ->map(function($time) {
                // Convert 09:00:00 -> 09:00
                return substr($time, 0, 5);
            })
            ->toArray();
        
        // Semua jam operasional (09:00 - 00:00)
        $allTimes = [
            '09:00', '10:00', '11:00', '12:00', '13:00', '14:00',
            '15:00', '16:00', '17:00', '18:00', '19:00', '20:00',
            '21:00', '22:00', '23:00', '00:00'
        ];

        $availableTimes = array_values(array_diff($allTimes, $bookedTimes));

        return response()->json([
            'room_id' => $id,
            'date' => $date,
            'available_times' => $availableTimes,
            'booked_times' => $bookedTimes
        ]);
    }

    /**
     * Update booking status (untuk admin)
     * UPDATED: Update database REAL
     */
    public function updateBookingStatus(Request $request, $id)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return response()->json(['error' => 'Unauthorized'], 401);

        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed,pending,unpaid'
        ]);

        try {
            // Update database
            $updated = DB::table('order')
                ->where('id', $id)
                ->update([
                    'status' => $validated['status'],
                    'updated_at' => now()
                ]);

            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status booking berhasil diupdate',
                'booking_id' => $id,
                'new_status' => $validated['status']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }
}