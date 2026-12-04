<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the motorcycle catalog with optional filters.
     */
    public function index(Request $request): View
    {
        $pencarian = trim($request->string('cari')->toString());
        $transmisi = $request->string('transmisi')->toString();

        $motors = Motor::query()
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery
                        ->where('nama_motor', 'like', "%{$pencarian}%")
                        ->orWhere('merk', 'like', "%{$pencarian}%")
                        ->orWhere('plat_nomor', 'like', "%{$pencarian}%");
                });
            })
            ->when(in_array($transmisi, Motor::DAFTAR_TRANSMISI, true), function ($query) use ($transmisi): void {
                $query->where('transmisi', $transmisi);
            })
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 ELSE 1 END")
            ->orderBy('nama_motor')
            ->get();

        return view('home', [
            'motors' => $motors,
            'pencarian' => $pencarian,
            'transmisi' => $transmisi,
            'totalArmada' => Motor::query()->count(),
            'totalTersedia' => Motor::query()->where('status', Motor::STATUS_TERSEDIA)->count(),
            'hargaTermurah' => Motor::query()->min('harga_per_hari') ?? 0,
        ]);
    }
}
