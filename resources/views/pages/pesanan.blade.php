{{-- resources/views/pages/pesanan.blade.php --}}
<x-layout title="Pesanan Saya — DriveEase">

    <div class="container" style="padding-top:2rem; padding-bottom:3rem; max-width:900px;">

        <!-- HEADER -->
        <div style="margin-bottom:2rem;">
            <p class="section-tag">📋 Riwayat</p>
            <h1 style="font-size:1.75rem;font-weight:800;color:var(--white);">Pesanan Saya</h1>
        </div>

        <!-- FILTER TABS -->
        <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:1.5rem;background:var(--navy-2);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:.35rem;" x-data="{tab:'semua'}">
            @foreach([['semua','Semua',6],['aktif','Aktif',1],['selesai','Selesai',4],['dibatalkan','Dibatalkan',1]] as $tab)
            <button
                @click="tab='{{ $tab[0] }}'"
                :class="tab==='{{ $tab[0] }}' ? 'active' : ''"
                style="flex:1;min-width:80px;padding:.5rem .75rem;border-radius:9px;border:none;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.82rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:.4rem;"
                :style="tab==='{{ $tab[0] }}' ? 'background:var(--amber);color:var(--navy);' : 'background:transparent;color:var(--slate-2);'">
                {{ $tab[1] }}
                <span style="font-size:.7rem;opacity:.7;">({{ $tab[2] }})</span>
            </button>
            @endforeach
        </div>

        <!-- SEARCH -->
        <div style="margin-bottom:1.25rem;">
            <input type="text" class="form-control" placeholder="🔍 Cari berdasarkan kode booking atau nama kendaraan...">
        </div>

        <!-- PESANAN LIST -->
        <div style="display:flex;flex-direction:column;gap:1rem;">
            @php
            $pesanan = [
                ['DRV-A1B2C3', 'Honda CR-V Turbo',    'SUV',          '12–15 Jun 2025', 3, 'Rp 1.350.000', 'aktif',      'badge-green', '🚙', true,  false],
                ['DRV-D4E5F6', 'Toyota Alphard',       'MPV Premium',  '1–3 Mei 2025',  2, 'Rp 1.700.000', 'selesai',    'badge-slate', '🚐', false, true],
                ['DRV-G7H8I9', 'Suzuki Ertiga',        'MPV',          '15 Apr 2025',   1, 'Rp 280.000',   'selesai',    'badge-slate', '🚐', false, true],
                ['DRV-J1K2L3', 'Honda Brio',           'City Car',     '2 Mar 2025',    1, 'Rp 180.000',   'selesai',    'badge-slate', '🚗', false, false],
                ['DRV-M4N5O6', 'Toyota Fortuner',      'SUV',          '20 Feb 2025',   2, 'Rp 1.400.000', 'dibatalkan', 'badge-red',   '🚙', false, false],
                ['DRV-P7Q8R9', 'Toyota Innova',        'MPV',          '5 Jan 2025',    3, 'Rp 1.140.000', 'selesai',    'badge-slate', '🚌', false, true],
            ];
            @endphp

            @foreach($pesanan as $p)
            <div class="card" style="overflow:hidden;">
                <!-- Card Header -->
                <div style="background:rgba(255,255,255,0.02); border-bottom:1px solid rgba(255,255,255,0.06); padding:.75rem 1.25rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.5rem;">
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.82rem;color:var(--amber);">{{ $p[0] }}</p>
                        <span class="badge {{ $p[7] }}" style="font-size:.7rem;">{{ ucfirst($p[6]) }}</span>
                    </div>
                    <p style="font-size:.75rem;color:var(--slate-2);">📅 {{ $p[3] }}</p>
                </div>

                <!-- Card Body -->
                <div style="padding:1.1rem 1.25rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <div style="width:52px;height:52px;background:var(--navy-3);border-radius:12px;display:grid;place-items:center;font-size:1.75rem;flex-shrink:0;">{{ $p[8] }}</div>
                        <div>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">{{ $p[1] }}</p>
                            <p style="font-size:.78rem;color:var(--slate-2);">{{ $p[2] }} · {{ $p[4] }} hari</p>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <p class="price-tag" style="font-size:1.2rem;">{{ $p[5] }}</p>
                        <p style="font-size:.72rem;color:var(--slate-2);">Lunas ✓</p>
                    </div>
                </div>

                <!-- Card Footer: Actions -->
                <div style="padding:.75rem 1.25rem; border-top:1px solid rgba(255,255,255,0.06); display:flex; gap:.5rem; flex-wrap:wrap;">

                    @if($p[6] === 'aktif')
                    <button class="btn btn-outline btn-sm"
                        @click="openModal('trackOrder', {kode:'{{ $p[0] }}', car:'{{ $p[1] }}'})">
                        📍 Lacak Pesanan
                    </button>
                    <button class="btn btn-ghost btn-sm"
                        @click="openModal('contactDriver')">
                        💬 Hubungi Sopir
                    </button>
                    @endif

                    @if($p[6] === 'selesai' && $p[10])
                    <button class="btn btn-primary btn-sm"
                        @click="openModal('leaveReview', {car:'{{ $p[1] }}', kode:'{{ $p[0] }}'})">
                        ⭐ Beri Ulasan
                    </button>
                    @endif

                    <button class="btn btn-ghost btn-sm"
                        @click="openModal('orderDetail', {kode:'{{ $p[0] }}', car:'{{ $p[1] }}', total:'{{ $p[5] }}', status:'{{ $p[6] }}'})">
                        📋 Detail
                    </button>

                    @if($p[6] === 'selesai')
                    <button class="btn btn-ghost btn-sm"
                        @click="openModal('bookAgain', {car:'{{ $p[1] }}'})">
                        🔄 Pesan Lagi
                    </button>
                    @endif

                    @if(in_array($p[6], ['pending','dikonfirmasi']))
                    <button class="btn btn-danger btn-sm"
                        @click="openModal('cancelOrder', {kode:'{{ $p[0] }}'})">
                        Batalkan
                    </button>
                    @endif

                    <button class="btn btn-ghost btn-sm">
                        🧾 Unduh Invoice
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         GLOBAL MODALS — dapat dipanggil dari halaman mana pun
    ═══════════════════════════════════════════════════════════ -->

    {{-- ORDER DETAIL MODAL --}}
    <div x-show="isModalOpen('orderDetail')" class="modal-backdrop" @click.self="closeModal('orderDetail')" x-cloak>
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <p class="modal-title">📋 Detail Pesanan <span x-text="modals.orderDetail?.kode ?? ''" style="color:var(--amber);"></span></p>
                <button class="modal-close" @click="closeModal('orderDetail')">✕</button>
            </div>
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                    <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:1rem;">
                        <p style="font-size:.72rem;color:var(--slate-2);margin-bottom:.4rem;">KENDARAAN</p>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);" x-text="modals.orderDetail?.car ?? '-'"></p>
                    </div>
                    <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:1rem;">
                        <p style="font-size:.72rem;color:var(--slate-2);margin-bottom:.4rem;">TOTAL BAYAR</p>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--amber);" x-text="modals.orderDetail?.total ?? '-'"></p>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:.6rem;font-size:.84rem;">
                    @foreach([
                        ['Nama Penyewa','Budi Santoso'],
                        ['No. WhatsApp','+62 812 3456 7890'],
                        ['Tanggal Mulai','12 Juni 2025 · 08:00'],
                        ['Tanggal Selesai','15 Juni 2025 · 17:00'],
                        ['Lokasi Pickup','Kantor DriveEase – Sudirman'],
                        ['Metode Bayar','Transfer Bank BCA'],
                        ['Catatan','Mohon siapkan sabuk pengaman ekstra'],
                    ] as $detail)
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid rgba(255,255,255,0.05);">
                        <span style="color:var(--slate-2);">{{ $detail[0] }}</span>
                        <span style="color:var(--white);font-weight:500;text-align:right;max-width:200px;">{{ $detail[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm">🧾 Unduh Invoice</button>
                <button class="btn btn-ghost" @click="closeModal('orderDetail')">Tutup</button>
            </div>
        </div>
    </div>

    {{-- TRACK ORDER MODAL --}}
    <div x-show="isModalOpen('trackOrder')" class="modal-backdrop" @click.self="closeModal('trackOrder')" x-cloak>
        <div class="modal-box">
            <div class="modal-header">
                <p class="modal-title">📍 Lacak Pesanan</p>
                <button class="modal-close" @click="closeModal('trackOrder')">✕</button>
            </div>
            <div class="modal-body">
                <div style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);border-radius:10px;padding:.9rem;margin-bottom:1.25rem;display:flex;gap:.75rem;align-items:center;">
                    <span style="font-size:1.5rem;">🚗</span>
                    <div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);" x-text="modals.trackOrder?.car ?? ''"></p>
                        <p style="font-size:.78rem;color:var(--success);">● Sedang berjalan</p>
                    </div>
                </div>

                <div style="position:relative;padding-left:2rem;">
                    <div style="position:absolute;left:.65rem;top:0;bottom:0;width:2px;background:rgba(255,255,255,0.08);"></div>
                    @foreach([
                        ['✅','Pesanan Dikonfirmasi','12 Jun, 06:30',true],
                        ['✅','Kendaraan Disiapkan','12 Jun, 07:15',true],
                        ['🚗','Dalam Perjalanan ke Anda','12 Jun, 07:45',true],
                        ['⏳','Masa Sewa Berlangsung','12 Jun 08:00 – 15 Jun 17:00',false],
                        ['⬜','Pengembalian','15 Jun, 17:00',false],
                    ] as $ev)
                    <div style="position:relative;margin-bottom:1rem;">
                        <div style="position:absolute;left:-2rem;width:1.3rem;height:1.3rem;background:{{ $ev[3] ? 'var(--success)':'var(--navy-3)' }};border-radius:50%;display:grid;place-items:center;font-size:.65rem;color:white;">{{ $ev[3] ? '✓' : '' }}</div>
                        <div style="opacity:{{ $ev[3] ? '1':'.5' }};">
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.85rem;color:var(--white);">{{ $ev[1] }}</p>
                            <p style="font-size:.75rem;color:var(--amber);">{{ $ev[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <a href="https://wa.me/6221555501000" class="btn btn-success" style="text-decoration:none;">💬 WhatsApp</a>
                <button class="btn btn-ghost" @click="closeModal('trackOrder')">Tutup</button>
            </div>
        </div>
    </div>

    {{-- LEAVE REVIEW MODAL --}}
    <div x-show="isModalOpen('leaveReview')" class="modal-backdrop" @click.self="closeModal('leaveReview')" x-cloak>
        <div class="modal-box" x-data="{rating:0}">
            <div class="modal-header">
                <p class="modal-title">⭐ Beri Ulasan</p>
                <button class="modal-close" @click="closeModal('leaveReview')">✕</button>
            </div>
            <div class="modal-body">
                <p style="font-size:.88rem;color:var(--slate-2);margin-bottom:1.25rem;" x-text="'Bagaimana pengalaman Anda menyewa ' + (modals.leaveReview?.car ?? '') + '?'"></p>

                <!-- Star Rating -->
                <div style="display:flex;justify-content:center;gap:.5rem;margin-bottom:1.25rem;">
                    <template x-for="i in 5" :key="i">
                        <button @click="rating=i" style="font-size:2rem;background:none;border:none;cursor:pointer;transition:transform .15s;" :style="i<=rating ? 'filter:none;transform:scale(1.1)' : 'filter:grayscale(1);opacity:.4'" x-text="'⭐'"></button>
                    </template>
                </div>
                <p x-show="rating>0" style="text-align:center;font-size:.82rem;color:var(--amber);margin-bottom:1rem;" x-text="['','Mengecewakan','Kurang Memuaskan','Cukup Baik','Sangat Baik','Luar Biasa! ✨'][rating]"></p>

                <div class="form-group">
                    <label class="form-label">Komentar Anda</label>
                    <textarea class="form-control" rows="4" placeholder="Ceritakan pengalaman Anda..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" :disabled="rating===0"
                    :style="rating===0 ? 'opacity:.5;cursor:not-allowed;' : ''"
                    @click="addToast('success','Ulasan Dikirim!','Terima kasih atas ulasan Anda.'); closeModal('leaveReview')">
                    Kirim Ulasan
                </button>
                <button class="btn btn-ghost" @click="closeModal('leaveReview')">Batal</button>
            </div>
        </div>
    </div>

    {{-- CANCEL ORDER MODAL --}}
    <div x-show="isModalOpen('cancelOrder')" class="modal-backdrop" @click.self="closeModal('cancelOrder')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">❌ Batalkan Pesanan</p>
                <button class="modal-close" @click="closeModal('cancelOrder')">✕</button>
            </div>
            <div class="modal-body">
                <div style="text-align:center;padding:1rem 0;">
                    <span style="font-size:3rem;">⚠️</span>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);font-size:1rem;margin:.75rem 0 .4rem;">Yakin ingin membatalkan?</p>
                    <p style="font-size:.84rem;color:var(--slate-2);line-height:1.6;">Pembatalan kurang dari 24 jam sebelum tanggal sewa akan dikenakan biaya 20% dari total. Pengembalian dana akan diproses dalam 3-5 hari kerja.</p>
                </div>
                <div class="form-group mt-3">
                    <label class="form-label">Alasan Pembatalan</label>
                    <select class="form-control">
                        <option>Pilih alasan...</option>
                        <option>Perubahan jadwal</option>
                        <option>Tidak jadi bepergian</option>
                        <option>Menemukan alternatif lain</option>
                        <option>Kendala keuangan</option>
                        <option>Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger"
                    @click="addToast('info','Pesanan Dibatalkan','Proses refund akan dikirim ke email Anda.'); closeModal('cancelOrder')">
                    Ya, Batalkan
                </button>
                <button class="btn btn-ghost" @click="closeModal('cancelOrder')">Tidak, Kembali</button>
            </div>
        </div>
    </div>

    {{-- BOOK AGAIN MODAL --}}
    <div x-show="isModalOpen('bookAgain')" class="modal-backdrop" @click.self="closeModal('bookAgain')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">🔄 Pesan Lagi</p>
                <button class="modal-close" @click="closeModal('bookAgain')">✕</button>
            </div>
            <div class="modal-body">
                <p style="font-size:.88rem;color:var(--slate-2);margin-bottom:1rem;">Sewa <strong x-text="modals.bookAgain?.car" style="color:var(--white);"></strong> lagi?</p>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="/booking" class="btn btn-primary" style="text-decoration:none;">Lanjutkan Booking</a>
                <button class="btn btn-ghost" @click="closeModal('bookAgain')">Batal</button>
            </div>
        </div>
    </div>

    {{-- CONTACT DRIVER MODAL --}}
    <div x-show="isModalOpen('contactDriver')" class="modal-backdrop" @click.self="closeModal('contactDriver')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">💬 Hubungi Sopir</p>
                <button class="modal-close" @click="closeModal('contactDriver')">✕</button>
            </div>
            <div class="modal-body">
                <div style="display:flex;align-items:center;gap:1rem;background:rgba(255,255,255,0.04);border-radius:12px;padding:1rem;margin-bottom:1.25rem;">
                    <div style="width:48px;height:48px;background:var(--amber);border-radius:12px;display:grid;place-items:center;font-size:1.5rem;flex-shrink:0;">👨</div>
                    <div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);">Pak Hendra</p>
                        <p style="font-size:.78rem;color:var(--slate-2);">Sopir · 8 tahun pengalaman</p>
                        <div style="display:flex;align-items:center;gap:.3rem;margin-top:.2rem;">
                            <span style="color:var(--amber);font-size:.8rem;">⭐⭐⭐⭐⭐</span>
                            <span style="font-size:.72rem;color:var(--slate-2);">4.9</span>
                        </div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem;">
                    <a href="https://wa.me/628129876543" class="btn btn-success" style="text-decoration:none;">
                        💬 Chat via WhatsApp
                    </a>
                    <a href="tel:+628129876543" class="btn btn-ghost" style="text-decoration:none;">
                        📞 +62 812 9876 543
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost" @click="closeModal('contactDriver')">Tutup</button>
            </div>
        </div>
    </div>

</x-layout>
