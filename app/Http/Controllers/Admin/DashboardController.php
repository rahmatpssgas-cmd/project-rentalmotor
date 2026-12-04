<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function __invoke(): View
    {
        $totalArmada = Motor::query()->count();
        $totalTersedia = Motor::query()->where('status', Motor::STATUS_TERSEDIA)->count();
        $totalDisewa = Motor::query()->where('status', Motor::STATUS_DISEWA)->count();
        $totalMaintenance = Motor::query()->where('status', Motor::STATUS_MAINTENANCE)->count();
        $pesananPending = Booking::query()->where('status_booking', Booking::STATUS_PENDING)->count();
        $pesananBerjalan = Booking::query()
            ->whereIn('status_booking', [Booking::STATUS_DISETUJUI, Booking::STATUS_BERJALAN])
            ->count();
        $totalSelesai = Booking::query()->where('status_booking', Booking::STATUS_SELESAI)->count();

        $totalPendapatan = (int) Booking::query()
            ->where('status_booking', Booking::STATUS_SELESAI)
            ->selectRaw('COALESCE(SUM(total_harga + denda_keterlambatan), 0) as total')
            ->value('total');

        $bookingTerbaru = Booking::query()
            ->with('motor')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $pesananMenunggu = Booking::query()
            ->with('motor')
            ->where('status_booking', Booking::STATUS_PENDING)
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        $statusArmada = Motor::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'totalArmada' => $totalArmada,
            'totalTersedia' => $totalTersedia,
            'totalDisewa' => $totalDisewa,
            'totalMaintenance' => $totalMaintenance,
            'pesananPending' => $pesananPending,
            'pesananBerjalan' => $pesananBerjalan,
            'totalSelesai' => $totalSelesai,
            'totalPendapatan' => $totalPendapatan,
            'bookingTerbaru' => $bookingTerbaru,
            'pesananMenunggu' => $pesananMenunggu,
            'statusArmada' => $statusArmada,
        ]);
    }
}
