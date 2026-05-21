<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\TimeRoom;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    private function checkAdminAuth()
    {
        if (!session('admin_id')) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai admin');
        }
        return null;
    }

    // ============================
    // DASHBOARD tanpa N+1 Query Problem.
    // ============================
    public function dashboard()
{
    $today = Carbon::today();
    $tomorrow = Carbon::tomorrow();

    $bookingToday = Order::whereDate('date', $today)->count();
    $bookingTomorrow = Order::whereDate('date', $tomorrow)->count();

    #disini N+1 Query Problem.
    #app bisa lemot lambat nanti kamu kena bully atasan 
    #kita berikan with untuk mengatasi ha tersebut
    $orders = Order::with(['user', 'room', 'orderDetails.timeRoom'])
                   ->whereDate('date', $today)
                   ->orderBy('created_at', 'desc')
                   #kalau datanya banyak diatas 50an
                   #->take(50)
                   ->get();

    return view('admin.dashboard-admin', compact('bookingToday', 'bookingTomorrow', 'orders'));
}


    // KELOLA RUANGAN

    public function kelolaRuangan()
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        $ruangan = Room::with('typeRoom')->get();

        return view('admin.kelola-ruangan', compact('ruangan'));
    }

    public function storeRuangan(Request $request)
    {
        $validated = $request->validate([
            'type_room_id' => 'required|exists:type_room,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
        ]);

        Room::create($validated);

        return redirect()->back()->with('success', 'Ruangan berhasil ditambahkan!');
    }

    public function updateRuangan(Request $request, $id)
    {
        $validated = $request->validate([
            'type_room_id' => 'required|exists:type_room,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
        ]);

        $ruangan = Room::findOrFail($id);
        $ruangan->update($validated);

        return redirect()->back()->with('success', 'Ruangan berhasil diperbarui!');
    }

    public function deleteRuangan($id)
    {
        $ruangan = Room::findOrFail($id);
        $ruangan->delete();

        return redirect()->back()->with('success', 'Ruangan berhasil dihapus!');
    }

 
    // KELOLA PESANAN
    public function allPesanan()
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        $pesanan = Order::with(['user', 'room.typeRoom'])
            ->latest()
            ->get();

        return view('admin.pesanan', compact('pesanan'));
    }

    public function detailPesanan($id)
    {
        if ($redirect = $this->checkAdminAuth()) {
            return $redirect;
        }

        $pesanan = Order::with(['user', 'room.typeRoom', 'orderDetails.timeRoom'])
            ->findOrFail($id);

        return view('admin.detail-pesanan', compact('pesanan'));
    }


// pada menu diebar tidak ada menu walkin dan ini adalah metode untuk walk-in

public function walkin()
{
    $rooms = Room::all();
    $timeSlots = TimeRoom::all();

    return view('admin.walkin', compact('rooms', 'timeSlots'));
}

public function storeWalkin(Request $request)
{
    try {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'room_id' => 'required|exists:room,id',
            'time_slots' => 'required',
            'total_price' => 'required|numeric',
        ]);

        // Simpan ke tabel order lama
       // $order = Order::create([
       //     'customer_name' => $validated['customer_name'],
       //     'customer_phone' => $validated['customer_phone'],
       //     'room_id' => $validated['room_id'],
       //     'date' => now(),
        //    'status' => 'confirmed',
        //    'total_price' => $validated['total_price'],
       // ]);

        $order = Order::create([
            'user_id' => session('admin_id'), // Admin pembuat pesanan
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'room_id' => $validated['room_id'],
            'date' => now(),
            'status' => 'confirmed',
            'total_price' => $validated['total_price'],
        ]);


        // Decode time slots (array) karena ada JSON maka ini harus  secure
        $timeSlots = json_decode($validated['time_slots'], true) ?? [];

        foreach ($timeSlots as $timeId) {
            OrderDetail::create([
                'order_id' => $order->id,
                'time_room_id' => $timeId,
            ]);
        }

        return redirect()->route('admin.walkin')->with('success', 'Pesanan walk-in berhasil disimpan!');
    } catch (\Exception $e) {
        return redirect()->route('admin.walkin')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}



// kode dibawah  ini jangan ditulis berulang, ini disebut DRY..dont repeat #yourself
#kode tidak efektif , logika menjadi panjang
#contoh   return redirect()->back()->with('success', 'Pesanan berhasil   
#saya uncomment semua yang dibawah ini 
  //  public function approvePesanan($id)
  //  {
//$pesanan = Order::findOrFail($id);
  //      $pesanan->update(['status' => 'confirmed']);
  //      return redirect()->back()->with('success', 'Pesanan berhasil disetujui!');
  //  }
//
   // public function rejectPesanan($id)
  //  {
//$pesanan = Order::findOrFail($id);
    //    $pesanan->update(['status' => 'cancelled']);
    //    return redirect()->back()->with('success', 'Pesanan berhasil ditolak!');
   // }

   // public function verifyBukti($id)
  //  {
     //   $pesanan = Order::findOrFail($id);
     //   $pesanan->update(['status' => 'completed']);
      //  return redirect()->back()->with('success', 'Bukti pembayaran berhasil diverifikasi!');
  //  }
//}


// ini adalah show order
public function showOrder($id)
{
    try {
        // Ambil data order dengan relasi detail dan room
        $order = Order::with(['room', 'orderDetails.timeRoom'])
            ->findOrFail($id);

        return view('admin.detail-pesanan', compact('order'));
    } catch (\Exception $e) {
        return redirect()->route('admin.dashboard')->with('error', 'Data pesanan tidak ditemukan.');
    }
}



private function updateStatus($id, $status, $message)
{
    $pesanan = Order::findOrFail($id);
    $pesanan->update(['status' => $status]);
    return redirect()->back()->with('success', $message);
}

public function approvePesanan($id)
    {
    return $this->updateStatus($id, 'confirmed', 'Pesanan berhasil disetujui!');
    }

public function rejectPesanan($id)
    {
    return $this->updateStatus($id, 'cancelled', 'Pesanan berhasil ditolak!');
    }

public function verifyBukti($id)
    {
        return $this->updateStatus($id, 'completed', 'Bukti pembayaran berhasil diverifikasi!');
    }
}