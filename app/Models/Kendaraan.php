<?php
// app/Models/Kendaraan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Kendaraan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kendaraan';

    protected $fillable = [
        'nama', 'slug', 'plat_nomor', 'kategori', 'kapasitas',
        'transmisi', 'bahan_bakar', 'tahun', 'harga_per_hari',
        'harga_driver', 'fitur', 'deskripsi', 'foto_utama',
        'foto_galeri', 'status', 'km_saat_ini', 'service_berikutnya',
        'asuransi_expire', 'rating', 'total_sewa',
    ];

    protected $casts = [
        'fitur'              => 'array',
        'foto_galeri'        => 'array',
        'service_berikutnya' => 'date',
        'asuransi_expire'    => 'date',
        'rating'             => 'decimal:2',
    ];

    // ── RELATIONS ──────────────────────────────────────────────────────────

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ── SCOPES ─────────────────────────────────────────────────────────────

    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    public function scopeByKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // ── HELPERS ────────────────────────────────────────────────────────────

    /**
     * Cek apakah kendaraan tersedia di rentang tanggal tertentu.
     */
    public function tersediaDi(string $mulai, string $selesai): bool
    {
        if ($this->status !== 'tersedia') return false;

        $konflik = $this->pesanan()
            ->whereIn('status', ['dikonfirmasi', 'aktif'])
            ->where(function ($q) use ($mulai, $selesai) {
                $q->whereBetween('tanggal_mulai', [$mulai, $selesai])
                  ->orWhereBetween('tanggal_selesai', [$mulai, $selesai])
                  ->orWhere(function ($q2) use ($mulai, $selesai) {
                      $q2->where('tanggal_mulai', '<=', $mulai)
                         ->where('tanggal_selesai', '>=', $selesai);
                  });
            })
            ->exists();

        return !$konflik;
    }

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_hari, 0, ',', '.');
    }

    public function isAsuransiHampirHabis(): bool
    {
        return $this->asuransi_expire && $this->asuransi_expire->diffInDays(now()) <= 14;
    }
}
