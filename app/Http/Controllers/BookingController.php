<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show the booking form for a motorcycle.
     */
    public function create(Motor $motor): View|RedirectResponse
    {
        if (! $motor->isTersedia()) {
            return redirect()
                ->route('home')
                ->with('error', 'Maaf, unit '.$motor->nama_motor.' sedang tidak tersedia untuk disewa.');
        }

        return view('bookings.create', [
            'motor' => $motor,
            'biayaAntar' => (int) config('rental.biaya_antar'),
        ]);
    }

    /**
     * Store a new booking from the public form.
     */
    public function store(StoreBookingRequest $request, Motor $motor): RedirectResponse
    {
        $validated = $request->validated();

        if (! $motor->isTersedia()) {
            return redirect()
                ->route('home')
                ->with('error', 'Maaf, unit '.$motor->nama_motor.' baru saja disewa pelanggan lain.');
        }

        $tanggalMulai = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $tanggalSelesai = Carbon::parse($validated['tanggal_selesai'])->startOfDay();
        $durasiHari = (int) $tanggalMulai->diffInDays($tanggalSelesai) + 1;

        $opsiAntar = $request->boolean('opsi_antar');
        $biayaAntar = $opsiAntar ? (int) config('rental.biaya_antar') : 0;
        $totalHarga = ($motor->harga_per_hari * $durasiHari) + $biayaAntar;

        $booking = DB::transaction(function () use ($request, $motor, $validated, $tanggalMulai, $tanggalSelesai, $durasiHari, $opsiAntar, $biayaAntar, $totalHarga): ?Booking {
            $motorTerkunci = Motor::query()->whereKey($motor->id)->lockForUpdate()->firstOrFail();

            if (! $motorTerkunci->isTersedia()) {
                return null;
            }

            $fotoKtp = $request->file('foto_ktp')->store('bookings/ktp', 'public');
            $fotoSim = $request->file('foto_sim')->store('bookings/sim', 'public');

            return Booking::query()->create([
                'motor_id' => $motorTerkunci->id,
                'nama_penyewa' => $validated['nama_penyewa'],
                'no_wa' => $validated['no_wa'],
                'alamat' => $validated['alamat'],
                'tanggal_mulai' => $tanggalMulai->toDateString(),
                'tanggal_selesai' => $tanggalSelesai->toDateString(),
                'durasi_hari' => $durasiHari,
                'opsi_antar' => $opsiAntar,
                'biaya_antar' => $biayaAntar,
                'total_harga' => $totalHarga,
                'foto_ktp' => $fotoKtp,
                'foto_sim' => $fotoSim,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_booking' => Booking::STATUS_PENDING,
                'denda_keterlambatan' => 0,
            ]);
        });

        if ($booking === null) {
            return redirect()
                ->route('home')
                ->with('error', 'Maaf, unit '.$motor->nama_motor.' baru saja disewa pelanggan lain.');
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat. Silakan simpan kode booking Anda dan tunggu verifikasi admin.');
    }

    /**
     * Display the invoice for a booking.
     */
    public function show(Booking $booking): View
    {
        $booking->load('motor');

        return view('bookings.show', [
            'booking' => $booking,
            'whatsappUrl' => $this->whatsappUrl($booking),
        ]);
    }

    /**
     * Search a booking by its code.
     */
    public function check(Request $request): View|RedirectResponse
    {
        $kodeBooking = Str::upper(trim($request->string('kode_booking')->toString()));

        if ($kodeBooking === '') {
            return view('bookings.check');
        }

        $booking = Booking::query()->where('kode_booking', $kodeBooking)->first();

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['kode_booking' => 'Kode booking tidak ditemukan. Periksa kembali kode yang Anda masukkan.']);
        }

        return redirect()->route('bookings.show', $booking);
    }

    /**
     * Build a WhatsApp chat link containing the booking summary.
     */
    private function whatsappUrl(Booking $booking): string
    {
        $adminNumber = preg_replace('/\D+/', '', (string) config('rental.admin_whatsapp'));

        $pesan = implode("\n", [
            'Halo Admin '.config('rental.nama_rental').',',
            '',
            'Saya ingin mengonfirmasi pesanan rental motor berikut:',
            'Kode Booking: '.$booking->kode_booking,
            'Nama Penyewa: '.$booking->nama_penyewa,
            'Motor: '.$booking->motor->nama_motor.' ('.$booking->motor->plat_nomor.')',
            'Tanggal Sewa: '.$booking->tanggal_mulai->format('d/m/Y').' - '.$booking->tanggal_selesai->format('d/m/Y'),
            'Total: '.$booking->total_harga_formatted,
            '',
            'Mohon dibantu untuk proses verifikasinya. Terima kasih.',
        ]);

        return 'https://wa.me/'.$adminNumber.'?text='.rawurlencode($pesan);
    }
}
