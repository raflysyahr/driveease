<?php
// app/Models/Pesanan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_booking', 'user_id', 'kendaraan_id',
        'tanggal_mulai', 'tanggal_selesai', 'durasi_hari',
        'lokasi_pickup', 'alamat_detail', 'dengan_sopir', 'catatan',
        'nama_penyewa', 'no_hp', 'email_penyewa', 'nik_penyewa',
        'harga_kendaraan', 'harga_sopir', 'biaya_pickup', 'diskon',
        'kode_promo', 'total_harga', 'status',
        'metode_bayar', 'status_bayar', 'dibayar_pada', 'bukti_bayar',
        'dikembalikan_pada', 'catatan_kembali', 'denda',
    ];

    protected $casts = [
        'tanggal_mulai'     => 'date',
        'tanggal_selesai'   => 'date',
        'dibayar_pada'      => 'datetime',
        'dikembalikan_pada' => 'datetime',
        'dengan_sopir'      => 'boolean',
    ];

    // Status colors untuk UI
    public static array $statusColors = [
        'pending'      => 'badge-amber',
        'dikonfirmasi' => 'badge-blue',
        'aktif'        => 'badge-green',
        'selesai'      => 'badge-slate',
        'dibatalkan'   => 'badge-red',
    ];

    public static array $statusLabels = [
        'pending'      => 'Menunggu',
        'dikonfirmasi' => 'Dikonfirmasi',
        'aktif'        => 'Berlangsung',
        'selesai'      => 'Selesai',
        'dibatalkan'   => 'Dibatalkan',
    ];

    // ── RELATIONS ──────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function review(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ── BOOT ───────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        // Auto-generate kode booking
        static::creating(function (Pesanan $pesanan) {
            do {
                $kode = 'DRV-' . strtoupper(substr(uniqid(), -6));
            } while (static::where('kode_booking', $kode)->exists());

            $pesanan->kode_booking = $kode;
        });

        // Update status kendaraan saat pesanan diubah
        static::updated(function (Pesanan $pesanan) {
            if ($pesanan->wasChanged('status')) {
                $kendaraan = $pesanan->kendaraan;
                if ($pesanan->status === 'aktif') {
                    $kendaraan->update(['status' => 'disewa']);
                } elseif (in_array($pesanan->status, ['selesai', 'dibatalkan'])) {
                    $kendaraan->update(['status' => 'tersedia']);
                }
            }
        });
    }

    // ── HELPERS ────────────────────────────────────────────────────────────

    public function getBadgeClassAttribute(): string
    {
        return self::$statusColors[$this->status] ?? 'badge-slate';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }

    public function getTotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function hitungTotal(): int
    {
        $perHari = $this->harga_kendaraan + ($this->dengan_sopir ? $this->harga_sopir : 0);
        return ($perHari * $this->durasi_hari) + $this->biaya_pickup - $this->diskon;
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, ['pending', 'dikonfirmasi'])
            && $this->tanggal_mulai->isAfter(now()->addHours(24));
    }

    public function sudahBisaDiulas(): bool
    {
        return $this->status === 'selesai' && $this->review()->doesntExist();
    }
}
