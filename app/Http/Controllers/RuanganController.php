<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

    // =========================================================
    // HELPER: Kelola Informasi Ruangan (JSON)
    // =========================================================

    /**
     * Path file JSON penyimpanan info ruangan
     */
    private function infoPath(string $type): string
    {
        return storage_path("app/room-info-{$type}.json");
    }

    /**
     * Baca data info dari JSON, fallback ke default jika belum ada
     */
    private function readInfo(string $type): array
    {
        $path = $this->infoPath($type);

        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?? [];
        }

        $defaults = [
            'vvip' => [
                'title'       => 'Ruangan VVIP',
                'description' => 'Ruangan premium dengan fasilitas lengkap, pelayanan eksklusif, dan kenyamanan maksimal untuk acara penting Anda.',
                'facilities'  => [
                    ['icon' => 'fas fa-gamepad',   'text' => 'PlayStation 5 Ultimate Edition'],
                    ['icon' => 'fas fa-snowflake', 'text' => 'AC Daikin Premium'],
                    ['icon' => 'fas fa-tv',        'text' => 'Smart TV 75 inch 8K OLED'],
                    ['icon' => 'fas fa-volume-up', 'text' => 'Dolby Atmos Sound System'],
                    ['icon' => 'fas fa-wifi',      'text' => 'WiFi Dedicated 1 Gbps'],
                    ['icon' => 'fas fa-couch',     'text' => 'Leather Gaming Sofa Premium'],
                    ['icon' => 'fas fa-coffee',    'text' => 'All You Can Eat & Drink'],
                    ['icon' => 'fas fa-users',     'text' => 'Kapasitas 6-10 orang'],
                ],
            ],
            'regular' => [
                'title'       => 'Ruangan Regular',
                'description' => 'Ruangan standar dengan fasilitas lengkap dan harga terjangkau, perfect untuk gaming session sehari-hari.',
                'facilities'  => [
                    ['icon' => 'fas fa-gamepad',   'text' => 'PlayStation 5 Premium'],
                    ['icon' => 'fas fa-snowflake', 'text' => 'AC Central Premium'],
                    ['icon' => 'fas fa-tv',        'text' => 'Smart TV 65 inch 4K'],
                    ['icon' => 'fas fa-volume-up', 'text' => 'Sound System Premium'],
                    ['icon' => 'fas fa-wifi',      'text' => 'WiFi High Speed'],
                    ['icon' => 'fas fa-couch',     'text' => 'Sofa Gaming Premium'],
                    ['icon' => 'fas fa-coffee',    'text' => 'Free Snack & Minuman'],
                    ['icon' => 'fas fa-users',     'text' => 'Kapasitas 4-6 orang'],
                ],
            ],
        ];

        return $defaults[$type] ?? [];
    }

    /**
     * Halaman Kelola Informasi untuk Admin (GET)
     */
    public function kelolaInformasi()
    {
        if (!session('admin_id')) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai admin');
        }

        $infoVvip    = $this->readInfo('vvip');
        $infoRegular = $this->readInfo('regular');

        return view('admin.kelola-informasi', compact('infoVvip', 'infoRegular'));
    }

    /**
     * Simpan perubahan informasi ruangan (POST)
     */
    public function simpanInformasi(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai admin');
        }

        $request->validate([
            'type'              => 'required|in:vvip,regular',
            'title'             => 'required|string|max:100',
            'description'       => 'required|string|max:500',
            'facilities'        => 'nullable|array',
            'facilities.*.icon' => 'required|string|max:60',
            'facilities.*.text' => 'required|string|max:255',
        ]);

        $type = $request->input('type');

        $facilities = collect($request->input('facilities', []))
            ->filter(fn($f) => !empty(trim($f['text'])))
            ->values()
            ->toArray();

        $data = [
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'facilities'  => $facilities,
        ];

        file_put_contents(
            $this->infoPath($type),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()
            ->route('admin.kelola-informasi')
            ->with('success', 'Informasi ruangan ' . strtoupper($type) . ' berhasil disimpan!');
    }

    // =========================================================
    // CUSTOMER PAGES
    // =========================================================

    /**
     * Show regular rooms page
     */
    public function regular()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $userData = $this->getUserData();

        $rooms = Room::with('typeRoom')
            ->whereHas('typeRoom', function($query) {
                $query->where('name', 'REGULER');
            })
            ->where('status', 'available')
            ->get();

        $settings = \App\Models\AppInfo::pluck('value', 'key');

