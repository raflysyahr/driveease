<?php
// database/migrations/2024_01_01_000001_create_rental_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── USERS (extend default) ──────────────────────────────────────────
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('nik', 16)->nullable()->after('phone');
            $table->string('role')->default('customer')->after('nik'); // customer | admin
            $table->integer('reward_points')->default(0)->after('role');
            $table->string('avatar')->nullable()->after('reward_points');
        });

        // ── KENDARAAN ───────────────────────────────────────────────────────
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                         // Toyota Alphard
            $table->string('slug')->unique();               // toyota-alphard
            $table->string('plat_nomor', 12)->unique();     // B 1234 AB
            $table->string('kategori');                     // MPV Premium | SUV | City Car
            $table->integer('kapasitas');                   // 7
            $table->string('transmisi')->default('automatic'); // automatic | manual
            $table->string('bahan_bakar')->default('bensin'); // bensin | diesel | hybrid
            $table->integer('tahun');
            $table->integer('harga_per_hari');              // dalam rupiah
            $table->integer('harga_driver')->default(200000);
            $table->json('fitur')->nullable();              // ["AC", "Sunroof", ...]
            $table->text('deskripsi')->nullable();
            $table->string('foto_utama')->nullable();
            $table->json('foto_galeri')->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'service', 'nonaktif'])
                  ->default('tersedia');
            $table->integer('km_saat_ini')->default(0);
            $table->date('service_berikutnya')->nullable();
            $table->date('asuransi_expire')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_sewa')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // ── PESANAN ─────────────────────────────────────────────────────────
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 12)->unique(); // DRV-A1B2C3
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->onDelete('restrict');

            // Jadwal
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('durasi_hari');

            // Lokasi
            $table->string('lokasi_pickup');
            $table->text('alamat_detail')->nullable();

            // Opsi
            $table->boolean('dengan_sopir')->default(false);
            $table->text('catatan')->nullable();

            // Data penyewa (snapshot)
            $table->string('nama_penyewa');
            $table->string('no_hp', 20);
            $table->string('email_penyewa');
            $table->string('nik_penyewa', 16);

            // Harga
            $table->integer('harga_kendaraan');    // per hari
            $table->integer('harga_sopir');        // per hari (0 jika tanpa sopir)
            $table->integer('biaya_pickup');       // biaya antar-jemput
            $table->integer('diskon')->default(0);
            $table->string('kode_promo')->nullable();
            $table->integer('total_harga');

            // Status
            $table->enum('status', [
                'pending',      // baru dibuat, belum dikonfirmasi
                'dikonfirmasi', // admin konfirmasi
                'aktif',        // sedang berjalan
                'selesai',      // sudah dikembalikan
                'dibatalkan',   // dibatalkan
            ])->default('pending');

            // Pembayaran
            $table->enum('metode_bayar', ['transfer', 'qris', 'ewallet', 'tunai'])->nullable();
            $table->enum('status_bayar', ['belum', 'sebagian', 'lunas'])->default('belum');
            $table->timestamp('dibayar_pada')->nullable();
            $table->string('bukti_bayar')->nullable();

            // Pengembalian
            $table->timestamp('dikembalikan_pada')->nullable();
            $table->text('catatan_kembali')->nullable();
            $table->integer('denda')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'tanggal_mulai']);
            $table->index('kode_booking');
            $table->index(['user_id', 'status']);
        });

        // ── PEMBAYARAN LOG ──────────────────────────────────────────────────
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->string('reference')->nullable(); // nomor referensi bank/gateway
            $table->enum('metode', ['transfer', 'qris', 'ewallet', 'tunai']);
            $table->integer('jumlah');
            $table->enum('status', ['pending', 'success', 'failed', 'refund'])->default('pending');
            $table->json('gateway_response')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();
        });

        // ── REVIEW ──────────────────────────────────────────────────────────
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->onDelete('cascade');
            $table->tinyInteger('rating'); // 1-5
            $table->text('komentar')->nullable();
            $table->json('foto')->nullable();
            $table->boolean('dibalas')->default(false);
            $table->text('balasan_admin')->nullable();
            $table->timestamps();
        });

        // ── PROMO ───────────────────────────────────────────────────────────
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();   // WEEKEND20
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', ['persen', 'nominal']); // diskon persen / nominal
            $table->integer('nilai');                    // 20 (persen) atau 50000 (nominal)
            $table->integer('min_harga')->default(0);    // min. order
            $table->integer('max_diskon')->nullable();   // cap diskon
            $table->integer('kuota')->nullable();
            $table->integer('terpakai')->default(0);
            $table->boolean('aktif')->default(true);
            $table->date('berlaku_mulai');
            $table->date('berlaku_sampai');
            $table->timestamps();
        });

        // ── BLACKLIST TANGGAL (non-operasional) ────────────────────────────
        Schema::create('blackout_dates', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('alasan')->nullable();
            $table->timestamps();
        });

        // ── NOTIFIKASI ──────────────────────────────────────────────────────
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('judul');
            $table->text('pesan');
            $table->string('tipe')->default('info'); // info | success | warning | danger
            $table->string('link')->nullable();
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('blackout_dates');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('kendaraan');
    }
};
