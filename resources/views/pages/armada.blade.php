<x-layout title="Armada — DriveEase">

    <!-- PAGE HEADER -->
    <div style="background:var(--navy-2); border-bottom:1px solid rgba(255,255,255,0.07); padding:2rem 0;">
        <div class="container">
            <p class="section-tag">🚗 Armada Kami</p>
            <h1 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:var(--white);">Temukan Mobil Impian Anda</h1>
            <p style="color:var(--slate-2);font-size:.95rem;margin-top:.5rem;">{{ count($cars) }} unit tersedia · Semua bergaransi asuransi penuh</p>
        </div>
    </div>

    <div class="container" style="padding-top:2rem;padding-bottom:3rem;">
        <div style="display:grid; grid-template-columns: 260px 1fr; gap:1.5rem; align-items:start;">

            <!-- FILTER SIDEBAR -->
            <div style="position:sticky; top:140px;" class="hide-mobile">
                <div class="card" style="padding:1.25rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);">Filter</p>
                        <button style="font-size:.78rem;color:var(--amber);background:none;border:none;cursor:pointer;" onclick="resetFilters()">Reset</button>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:1.25rem;">
                        <div class="form-group">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" id="filterCat" onchange="filterCars()">
                                <option value="">Semua Kategori</option>
                                <option>City Car</option>
                                <option>MPV</option>
                                <option>MPV Premium</option>
                                <option>SUV</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kapasitas</label>
                            <select class="form-control" id="filterSeat" onchange="filterCars()">
                                <option value="">Semua</option>
                                <option value="4">Hingga 4 Penumpang</option>
                                <option value="5">5 Penumpang</option>
                                <option value="7">7 Penumpang</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Harga Maks / Hari</label>
                            <input type="range" id="priceRange" min="100000" max="1000000" step="50000" value="1000000"
                                oninput="document.getElementById('priceVal').textContent='Rp '+Number(this.value).toLocaleString('id'); filterCars();"
                                style="width:100%;accent-color:var(--amber);">
                            <p style="color:var(--amber);font-size:.82rem;font-weight:600;text-align:right;" id="priceVal">Rp 1.000.000</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ketersediaan</label>
                            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                                <input type="checkbox" id="onlyAvail" onchange="filterCars()" style="accent-color:var(--amber);">
                                <span style="font-size:.85rem;color:var(--slate-2);">Tampilkan yang tersedia saja</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Urutkan</label>
                            <select class="form-control" id="sortBy" onchange="filterCars()">
                                <option value="popular">Terpopuler</option>
                                <option value="price_asc">Harga: Rendah ke Tinggi</option>
                                <option value="price_desc">Harga: Tinggi ke Rendah</option>
                                <option value="rating">Rating Tertinggi</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CAR GRID -->
            <div>
                <!-- Search + Mobile Filter Bar -->
                <div style="display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:200px;position:relative;">
                        <input type="text" class="form-control" id="searchInput" placeholder="🔍  Cari nama mobil..." oninput="filterCars()" style="padding-left:1rem;">
                    </div>
                    <button class="btn btn-ghost show-mobile" onclick="document.getElementById('mobileFilter').style.display='block'">
                        ⚙️ Filter
                    </button>
                    <span style="display:flex;align-items:center;color:var(--slate-2);font-size:.83rem;" id="resultCount"></span>
                </div>

                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap:1.1rem;" id="carGrid">
                    @php
                    $cars = [
                        ['Toyota Alphard', 'MPV Premium', 7, 850000, 4.9, true,  '🚐', ['AC Dual Zone', 'Sunroof', 'Premium Audio']],
                        ['Honda CR-V',     'SUV',         5, 450000, 4.8, true,  '🚙', ['Turbo', 'Panoramic', 'Honda Sensing']],
                        ['Toyota Innova',  'MPV',         7, 380000, 4.8, true,  '🚌', ['Diesel', 'Captain Seat', 'Rear AC']],
                        ['Suzuki Ertiga',  'MPV',         7, 280000, 4.7, true,  '🚐', ['Hybrid', 'Android Auto', 'Cruise']],
                        ['Honda Brio',     'City Car',    4, 180000, 4.6, true,  '🚗', ['Irit BBM', 'Bluetooth', 'USB Port']],
                        ['Toyota Fortuner','SUV',         7, 700000, 4.9, false, '🚙', ['4WD', 'Leather', 'Power Gate']],
                        ['Daihatsu Xenia', 'MPV',         7, 230000, 4.5, true,  '🚌', ['AC', 'Power Window', 'USB Charging']],
                        ['Honda Jazz',     'City Car',    5, 220000, 4.6, true,  '🚗', ['Hatchback', 'Sporty', 'Turbo']],
                        ['Toyota Avanza',  'MPV',         7, 250000, 4.6, true,  '🚐', ['Keluarga', 'Irit', 'Spacious']],
                    ];
                    @endphp

                    @foreach($cars as $i => $car)
                    <div class="car-item card card-hover"
                        data-name="{{ strtolower($car[0]) }}"
                        data-category="{{ $car[1] }}"
                        data-seat="{{ $car[2] }}"
                        data-price="{{ $car[3] }}"
                        data-rating="{{ $car[4] }}"
                        data-available="{{ $car[5] ? '1' : '0' }}"
                        style="cursor:pointer; overflow:visible;"
                        onclick="window.location='/armada/{{ Str::slug($car[0]) }}'">

                        <div style="position:relative; background:linear-gradient(135deg, var(--navy-3), var(--navy-2)); padding:1.75rem 1rem 1.25rem; text-align:center;">
                            <span style="font-size:4.5rem; filter:drop-shadow(0 4px 12px rgba(0,0,0,0.5)); display:block;">{{ $car[6] }}</span>
                            <div style="position:absolute; top:.75rem; right:.75rem;">
                                @if($car[5])
                                <span class="badge badge-green" style="font-size:.7rem;">✓ Tersedia</span>
                                @else
                                <span class="badge badge-red" style="font-size:.7rem;">Dipesan</span>
                                @endif
                            </div>
                            <div style="position:absolute; top:.75rem; left:.75rem; background:rgba(0,0,0,0.5); border-radius:6px; padding:.2rem .5rem; font-size:.7rem; color:var(--amber); font-weight:700;">⭐ {{ $car[4] }}</div>
                        </div>

                        <div style="padding:1rem; border-top:1px solid rgba(255,255,255,0.06);">
                            <div style="margin-bottom:.6rem;">
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--white);">{{ $car[0] }}</p>
                                <p style="font-size:.75rem;color:var(--slate-2);">{{ $car[1] }} · {{ $car[2] }} Penumpang</p>
                            </div>

                            <div style="display:flex;flex-wrap:wrap;gap:.25rem;margin-bottom:.75rem;">
                                @foreach($car[7] as $feat)
                                <span style="background:rgba(255,255,255,0.05);color:var(--slate-2);font-size:.68rem;padding:.15rem .45rem;border-radius:4px;">{{ $feat }}</span>
                                @endforeach
                            </div>

                            <div class="divider" style="margin:.6rem 0;"></div>

                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <span class="price-tag" style="font-size:1.1rem;">Rp {{ number_format($car[3], 0, ',', '.') }}</span>
                                    <span class="price-unit">/hari</span>
                                </div>
                                <button class="btn btn-primary btn-sm"
                                    onclick="event.stopPropagation();"
                                    @click="openModal('quickBook', {car: '{{ $car[0] }}', price: '{{ number_format($car[3], 0, '.', '') }}'})">
                                    Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Empty state -->
                <div id="emptyState" style="display:none; text-align:center; padding:4rem 1rem;">
                    <div style="font-size:3.5rem; margin-bottom:1rem;">🔍</div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.1rem;color:var(--white);">Tidak ada kendaraan ditemukan</p>
                    <p style="color:var(--slate-2);font-size:.88rem;margin-top:.5rem;">Coba ubah filter atau kata kunci pencarian</p>
                    <button class="btn btn-outline mt-4" onclick="resetFilters()">Reset Filter</button>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK BOOK MODAL (reusable) -->
    <div x-show="isModalOpen('quickBook')" class="modal-backdrop" @click.self="closeModal('quickBook')" x-cloak>
        <div class="modal-box">
            <div class="modal-header">
                <p class="modal-title">⚡ Pesan Cepat</p>
                <button class="modal-close" @click="closeModal('quickBook')">✕</button>
            </div>
            <div class="modal-body">
                <div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);border-radius:10px;padding:1rem;margin-bottom:1.25rem;display:flex;justify-content:space-between;align-items:center;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--white);" x-text="modals.quickBook?.car ?? ''"></p>
                    <p class="price-tag" style="font-size:1.1rem;">Rp <span x-text="modals.quickBook?.price ?? ''"></span></p>
                </div>
                <p style="text-align:center;color:var(--slate-2);font-size:.85rem;padding:1rem 0;">
                    Untuk pemesanan lengkap dengan semua opsi, gunakan halaman booking kami.<br>
                    Atau isi form cepat ini untuk dihubungi tim kami.
                </p>
                <div class="form-group">
                    <label class="form-label">Nama & Nomor WhatsApp</label>
                    <input type="text" class="form-control" placeholder="Nama Anda - 0812xxxxxxxx">
                </div>
                <div class="grid-2 mt-3">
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
                <a href="/booking" class="btn btn-primary">Lanjut ke Booking Lengkap</a>
                <button class="btn btn-ghost btn-sm" @click="closeModal('quickBook')">Batal</button>
            </div>
        </div>
    </div>

    <script>
    function filterCars() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const cat    = document.getElementById('filterCat')?.value ?? '';
        const seat   = document.getElementById('filterSeat')?.value ?? '';
        const maxPrice = parseInt(document.getElementById('priceRange')?.value ?? 999999999);
        const onlyAvail = document.getElementById('onlyAvail')?.checked ?? false;
        const sortBy = document.getElementById('sortBy')?.value ?? 'popular';

        const items = Array.from(document.querySelectorAll('.car-item'));
        let visible = [];

        items.forEach(el => {
            const name = el.dataset.name;
            const ec   = el.dataset.category;
            const es   = parseInt(el.dataset.seat);
            const ep   = parseInt(el.dataset.price);
            const avail = el.dataset.available === '1';

            let show = true;
            if (search && !name.includes(search)) show = false;
            if (cat && ec !== cat) show = false;
            if (seat && es < parseInt(seat)) show = false;
            if (ep > maxPrice) show = false;
            if (onlyAvail && !avail) show = false;

            el.style.display = show ? '' : 'none';
            if (show) visible.push(el);
        });

        // Sort
        const grid = document.getElementById('carGrid');
        visible.sort((a, b) => {
            if (sortBy === 'price_asc')  return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            if (sortBy === 'price_desc') return parseInt(b.dataset.price) - parseInt(a.dataset.price);
            if (sortBy === 'rating')     return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
            return 0;
        });
        visible.forEach(el => grid.appendChild(el));

        const rc = document.getElementById('resultCount');
        if (rc) rc.textContent = `${visible.length} kendaraan`;
        document.getElementById('emptyState').style.display = visible.length ? 'none' : 'block';
    }

    function resetFilters() {
        ['filterCat','filterSeat','sortBy'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
        const pr = document.getElementById('priceRange');
        if (pr) { pr.value = 1000000; document.getElementById('priceVal').textContent = 'Rp 1.000.000'; }
        const ca = document.getElementById('onlyAvail');
        if (ca) ca.checked = false;
        document.getElementById('searchInput').value = '';
        filterCars();
    }

    document.addEventListener('DOMContentLoaded', filterCars);
    </script>

</x-layout>
