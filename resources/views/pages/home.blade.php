<x-layout title="DriveEase — Rental Mobil Premium">

    <!-- ── HERO ── -->
    <section style="position:relative; min-height: calc(100vh - 68px); display:flex; align-items:center; overflow:hidden;">

        <!-- Background grid -->
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 60% 40%, rgba(245,158,11,0.08) 0%, transparent 70%), radial-gradient(ellipse 40% 40% at 20% 80%, rgba(59,130,246,0.05) 0%, transparent 60%); pointer-events:none;"></div>

        <!-- Decorative grid lines -->
        <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);background-size:60px 60px;pointer-events:none;"></div>

        <div class="container" style="position:relative; z-index:1; padding: 4rem 1.5rem;">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items:center;">

                <!-- LEFT: Text -->
                <div>
                    <div class="section-tag">
                        <span style="width:8px;height:8px;border-radius:50%;background:var(--amber);display:inline-block;"></span>
                        Terpercaya sejak 2018 · 2.400+ pelanggan puas
                    </div>

                    <h1 style="font-size: clamp(2.2rem, 5vw, 3.5rem); line-height:1.1; margin-bottom:1.25rem; color:var(--white);">
                        Perjalanan Nyaman,<br>
                        <span style="color:var(--amber); position:relative;">
                            Harga Transparan
                            <svg style="position:absolute;bottom:-6px;left:0;width:100%;height:6px;overflow:visible;" viewBox="0 0 200 8" preserveAspectRatio="none">
                                <path d="M0 6 Q100 0 200 6" stroke="#F59E0B" stroke-width="2.5" fill="none" opacity=".5"/>
                            </svg>
                        </span>
                    </h1>

                    <p style="color:var(--slate-2); font-size:1.05rem; line-height:1.8; max-width:420px; margin-bottom:2rem;">
                        Armada premium terawat, sopir berpengalaman, dan asuransi penuh. Pesan dalam 3 menit, mobil siap dalam 2 jam.
                    </p>

                    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                        <a href="/armada" class="btn btn-primary btn-lg">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            Lihat Armada
                        </a>
                        <a href="/booking" class="btn btn-outline btn-lg">Pesan Sekarang →</a>
                    </div>

                    <!-- Trust indicators -->
                    <div style="display:flex; gap:1.5rem; margin-top:2.5rem; flex-wrap:wrap;">
                        @foreach([['⭐', '4.9/5', 'Rating Google'], ['🚗', '50+', 'Unit Armada'], ['🛡️', 'Full', 'Asuransi'], ['📞', '24/7', 'Support']] as [$icon, $val, $label])
                        <div style="display:flex;align-items:center;gap:.5rem;">
                            <span style="font-size:1.1rem;">{{ $icon }}</span>
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);line-height:1;">{{ $val }}</p>
                                <p style="font-size:.72rem;color:var(--slate-2);">{{ $label }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- RIGHT: Car visual -->
                <div style="display:flex; flex-direction:column; gap:1rem;" class="hide-mobile">

                    <!-- Car illustration placeholder with glow -->
                    <div style="position:relative; background:var(--navy-2); border:1px solid rgba(245,158,11,0.2); border-radius:20px; padding:2rem; overflow:hidden; aspect-ratio:4/3;">
                        <div style="position:absolute;inset:0;background:radial-gradient(circle at 60% 50%, rgba(245,158,11,0.12) 0%, transparent 60%);"></div>
                        <div style="font-size:8rem; text-align:center; filter:drop-shadow(0 8px 32px rgba(245,158,11,0.3));">🚗</div>
                        <p style="text-align:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);font-size:1.1rem;margin-top:.5rem;">Toyota Alphard 2024</p>
                        <p style="text-align:center;color:var(--slate-2);font-size:.85rem;">MPV Premium · 7 Penumpang</p>
                        <div style="position:absolute;top:1rem;right:1rem;">
                            <span class="badge badge-green">✓ Tersedia</span>
                        </div>
                        <div style="position:absolute;bottom:1rem;left:50%;transform:translateX(-50%);white-space:nowrap;">
                            <span class="price-tag">Rp 850.000</span>
                            <span class="price-unit">/ hari</span>
                        </div>
                    </div>

                    <!-- Quick search card -->
                    <div class="card" style="padding:1.25rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:.75rem;">⚡ Cek Ketersediaan Cepat</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.75rem;">
                            <div>
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" min="{{ date('Y-m-d') }}">
                            </div>
                            <div>
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <a href="/armada" class="btn btn-primary btn-full">Cari Armada →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── SEARCH BAR (mobile) ── -->
    <div class="show-mobile" style="padding: 0 1rem 2rem;">
        <div class="card" style="padding:1.25rem;">
            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;color:var(--white);margin-bottom:.75rem;">⚡ Cek Ketersediaan</p>
            <div style="display:flex;flex-direction:column;gap:.75rem;">
                <input type="date" class="form-control" min="{{ date('Y-m-d') }}" placeholder="Tanggal Mulai">
                <input type="date" class="form-control" placeholder="Tanggal Selesai">
                <a href="/armada" class="btn btn-primary btn-full">Cari Armada →</a>
            </div>
        </div>
    </div>

    <!-- ── STATS STRIP ── -->
    <div style="background:var(--navy-2); border-top:1px solid rgba(255,255,255,0.07); border-bottom:1px solid rgba(255,255,255,0.07); padding:1.5rem 0;">
        <div class="container">
            <div style="display:grid; grid-template-columns: repeat(4,1fr); gap:1rem; text-align:center;">
                @foreach([['50+', 'Unit Armada', '🚗'], ['10K+', 'Perjalanan', '🛣️'], ['4.9★', 'Rating', '⭐'], ['24/7', 'Layanan', '📞']] as [$num, $lbl, $icon])
                <div>
                    <div style="font-size:1.5rem;margin-bottom:.25rem;">{{ $icon }}</div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.4rem;color:var(--amber);">{{ $num }}</p>
                    <p style="font-size:.8rem;color:var(--slate-2);">{{ $lbl }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ── ARMADA UNGGULAN ── -->
    <section class="section">
        <div class="container">
            <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:2.5rem;flex-wrap:wrap;gap:1rem;">
                <div>
                    <p class="section-tag">🚗 Armada Pilihan</p>
                    <h2 class="section-title">Mobil Paling Populer</h2>
                    <p class="section-sub mt-2">Armada terawat dengan asuransi penuh dan inspeksi rutin setiap 2 minggu.</p>
                </div>
                <a href="/armada" class="btn btn-outline hide-mobile">Lihat Semua Armada →</a>
            </div>

            <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.25rem;">
                @php
                $cars = [
                    ['Toyota Alphard', '7 Penumpang', 'MPV Premium', '850.000', '⭐ 4.9', 'badge-green', 'Tersedia', '🚐', ['AC Dual Zone', 'Premium Audio', 'Sunroof']],
                    ['Honda CR-V',     '5 Penumpang', 'SUV', '450.000',     '⭐ 4.8', 'badge-green', 'Tersedia', '🚙', ['Turbo Engine', 'Panoramic Roof', 'Honda Sensing']],
                    ['Toyota Innova',  '7 Penumpang', 'MPV', '380.000',     '⭐ 4.8', 'badge-amber', '1 Unit',   '🚌', ['Diesel Engine', 'Captain Seat', 'Rear AC']],
                    ['Suzuki Ertiga',  '7 Penumpang', 'MPV', '280.000',     '⭐ 4.7', 'badge-green', 'Tersedia', '🚐', ['Hybrid', 'Android Auto', 'Cruise Control']],
                    ['Honda Brio',     '4 Penumpang', 'City Car', '180.000', '⭐ 4.6', 'badge-green', 'Tersedia', '🚗', ['Irit BBM', 'Parkir Mudah', 'Bluetooth']],
                    ['Toyota Fortuner','7 Penumpang', 'SUV', '700.000',     '⭐ 4.9', 'badge-red',   'Dipesan',  '🚙', ['4WD', 'Premium Leather', 'Power Tailgate']],
                ];
                @endphp

                @foreach($cars as $car)
                <div class="card card-hover" style="cursor:pointer;" onclick="window.location='/armada/detail'">
                    <!-- Car image area -->
                    <div style="position:relative; background:linear-gradient(135deg, var(--navy-3), var(--navy-2)); padding:1.75rem 1rem; text-align:center; border-bottom:1px solid rgba(255,255,255,0.06);">
                        <span style="font-size:4.5rem; filter:drop-shadow(0 4px 12px rgba(0,0,0,0.4)); display:block;">{{ $car[7] }}</span>
                        <div style="position:absolute; top:.75rem; right:.75rem;">
                            <span class="badge {{ $car[5] }}">{{ $car[6] }}</span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div style="padding:1.1rem;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.4rem;">
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">{{ $car[0] }}</p>
                                <p style="font-size:.78rem;color:var(--slate-2);">{{ $car[2] }} · {{ $car[1] }}</p>
                            </div>
                            <span style="color:var(--amber);font-size:.8rem;font-weight:600;">{{ $car[4] }}</span>
                        </div>

                        <!-- Features -->
                        <div style="display:flex;flex-wrap:wrap;gap:.3rem;margin:.6rem 0;">
                            @foreach($car[8] as $feat)
                            <span style="background:rgba(255,255,255,0.05);color:var(--slate-2);font-size:.7rem;padding:.2rem .5rem;border-radius:5px;">{{ $feat }}</span>
                            @endforeach
                        </div>

                        <div class="divider" style="margin:.75rem 0;"></div>

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <span class="price-tag" style="font-size:1.2rem;">Rp {{ $car[3] }}</span>
                                <span class="price-unit">/hari</span>
                            </div>
                            <button class="btn btn-primary btn-sm" onclick="event.stopPropagation();" @click="openModal('quickBook', {car: '{{ $car[0] }}', price: '{{ $car[3] }}'})">
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="show-mobile" style="text-align:center;margin-top:1.5rem;">
                <a href="/armada" class="btn btn-outline btn-full">Lihat Semua Armada →</a>
            </div>
        </div>
    </section>

    <!-- ── LAYANAN ── -->
    <section class="section" style="background:var(--navy-2); border-top:1px solid rgba(255,255,255,0.06); border-bottom:1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <div style="text-align:center; margin-bottom:2.5rem;">
                <p class="section-tag">✨ Kenapa Kami</p>
                <h2 class="section-title">Layanan yang Membedakan Kami</h2>
            </div>

            <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.25rem;">
                @php
                $features = [
                    ['🛡️', 'Asuransi Penuh', 'Setiap perjalanan dilindungi asuransi komprehensif tanpa biaya tambahan.', 'var(--amber)'],
                    ['🔧', 'Armada Terawat', 'Inspeksi menyeluruh setiap 2 minggu oleh teknisi bersertifikat.', '#60A5FA'],
                    ['📍', 'Antar-Jemput', 'Antar dan jemput ke lokasi mana pun di area kota.', 'var(--success)'],
                    ['📞', 'Support 24/7', 'Tim support siap membantu kapan pun melalui WhatsApp atau telepon.', '#C084FC'],
                    ['💳', 'Bayar Fleksibel', 'Transfer bank, kartu kredit, e-wallet, atau bayar di tempat.', 'var(--amber)'],
                    ['📄', 'Tanpa Biaya Tersembunyi', 'Harga yang tertera adalah harga final, tidak ada biaya kejutan.', 'var(--success)'],
                ];
                @endphp

                @foreach($features as $f)
                <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:14px; padding:1.5rem; transition:transform .2s,border-color .2s;" onmouseover="this.style.borderColor='rgba(245,158,11,0.2)';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.07)';this.style.transform='translateY(0)'">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,0.06);border-radius:12px;display:grid;place-items:center;font-size:1.4rem;margin-bottom:1rem;">{{ $f[0] }}</div>
                    <h3 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:.4rem;">{{ $f[1] }}</h3>
                    <p style="font-size:.85rem;color:var(--slate-2);line-height:1.6;">{{ $f[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── HOW IT WORKS ── -->
    <section class="section">
        <div class="container">
            <div style="text-align:center; margin-bottom:3rem;">
                <p class="section-tag">📋 Cara Kerja</p>
                <h2 class="section-title">Pesan Dalam 3 Langkah</h2>
            </div>

            <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.5rem; position:relative;">
                <!-- connector line -->
                <div class="hide-mobile" style="position:absolute; top:2.5rem; left:calc(16.66% + 1rem); right:calc(16.66% + 1rem); height:2px; background:linear-gradient(90deg, var(--amber) 0%, rgba(245,158,11,0.2) 100%);"></div>

                @foreach([
                    ['01', '🔍', 'Pilih Mobil', 'Jelajahi armada kami, filter sesuai kebutuhan dan budget Anda.'],
                    ['02', '📅', 'Isi Detail', 'Tentukan tanggal, lokasi, dan opsi tambahan seperti sopir.'],
                    ['03', '✅', 'Konfirmasi & Nikmati', 'Bayar dan terima konfirmasi instan. Mobil diantar ke lokasi Anda.'],
                ] as $step)
                <div style="text-align:center; position:relative; z-index:1;">
                    <div style="width:56px;height:56px; background:var(--amber); color:var(--navy); border-radius:16px; display:grid; place-items:center; margin:0 auto 1.25rem; font-family:'Plus Jakarta Sans',sans-serif; font-weight:800; font-size:1rem; box-shadow:0 8px 24px rgba(245,158,11,0.35);">{{ $step[0] }}</div>
                    <div style="font-size:2rem; margin-bottom:.75rem;">{{ $step[1] }}</div>
                    <h3 style="font-size:1rem; font-weight:700; color:var(--white); margin-bottom:.5rem;">{{ $step[2] }}</h3>
                    <p style="font-size:.85rem; color:var(--slate-2); line-height:1.6; max-width:220px; margin:0 auto;">{{ $step[3] }}</p>
                </div>
                @endforeach
            </div>

            <div style="text-align:center; margin-top:2.5rem;">
                <a href="/booking" class="btn btn-primary btn-lg">Mulai Pesan Sekarang →</a>
            </div>
        </div>
    </section>

    <!-- ── TESTIMONIALS ── -->
    <section class="section" style="background:var(--navy-2); border-top:1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <div style="text-align:center; margin-bottom:2.5rem;">
                <p class="section-tag">💬 Ulasan</p>
                <h2 class="section-title">Kata Mereka Tentang DriveEase</h2>
            </div>

            <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.25rem;">
                @php
                $reviews = [
                    ['Budi Santoso', 'Manager Proyek', '⭐⭐⭐⭐⭐', 'Pelayanannya luar biasa! Mobil bersih, tepat waktu, dan harga transparan tanpa biaya tersembunyi. Pasti akan pakai lagi.', 'BS'],
                    ['Rina Wahyuni', 'Ibu Rumah Tangga', '⭐⭐⭐⭐⭐', 'Sewa Alphard untuk pernikahan anak saya. Sopirnya ramah dan profesional. Keluarga sangat puas!', 'RW'],
                    ['Deni Kurniawan', 'Pengusaha', '⭐⭐⭐⭐⭐', 'Sudah 3x sewa untuk perjalanan bisnis. Response cepat, armada selalu prima. Sangat direkomendasikan!', 'DK'],
                ];
                @endphp

                @foreach($reviews as $r)
                <div class="card" style="padding:1.5rem;">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                        <div style="width:42px;height:42px;background:var(--amber);border-radius:10px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--navy);">{{ $r[4] }}</div>
                        <div>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);">{{ $r[0] }}</p>
                            <p style="font-size:.75rem;color:var(--slate-2);">{{ $r[1] }}</p>
                        </div>
                    </div>
                    <p style="font-size:.88rem; line-height:1.75;">{{ $r[2] }}</p>
                    <p style="font-size:.88rem; color:var(--slate-2); line-height:1.7; margin-top:.75rem; font-style:italic;">"{{ $r[3] }}"</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── CTA BANNER ── -->
    <section class="section">
        <div class="container">
            <div style="background:linear-gradient(135deg, var(--amber) 0%, #D97706 100%); border-radius:24px; padding: 3rem 2.5rem; text-align:center; position:relative; overflow:hidden;">
                <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,0.08);border-radius:50%;"></div>
                <div style="position:absolute;bottom:-60px;left:-30px;width:180px;height:180px;background:rgba(255,255,255,0.06);border-radius:50%;"></div>
                <div style="position:relative;z-index:1;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:clamp(1.5rem,3vw,2.25rem);color:var(--navy);margin-bottom:.75rem;">Siap Untuk Perjalanan Berikutnya?</p>
                    <p style="font-size:1rem;color:rgba(15,23,42,0.7);margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">Pesan sekarang dan dapatkan diskon 15% untuk pemesanan pertama Anda. Kode: <strong>PERTAMA15</strong></p>
                    <a href="/booking" class="btn" style="background:var(--navy);color:var(--amber);font-size:1rem;padding:.85rem 2.5rem;">
                        🚗 Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ── QUICK BOOK MODAL ── -->
    <div x-show="isModalOpen('quickBook')" class="modal-backdrop" @click.self="closeModal('quickBook')" x-cloak>
        <div class="modal-box">
            <div class="modal-header">
                <p class="modal-title">Pesan Cepat</p>
                <button class="modal-close" @click="closeModal('quickBook')">✕</button>
            </div>
            <div class="modal-body">
                <div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);border-radius:10px;padding:1rem;margin-bottom:1.25rem;display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);" x-text="modals.quickBook?.car ?? ''"></p>
                        <p style="font-size:.8rem;color:var(--slate-2);">Mobil pilihan Anda</p>
                    </div>
                    <div style="text-align:right;">
                        <p class="price-tag" style="font-size:1.1rem;" x-text="'Rp ' + (modals.quickBook?.price ?? '')"></p>
                        <p class="price-unit">/hari</p>
                    </div>
                </div>

                <div class="grid-2" style="gap:.75rem;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control">
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Lokasi Penjemputan</label>
                    <select class="form-control">
                        <option>Pilih lokasi...</option>
                        <option>Kantor DriveEase - Sudirman</option>
                        <option>Bandara Soekarno-Hatta</option>
                        <option>Stasiun Gambir</option>
                        <option>Antar ke lokasi Anda (+Rp 50.000)</option>
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Opsi Sopir</label>
                    <div style="display:flex;gap:.5rem;">
                        <label style="flex:1;display:flex;align-items:center;gap:.5rem;background:rgba(255,255,255,0.04);border:1.5px solid rgba(255,255,255,0.1);border-radius:10px;padding:.75rem;cursor:pointer;transition:border-color .2s;" onmouseover="this.style.borderColor='var(--amber)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.1)'">
                            <input type="radio" name="driver" value="self" style="accent-color:var(--amber);">
                            <span style="font-size:.85rem;">Tanpa Sopir</span>
                        </label>
                        <label style="flex:1;display:flex;align-items:center;gap:.5rem;background:rgba(255,255,255,0.04);border:1.5px solid rgba(255,255,255,0.1);border-radius:10px;padding:.75rem;cursor:pointer;transition:border-color .2s;" onmouseover="this.style.borderColor='var(--amber)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.1)'">
                            <input type="radio" name="driver" value="driver" style="accent-color:var(--amber);">
                            <span style="font-size:.85rem;">Dengan Sopir <span style="color:var(--amber);">+200K</span></span>
                        </label>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="tel" class="form-control" placeholder="+62 812 xxxx xxxx">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-full" onclick="document.querySelector('body').__x.$data.addToast('success','Pesanan Dikirim!','Tim kami akan menghubungi Anda dalam 30 menit.'); document.querySelector('body').__x.$data.closeModal('quickBook')">
                    🚗 Konfirmasi Pesanan
                </button>
                <button class="btn btn-ghost" @click="closeModal('quickBook')">Batal</button>
            </div>
        </div>
    </div>

</x-layout>
