<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display incoming booking transactions.
     */
    public function index(Request $request): View
    {
        $pencarian = trim($request->string('cari')->toString());
        $status = $request->string('status')->toString();

        $bookings = Booking::query()
            ->with('motor')
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery
                        ->where('kode_booking', 'like', "%{$pencarian}%")
                        ->orWhere('nama_penyewa', 'like', "%{$pencarian}%")
                        ->orWhere('no_wa', 'like', "%{$pencarian}%");
                });
            })
            ->when(array_key_exists($status, Booking::DAFTAR_STATUS), function ($query) use ($status): void {
                $query->where('status_booking', $status);
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = Booking::query()
            ->selectRaw('status_booking, COUNT(*) as total')
            ->groupBy('status_booking')
            ->pluck('total', 'status_booking');

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'pencarian' => $pencarian,
            'status' => $status,
            'statusCounts' => $statusCounts,
            'totalSemua' => (int) $statusCounts->sum(),
        ]);
    }

    /**
     * Approve a pending booking and mark the motorcycle as rented.
     */
    public function approve(Booking $booking): RedirectResponse
    {
        $error = DB::transaction(function () use ($booking): ?string {
            $bookingTerkunci = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($bookingTerkunci->status_booking !== Booking::STATUS_PENDING) {
                return 'Pesanan ini sudah diproses sebelumnya.';
            }

            $motor = Motor::query()->whereKey($bookingTerkunci->motor_id)->lockForUpdate()->firstOrFail();

            if ($motor->status !== Motor::STATUS_TERSEDIA) {
                return 'Unit '.$motor->nama_motor.' sedang tidak tersedia. Selesaikan atau tolak pesanan lain terlebih dahulu.';
            }

            $bookingTerkunci->update(['status_booking' => Booking::STATUS_DISETUJUI]);
            $motor->update(['status' => Motor::STATUS_DISEWA]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Pesanan '.$booking->kode_booking.' disetujui. Unit motor kini berstatus disewa.');
    }

    /**
     * Reject a pending booking.
     */
    public function reject(Booking $booking): RedirectResponse
    {
        if ($booking->status_booking !== Booking::STATUS_PENDING) {
            return back()->with('error', 'Hanya pesanan yang masih menunggu verifikasi yang dapat ditolak.');
        }

        $booking->update(['status_booking' => Booking::STATUS_DITOLAK]);

        return back()->with('success', 'Pesanan '.$booking->kode_booking.' telah ditolak.');
    }

    /**
     * Mark an approved booking as currently running.
     */
    public function start(Booking $booking): RedirectResponse
    {
        $error = DB::transaction(function () use ($booking): ?string {
            $bookingTerkunci = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($bookingTerkunci->status_booking !== Booking::STATUS_DISETUJUI) {
                return 'Hanya pesanan yang sudah disetujui yang dapat dimulai.';
            }

            $motor = Motor::query()->whereKey($bookingTerkunci->motor_id)->lockForUpdate()->firstOrFail();

            if ($motor->status === Motor::STATUS_MAINTENANCE) {
                return 'Unit '.$motor->nama_motor.' sedang dalam perawatan dan tidak dapat digunakan.';
            }

            $bookingTerkunci->update(['status_booking' => Booking::STATUS_BERJALAN]);
            $motor->update(['status' => Motor::STATUS_DISEWA]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Sewa '.$booking->kode_booking.' resmi dimulai.');
    }

    /**
     * Complete a rental and return the motorcycle to the available fleet.
     */
    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'denda_keterlambatan' => ['nullable', 'integer', 'min:0', 'max:10000000'],
        ], [
            'denda_keterlambatan.integer' => 'Denda keterlambatan harus berupa angka.',
            'denda_keterlambatan.min' => 'Denda keterlambatan tidak boleh bernilai negatif.',
            'denda_keterlambatan.max' => 'Denda keterlambatan maksimal Rp 10.000.000.',
        ]);

        $denda = (int) ($validated['denda_keterlambatan'] ?? 0);

        $error = DB::transaction(function () use ($booking, $denda): ?string {
            $bookingTerkunci = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! in_array($bookingTerkunci->status_booking, [Booking::STATUS_DISETUJUI, Booking::STATUS_BERJALAN], true)) {
                return 'Pesanan ini belum dapat diselesaikan karena statusnya belum aktif.';
            }

            $motor = Motor::query()->whereKey($bookingTerkunci->motor_id)->lockForUpdate()->firstOrFail();

            $bookingTerkunci->update([
                'status_booking' => Booking::STATUS_SELESAI,
                'denda_keterlambatan' => $denda,
            ]);

            $motor->update(['status' => Motor::STATUS_TERSEDIA]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        $pesan = 'Sewa '.$booking->kode_booking.' selesai. Unit motor kembali tersedia.';

        if ($denda > 0) {
            $pesan .= ' Denda keterlambatan Rp '.number_format($denda, 0, ',', '.').' telah dicatat.';
        }

        return back()->with('success', $pesan);
    }
}
