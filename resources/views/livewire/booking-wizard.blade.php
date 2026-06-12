<div x-data="{ confirmModal: false }">

    <!-- ── PROGRESS STEPS ── -->
    <div style="background:var(--navy-2); border-bottom:1px solid rgba(255,255,255,0.07); padding:1.25rem 0; margin-bottom:0; position:sticky; top:68px; z-index:100;">
        <div class="container">
            <div class="steps" style="justify-content:center; gap:.5rem; flex-wrap:wrap;">
                @foreach([
                    [1, 'Pilih Kendaraan'],
                    [2, 'Detail Sewa'],
                    [3, 'Data Diri'],
                    [4, 'Pembayaran'],
                ] as [$num, $label])
                    <div class="step {{ $step >= $num ? ($step > $num ? 'done' : 'active') : '' }}"
                         @if($step > $num) wire:click="goToStep({{ $num }})" style="cursor:pointer;" @endif>
                        <div class="step-num">
                            @if($step > $num) ✓ @else {{ $num }} @endif
                        </div>
                        <span class="hide-mobile">{{ $label }}</span>
                    </div>
                    @if($num < 4) <div class="step-line {{ $step > $num ? 'done' : '' }}"></div> @endif
                @endforeach
            </div>
        </div>
    </div>

    <div class="container" style="padding-top:2rem; padding-bottom:3rem; max-width:900px;">

        {{-- ── STEP 1: PILIH KENDARAAN ── --}}
        @if($step === 1)
        <div>
            <h2 style="font-size:1.5rem; font-weight:800; color:var(--white); margin-bottom:.4rem;">Pilih Kendaraan</h2>
            <p style="color:var(--slate-2); font-size:.9rem; margin-bottom:1.75rem;">Semua armada dilengkapi asuransi dan sudah melewati inspeksi.</p>

            @error('selectedCar')
            <div style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:.75rem 1rem; margin-bottom:1rem; color:var(--danger); font-size:.85rem;">
                ⚠️ {{ $message }}
            </div>
            @enderror

            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap:1rem;">
                @foreach($cars as $car)
                <div
                    wire:click="{{ $car['available'] ? 'selectCar(\'' . $car['id'] . '\')' : '' }}"
                    style="background:var(--navy-2); border:2px solid {{ $selectedCar === $car['id'] ? 'var(--amber)' : 'rgba(255,255,255,0.08)' }}; border-radius:16px; overflow:hidden; cursor:{{ $car['available'] ? 'pointer' : 'not-allowed' }}; opacity:{{ $car['available'] ? '1' : '0.5' }}; transition:border-color .2s, transform .2s; {{ $selectedCar === $car['id'] ? 'box-shadow: 0 0 0 3px rgba(245,158,11,0.15);' : '' }}"
                    @if($car['available']) onmouseover="this.style.borderColor='{{ $selectedCar === $car['id'] ? 'var(--amber)' : 'rgba(245,158,11,0.4)' }}';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='{{ $selectedCar === $car['id'] ? 'var(--amber)' : 'rgba(255,255,255,0.08)' }}';this.style.transform='translateY(0)'" @endif
                >
                    <div style="background:linear-gradient(135deg, var(--navy-3) 0%, var(--navy-2) 100%); padding:1.5rem; text-align:center; border-bottom:1px solid rgba(255,255,255,0.06); position:relative;">
                        <span style="font-size:4rem; filter:drop-shadow(0 4px 12px rgba(0,0,0,0.4));">{{ $car['icon'] }}</span>
                        <div style="position:absolute; top:.75rem; right:.75rem;">
                            @if($car['available'])
                                <span class="badge badge-green" style="font-size:.7rem;">✓ Tersedia</span>
                            @else
                                <span class="badge badge-red" style="font-size:.7rem;">Dipesan</span>
                            @endif
                        </div>
                        @if($selectedCar === $car['id'])
                        <div style="position:absolute; top:.75rem; left:.75rem; width:24px; height:24px; background:var(--amber); border-radius:50%; display:grid; place-items:center; font-size:.7rem; color:var(--navy); font-weight:700;">✓</div>
                        @endif
                    </div>
                    <div style="padding:1rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:800; font-size:.95rem; color:var(--white);">{{ $car['name'] }}</p>
                        <p style="font-size:.75rem; color:var(--slate-2); margin-bottom:.6rem;">{{ $car['category'] }} · {{ $car['seat'] }} Penumpang</p>
                        <div style="display:flex; flex-wrap:wrap; gap:.25rem; margin-bottom:.75rem;">
                            @foreach($car['features'] as $feat)
                            <span style="background:rgba(255,255,255,0.05); color:var(--slate-2); font-size:.68rem; padding:.15rem .45rem; border-radius:4px;">{{ $feat }}</span>
                            @endforeach
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <span class="price-tag" style="font-size:1.1rem;">Rp {{ number_format($car['price'], 0, ',', '.') }}</span>
                                <span class="price-unit">/hari</span>
                            </div>
                            @if($selectedCar === $car['id'])
                            <span style="color:var(--amber); font-size:.8rem; font-weight:700;">Dipilih ✓</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div style="margin-top:2rem; display:flex; justify-content:flex-end;">
                <button wire:click="nextStep" class="btn btn-primary btn-lg" {{ !$selectedCar ? 'disabled' : '' }} style="{{ !$selectedCar ? 'opacity:.5;cursor:not-allowed;' : '' }}">
                    Lanjut: Detail Sewa →
                </button>
            </div>
        </div>

        {{-- ── STEP 2: DETAIL SEWA ── --}}
        @elseif($step === 2)
        <div style="display:grid; grid-template-columns: 1fr 360px; gap:1.5rem; align-items:start;">
            <div>
                <h2 style="font-size:1.5rem; font-weight:800; color:var(--white); margin-bottom:.4rem;">Detail Sewa</h2>
                <p style="color:var(--slate-2); font-size:.9rem; margin-bottom:1.75rem;">Tentukan jadwal dan opsi layanan.</p>

                <!-- Dates -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">📅 Jadwal Sewa</p>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Tanggal Mulai *</label>
                            <input type="date" class="form-control" wire:model.live="startDate" min="{{ date('Y-m-d') }}">
                            @error('startDate') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Selesai *</label>
                            <input type="date" class="form-control" wire:model.live="endDate" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('endDate') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($totalDays > 0)
                    <div style="background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.2); border-radius:8px; padding:.75rem 1rem; margin-top:.75rem; display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:.85rem; color:var(--slate-2);">Durasi sewa</span>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; color:var(--amber);">{{ $totalDays }} hari</span>
                    </div>
                    @endif
                </div>

                <!-- Pickup Location -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">📍 Lokasi Penjemputan</p>
                    <div class="form-group">
                        <label class="form-label">Pilih Lokasi *</label>
                        <select class="form-control" wire:model="pickupLocation">
                            <option value="">-- Pilih lokasi --</option>
                            <option value="kantor_sudirman">Kantor DriveEase - Sudirman (Gratis)</option>
                            <option value="bandara_soetta">Bandara Soekarno-Hatta (+Rp 75.000)</option>
                            <option value="stasiun_gambir">Stasiun Gambir (+Rp 50.000)</option>
                            <option value="mal_thamrin">Mal Grand Indonesia (+Rp 50.000)</option>
                            <option value="antar_lokasi">Antar ke lokasi saya (+Rp 100.000)</option>
                        </select>
                        @error('pickupLocation') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Driver Option -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">👤 Opsi Sopir</p>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem;">
                        <label style="display:flex;align-items:flex-start;gap:.75rem;background:rgba(255,255,255,0.04);border:1.5px solid {{ $withDriver === '0' ? 'var(--amber)' : 'rgba(255,255,255,0.1)' }};border-radius:12px;padding:1rem;cursor:pointer;transition:border-color .2s;">
                            <input type="radio" name="driver" value="0" wire:model.live="withDriver" style="accent-color:var(--amber); margin-top:2px;">
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">Tanpa Sopir</p>
                                <p style="font-size:.75rem;color:var(--slate-2);">Self-drive, SIM A wajib</p>
                            </div>
                        </label>
                        <label style="display:flex;align-items:flex-start;gap:.75rem;background:rgba(255,255,255,0.04);border:1.5px solid {{ $withDriver === '1' ? 'var(--amber)' : 'rgba(255,255,255,0.1)' }};border-radius:12px;padding:1rem;cursor:pointer;transition:border-color .2s;">
                            <input type="radio" name="driver" value="1" wire:model.live="withDriver" style="accent-color:var(--amber); margin-top:2px;">
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">Dengan Sopir</p>
                                <p style="font-size:.75rem;color:var(--amber);">+Rp 200.000/hari</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card" style="padding:1.5rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">📝 Catatan Tambahan</p>
                    <div class="form-group">
                        <label class="form-label">Pesan untuk tim kami (opsional)</label>
                        <textarea class="form-control" wire:model="notes" rows="3" placeholder="Contoh: Butuh kursi bayi, jemput pukul 08.00..."></textarea>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR: Summary -->
            <div style="position:sticky; top:140px;">
                <div class="card" style="padding:1.25rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);margin-bottom:1rem;">🧾 Ringkasan Pesanan</p>

                    <div style="background:rgba(255,255,255,0.04);border-radius:10px;padding:.9rem;margin-bottom:1rem;">
                        @php $car = collect($cars)->firstWhere('id', $selectedCar); @endphp
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <span style="font-size:2rem;">{{ $car['icon'] ?? '🚗' }}</span>
                            <div>
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">{{ $car['name'] ?? '-' }}</p>
                                <p style="font-size:.75rem;color:var(--slate-2);">{{ $car['category'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($totalDays > 0)
                    <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.83rem;">
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Harga kendaraan</span>
                            <span>Rp {{ number_format($carPrice, 0, ',', '.') }}/hari</span>
                        </div>
                        @if($withDriver === '1')
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Biaya sopir</span>
                            <span>Rp 200.000/hari</span>
                        </div>
                        @endif
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Durasi</span>
                            <span>{{ $totalDays }} hari</span>
                        </div>
                        <div class="divider"></div>
                        <div style="display:flex;justify-content:space-between;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:var(--amber);font-size:1rem;">
                            <span>Total</span>
                            <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @else
                    <p style="text-align:center;color:var(--slate);font-size:.83rem;padding:1rem 0;">Pilih tanggal untuk melihat estimasi harga</p>
                    @endif

                    <div class="divider" style="margin:.75rem 0;"></div>
                    <p style="font-size:.75rem;color:var(--slate-2);line-height:1.6;">
                        🛡️ Termasuk asuransi komprehensif · Tidak ada biaya tersembunyi
                    </p>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:1.5rem; gap:1rem;">
            <button wire:click="prevStep" class="btn btn-ghost">← Kembali</button>
            <button wire:click="nextStep" class="btn btn-primary btn-lg">
                Lanjut: Data Diri →
            </button>
        </div>

        {{-- ── STEP 3: DATA DIRI ── --}}
        @elseif($step === 3)
        <div style="display:grid; grid-template-columns: 1fr 360px; gap:1.5rem; align-items:start;">
            <div>
                <h2 style="font-size:1.5rem; font-weight:800; color:var(--white); margin-bottom:.4rem;">Data Penyewa</h2>
                <p style="color:var(--slate-2); font-size:.9rem; margin-bottom:1.75rem;">Isi data diri sesuai KTP untuk proses verifikasi.</p>

                <div class="card" style="padding:1.5rem;">
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap (sesuai KTP) *</label>
                            <input type="text" class="form-control" wire:model="fullName" placeholder="Contoh: Budi Santoso">
                            @error('fullName') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Nomor WhatsApp *</label>
                                <input type="tel" class="form-control" wire:model="phone" placeholder="+62 812 xxxx xxxx">
                                @error('phone') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" wire:model="email" placeholder="email@anda.com">
                                @error('email') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nomor KTP (NIK) *</label>
                            <input type="text" class="form-control" wire:model="idNumber" placeholder="16 digit nomor KTP" maxlength="16">
                            @error('idNumber') <span class="form-error">⚠️ {{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- SIM Info -->
                @if($withDriver === '0')
                <div style="background:rgba(59,130,246,0.08); border:1px solid rgba(59,130,246,0.2); border-radius:12px; padding:1rem 1.25rem; margin-top:1rem; display:flex; gap:.75rem; align-items:flex-start;">
                    <span style="font-size:1.25rem; flex-shrink:0;">🪪</span>
                    <div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);">SIM A Wajib untuk Self-Drive</p>
                        <p style="font-size:.8rem;color:var(--slate-2);margin-top:.25rem;line-height:1.6;">Pengemudi wajib memiliki SIM A yang masih berlaku. Saat pengambilan kendaraan, siapkan KTP dan SIM asli untuk verifikasi.</p>
                    </div>
                </div>
                @endif

                <!-- Terms -->
                <div class="card" style="padding:1.25rem; margin-top:1rem;">
                    <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;">
                        <input type="checkbox" id="terms" style="margin-top:3px;accent-color:var(--amber);" required>
                        <p style="font-size:.82rem;color:var(--slate-2);line-height:1.6;">
                            Saya menyetujui <a href="#" style="color:var(--amber);">Syarat & Ketentuan</a> dan <a href="#" style="color:var(--amber);">Kebijakan Privasi</a> DriveEase. Saya menjamin data yang saya masukkan adalah benar.
                        </p>
                    </label>
                </div>
            </div>

            <!-- Sidebar summary (repeat) -->
            <div style="position:sticky; top:140px;">
                @php $car = collect($cars)->firstWhere('id', $selectedCar); @endphp
                <div class="card" style="padding:1.25rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);margin-bottom:1rem;">🧾 Ringkasan</p>

                    <div style="display:flex;flex-direction:column;gap:.6rem;font-size:.83rem;">
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Kendaraan</span>
                            <span style="color:var(--white);font-weight:600;">{{ $car['name'] ?? '-' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Mulai</span>
                            <span style="color:var(--white);">{{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : '-' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Selesai</span>
                            <span style="color:var(--white);">{{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : '-' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Durasi</span>
                            <span style="color:var(--white);">{{ $totalDays }} hari</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--slate-2);">
                            <span>Sopir</span>
                            <span style="color:var(--white);">{{ $withDriver === '1' ? 'Dengan Sopir' : 'Self-drive' }}</span>
                        </div>
                        <div class="divider"></div>
                        <div style="display:flex;justify-content:space-between;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:var(--amber);font-size:1rem;">
                            <span>Total</span>
                            <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:1.5rem; gap:1rem;">
            <button wire:click="prevStep" class="btn btn-ghost">← Kembali</button>
            <button wire:click="nextStep" class="btn btn-primary btn-lg">
                Lanjut: Pembayaran →
            </button>
        </div>

        {{-- ── STEP 4: PEMBAYARAN ── --}}
        @elseif($step === 4)
        <div style="max-width:560px; margin:0 auto;">
            <h2 style="font-size:1.5rem; font-weight:800; color:var(--white); margin-bottom:.4rem; text-align:center;">Pilih Metode Pembayaran</h2>
            <p style="color:var(--slate-2); font-size:.9rem; margin-bottom:1.75rem; text-align:center;">Pilih metode yang paling nyaman untuk Anda.</p>

            <!-- Total -->
            <div style="background:linear-gradient(135deg, rgba(245,158,11,0.15) 0%, rgba(245,158,11,0.05) 100%); border:1px solid rgba(245,158,11,0.3); border-radius:16px; padding:1.5rem; text-align:center; margin-bottom:1.5rem;">
                <p style="color:var(--slate-2);font-size:.85rem;margin-bottom:.4rem;">Total yang harus dibayar</p>
                <p class="price-tag" style="font-size:2rem;">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                <p style="color:var(--slate-2);font-size:.78rem;margin-top:.4rem;">{{ $totalDays }} hari × @php $car = collect($cars)->firstWhere('id', $selectedCar); @endphp Rp {{ number_format($carPrice + ($withDriver === '1' ? 200000 : 0), 0, ',', '.') }}/hari</p>
            </div>

            <!-- Payment methods -->
            <div style="display:flex;flex-direction:column;gap:.75rem;margin-bottom:1.5rem;">
                @foreach([
                    ['transfer', '🏦', 'Transfer Bank', 'BCA, Mandiri, BRI, BNI', '0-15 menit'],
                    ['qris',     '📱', 'QRIS',           'Semua dompet digital',   'Instan'],
                    ['ewallet',  '💳', 'E-Wallet',       'GoPay, OVO, Dana, ShopeePay', 'Instan'],
                    ['tunai',    '💵', 'Bayar di Tempat','Saat pengambilan kendaraan', 'Saat ambil'],
                ] as [$val, $icon, $name, $sub, $time])
                <label style="display:flex;align-items:center;gap:1rem;background:rgba(255,255,255,0.04);border:1.5px solid {{ $paymentMethod === $val ? 'var(--amber)' : 'rgba(255,255,255,0.1)' }};border-radius:12px;padding:1rem 1.25rem;cursor:pointer;transition:border-color .2s;">
                    <input type="radio" name="payment" value="{{ $val }}" wire:model.live="paymentMethod" style="accent-color:var(--amber);">
                    <span style="font-size:1.5rem; flex-shrink:0;">{{ $icon }}</span>
                    <div style="flex:1;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);">{{ $name }}</p>
                        <p style="font-size:.75rem;color:var(--slate-2);">{{ $sub }}</p>
                    </div>
                    <span style="font-size:.73rem;color:var(--success);background:rgba(16,185,129,0.1);padding:.2rem .5rem;border-radius:5px;white-space:nowrap;">{{ $time }}</span>
                </label>
                @endforeach
            </div>

            <!-- Payment detail (transfer) -->
            @if($paymentMethod === 'transfer')
            <div class="card" style="padding:1.25rem; margin-bottom:1.5rem;">
                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:var(--white);margin-bottom:.75rem;">Rekening Tujuan Transfer</p>
                @foreach([
                    ['BCA', '5280-1234-5678', 'DriveEase Indonesia PT'],
                    ['Mandiri', '1170-0123-4567-8', 'DriveEase Indonesia PT'],
                ] as $bank)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:.6rem;background:rgba(255,255,255,0.04);border-radius:8px;margin-bottom:.4rem;">
                    <div>
                        <p style="font-size:.82rem;font-weight:600;color:var(--white);">Bank {{ $bank[0] }}</p>
                        <p style="font-size:.78rem;color:var(--slate-2);">{{ $bank[2] }}</p>
                    </div>
                    <div style="text-align:right;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--amber);font-size:.88rem;">{{ $bank[1] }}</p>
                        <button onclick="navigator.clipboard.writeText('{{ $bank[1] }}')" style="font-size:.7rem;color:var(--slate-2);background:none;border:none;cursor:pointer;">📋 Salin</button>
                    </div>
                </div>
                @endforeach
                <p style="font-size:.75rem;color:var(--slate-2);margin-top:.5rem;">⚠️ Transfer tepat jumlahnya untuk memudahkan verifikasi otomatis.</p>
            </div>
            @endif

            <button wire:click="submitBooking" class="btn btn-primary btn-full btn-lg">
                <span wire:loading.remove wire:target="submitBooking">🚗 Konfirmasi & Selesaikan Pesanan</span>
                <span wire:loading wire:target="submitBooking"><span class="spinner"></span> Memproses...</span>
            </button>

            <p style="text-align:center;color:var(--slate);font-size:.75rem;margin-top:.75rem;">
                🔒 Data Anda dilindungi enkripsi SSL 256-bit
            </p>
        </div>

        <div style="display:flex; justify-content:center; margin-top:1rem;">
            <button wire:click="prevStep" class="btn btn-ghost">← Ubah Data</button>
        </div>
        @endif

    </div>
</div>
