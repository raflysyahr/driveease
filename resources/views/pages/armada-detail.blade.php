{{-- resources/views/pages/armada-detail.blade.php --}}
<x-layout title="Detail Armada — DriveEase">

    <div class="container" style="padding-top:2rem; padding-bottom:3rem; max-width:1000px;">

        <!-- BREADCRUMB -->
        <p style="font-size:.82rem; color:var(--slate-2); margin-bottom:1.5rem;">
            <a href="/" style="color:var(--slate-2); text-decoration:none;">Beranda</a>
            <span style="margin:0 .4rem;">›</span>
            <a href="/armada" style="color:var(--slate-2); text-decoration:none;">Armada</a>
            <span style="margin:0 .4rem;">›</span>
            <span style="color:var(--white);">Honda CR-V</span>
        </p>

        <div style="display:grid; grid-template-columns:1fr 340px; gap:2rem; align-items:start;">

            <!-- LEFT: Detail -->
            <div>
                <!-- Hero Image -->
                <div style="background:linear-gradient(135deg, var(--navy-3), var(--navy-2)); border:1px solid rgba(255,255,255,0.08); border-radius:20px; padding:3rem; text-align:center; position:relative; margin-bottom:1.5rem;">
                    <div style="position:absolute;inset:0;background:radial-gradient(circle at center, rgba(245,158,11,0.08), transparent 70%);border-radius:20px;"></div>
                    <span style="font-size:9rem; filter:drop-shadow(0 8px 24px rgba(0,0,0,0.5)); display:block;">🚙</span>
                    <div style="position:absolute;top:1rem;right:1rem;"><span class="badge badge-green">✓ Tersedia</span></div>
                    <div style="position:absolute;top:1rem;left:1rem;background:rgba(0,0,0,0.6);border-radius:8px;padding:.3rem .7rem;font-size:.78rem;color:var(--amber);font-weight:700;">⭐ 4.8 (48 ulasan)</div>
                </div>

                <!-- Thumbnail row -->
                <div style="display:flex; gap:.5rem; margin-bottom:1.5rem;">
                    @foreach(['🚙','🪑','🎛️','🛞'] as $thumb)
                    <div style="flex:1;background:var(--navy-2);border:1.5px solid rgba(255,255,255,0.1);border-radius:10px;padding:.75rem;text-align:center;font-size:1.5rem;cursor:pointer;transition:border-color .2s;" onmouseover="this.style.borderColor='var(--amber)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.1)'">{{ $thumb }}</div>
                    @endforeach
                </div>

                <!-- Specs grid -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1.1rem;">📋 Spesifikasi</p>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;">
                        @foreach([
                            ['Kategori','SUV','🚗'],
                            ['Kapasitas','5 Penumpang','👥'],
                            ['Transmisi','Otomatis','⚙️'],
                            ['Bahan Bakar','Bensin','⛽'],
                            ['Tahun','2024','📅'],
                            ['AC','Dual Zone','❄️'],
                        ] as $spec)
                        <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:.75rem;text-align:center;">
                            <div style="font-size:1.2rem;margin-bottom:.3rem;">{{ $spec[2] }}</div>
                            <p style="font-size:.72rem;color:var(--slate-2);">{{ $spec[0] }}</p>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.85rem;color:var(--white);margin-top:.15rem;">{{ $spec[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Features -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1rem;">✨ Fitur Unggulan</p>
                    <div style="display:flex;flex-wrap:wrap;gap:.5rem;">
                        @foreach(['Turbo Engine','Panoramic Sunroof','Honda Sensing','Lane Keep','Backup Camera','Apple CarPlay','Android Auto','Wireless Charging','Premium Audio','Push Start','Smart Entry','Cruise Control'] as $feat)
                        <span style="background:rgba(245,158,11,0.1);color:var(--amber);border:1px solid rgba(245,158,11,0.2);font-size:.78rem;padding:.3rem .7rem;border-radius:6px;font-weight:600;">{{ $feat }}</span>
                        @endforeach
                    </div>
                </div>

                <!-- Terms -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1rem;">📝 Syarat Sewa</p>
                    <ul style="display:flex;flex-direction:column;gap:.6rem;padding-left:0;list-style:none;">
                        @foreach([
                            'Usia minimal 21 tahun atau sudah menikah',
                            'Memiliki SIM A yang masih berlaku (untuk self-drive)',
                            'Menyerahkan KTP dan SIM asli saat pengambilan',
                            'Deposit Rp 500.000 (dikembalikan saat kendaraan kembali)',
                            'Tidak diperbolehkan untuk keluar kota tanpa izin tertulis',
                            'Kendaraan harus dikembalikan dalam kondisi bersih dan utuh',
                        ] as $term)
                        <li style="display:flex;gap:.6rem;align-items:flex-start;font-size:.85rem;color:var(--slate-2);">
                            <span style="color:var(--amber);flex-shrink:0;margin-top:1px;">→</span>
                            {{ $term }}
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Reviews -->
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">💬 Ulasan Penyewa (48)</p>
                        <div style="display:flex;align-items:center;gap:.5rem;">
                            <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.3rem;color:var(--amber);">4.8</span>
                            <span style="font-size:1rem;">⭐⭐⭐⭐⭐</span>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:.75rem;">
                        @foreach([
                            ['Budi S.', '⭐⭐⭐⭐⭐', '10 Mei 2025', 'Mobil sangat bersih dan nyaman. Sopirnya ramah dan tepat waktu. Pasti akan sewa lagi!'],
                            ['Rina W.', '⭐⭐⭐⭐⭐', '2 Apr 2025',  'CR-V ini keren banget, Turbonya mantap. Proses booking mudah banget!'],
                            ['Deni K.', '⭐⭐⭐⭐',   '15 Mar 2025', 'Overall bagus, hanya AC-nya agak kurang dingin. Tapi pelayanannya tetap top.'],
                        ] as $rev)
                        <div class="card" style="padding:1rem;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:.5rem;flex-wrap:wrap;gap:.5rem;">
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <div style="width:32px;height:32px;background:var(--amber);border-radius:8px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.75rem;color:var(--navy);">{{ substr($rev[0],0,2) }}</div>
                                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">{{ $rev[0] }}</p>
                                </div>
                                <div style="text-align:right;">
                                    <p style="font-size:.82rem;">{{ $rev[1] }}</p>
                                    <p style="font-size:.72rem;color:var(--slate-2);">{{ $rev[2] }}</p>
                                </div>
                            </div>
                            <p style="font-size:.84rem;color:var(--slate-2);line-height:1.6;">{{ $rev[3] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT: Booking card -->
            <div style="position:sticky; top:140px;">
                <div class="card" style="padding:1.5rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.2rem;color:var(--white);">Honda CR-V Turbo</p>
                    <p style="font-size:.8rem;color:var(--slate-2);margin-bottom:1rem;">SUV · 5 Penumpang · 2024</p>

                    <div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);border-radius:10px;padding:.9rem;margin-bottom:1.25rem;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <p class="price-tag" style="font-size:1.5rem;">Rp 450.000</p>
                            <p class="price-unit">/hari · tanpa sopir</p>
                        </div>
                        <div style="text-align:right;">
                            <p style="font-size:.8rem;color:var(--slate-2);">Dengan Sopir</p>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;color:var(--amber);">Rp 650.000</p>
                        </div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:.75rem;margin-bottom:1.25rem;">
                        <div class="form-group">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="detailMulai" min="{{ date('Y-m-d') }}" oninput="hitungHarga()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="detailSelesai" oninput="hitungHarga()">
                        </div>
                    </div>

                    <div id="estimasiHarga" style="display:none; background:rgba(255,255,255,0.04); border-radius:10px; padding:.9rem; margin-bottom:1.25rem;">
                        <div style="display:flex;justify-content:space-between;font-size:.82rem;color:var(--slate-2);margin-bottom:.4rem;">
                            <span>Rp 450.000 × <span id="eDays">0</span> hari</span>
                            <span id="eTotal">-</span>
                        </div>
                        <div class="divider" style="margin:.5rem 0;"></div>
                        <div style="display:flex;justify-content:space-between;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:var(--amber);">
                            <span>Estimasi Total</span>
                            <span id="eTotalFinal">-</span>
                        </div>
                    </div>

                    <a href="/booking" class="btn btn-primary btn-full btn-lg" style="text-decoration:none; text-align:center;">
                        🚗 Pesan Kendaraan Ini
                    </a>

                    <div style="display:flex;justify-content:center;gap:.5rem;margin-top:.75rem;">
                        <button class="btn btn-ghost btn-sm"
                            @click="openModal('quickBook', {car:'Honda CR-V',price:'450000'})">
                            ⚡ Pesan Cepat
                        </button>
                        <button class="btn btn-ghost btn-sm"
                            onclick="document.querySelector('body').__x.$data.addToast('success','Ditambahkan!','Honda CR-V tersimpan di favorit.')">
                            🤍 Simpan
                        </button>
                    </div>
                </div>

                <!-- Contact card -->
                <div class="card" style="padding:1.25rem; margin-top:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);margin-bottom:.75rem;">❓ Ada pertanyaan?</p>
                    <a href="https://wa.me/6221555501000" class="btn btn-success btn-full btn-sm" style="text-decoration:none;text-align:center;margin-bottom:.4rem;">
                        💬 Chat WhatsApp
                    </a>
                    <a href="tel:+622155550100" class="btn btn-ghost btn-full btn-sm" style="text-decoration:none;text-align:center;">
                        📞 +62 21 5555-0100
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK BOOK MODAL -->
    <div x-show="isModalOpen('quickBook')" class="modal-backdrop" @click.self="closeModal('quickBook')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">⚡ Pesan Cepat</p>
                <button class="modal-close" @click="closeModal('quickBook')">✕</button>
            </div>
            <div class="modal-body">
                <p style="font-size:.85rem;color:var(--slate-2);margin-bottom:1rem;">Isi data singkat, tim kami akan menghubungi Anda dalam 15 menit.</p>
                <div class="form-group">
                    <label class="form-label">Nama & WhatsApp</label>
                    <input type="text" class="form-control" placeholder="Nama - 0812xxxxxxxx">
                </div>
                <div class="grid-2 mt-3">
                    <div class="form-group">
                        <label class="form-label">Mulai</label>
                        <input type="date" class="form-control" min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selesai</label>
                        <input type="date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary"
                    onclick="document.querySelector('body').__x.$data.addToast('success','Dikirim!','Tim kami segera menghubungi Anda.'); document.querySelector('body').__x.$data.closeModal('quickBook')">
                    Kirim Request
                </button>
                <button class="btn btn-ghost btn-sm" @click="closeModal('quickBook')">Batal</button>
            </div>
        </div>
    </div>

    <script>
    function hitungHarga() {
        const mulai   = document.getElementById('detailMulai').value;
        const selesai = document.getElementById('detailSelesai').value;
        if (!mulai || !selesai) return;

        const d1   = new Date(mulai), d2 = new Date(selesai);
        const days = Math.max(1, Math.round((d2 - d1) / 86400000));
        const total = 450000 * days;

        document.getElementById('eDays').textContent = days;
        document.getElementById('eTotal').textContent = 'Rp ' + total.toLocaleString('id');
        document.getElementById('eTotalFinal').textContent = 'Rp ' + total.toLocaleString('id');
        document.getElementById('estimasiHarga').style.display = 'block';
    }
    </script>

</x-layout>
