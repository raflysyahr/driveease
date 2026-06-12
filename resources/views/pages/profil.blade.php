{{-- resources/views/pages/profil.blade.php --}}
<x-layout title="Profil — DriveEase">

    <div class="container" style="padding-top:2rem; padding-bottom:3rem; max-width:800px;">

        <p class="section-tag">👤 Akun</p>
        <h1 style="font-size:1.75rem;font-weight:800;color:var(--white);margin-bottom:2rem;">Profil Saya</h1>

        <div style="display:grid; grid-template-columns:260px 1fr; gap:1.5rem; align-items:start;">

            <!-- LEFT: Avatar & Quick Info -->
            <div style="display:flex;flex-direction:column;gap:1rem;">

                <div class="card" style="padding:1.5rem; text-align:center;">
                    <div style="width:80px;height:80px;background:var(--amber);border-radius:20px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:var(--navy);margin:0 auto 1rem;">BS</div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.05rem;color:var(--white);">Budi Santoso</p>
                    <p style="font-size:.8rem;color:var(--slate-2);margin:.2rem 0 .75rem;">Member sejak Jan 2024</p>
                    <span class="badge badge-amber">⭐ Gold Member</span>
                    <div class="divider" style="margin:.9rem 0;"></div>
                    <div style="display:flex;justify-content:space-around;">
                        @foreach([['12','Sewa'],['4.9','Rating'],['1.2K','Poin']] as $s)
                        <div>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:var(--white);font-size:1rem;">{{ $s[0] }}</p>
                            <p style="font-size:.7rem;color:var(--slate-2);">{{ $s[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Menu -->
                <div class="card" style="padding:.5rem; overflow:hidden;">
                    @foreach([
                        ['👤','Data Pribadi', 'profil'],
                        ['🔒','Keamanan', 'keamanan'],
                        ['🔔','Notifikasi', 'notifikasi'],
                        ['💳','Metode Bayar', 'pembayaran'],
                        ['⭐','Rewards', 'rewards'],
                        ['🚪','Keluar', 'logout'],
                    ] as $menu)
                    <a href="#{{ $menu[2] }}" style="display:flex;align-items:center;gap:.75rem;padding:.65rem .9rem;border-radius:8px;text-decoration:none;color:{{ $menu[2]==='logout' ? 'var(--danger)' : 'var(--white)' }};font-size:.85rem;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">
                        <span>{{ $menu[0] }}</span>
                        <span>{{ $menu[1] }}</span>
                        <span style="margin-left:auto;color:var(--slate);">→</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT: Edit Form -->
            <div>
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">Data Pribadi</p>
                        <span class="badge badge-green" style="font-size:.7rem;">✓ Terverifikasi</span>
                    </div>

                    <form action="/profil/update" method="POST">
                        @csrf @method('PUT')
                        <div style="display:flex;flex-direction:column;gap:.9rem;">
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nama Depan</label>
                                    <input type="text" class="form-control" value="Budi">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Belakang</label>
                                    <input type="text" class="form-control" value="Santoso">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="budi@example.com">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="tel" class="form-control" value="+62 812 3456 7890">
                            </div>
                            <div class="form-group">
                                <label class="form-label">NIK (KTP)</label>
                                <input type="text" class="form-control" value="3271234567890123" maxlength="16">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" value="1990-05-15">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" rows="2">Jl. Merdeka No. 10, Jakarta Pusat</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="align-self:flex-end;"
                                onclick="event.preventDefault(); document.querySelector('body').__x.$data.addToast('success','Profil Diperbarui!','Data Anda berhasil disimpan.')">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- SIM Info -->
                <div class="card" style="padding:1.5rem; margin-bottom:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);">🪪 Dokumen</p>
                        <button class="btn btn-ghost btn-sm"
                            @click="openModal('uploadDoc')">
                            + Upload
                        </button>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:.6rem;">
                        @foreach([
                            ['KTP', 'Terverifikasi ✓', 'badge-green'],
                            ['SIM A', 'Berlaku s/d Des 2026', 'badge-green'],
                            ['Foto Selfie', 'Belum diupload', 'badge-amber'],
                        ] as $doc)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:.65rem .75rem;background:rgba(255,255,255,0.04);border-radius:8px;">
                            <span style="font-size:.85rem;color:var(--white);">{{ $doc[0] }}</span>
                            <span class="badge {{ $doc[2] }}" style="font-size:.7rem;">{{ $doc[1] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card" style="padding:1.5rem;">
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1.1rem;">🔒 Ubah Password</p>
                    <div style="display:flex;flex-direction:column;gap:.75rem;">
                        @foreach(['Password Saat Ini','Password Baru','Konfirmasi Password Baru'] as $p)
                        <div class="form-group">
                            <label class="form-label">{{ $p }}</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        @endforeach
                        <button class="btn btn-outline btn-sm" style="align-self:flex-start;">
                            Ubah Password
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- UPLOAD DOC MODAL -->
    <div x-show="isModalOpen('uploadDoc')" class="modal-backdrop" @click.self="closeModal('uploadDoc')" x-cloak>
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <p class="modal-title">📎 Upload Dokumen</p>
                <button class="modal-close" @click="closeModal('uploadDoc')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Jenis Dokumen</label>
                    <select class="form-control">
                        <option>KTP</option>
                        <option>SIM A</option>
                        <option>Foto Selfie dengan KTP</option>
                    </select>
                </div>
                <div style="border:2px dashed rgba(255,255,255,0.15);border-radius:12px;padding:2rem;text-align:center;margin-top:.75rem;cursor:pointer;transition:border-color .2s;" onmouseover="this.style.borderColor='var(--amber)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.15)'">
                    <p style="font-size:2rem;margin-bottom:.5rem;">📎</p>
                    <p style="font-size:.85rem;color:var(--slate-2);">Klik atau seret file ke sini</p>
                    <p style="font-size:.72rem;color:var(--slate);margin-top:.25rem;">JPG, PNG, PDF · Max 5MB</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary"
                    @click="addToast('success','Dokumen Diupload!','Sedang diverifikasi (1–2 hari kerja).'); closeModal('uploadDoc')">
                    Upload
                </button>
                <button class="btn btn-ghost" @click="closeModal('uploadDoc')">Batal</button>
            </div>
        </div>
    </div>

</x-layout>
