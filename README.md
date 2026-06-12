# 🚗 DriveEase — Sistem Rental Mobil

Aplikasi web rental mobil modern berbasis **Laravel + Livewire + Alpine.js**, didesain untuk mobile dan desktop dengan sistem modal global yang konsisten di semua halaman.

---

## 🏗️ Struktur Proyek

```
rental-mobil/
├── app/
│   ├── Livewire/
│   │   └── BookingWizard.php         ← Wizard pemesanan 4 langkah
│   ├── Models/
│   │   ├── Kendaraan.php             ← Model armada
│   │   └── Pesanan.php               ← Model pesanan
│   └── Http/Controllers/
│       ├── AuthController.php
│       ├── BookingController.php
│       └── ArmadaController.php
│
├── database/migrations/
│   └── create_rental_tables.php      ← Semua tabel
│
├── resources/views/
│   ├── components/
│   │   └── layout.blade.php          ← Layout utama (navbar, footer, modal, toast)
│   ├── pages/
│   │   ├── home.blade.php            ← Landing page
│   │   ├── armada.blade.php          ← Daftar armada + filter
│   │   ├── armada-detail.blade.php   ← Detail kendaraan
│   │   ├── booking.blade.php         ← Halaman booking (Livewire)
│   │   ├── dashboard.blade.php       ← Dashboard customer
│   │   ├── pesanan.blade.php         ← Riwayat pesanan
│   │   ├── profil.blade.php          ← Profil pengguna
│   │   └── admin.blade.php           ← Panel admin
│   ├── livewire/
│   │   └── booking-wizard.blade.php  ← Tampilan wizard
│   └── auth/
│       └── login.blade.php           ← Halaman login
│
└── routes/web.php                    ← Semua route
```

---

## 🚀 Instalasi

### 1. Buat project Laravel baru
```bash
composer create-project laravel/laravel driveease
cd driveease
```

### 2. Install dependensi
```bash
# Livewire
composer require livewire/livewire

# Alpine.js sudah di-load via CDN di layout

# (Opsional) Laravel Breeze untuk auth
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### 3. Copy semua file dari proyek ini
Salin seluruh file ke direktori Laravel Anda sesuai struktur di atas.

### 4. Konfigurasi `.env`
```env
APP_NAME=DriveEase
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=driveease
DB_USERNAME=root
DB_PASSWORD=

# Mail (untuk notifikasi)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_FROM_ADDRESS="noreply@driveease.id"
MAIL_FROM_NAME="DriveEase"
```

### 5. Migrasi database
```bash
php artisan migrate
php artisan db:seed   # (setelah membuat seeder)
```

### 6. Daftarkan Livewire component
Di `app/Providers/AppServiceProvider.php` atau gunakan auto-discovery Livewire v3 (otomatis).

### 7. Jalankan server
```bash
php artisan serve
```

---

## ✨ Fitur Utama

### 🎯 Pelanggan
| Fitur | Keterangan |
|-------|-----------|
| **Landing Page** | Hero dengan search cepat, armada populer, ulasan |
| **Daftar Armada** | Filter kategori/kapasitas/harga, real-time search |
| **Detail Kendaraan** | Galeri, spesifikasi, estimasi harga, ulasan |
| **Booking Wizard** | 4 langkah: Pilih → Detail → Data Diri → Bayar |
| **Dashboard** | Pesanan aktif, riwayat, rewards, promo |
| **Riwayat Pesanan** | Lacak, ulasan, sewa lagi, invoice |
| **Profil** | Edit data, upload dokumen, ganti password |

### 🔧 Admin
| Fitur | Keterangan |
|-------|-----------|
| **Dashboard Admin** | KPI: pendapatan, pesanan aktif, armada, customer baru |
| **Manajemen Pesanan** | Tabel lengkap, filter status, konfirmasi/batalkan |
| **Manajemen Armada** | Tambah/edit kendaraan, status, jadwal service |
| **Laporan** | Ekspor PDF/Excel/CSV |

### 🪟 Sistem Modal Global
Modal dapat dipanggil dari **halaman mana pun** menggunakan Alpine.js:

```html
<!-- Buka modal -->
<button @click="openModal('namaModal', {data: 'value'})">
    Buka Modal
</button>

<!-- Definisi modal (bisa di mana saja dalam layout) -->
<div x-show="isModalOpen('namaModal')" class="modal-backdrop"
     @click.self="closeModal('namaModal')">
    <div class="modal-box">
        <!-- konten -->
    </div>
    <!-- Akses data: modals.namaModal.data -->
</div>
```

**Ukuran modal tersedia:**
- `modal-box` — default (520px)
- `modal-box modal-sm` — kecil (380px)
- `modal-box modal-lg` — besar (720px)
- `modal-box modal-full` — penuh (95vw)

**Mobile:** modal otomatis menjadi **bottom sheet** (slide dari bawah).

### 🔔 Sistem Toast
Panggil dari mana saja (termasuk Livewire):

```javascript
// Alpine.js (frontend)
addToast('success', 'Judul', 'Pesan opsional')
addToast('error', 'Error!', 'Terjadi kesalahan')
addToast('warning', 'Perhatian', 'Periksa input Anda')
addToast('info', 'Info', 'Informasi tambahan')
```

```php
// Livewire (backend)
$this->dispatch('toast', [
    'type'  => 'success',
    'title' => 'Berhasil!',
    'msg'   => 'Data tersimpan.',
]);
```

---

## 📱 Responsif

| Breakpoint | Layout |
|-----------|--------|
| `> 768px` | Navbar atas + grid 2-3 kolom |
| `≤ 768px` | Bottom navigation + single column + bottom sheet modal |

---

## 🗄️ Struktur Database

| Tabel | Keterangan |
|-------|-----------|
| `users` | Pelanggan & admin (extend default Laravel) |
| `kendaraan` | Data armada dengan status & schedule |
| `pesanan` | Semua transaksi sewa |
| `pembayaran` | Log pembayaran & gateway response |
| `reviews` | Ulasan pelanggan per kendaraan |
| `promos` | Kode promo & diskon |
| `blackout_dates` | Tanggal non-operasional |
| `notifikasi` | Notifikasi in-app per user |

---

## 🎨 Design Tokens

```css
--navy:   #0F172A   /* Background utama */
--navy-2: #1E293B   /* Card/surface */
--navy-3: #334155   /* Divider/border */
--amber:  #F59E0B   /* Aksen primer */
--white:  #F8FAFC   /* Teks utama */
--slate:  #64748B   /* Teks sekunder */
```

**Font:** `Plus Jakarta Sans` (heading) + `Inter` (body)

---

## 📦 Dependencies

```json
{
  "require": {
    "laravel/framework": "^11.0",
    "livewire/livewire": "^3.0"
  },
  "cdn": {
    "alpinejs": "^3.x",
    "google-fonts": "Plus Jakarta Sans + Inter"
  }
}
```

---

## 🔐 Role & Akses

| Role | Akses |
|------|-------|
| `guest` | Beranda, Armada, Detail, Login/Register |
| `customer` | + Dashboard, Pesanan, Profil, Booking |
| `admin` | + Panel Admin (semua fitur management) |

Middleware `role:admin` melindungi rute `/admin/*`.
