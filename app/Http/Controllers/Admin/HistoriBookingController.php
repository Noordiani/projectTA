<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoriBookingController extends Controller
{
    public function index(Request $request)
    {
        $bulan  = $request->input('bulan', '');
        $jenis  = $request->input('jenis', '');
        $status = $request->input('status', '');

        // Query dasar
        $baseQuery = Order::with(['room.typeRoom']);

        // FIX UTAMA: Gunakan whereYear + whereMonth agar kompatibel
        // dengan semua tipe kolom (DATE, DATETIME, TIMESTAMP)
        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $carbonBulan = Carbon::createFromFormat('Y-m', $bulan);
            $baseQuery->whereYear('date', $carbonBulan->year)
                      ->whereMonth('date', $carbonBulan->month);
        }

        // Filter jenis ruangan
        if ($jenis) {
            $baseQuery->whereHas('room.typeRoom', function ($q) use ($jenis) {
                $q->where('name', $jenis);
            });
        }

        // Ambil semua data (tanpa filter status) untuk summary cards
        $allData = (clone $baseQuery)->get();

        $totalBooking    = $allData->count();
        $totalHari       = $allData->pluck('date')->unique()->count();
        $totalPendapatan = $allData->where('status', 'confirmed')->sum('total_price');

        // Terapkan filter status HANYA untuk tabel
        $tableQuery = clone $baseQuery;
        if ($status) {
            $tableQuery->where('status', $status);
        }

        $orders = $tableQuery->orderBy('date', 'desc')
            ->paginate(10)
            ->appends($request->only(['bulan', 'jenis', 'status']));

        return view('admin.histori-booking', compact(
            'orders',
            'bulan',
            'jenis',
            'status',
            'totalBooking',
            'totalHari',
            'totalPendapatan'
        ));
    }

    public function export(Request $request)
    {
        return back()->with('info', 'Fitur ekspor PDF akan segera tersedia.');
    }
}