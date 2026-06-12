<x-layout title="Admin Panel — DriveEase">

    <div class="container" style="padding-top:2rem; padding-bottom:3rem;">

        <!-- HEADER -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
            <div>
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.3rem;">
                    <span class="badge badge-amber">👑 Admin</span>
                </div>
                <h1 style="font-size:1.75rem;font-weight:800;color:var(--white);">Panel Admin</h1>
            </div>
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                <button class="btn btn-ghost btn-sm"
                    @click="openModal('addCarModal')">
                    ➕ Tambah Kendaraan
                </button>
                <button class="btn btn-primary btn-sm"
                    @click="openModal('exportModal')">
                    📥 Ekspor Laporan
                </button>
            </div>
        </div>

        <!-- KPI STATS -->
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:2rem;">
            @foreach([
                ['Pendapatan Bulan Ini', 'Rp 28,4 Jt', '+12%', '💰', 'var(--amber)'],
                ['Pesanan Aktif', '8', '+3 hari ini', '🚗', 'var(--success)'],
                ['Armada Tersedia', '42/50', '8 unit disewa', '🏁', '#60A5FA'],
                ['Pelanggan Baru', '24', 'Bulan ini', '👥', '#C084FC'],
            ] as [$label, $val, $sub, $icon, $color])
            <div class="card" style="padding:1.25rem;">
                <div style="display:flex;justify-content:space-between;margin-bottom:.75rem;">
                    <p style="font-size:.78rem;color:var(--slate-2);">{{ $label }}</p>
                    <span style="font-size:1.1rem;">{{ $icon }}</span>
                </div>
                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.6rem;color:var(--white);">{{ $val }}</p>
                <p style="font-size:.72rem;color:{{ $color }};margin-top:.25rem;">{{ $sub }}</p>
            </div>
            @endforeach
        </div>

        <div style="display:grid; grid-template-columns:1fr 340px; gap:1.5rem; align-items:start;">

            <!-- BOOKINGS TABLE -->
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.75rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">📋 Pesanan Terkini</p>
                    <div style="display:flex;gap:.5rem;">
                        <input type="text" class="form-control" placeholder="🔍 Cari pesanan..." style="width:200px;">
                        <select class="form-control" style="width:130px;">
                            <option>Semua Status</option>
                            <option>Aktif</option>
                            <option>Pending</option>
                            <option>Selesai</option>
                            <option>Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div class="card" style="overflow:hidden;">
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.07);">
                                    @foreach(['ID', 'Pelanggan', 'Kendaraan', 'Periode', 'Total', 'Status', 'Aksi'] as $h)
                                    <th style="text-align:left;padding:.75rem 1rem;font-family:'Plus Jakarta Sans',sans-serif;font-size:.73rem;font-weight:700;color:var(--slate-2);text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">{{ $h }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $bookings = [
                                    ['DRV-001', 'Budi S.', 'Honda CR-V', '12–15 Jun', 'Rp 1.350.000', 'Aktif', 'badge-green'],
                                    ['DRV-002', 'Rina W.', 'Toyota Alphard', '13–14 Jun', 'Rp 850.000', 'Aktif', 'badge-green'],
                                    ['DRV-003', 'Deni K.', 'Suzuki Ertiga', '10–12 Jun', 'Rp 560.000', 'Selesai', 'badge-slate'],
                                    ['DRV-004', 'Sari M.', 'Honda Brio', '15 Jun', 'Rp 180.000', 'Pending', 'badge-amber'],
                                    ['DRV-005', 'Ahmad F.', 'Toyota Fortuner', '20–22 Jun', 'Rp 1.400.000', 'Konfirmasi', 'badge-blue'],
                                    ['DRV-006', 'Lina P.', 'Toyota Innova', '8 Jun', 'Rp 380.000', 'Selesai', 'badge-slate'],
                                    ['DRV-007', 'Hendra J.', 'Honda CR-V', '5–7 Jun', 'Rp 900.000', 'Dibatalkan', 'badge-red'],
                                ];
                                @endphp
                                @foreach($bookings as $b)
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.05); transition:background .15s;" onmouseover="this.style.background='rgba(255,255,255,0.03)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding:.8rem 1rem;font-family:'Plus Jakarta Sans',sans-serif;font-size:.82rem;font-weight:700;color:var(--amber);">{{ $b[0] }}</td>
                                    <td style="padding:.8rem 1rem;font-size:.84rem;color:var(--white);white-space:nowrap;">{{ $b[1] }}</td>
                                    <td style="padding:.8rem 1rem;font-size:.82rem;color:var(--slate-2);white-space:nowrap;">{{ $b[2] }}</td>
                                    <td style="padding:.8rem 1rem;font-size:.78rem;color:var(--slate-2);white-space:nowrap;">{{ $b[3] }}</td>
                                    <td style="padding:.8rem 1rem;font-family:'Plus Jakarta Sans',sans-serif;font-size:.88rem;font-weight:700;color:var(--white);white-space:nowrap;">{{ $b[4] }}</td>
                                    <td style="padding:.8rem 1rem;"><span class="badge {{ $b[6] }}" style="font-size:.7rem;">{{ $b[5] }}</span></td>
                                    <td style="padding:.8rem 1rem;">
                                        <div style="display:flex;gap:.35rem;">
                                            <button class="btn btn-ghost btn-sm" style="padding:.3rem .6rem;font-size:.72rem;"
                                                @click="openModal('bookingDetail', {id: '{{ $b[0] }}', name: '{{ $b[1] }}', car: '{{ $b[2] }}'})">
                                                Detail
                                            </button>
                                            @if($b[5] === 'Pending')
                                            <button class="btn btn-success btn-sm" style="padding:.3rem .6rem;font-size:.72rem;">✓</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="padding:.75rem 1rem; display:flex; justify-content:space-between; align-items:center; border-top:1px solid rgba(255,255,255,0.07);">
                        <p style="font-size:.78rem;color:var(--slate-2);">Menampilkan 7 dari 48 pesanan</p>
                        <div style="display:flex;gap:.35rem;">
                            @foreach(['←', '1', '2', '3', '→'] as $pg)
                            <button style="width:28px;height:28px;border-radius:6px;border:1px solid rgba(255,255,255,0.1);background:{{ $pg==='1' ? 'var(--amber)' : 'transparent' }};color:{{ $pg==='1' ? 'var(--navy)' : 'var(--slate-2)' }};font-size:.78rem;cursor:pointer;">{{ $pg }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR: Fleet Status + Actions -->
            <div style="display:flex;flex-direction:column;gap:1rem;">

                <!-- Fleet Status -->
                <div class="card" style="padding:1.25rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);margin-bottom:1rem;">🚗 Status Armada</p>
                    @foreach([
                        ['Toyota Alphard', 'B 8888 AB', 'Aktif · Budi S.', 'badge-green'],
                        ['Honda CR-V',     'B 1234 XY', 'Aktif · Rina W.', 'badge-green'],
                        ['Suzuki Ertiga',  'B 4567 CD', 'Tersedia', 'badge-slate'],
                        ['Honda Brio',     'B 9999 EF', 'Service', 'badge-amber'],
                        ['Toyota Innova',  'B 2345 GH', 'Tersedia', 'badge-slate'],
                    ] as $fleet)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid rgba(255,255,255,0.06);">
                        <div>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.82rem;color:var(--white);">{{ $fleet[0] }}</p>
                            <p style="font-size:.72rem;color:var(--slate-2);">{{ $fleet[1] }}</p>
                        </div>
                        <div style="text-align:right;">
                            <span class="badge {{ $fleet[3] }}" style="font-size:.68rem;">{{ $fleet[2] }}</span>
                        </div>
                    </div>
                    @endforeach
                    <button class="btn btn-ghost btn-sm mt-3 btn-full">Kelola Armada →</button>
                </div>

                <!-- Pending Actions -->
                <div class="card" style="padding:1.25rem; border-color:rgba(245,158,11,0.2);">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);margin-bottom:.75rem;">⚡ Perlu Perhatian</p>
                    @foreach([
                        ['DRV-004 menunggu konfirmasi', 'warning'],
                        ['Honda Brio jadwal service hari ini', 'amber'],
                        ['Asuransi Alphard habis 20 Jun', 'danger'],
                        ['3 reviews belum dibalas', 'info'],
                    ] as $alert)
                    <div style="display:flex;align-items:flex-start;gap:.6rem;padding:.5rem 0;border-bottom:1px solid rgba(255,255,255,0.05);">
                        <span style="font-size:.8rem;flex-shrink:0;margin-top:1px;">{{ $alert[1]==='danger'?'🔴':($alert[1]==='amber'?'🟡':'🔵') }}</span>
                        <p style="font-size:.8rem;color:var(--slate-2);line-height:1.4;">{{ $alert[0] }}</p>
                    </div>
                    @endforeach
                </div>

                <!-- Revenue chart placeholder -->
                <div class="card" style="padding:1.25rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">📈 Pendapatan 7 Hari</p>
                        <span style="font-size:.75rem;color:var(--success);">+12% ↑</span>
                    </div>
                    <!-- Simple bar chart (CSS) -->
                    <div style="display:flex;align-items:flex-end;gap:6px;height:70px;">
                        @foreach([40, 65, 30, 80, 55, 90, 70] as $pct)
                        <div style="flex:1;height:{{ $pct }}%;background:linear-gradient(180deg, var(--amber) 0%, rgba(245,158,11,0.3) 100%);border-radius:4px 4px 0 0;transition:height .3s;"></div>
                        @endforeach
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-top:.4rem;">
                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                        <span style="font-size:.62rem;color:var(--slate);flex:1;text-align:center;">{{ $d }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOOKING DETAIL MODAL -->
    <div x-show="isModalOpen('bookingDetail')" class="modal-backdrop" @click.self="closeModal('bookingDetail')" x-cloak>
        <div class="modal-box">
            <div class="modal-header">
                <p class="modal-title">📋 Detail Pesanan <span x-text="modals.bookingDetail?.id ?? ''" style="color:var(--amber);"></span></p>
                <button class="modal-close" @click="closeModal('bookingDetail')">✕</button>
            </div>
            <div class="modal-body">
                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                        @foreach([['Pelanggan','name'],['Kendaraan','car']] as $field)
                        <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:.75rem;">
                            <p style="font-size:.72rem;color:var(--slate-2);margin-bottom:.2rem;">{{ $field[0] }}</p>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);" x-text="modals.bookingDetail?.{{ $field[1] }} ?? '-'"></p>
                        </div>
                        @endforeach
                    </div>
                    <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:.75rem;">
                        <p style="font-size:.72rem;color:var(--slate-2);margin-bottom:.5rem;">Ubah Status Pesanan</p>
                        <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                            @foreach([['Konfirmasi','success'],['Batalkan','danger'],['Selesai','ghost']] as $action)
                            <button class="btn btn-{{ $action[1] }} btn-sm"
                                onclick="document.querySelector('body').__x.$data.addToast('{{ $action[1]==='success'?'success':'info' }}','Status diubah!','Pesanan berhasil diupdate.'); document.querySelector('body').__x.$data.closeModal('bookingDetail')">
                                {{ $action[0] }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost" @click="closeModal('bookingDetail')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ADD CAR MODAL -->
    <div x-show="isModalOpen('addCarModal')" class="modal-backdrop" @click.self="closeModal('addCarModal')" x-cloak>
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <p class="modal-title">➕ Tambah Kendaraan</p>
                <button class="modal-close" @click="closeModal('addCarModal')">✕</button>
            </div>
            <div class="modal-body">
                <div style="display:flex;flex-direction:column;gap:.9rem;">
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Kendaraan *</label>
                            <input type="text" class="form-control" placeholder="Contoh: Toyota Avanza">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Plat Nomor *</label>
                            <input type="text" class="form-control" placeholder="B 1234 AB">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Kategori *</label>
                            <select class="form-control">
                                <option>City Car</option>
                                <option>MPV</option>
                                <option>MPV Premium</option>
                                <option>SUV</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kapasitas Penumpang *</label>
                            <input type="number" class="form-control" placeholder="7" min="2" max="12">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Harga / Hari (Rp) *</label>
                            <input type="number" class="form-control" placeholder="350000">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tahun</label>
                            <input type="number" class="form-control" placeholder="2024" min="2015">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fitur (pisahkan dengan koma)</label>
                        <input type="text" class="form-control" placeholder="AC, Bluetooth, Kamera Parkir">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="3" placeholder="Deskripsi singkat kendaraan..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary"
                    onclick="document.querySelector('body').__x.$data.addToast('success','Kendaraan Ditambahkan!','Data berhasil disimpan.'); document.querySelector('body').__x.$data.closeModal('addCarModal')">
                    Simpan Kendaraan
                </button>
                <button class="btn btn-ghost" @click="closeModal('addCarModal')">Batal</button>
            </div>
        </div>
    </div>

    <!-- EXPORT MODAL -->
    <div x-show="isModalOpen('exportModal')" class="modal-backdrop" @click.self="closeModal('exportModal')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">📥 Ekspor Laporan</p>
                <button class="modal-close" @click="closeModal('exportModal')">✕</button>
            </div>
            <div class="modal-body">
                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    <div class="form-group">
                        <label class="form-label">Periode</label>
                        <select class="form-control">
                            <option>Bulan Ini</option>
                            <option>Bulan Lalu</option>
                            <option>3 Bulan Terakhir</option>
                            <option>Custom Range</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Format</label>
                        <div style="display:flex;gap:.5rem;">
                            @foreach(['PDF', 'Excel', 'CSV'] as $fmt)
                            <label style="flex:1;display:flex;align-items:center;justify-content:center;gap:.4rem;background:rgba(255,255,255,0.04);border:1.5px solid rgba(255,255,255,0.1);border-radius:8px;padding:.6rem;cursor:pointer;font-size:.83rem;color:var(--white);">
                                <input type="radio" name="fmt" value="{{ $fmt }}" style="accent-color:var(--amber);">
                                {{ $fmt }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary"
                    onclick="document.querySelector('body').__x.$data.addToast('info','Mengunduh Laporan...','File akan siap dalam beberapa detik.'); document.querySelector('body').__x.$data.closeModal('exportModal')">
                    Unduh
                </button>
                <button class="btn btn-ghost" @click="closeModal('exportModal')">Batal</button>
            </div>
        </div>
    </div>

</x-layout>
