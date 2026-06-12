<x-layout title="Dashboard — DriveEase">

    <div class="container" style="padding-top:2rem; padding-bottom:3rem;">

        <!-- WELCOME -->
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
            <div>
                <p style="color:var(--slate-2);font-size:.88rem;margin-bottom:.25rem;">Selamat datang kembali 👋</p>
                <h1 style="font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:var(--white);">Budi Santoso</h1>
            </div>
            <a href="/booking" class="btn btn-primary">
                🚗 Sewa Baru
            </a>
        </div>

        <!-- STATS -->
        <div style="display:grid; grid-template-columns: repeat(4,1fr); gap:1rem; margin-bottom:2rem;">
            @foreach([
                ['Total Sewa', '12', '📊', 'Seumur hidup'],
                ['Aktif', '1', '🚗', 'Sekarang'],
                ['Poin Rewards', '1.240', '⭐', 'Tersedia'],
                ['Penghematan', 'Rp 485K', '💰', 'Dari promo'],
            ] as [$label, $val, $icon, $sub])
            <div class="card" style="padding:1.25rem;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
                    <p style="font-size:.8rem;color:var(--slate-2);">{{ $label }}</p>
                    <span style="font-size:1.1rem;">{{ $icon }}</span>
                </div>
                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.5rem;color:var(--white);">{{ $val }}</p>
                <p style="font-size:.73rem;color:var(--slate-2);margin-top:.25rem;">{{ $sub }}</p>
            </div>
            @endforeach
        </div>

        <!-- ACTIVE BOOKING -->
        <div style="margin-bottom:2rem;">
            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1rem;">📍 Pesanan Aktif</p>

            <div class="card" style="padding:1.5rem; border-color:rgba(245,158,11,0.3);">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;">
                    <div style="display:flex;gap:1rem;align-items:center;">
                        <div style="width:64px;height:64px;background:var(--navy-3);border-radius:12px;display:grid;place-items:center;font-size:2rem;flex-shrink:0;">🚙</div>
                        <div>
                            <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.05rem;color:var(--white);">Honda CR-V Turbo</p>
                                <span class="badge badge-green" style="font-size:.7rem;">🔴 Berlangsung</span>
                            </div>
                            <p style="font-size:.8rem;color:var(--slate-2);margin-top:.2rem;">B 1234 XYZ · SUV</p>
                            <p style="font-size:.78rem;color:var(--slate-2);margin-top:.15rem;">📅 12 Jun – 15 Jun 2025 (3 hari)</p>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <p class="price-tag" style="font-size:1.2rem;">Rp 1.350.000</p>
                        <p style="font-size:.75rem;color:var(--slate-2);">Lunas ✓</p>
                        <button class="btn btn-outline btn-sm mt-2"
                            @click="openModal('trackingModal')">
                            📍 Lacak
                        </button>
                    </div>
                </div>

                <!-- Progress bar -->
                <div style="margin-top:1.25rem;">
                    <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--slate-2);margin-bottom:.4rem;">
                        <span>Mulai: 12 Jun 08:00</span>
                        <span>Selesai: 15 Jun 17:00</span>
                    </div>
                    <div style="height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden;">
                        <div style="width:40%;height:100%;background:linear-gradient(90deg,var(--amber),var(--amber-2));border-radius:3px;"></div>
                    </div>
                    <p style="font-size:.73rem;color:var(--amber);margin-top:.3rem;text-align:right;">Hari ke-2 dari 3</p>
                </div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 340px; gap:1.5rem; align-items:start;">

            <!-- BOOKING HISTORY -->
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">📋 Riwayat Sewa</p>
                    <a href="/pesanan" style="font-size:.82rem;color:var(--amber);text-decoration:none;">Lihat semua →</a>
                </div>

                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    @php
                    $history = [
                        ['Toyota Alphard', '1 – 3 Mei 2025', 'Rp 1.700.000', 'Selesai', 'badge-green', '🚐', '⭐⭐⭐⭐⭐'],
                        ['Suzuki Ertiga',  '15 Apr 2025',    'Rp 280.000',   'Selesai', 'badge-green', '🚐', '⭐⭐⭐⭐'],
                        ['Honda Brio',     '2 Mar 2025',     'Rp 180.000',   'Selesai', 'badge-green', '🚗', '⭐⭐⭐⭐⭐'],
                        ['Toyota Fortuner','20 Feb 2025',    'Rp 1.400.000', 'Dibatalkan', 'badge-red', '🚙', null],
                    ];
                    @endphp

                    @foreach($history as $h)
                    <div class="card" style="padding:1rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
                        <div style="display:flex;gap:.75rem;align-items:center;">
                            <span style="font-size:1.75rem;">{{ $h[5] }}</span>
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);">{{ $h[0] }}</p>
                                <p style="font-size:.75rem;color:var(--slate-2);">{{ $h[1] }}</p>
                                @if($h[6]) <p style="font-size:.75rem;margin-top:.15rem;">{{ $h[6] }}</p> @endif
                            </div>
                        </div>
                        <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:.4rem;">
                            <span class="badge {{ $h[4] }}" style="font-size:.7rem;">{{ $h[3] }}</span>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);">{{ $h[2] }}</p>
                            @if($h[3] === 'Selesai')
                            <button class="btn btn-ghost btn-sm"
                                @click="openModal('bookAgain', {car: '{{ $h[0] }}'})">
                                Sewa Lagi
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- SIDEBAR: Rewards + Quick Actions -->
            <div style="display:flex;flex-direction:column;gap:1rem;">

                <!-- Rewards Card -->
                <div style="background:linear-gradient(135deg, #1e3a5f 0%, var(--navy-2) 100%); border:1px solid rgba(96,165,250,0.2); border-radius:16px; padding:1.5rem; overflow:hidden; position:relative;">
                    <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;background:rgba(245,158,11,0.1);border-radius:50%;"></div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.85rem;color:var(--slate-2);margin-bottom:.5rem;">⭐ DriveEase Rewards</p>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:var(--amber);">1.240</p>
                    <p style="font-size:.78rem;color:var(--slate-2);margin-bottom:1rem;">poin tersedia · Setara Rp 124.000</p>
                    <div style="height:6px;background:rgba(255,255,255,0.1);border-radius:3px;overflow:hidden;margin-bottom:.4rem;">
                        <div style="width:62%;height:100%;background:linear-gradient(90deg,var(--amber),var(--amber-2));border-radius:3px;"></div>
                    </div>
                    <p style="font-size:.72rem;color:var(--slate-2);">760 poin lagi untuk naik ke Gold</p>
                    <button class="btn btn-outline btn-sm mt-3 btn-full">Tukarkan Poin</button>
                </div>

                <!-- Quick Actions -->
                <div class="card" style="padding:1.25rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);margin-bottom:.75rem;">⚡ Aksi Cepat</p>
                    <div style="display:flex;flex-direction:column;gap:.5rem;">
                        @foreach([
                            ['🚗', 'Sewa Mobil Baru', '/booking'],
                            ['📋', 'Lihat Semua Pesanan', '/pesanan'],
                            ['💬', 'Hubungi Support', '#'],
                            ['👤', 'Edit Profil', '/profil'],
                        ] as [$icon, $label, $href])
                        <a href="{{ $href }}" style="display:flex;align-items:center;gap:.75rem;padding:.6rem .75rem;background:rgba(255,255,255,0.04);border-radius:8px;text-decoration:none;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                            <span style="font-size:1rem;">{{ $icon }}</span>
                            <span style="font-size:.85rem;color:var(--white);">{{ $label }}</span>
                            <span style="margin-left:auto;color:var(--slate);font-size:.8rem;">→</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Promo -->
                <div style="background:linear-gradient(135deg,rgba(245,158,11,0.15),rgba(245,158,11,0.05));border:1px solid rgba(245,158,11,0.25);border-radius:14px;padding:1.25rem;">
                    <p style="font-size:1.5rem;margin-bottom:.4rem;">🎁</p>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);">Promo Weekend!</p>
                    <p style="font-size:.8rem;color:var(--slate-2);line-height:1.6;margin:.4rem 0 .75rem;">Diskon 20% untuk sewa Sabtu-Minggu. Berlaku hingga 30 Jun 2025.</p>
                    <code style="background:rgba(255,255,255,0.08);padding:.3rem .7rem;border-radius:6px;font-size:.82rem;color:var(--amber);">WEEKEND20</code>
                    <button class="btn btn-primary btn-sm mt-3 btn-full"
                        onclick="navigator.clipboard.writeText('WEEKEND20').then(()=>document.querySelector('body').__x.$data.addToast('success','Kode disalin!','Pakai WEEKEND20 saat checkout.'))">
                        Salin Kode
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TRACKING MODAL -->
    <div x-show="isModalOpen('trackingModal')" class="modal-backdrop" @click.self="closeModal('trackingModal')" x-cloak>
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <p class="modal-title">📍 Lacak Pesanan</p>
                <button class="modal-close" @click="closeModal('trackingModal')">✕</button>
            </div>
            <div class="modal-body">
                <!-- Timeline -->
                <div style="position:relative;padding-left:2rem;">
                    <div style="position:absolute;left:.65rem;top:0;bottom:0;width:2px;background:rgba(255,255,255,0.08);"></div>

                    @foreach([
                        ['✅', 'Pesanan Dikonfirmasi', '12 Jun, 06:30', true, 'Tim DriveEase telah mengkonfirmasi pesanan Anda'],
                        ['✅', 'Kendaraan Disiapkan', '12 Jun, 07:15', true, 'Honda CR-V dengan plat B 1234 XYZ sedang disiapkan'],
                        ['🚗', 'Dalam Perjalanan ke Anda', '12 Jun, 07:45', true, 'Sopir menuju lokasi Anda - ETA 15 menit'],
                        ['⏳', 'Masa Sewa Berlangsung', '12 Jun, 08:00', false, '12 Jun – 15 Jun 2025'],
                        ['⬜', 'Pengembalian', '15 Jun, 17:00', false, 'Kendaraan dikembalikan ke garasi DriveEase'],
                    ] as $event)
                    <div style="position:relative;margin-bottom:1.25rem;">
                        <div style="position:absolute;left:-2rem;width:1.3rem;height:1.3rem;background:{{ $event[3] ? 'var(--success)' : 'var(--navy-3)' }};border-radius:50%;display:grid;place-items:center;font-size:.7rem;top:1px;">{{ $event[3] ? '✓' : '' }}</div>
                        <div style="opacity:{{ $event[3] ? '1' : '.5' }};">
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">{{ $event[1] }}</p>
                            <p style="font-size:.75rem;color:var(--amber);margin:.1rem 0;">{{ $event[2] }}</p>
                            <p style="font-size:.8rem;color:var(--slate-2);">{{ $event[4] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="divider" style="margin:1rem 0;"></div>

                <div style="display:flex;gap:.75rem;">
                    <a href="https://wa.me/6221555501000" class="btn btn-success btn-full" style="text-decoration:none;">
                        💬 Chat WhatsApp
                    </a>
                    <a href="tel:+622155550100" class="btn btn-ghost btn-full" style="text-decoration:none;">
                        📞 Telepon
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- BOOK AGAIN MODAL -->
    <div x-show="isModalOpen('bookAgain')" class="modal-backdrop" @click.self="closeModal('bookAgain')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">🔄 Sewa Lagi</p>
                <button class="modal-close" @click="closeModal('bookAgain')">✕</button>
            </div>
            <div class="modal-body">
                <p style="font-size:.9rem;color:var(--slate-2);margin-bottom:1rem;">
                    Sewa <strong x-text="modals.bookAgain?.car ?? ''" style="color:var(--white);"></strong> lagi dengan data yang sama?
                </p>
                <div class="form-group">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group mt-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <a href="/booking" class="btn btn-primary">Lanjutkan Booking</a>
                <button class="btn btn-ghost" @click="closeModal('bookAgain')">Batal</button>
            </div>
        </div>
    </div>

</x-layout>