return view('ruangan.regular', array_merge($userData, [
    'rooms'    => $rooms,
    'settings' => $settings,
]));
    }

    /**
     * Show VVIP rooms page
     */
    public function vvip()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $userData = $this->getUserData();

        $rooms = Room::with('typeRoom')
            ->whereHas('typeRoom', function($query) {
                $query->where('name', 'VVIP');
            })
            ->where('status', 'available')
            ->get();

        $settings = \App\Models\AppInfo::pluck('value', 'key');

return view('ruangan.vvip', array_merge($userData, [
    'rooms'    => $rooms,
    'settings' => $settings,
]));
    }

    /**
     * Show room detail for booking
     */
    public function detail($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $userData = $this->getUserData();
       
        $room = Room::with('typeRoom')->find($id);

        if (!$room) {
            return redirect()->route('ruangan.regular')->with('error', 'Ruangan tidak ditemukan');
        }

        $roomType = $room->typeRoom->name === 'VVIP' ? 'vvip' : 'regular';

        return view('ruangan.detail', array_merge($userData, [
            'room' => $room,
            'roomType' => $roomType
        ]));
    }

    public function booking(Request $request)
    {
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
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $request->validate([
            'room_type' => 'required|in:regular,vvip',
            'booking_date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'purpose' => 'required|string|max:255'
        ]);

        return redirect()->route('dashboard')->with('success', 'Booking ruangan berhasil!');
    }

    /**
     * Show user's bookings
     */
    public function myBookings()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $userData = $this->getUserData();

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

        $bookings = $bookingsRaw->map(function($booking) {
            $times = DB::table('order_detail')
                ->join('time_room', 'order_detail.time_room_id', '=', 'time_room.id')
                ->where('order_detail.order_id', $booking->id)
                ->pluck('time_room.time_slot')
                ->map(function($time) {
                    return substr($time, 0, 5);
                })
                ->toArray();
            
            $bookingArray = (array) $booking;
            $bookingArray['booking_times'] = $times;
            
            return (object) $bookingArray;
        });

        $userData['bookings'] = $bookings;

        return view('ruangan.my-bookings', $userData);
    }

    /**
     * Handle booking submission dari detail page
     */
    public function bookRoom(Request $request, $id)
    {
        if (!session('user_id')) {
            return response()->json([
                'success' => false, 
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
        }

        $selectedTimes = $request->input('selected_times');
        
        Log::info('Booking Request Raw Data:', [
            'selected_times_raw' => $selectedTimes,
            'type' => gettype($selectedTimes),
            'all_request' => $request->all()
        ]);
        
        if (!is_array($selectedTimes)) {
            if (is_string($selectedTimes)) {
                $decoded = json_decode($selectedTimes, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $selectedTimes = $decoded;
                    Log::info('Decoded from JSON string to array');
                } else {
                    $selectedTimes = [$selectedTimes];
                    Log::info('Converted single string to array');
                }
            } elseif (is_null($selectedTimes)) {
                $selectedTimes = [];
                Log::warning('selected_times is NULL');
            } else {
                $selectedTimes = [];
                Log::warning('selected_times has unexpected type: ' . gettype($selectedTimes));
            }
        }
        
        $request->merge(['selected_times' => $selectedTimes]);
        
        Log::info('Fixed selected_times:', [
            'value' => $selectedTimes,
            'type' => gettype($selectedTimes),
            'is_array' => is_array($selectedTimes),
            'count' => count($selectedTimes)
        ]);

        try {
            $validated = $request->validate([
                'booking_date' => 'required|date',
                'selected_times' => 'required|array|min:1',
                'selected_times.*' => 'required|string',
                'total_price' => 'required|numeric|min:0',
                'payment_method' => 'required|in:bayar-sekarang,bayar-nanti',
                'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ], [
                'selected_times.required' => 'Silakan pilih minimal 1 jam booking',
                'selected_times.array' => 'Format jam booking tidak valid',
                'selected_times.min' => 'Silakan pilih minimal 1 jam booking',
                'selected_times.*.required' => 'Setiap jam yang dipilih harus valid',
                'selected_times.*.string' => 'Format jam harus berupa text (contoh: 09:00)',
                'booking_date.required' => 'Tanggal booking harus diisi',
                'booking_date.date' => 'Format tanggal tidak valid',
                'total_price.required' => 'Total harga harus diisi',
                'total_price.numeric' => 'Total harga harus berupa angka',
                'total_price.min' => 'Total harga tidak boleh negatif',
                'payment_method.required' => 'Metode pembayaran harus dipilih',
                'payment_method.in' => 'Metode pembayaran tidak valid',
                'payment_proof.image' => 'File harus berupa gambar',
                'payment_proof.mimes' => 'Format file harus jpeg, png, atau jpg',
                'payment_proof.max' => 'Ukuran file maksimal 2MB'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Failed:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            
            $errors = $e->errors();
            $firstError = !empty($errors) ? reset($errors)[0] : 'Data tidak valid';
            
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid: ' . $firstError,
                'errors' => $errors,
                'debug_info' => [
                    'selected_times_type' => gettype($request->input('selected_times')),
                    'selected_times_value' => $request->input('selected_times')
                ]
            ], 422);
        }

        $room = Room::find($id);
        if (!$room) {
            return response()->json([
                'success' => false, 
                'message' => 'Ruangan tidak ditemukan'
            ], 404);
        }

        $userData = $this->getUserData();

        try {
            $paymentProofFilename = null;
            
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $paymentProofFilename = 'payment_' . $userData['userId'] . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                if (!file_exists(public_path('storage/payment_proofs'))) {
                    mkdir(public_path('storage/payment_proofs'), 0777, true);
                }
                
                $file->move(public_path('storage/payment_proofs'), $paymentProofFilename);
                
                Log::info('Payment proof uploaded:', [
                    'filename' => $paymentProofFilename,
                    'user_id' => $userData['userId']
                ]);
            }

            $timeRoomIds = [];
            foreach ($validated['selected_times'] as $time) {
                $timeWithSeconds = strlen($time) === 5 ? $time . ':00' : $time;
                
                $timeRoom = DB::table('time_room')
                    ->where('time_slot', $timeWithSeconds)
                    ->first();
                    
                if (!$timeRoom) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Jam {$time} tidak valid"
                    ], 422);
                }
                
                $exists = DB::table('order')
                    ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
                    ->where('order.room_id', $id)
                    ->where('order.date', $validated['booking_date'])
                    ->where('order_detail.time_room_id', $timeRoom->id)
                    ->whereIn('order.status', ['pending', 'confirmed', 'unpaid'])
                    ->exists();
                    
                if ($exists) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Jam {$time} sudah dibooking oleh user lain. Silakan pilih jam lain."
                    ], 422);
                }
                
                $timeRoomIds[] = $timeRoom->id;
            }

            DB::beginTransaction();

            $orderId = DB::table('order')->insertGetId([
                'user_id' => session('user_id'),
                'customer_name' => $userData['userName'],
                'customer_phone' => session('user_phone', '-'),
                'room_id' => $id,
                'date' => $validated['booking_date'],
                'total_price' => $validated['total_price'],
                'status' => $validated['payment_method'] === 'bayar-sekarang' ? 'pending' : 'unpaid',
                'file' => $paymentProofFilename,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            foreach ($timeRoomIds as $timeRoomId) {
                DB::table('order_detail')->insert([
                    'order_id' => $orderId,
                    'time_room_id' => $timeRoomId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            Log::info('Booking Success:', [
                'order_id' => $orderId,
                'user_id' => session('user_id'),
                'times' => $validated['selected_times'],
                'payment_proof' => $paymentProofFilename
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil disimpan!',
                'booking' => [
                    'order_id' => $orderId,
                    'room_name' => $room->name,
                    'date' => $validated['booking_date'],
                    'times' => $validated['selected_times'],
                    'total' => $validated['total_price'],
                    'status' => $validated['payment_method'] === 'bayar-sekarang' ? 'pending' : 'unpaid',
                    'payment_proof' => $paymentProofFilename
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($paymentProofFilename) && file_exists(public_path('storage/payment_proofs/' . $paymentProofFilename))) {
                unlink(public_path('storage/payment_proofs/' . $paymentProofFilename));
            }
            
            Log::error('Booking Error: ' . $e->getMessage(), [
                'room_id' => $id,
                'user_id' => session('user_id'),
                'date' => $validated['booking_date'] ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat booking. Silakan coba lagi.',
                'error_detail' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Check room availability
     */
    public function checkAvailability($id, Request $request)
    {
        if (!session('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $date = $request->get('date', date('Y-m-d'));
        
        $bookedTimeRoomIds = DB::table('order')
            ->join('order_detail', 'order.id', '=', 'order_detail.order_id')
            ->where('order.room_id', $id)
            ->where('order.date', $date)
            ->whereIn('order.status', ['pending', 'confirmed', 'unpaid'])
            ->pluck('order_detail.time_room_id')
            ->toArray();
        
        $bookedTimes = DB::table('time_room')
            ->whereIn('id', $bookedTimeRoomIds)
            ->pluck('time_slot')
            ->map(function($time) {
                return substr($time, 0, 5);
            })
            ->toArray();
        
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
     */
    public function updateBookingStatus(Request $request, $id)
    {
        if (!session('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed,pending,unpaid'
        ]);

        try {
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