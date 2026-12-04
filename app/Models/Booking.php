<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'kode_booking',
    'motor_id',
    'nama_penyewa',
    'no_wa',
    'alamat',
    'tanggal_mulai',
    'tanggal_selesai',
    'durasi_hari',
    'opsi_antar',
    'biaya_antar',
    'total_harga',
    'foto_ktp',
    'foto_sim',
    'metode_pembayaran',
    'status_booking',
    'denda_keterlambatan',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_BERJALAN = 'berjalan';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * @var array<string, string>
     */
    public const DAFTAR_STATUS = [
        self::STATUS_PENDING => 'Menunggu Verifikasi',
        self::STATUS_DISETUJUI => 'Disetujui',
        self::STATUS_BERJALAN => 'Sedang Berjalan',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    /**
     * @var array<int, string>
     */
    public const DAFTAR_METODE_PEMBAYARAN = ['Transfer', 'COD'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'durasi_hari' => 'integer',
            'opsi_antar' => 'boolean',
            'biaya_antar' => 'integer',
            'total_harga' => 'integer',
            'denda_keterlambatan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (blank($booking->kode_booking)) {
                do {
                    $kode = 'BK-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
                } while (self::query()->where('kode_booking', $kode)->exists());

                $booking->kode_booking = $kode;
            }
        });
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    public function statusLabel(): string
    {
        return self::DAFTAR_STATUS[$this->status_booking] ?? ucfirst($this->status_booking);
    }

    public function sudahDibayar(): bool
    {
        return $this->status_booking === self::STATUS_SELESAI;
    }

    protected function totalHargaFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format($this->total_harga, 0, ',', '.'));
    }

    protected function biayaAntarFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format($this->biaya_antar, 0, ',', '.'));
    }

    protected function dendaFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format($this->denda_keterlambatan, 0, ',', '.'));
    }

    protected function fotoKtpUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->resolvePublicUrl($this->foto_ktp, 'images/ktp-placeholder.svg'));
    }

    protected function fotoSimUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->resolvePublicUrl($this->foto_sim, 'images/sim-placeholder.svg'));
    }

    public function hariTerlambat(): int
    {
        if (! $this->tanggal_selesai->isPast()) {
            return 0;
        }

        return (int) $this->tanggal_selesai->startOfDay()->diffInDays(now()->startOfDay());
    }

    private function resolvePublicUrl(?string $path, string $fallback): string
    {
        if (blank($path)) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
