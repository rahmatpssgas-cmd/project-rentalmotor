<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMotorRequest;
use App\Http\Requests\UpdateMotorRequest;
use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MotorController extends Controller
{
    /**
     * Display the motorcycle fleet.
     */
    public function index(Request $request): View
    {
        $pencarian = trim($request->string('cari')->toString());
        $status = $request->string('status')->toString();

        $motors = Motor::query()
            ->withCount('bookings')
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery
                        ->where('nama_motor', 'like', "%{$pencarian}%")
                        ->orWhere('merk', 'like', "%{$pencarian}%")
                        ->orWhere('plat_nomor', 'like', "%{$pencarian}%");
                });
            })
            ->when(array_key_exists($status, Motor::DAFTAR_STATUS), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderBy('nama_motor')
            ->paginate(10)
            ->withQueryString();

        return view('admin.motors.index', [
            'motors' => $motors,
            'pencarian' => $pencarian,
            'status' => $status,
            'totalArmada' => Motor::query()->count(),
            'totalTersedia' => Motor::query()->where('status', Motor::STATUS_TERSEDIA)->count(),
            'totalDisewa' => Motor::query()->where('status', Motor::STATUS_DISEWA)->count(),
            'totalMaintenance' => Motor::query()->where('status', Motor::STATUS_MAINTENANCE)->count(),
        ]);
    }

    /**
     * Show the form for creating a new motorcycle.
     */
    public function create(): View
    {
        return view('admin.motors.create', [
            'motor' => new Motor,
        ]);
    }

    /**
     * Store a newly created motorcycle.
     */
    public function store(StoreMotorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('motors', 'public');
        }

        $motor = Motor::query()->create($data);

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Unit '.$motor->nama_motor.' berhasil ditambahkan ke armada.');
    }

    /**
     * Show the form for editing a motorcycle.
     */
    public function edit(Motor $motor): View
    {
        return view('admin.motors.edit', [
            'motor' => $motor,
        ]);
    }

    /**
     * Update the specified motorcycle.
     */
    public function update(UpdateMotorRequest $request, Motor $motor): RedirectResponse
    {
        $data = $request->validated();

        if ($this->statusChangeIsBlocked($motor, $data['status'])) {
            return back()
                ->withInput()
                ->withErrors(['status' => 'Status unit tidak dapat diubah karena masih ada sewa yang aktif. Selesaikan sewa terlebih dahulu.']);
        }

        if ($request->hasFile('foto')) {
            $this->deleteStoredPhoto($motor->foto);
            $data['foto'] = $request->file('foto')->store('motors', 'public');
        } else {
            unset($data['foto']);
        }

        $motor->update($data);

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Data unit '.$motor->nama_motor.' berhasil diperbarui.');
    }

    /**
     * Update only the motorcycle status from the fleet table.
     */
    public function updateStatus(Request $request, Motor $motor): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Motor::DAFTAR_STATUS))],
        ], [
            'status.required' => 'Status unit wajib dipilih.',
            'status.in' => 'Status unit tidak tersedia.',
        ]);

        if ($this->statusChangeIsBlocked($motor, $validated['status'])) {
            return back()->with('error', 'Status unit tidak dapat diubah karena masih ada sewa yang aktif.');
        }

        $motor->update(['status' => $validated['status']]);

        return back()->with('success', 'Status '.$motor->nama_motor.' berhasil diubah menjadi '.$motor->statusLabel().'.');
    }

    /**
     * Remove the specified motorcycle from the fleet.
     */
    public function destroy(Motor $motor): RedirectResponse
    {
        if ($motor->bookings()->exists()) {
            return back()->with('error', 'Unit '.$motor->nama_motor.' tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        $this->deleteStoredPhoto($motor->foto);
        $motor->delete();

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Unit '.$motor->nama_motor.' berhasil dihapus dari armada.');
    }

    /**
     * Determine whether changing the status would conflict with an active rental.
     */
    private function statusChangeIsBlocked(Motor $motor, string $newStatus): bool
    {
        if ($motor->status !== Motor::STATUS_DISEWA || $newStatus === Motor::STATUS_DISEWA) {
            return false;
        }

        return $motor->bookings()
            ->whereIn('status_booking', [Booking::STATUS_DISETUJUI, Booking::STATUS_BERJALAN])
            ->exists();
    }

    /**
     * Delete a locally stored motorcycle photo.
     */
    private function deleteStoredPhoto(?string $foto): void
    {
        if (blank($foto) || Str::startsWith($foto, ['images/', 'http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($foto);
    }
}
