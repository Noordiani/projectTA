<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\TypeRoom;
use App\Models\TimeRoom;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\AppInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

    public function dashboard()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $bookingToday = Order::whereDate('date', $today)->count();
        $bookingTomorrow = Order::whereDate('date', $tomorrow)->count();

        $orders = Order::with(['user', 'room', 'orderDetails.timeRoom'])
                       ->whereDate('date', $today)
                       ->orderBy('created_at', 'desc')
                       ->get();

        $ordersTomorrow = Order::with(['user', 'room', 'orderDetails.timeRoom'])
                       ->whereDate('date', $tomorrow)
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('admin.dashboard-admin', compact('bookingToday', 'bookingTomorrow', 'orders', 'ordersTomorrow'));
    }

    public function kelolaRuangan()
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
        $rooms = Room::with('typeRoom')->get();
        $typeRooms = TypeRoom::all();
        return view('admin.kelola-ruangan', compact('rooms', 'typeRooms'));
    }

    public function storeRuangan(Request $request)
    {
        $validated = $request->validate([
            'type_room_id' => 'required|exists:type_room,id',
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'status'       => 'required|in:available,unavailable',
            'image'        => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('public/rooms', $imageName);
            $validated['image'] = $imageName;
        }

        Room::create($validated);
        return redirect()->route('admin.ruangan')->with('success', 'Ruangan berhasil ditambahkan!');
    }

    public function updateRuangan(Request $request, $id)
    {
        $validated = $request->validate([
            'type_room_id' => 'required|exists:type_room,id',
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'status'       => 'required|in:available,unavailable',
        ]);

        Room::findOrFail($id)->update($validated);
        return redirect()->route('admin.ruangan')->with('success', 'Ruangan berhasil diperbarui!');
    }

    public function deleteRuangan($id)
    {
        try {
            $ruangan = Room::findOrFail($id);
            $hasActiveBooking = Order::where('room_id', $id)
                ->whereIn('status', ['pending', 'confirmed'])->exists();

            if ($hasActiveBooking) {
                return redirect()->route('admin.ruangan')
                    ->with('error', 'Tidak dapat menghapus ruangan yang masih memiliki booking aktif!');
            }

            $ruangan->delete();
            return redirect()->route('admin.ruangan')->with('success', 'Ruangan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.ruangan')
                ->with('error', 'Gagal menghapus ruangan: ' . $e->getMessage());
        }
    }

    public function allPesanan()
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
        $pesanan = Order::with(['user', 'room.typeRoom'])->latest()->get();
        return view('admin.pesanan', compact('pesanan'));
    }

    public function detailPesanan($id)
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
        $pesanan = Order::with(['user', 'room.typeRoom', 'orderDetails.timeRoom'])->findOrFail($id);
        return view('admin.detail-pesanan', compact('pesanan'));
    }

    public function walkin()
    {
        $rooms     = Room::where('status', 'available')->get();
        $timeSlots = TimeRoom::all();
        $today     = Carbon::today();

        $bookedSlots = OrderDetail::whereHas('order', function ($q) use ($today) {
            $q->whereDate('date', $today)->whereIn('status', ['pending', 'confirmed', 'completed']);
        })->with('order')->get()
          ->groupBy('order.room_id')
          ->map(fn($d) => $d->pluck('time_room_id')->toArray());

        return view('admin.walkin', compact('rooms', 'timeSlots', 'bookedSlots'));
    }

    public function storeWalkin(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_name'  => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'room_id'        => 'required|exists:room,id',
                'time_slots'     => 'required',
                'total_price'    => 'required|numeric|min:0',
            ]);

            $today      = Carbon::today();
            $timeSlots  = json_decode($validated['time_slots'], true);

            if (empty($timeSlots)) {
                return redirect()->route('admin.walkin')->with('error', 'Pilih minimal 1 slot waktu!');
            }

            $room = Room::find($validated['room_id']);
            if ($room->status !== 'available') {
                return redirect()->route('admin.walkin')->with('error', 'Ruangan tidak tersedia untuk booking!');
            }

            $conflictingSlots = OrderDetail::whereHas('order', function ($q) use ($today, $validated) {
                $q->whereDate('date', $today)->where('room_id', $validated['room_id'])
                  ->whereIn('status', ['pending', 'confirmed', 'completed']);
            })->whereIn('time_room_id', $timeSlots)->with('timeRoom')->get();

            if ($conflictingSlots->count() > 0) {
                $bookedTimes = $conflictingSlots->map(fn($d) =>
                    Carbon::parse($d->timeRoom->time_slot)->format('H:i'))->join(', ');
                return redirect()->route('admin.walkin')
                    ->with('error', 'Jam berikut sudah dibooking: ' . $bookedTimes . '. Silakan pilih jam lain!');
            }

            $order = Order::create([
                'user_id'        => session('admin_id'),
                'customer_name'  => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'room_id'        => $validated['room_id'],
                'date'           => $today,
                'status'         => 'confirmed',
                'total_price'    => $validated['total_price'],
            ]);

            foreach ($timeSlots as $timeId) {
                OrderDetail::create(['order_id' => $order->id, 'time_room_id' => $timeId]);
            }

            return redirect()->route('admin.walkin')->with('success', 'Pesanan walk-in berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->route('admin.walkin')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function showOrder($id)
    {
        try {
            $order = Order::with(['room', 'orderDetails.timeRoom'])->findOrFail($id);
            return view('admin.detail-pesanan', compact('order'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Data pesanan tidak ditemukan.');
        }
    }

    private function updateStatus($id, $status, $message)
    {
        try {
            Order::findOrFail($id)->update(['status' => $status]);
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function approvePesanan($id)  { return $this->updateStatus($id, 'confirmed',  'Pesanan berhasil disetujui!'); }
    public function rejectPesanan($id)   { return $this->updateStatus($id, 'cancelled',  'Pesanan berhasil ditolak!'); }
    public function verifyBukti($id)     { return $this->updateStatus($id, 'completed',  'Bukti pembayaran berhasil diverifikasi!'); }

    public function updateOrderStatus(Request $request, $id)
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,cancelled,completed,unpaid']);
        try {
            Order::findOrFail($id)->update(['status' => $validated['status']]);
            return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function jadwalRuangan($room_id)
    {
        try {
            $room  = Room::with('typeRoom')->findOrFail($room_id);
            $today = Carbon::today();

            $bookings = Order::with(['orderDetails.timeRoom'])
                ->where('room_id', $room_id)->whereDate('date', $today)
                ->whereIn('status', ['pending', 'confirmed', 'completed'])->get();

            $jadwalBooking = [];
            foreach ($bookings as $order) {
                $jamBooking = [];
                foreach ($order->orderDetails as $detail) {
                    $jamBooking[] = Carbon::parse($detail->timeRoom->time_slot)->format('H:i');
                }
                sort($jamBooking);
                $jadwalBooking[] = [
                    'customer_name'  => $order->customer_name ?? $order->user->name ?? 'N/A',
                    'customer_phone' => $order->customer_phone ?? $order->user->phone ?? 'N/A',
                    'date'           => $order->date->format('d M Y'),
                    'time'           => implode(', ', $jamBooking),
                    'status'         => $order->status,
                ];
            }

            return response()->json(['success' => true, 'room' => $room, 'bookings' => $jadwalBooking]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memuat data: ' . $e->getMessage()], 500);
        }
    }

    // ─────────────────────────────────────────────
    //  KELOLA INFORMASI
    // ─────────────────────────────────────────────
    public function kelolaInformasi()
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;

        $settings = [
            'vvip_title'               => AppInfo::get('vvip_title',               'Ruangan VVIP'),
            'vvip_description'         => AppInfo::get('vvip_description',         ''),
            'vvip_card_description'    => AppInfo::get('vvip_card_description',    'Ruangan premium dengan fasilitas lengkap, pelayanan eksklusif, dan kenyamanan maksimal untuk acara penting Anda.'),
            'regular_title'            => AppInfo::get('regular_title',            'Ruangan Regular'),
            'regular_description'      => AppInfo::get('regular_description',      ''),
            'regular_card_description' => AppInfo::get('regular_card_description', 'Ruangan standar dengan fasilitas lengkap dan harga terjangkau, perfect untuk gaming session sehari-hari.'),
            'about_title'              => AppInfo::get('about_title',              'Informasi W Arena!!'),
            'about_description'        => AppInfo::get('about_description',        ''),
            // Foto carousel — ambil dari storage jika sudah diupload
            'carousel_foto_1'          => AppInfo::get('carousel_foto_1', ''),
            'carousel_caption_1'       => AppInfo::get('carousel_caption_1', 'Suasana W Arena'),
            'carousel_foto_2'          => AppInfo::get('carousel_foto_2', ''),
            'carousel_caption_2'       => AppInfo::get('carousel_caption_2', 'Ruang Gaming VVIP'),
            'carousel_foto_3'          => AppInfo::get('carousel_foto_3', ''),
            'carousel_caption_3'       => AppInfo::get('carousel_caption_3', 'Fasilitas W Arena'),
        ];

        return view('admin.kelola-informasi', compact('settings'));
    }

     public function updateInformasi(Request $request)
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
 
        $keys = [
            'vvip_title', 'vvip_description', 'vvip_card_description',
            'regular_title', 'regular_description', 'regular_card_description',
            'about_title', 'about_description',
        ];
 
        // Simpan caption galeri secara dinamis
        $totalFoto = (int) AppInfo::get('carousel_total', 3);
        for ($i = 1; $i <= $totalFoto; $i++) {
            $keys[] = 'carousel_caption_' . $i;
        }
 
        foreach ($keys as $key) {
            if ($request->has($key)) {
                AppInfo::set($key, $request->input($key));
            }
        }
 
        return redirect()->back()->with('success', 'Informasi berhasil disimpan!');
    }
 
    public function uploadCarousel(Request $request)
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
 
        $isNew = $request->input('is_new', 0);
        $slot  = (int) $request->input('slot', 1);
 
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,jpg,png,webp|max:3072',
        ]);
 
        // Jika foto baru (tambah slot), update total
        if ($isNew) {
            $currentTotal = (int) AppInfo::get('carousel_total', 3);
            $slot = $currentTotal + 1;
            AppInfo::set('carousel_total', $slot);
        }
 
        $key     = 'carousel_foto_' . $slot;
        $oldPath = AppInfo::get($key, '');
 
        // Hapus foto lama jika ada
        if ($oldPath && Storage::exists('public/carousel/' . $oldPath)) {
            Storage::delete('public/carousel/' . $oldPath);
        }
 
        // Simpan foto baru
        $file     = $request->file('foto');
        $fileName = 'carousel_' . $slot . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/carousel', $fileName);
 
        AppInfo::set($key, $fileName);
 
        return redirect()->back()
            ->with('success', 'Foto berhasil ' . ($isNew ? 'ditambahkan!' : 'diperbarui!'))
            ->with('active_tab', 'carousel');
    }
 
    public function deleteCarousel(Request $request)
    {
        if ($redirect = $this->checkAdminAuth()) return $redirect;
 
        $request->validate(['slot' => 'required|integer|min:1']);
        $slot = (int) $request->input('slot');
        $key  = 'carousel_foto_' . $slot;
 
        $oldPath = AppInfo::get($key, '');
        if ($oldPath && Storage::exists('public/carousel/' . $oldPath)) {
            Storage::delete('public/carousel/' . $oldPath);
        }
 
        AppInfo::set($key, '');
 
        return redirect()->back()
            ->with('success', 'Foto berhasil dihapus!')
            ->with('active_tab', 'carousel');
    }
}
 