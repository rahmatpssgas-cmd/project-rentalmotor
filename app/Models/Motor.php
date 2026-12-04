<?php

namespace App\Models;

use Database\Factories\MotorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'nama_motor',
    'merk',
    'plat_nomor',
    'transmisi',
    'cc',
    'harga_per_hari',
    'foto',
    'deskripsi',
    'status',
])]
class Motor extends Model
{
    /** @use HasFactory<MotorFactory> */
    use HasFactory;

    public const STATUS_TERSEDIA = 'tersedia';

    public const STATUS_DISEWA = 'disewa';

    public const STATUS_MAINTENANCE = 'maintenance';

    /**
     * @var array<string, string>
     */
    public const DAFTAR_STATUS = [
        self::STATUS_TERSEDIA => 'Tersedia',
        self::STATUS_DISEWA => 'Disewa',
        self::STATUS_MAINTENANCE => 'Maintenance',
    ];

    /**
     * @var array<int, string>
     */
    public const DAFTAR_TRANSMISI = ['Matic', 'Manual', 'Listrik'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cc' => 'integer',
            'harga_per_hari' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function statusLabel(): string
    {
        return self::DAFTAR_STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function isTersedia(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }

    protected function hargaPerHariFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format($this->harga_per_hari, 0, ',', '.'));
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (blank($this->foto)) {
                return asset('images/motor-placeholder.svg');
            }

            if (Str::startsWith($this->foto, ['http://', 'https://'])) {
                return $this->foto;
            }

            if (Str::startsWith($this->foto, 'images/')) {
                return asset($this->foto);
            }

            return Storage::disk('public')->url($this->foto);
        });
    }
}
