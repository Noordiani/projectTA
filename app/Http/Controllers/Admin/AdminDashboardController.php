<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Room;
use App\Models\TimeRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Display dashboard admin
     */
    public function index()
    {
        // Hitung booking hari ini
        $bookingToday = Order::whereDate('date', Carbon::today())->count();
        
        // Hitung booking besok
        $bookingTomorrow = Order::whereDate('date', Carbon::tomorrow())->count();
        
        // Ambil semua pesanan hari ini dengan relasi
        $orders = Order::with(['user', 'room', 'orderDetails.timeRoom'])
            ->whereDate('date', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.dashboard', compact(
            'bookingToday',
            'bookingTomorrow',
            'orders'
        ));
    }
    
    /**
     * Display walk-in form page
     */
    public function walkinPage()
    {
        // Ambil semua ruangan
        $rooms = Room::with('typeRoom')->get();
        
        // Ambil semua time slots
        $timeSlots = TimeRoom::orderBy('time_slot')->get();
        
        return view('admin.walkin', compact('rooms', 'timeSlots'));
    }
    
    /**
     * Store walk-in booking
     */
    public function storeWalkin(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'room_id' => 'required|exists:room,id',
            'time_slots' => 'required|json',
            'total_price' => 'required|numeric|min:0'
        ]);
        
        // Decode time slots
        $timeSlots = json_decode($validated['time_slots']);
        
        if (empty($timeSlots)) {
            return back()->with('error', 'Pilih minimal 1 slot waktu!');
        }
        
        // Cek atau buat user walk-in
        $user = User::firstOrCreate(
            ['phone' => $validated['customer_phone']],
            [
                'name' => $validated['customer_name'],
                'email' => 'walkin_' . time() . '@warena.com',
                'password' => bcrypt('walkin123'),
                'role' => 'user'
            ]
        );
        
        // Buat order
        $order = Order::create([
            'user_id' => $user->id,
            'room_id' => $validated['room_id'],
            'date' => Carbon::today(),
            'total_price' => $validated['total_price'],
            'status' => 'confirmed',
            'file' => null
        ]);
        
        // Buat order details
        foreach ($timeSlots as $timeSlotId) {
            \App\Models\OrderDetail::create([
                'order_id' => $order->id,
                'time_room_id' => $timeSlotId
            ]);
        }
        
        return redirect()->route('admin.dashboard')
            ->with('success', 'Pesanan walk-in berhasil ditambahkan!');
    }
}