<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Admin — Desa Pattirolokka
            </h2>
            <span style="font-size:0.82rem; color:#6b7280;">
                Selamat datang, {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>
    </x-slot>

    {{-- ═══════════════════════════════════════════════════════════
         INLINE STYLES (tetap dalam satu file agar tidak butuh
         file CSS terpisah — cocok untuk prototyping cepat)
    ═══════════════════════════════════════════════════════════ --}}
    <style>
        :root {
            --gd:  #0f3d2e;
            --gm:  #1a5c42;
            --gb:  #25a264;
            --gl:  #d4edda;
            --gold:#c9a84c;
            --glf: #f5e6c0;
            --ink: #1a1a1a;
            --mut: #6b7280;
            --wh:  #ffffff;
            --bg:  #f4f6f8;
            --red: #e53e3e;
        }

        .adm-wrap   { background:var(--bg); min-height:calc(100vh - 70px); padding:2rem; }

        /* ── STAT CARDS ── */
        .stat-grid  { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:1.25rem; margin-bottom:2rem; }
        .stat-card  { background:var(--wh); border-radius:14px; padding:1.5rem; border:1px solid #e5e7eb;
                      display:flex; align-items:center; gap:1rem; box-shadow:0 2px 8px rgba(0,0,0,.05); }
        .stat-icon  { width:48px;height:48px;border-radius:12px;display:flex;align-items:center;
                      justify-content:center;font-size:22px;flex-shrink:0; }
        .stat-icon.g  { background:#e6f4ed; }
        .stat-icon.b  { background:#eff6ff; }
        .stat-icon.y  { background:#fef9ee; }
        .stat-icon.r  { background:#fef2f2; }
        .stat-num   { font-size:1.75rem;font-weight:700;color:var(--gd);line-height:1; }
        .stat-lbl   { font-size:0.78rem;color:var(--mut);margin-top:3px;letter-spacing:.04em; }

        /* ── SECTION CARD ── */
        .sec-card   { background:var(--wh); border-radius:16px; border:1px solid #e5e7eb;
                      box-shadow:0 2px 8px rgba(0,0,0,.05); margin-bottom:2rem; overflow:hidden; }
        .sec-head   { display:flex;align-items:center;justify-content:space-between;
                      padding:1.25rem 1.75rem;border-bottom:1px solid #f0f0f0; }
        .sec-title  { font-size:1rem;font-weight:700;color:var(--gd);display:flex;align-items:center;gap:.5rem; }
        .sec-body   { padding:1.25rem 1.75rem; }

        /* ── TABLE ── */
        .adm-table  { width:100%;border-collapse:collapse;font-size:.875rem; }
        .adm-table th { background:#f9fafb;padding:.7rem 1rem;text-align:left;font-weight:600;
                        color:var(--mut);font-size:.75rem;letter-spacing:.07em;text-transform:uppercase;
                        border-bottom:1px solid #e5e7eb; }
        .adm-table td { padding:.75rem 1rem;border-bottom:1px solid #f5f5f5;color:var(--ink); }
        .adm-table tr:last-child td { border-bottom:none; }
        .adm-table tr:hover td { background:#fafaf8; }

        /* ── BADGE ── */
        .badge       { display:inline-block;padding:.2rem .65rem;border-radius:100px;
                       font-size:.72rem;font-weight:700;letter-spacing:.06em; }
        .badge-green { background:#e6f4ed;color:var(--gm); }
        .badge-blue  { background:#eff6ff;color:#1d4ed8; }
        .badge-amber { background:#fef9ee;color:#92400e; }

        /* ── BUTTONS ── */
        .btn        { display:inline-flex;align-items:center;gap:.4rem;padding:.45rem 1rem;
                      border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;
                      border:none;text-decoration:none;transition:all .18s; }
        .btn-primary{ background:var(--gm);color:#fff; }
        .btn-primary:hover { background:var(--gd); }
        .btn-danger { background:#fef2f2;color:var(--red); }
        .btn-danger:hover { background:#fee2e2; }
        .btn-edit   { background:#eff6ff;color:#1d4ed8; }
        .btn-edit:hover { background:#dbeafe; }
        .btn-sm     { padding:.3rem .7rem;font-size:.78rem; }
        .btn-gold   { background:var(--gold);color:var(--gd); }
        .btn-gold:hover { background:#e2b55a; }

        /* ── MODAL OVERLAY (CSS only) ── */
        .modal-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);
                         z-index:999;align-items:center;justify-content:center;padding:1rem; }
        .modal-overlay.open { display:flex; }
        .modal-box  { background:#fff;border-radius:18px;width:100%;max-width:560px;
                      box-shadow:0 20px 60px rgba(0,0,0,.2);animation:popIn .2s ease; }
        .modal-head { padding:1.25rem 1.75rem;border-bottom:1px solid #f0f0f0;
                      display:flex;align-items:center;justify-content:space-between; }
        .modal-title{ font-size:1rem;font-weight:700;color:var(--gd); }
        .modal-body { padding:1.5rem 1.75rem; }
        .modal-foot { padding:1rem 1.75rem;border-top:1px solid #f0f0f0;
                      display:flex;justify-content:flex-end;gap:.75rem; }
        @keyframes popIn { from{opacity:0;transform:scale(.96)} to{opacity:1;transform:scale(1)} }

        /* ── FORM ── */
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block;font-size:.82rem;font-weight:600;color:var(--gd);margin-bottom:.4rem; }
        .form-input, .form-textarea, .form-select {
            width:100%;padding:.6rem .9rem;border:1.5px solid #e5e7eb;border-radius:8px;
            font-size:.875rem;color:var(--ink);background:#fff;transition:border-color .18s;
            font-family:inherit; }
        .form-input:focus,.form-textarea:focus,.form-select:focus {
            outline:none;border-color:var(--gb);box-shadow:0 0 0 3px rgba(37,162,100,.12); }
        .form-textarea { resize:vertical;min-height:110px; }

        /* ── NAV TABS ── */
        .tab-nav    { display:flex;gap:.5rem;margin-bottom:1.5rem; }
        .tab-btn    { padding:.5rem 1.1rem;border-radius:8px;font-size:.85rem;font-weight:600;
                      cursor:pointer;border:none;background:#f0f0f0;color:var(--mut);transition:all .18s; }
        .tab-btn.active { background:var(--gm);color:#fff; }
        .tab-pane   { display:none; }
        .tab-pane.active { display:block; }

        /* ── MISC ── */
        .text-truncate { max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
        .empty-state { text-align:center;padding:2.5rem;color:var(--mut);font-size:.88rem; }
        .alert-success { background:#e6f4ed;border-left:4px solid var(--gb);
                         padding:.8rem 1rem;border-radius:8px;font-size:.875rem;
                         color:var(--gm);margin-bottom:1.5rem; }

        @media(max-width:640px){
            .adm-wrap{padding:1rem;}
            .sec-head{flex-direction:column;align-items:flex-start;gap:.75rem;}
            .stat-grid{grid-template-columns:repeat(2,1fr);}
        }
    </style>

    <div class="adm-wrap">

        {{-- ── FLASH MESSAGE ── --}}
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        {{-- ════════════════════════════════════
             STAT CARDS
        ════════════════════════════════════ --}}
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon g">📄</div>
                <div>
                    <div class="stat-num">{{ $totalArtikel ?? 0 }}</div>
                    <div class="stat-lbl">Total Artikel</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon b">📰</div>
                <div>
                    <div class="stat-num">{{ $totalBerita ?? 0 }}</div>
                    <div class="stat-lbl">Total Berita</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon y">💰</div>
                <div>
                    <div class="stat-num">{{ $totalDana ?? 0 }}</div>
                    <div class="stat-lbl">Entri Dana Desa</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon r">📊</div>
                <div>
                    <div class="stat-num">Rp {{ number_format(($totalNominalDana ?? 0) / 1000000, 0, ',', '.') }}Jt</div>
                    <div class="stat-lbl">Total Dana Dikelola</div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════
             TAB NAV
        ════════════════════════════════════ --}}
        <div class="tab-nav">
            <button class="tab-btn active" onclick="showTab('artikel', this)">📄 Artikel</button>
            <button class="tab-btn" onclick="showTab('berita', this)">📰 Berita</button>
            <button class="tab-btn" onclick="showTab('dana', this)">💰 Dana Desa</button>
        </div>

        {{-- ══════════════════════════════════════════════════
             TAB 1: ARTIKEL
        ══════════════════════════════════════════════════ --}}
        <div id="tab-artikel" class="tab-pane active">
            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-title">📄 Manajemen Artikel</div>
                    <button class="btn btn-primary" onclick="openModal('modal-artikel-tambah')">
                        ＋ Tambah Artikel
                    </button>
                </div>
                <div class="sec-body" style="padding:0;">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>Isi (Preview)</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($artikel ?? [] as $i => $a)
                            <tr>
                                <td style="color:var(--mut);width:40px;">{{ $i + 1 }}</td>
                                <td><strong>{{ $a->judul }}</strong></td>
                                <td><span class="text-truncate" style="display:block;">{{ Str::limit($a->isi, 60) }}</span></td>
                                <td style="color:var(--mut);white-space:nowrap;">
                                    {{ $a->created_at ? $a->created_at->format('d M Y') : '—' }}
                                </td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        {{-- Edit (arahkan ke form edit) --}}
                                        <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-edit btn-sm">✏️ Edit</a>
                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="empty-state">Belum ada artikel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════
             TAB 2: BERITA
        ══════════════════════════════════════════════════ --}}
        <div id="tab-berita" class="tab-pane">
            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-title">📰 Manajemen Berita</div>
                    <button class="btn btn-primary" onclick="openModal('modal-berita-tambah')">
                        ＋ Tambah Berita
                    </button>
                </div>
                <div class="sec-body" style="padding:0;">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>Isi (Preview)</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($berita ?? [] as $i => $b)
                            <tr>
                                <td style="color:var(--mut);width:40px;">{{ $i + 1 }}</td>
                                <td><strong>{{ $b->judul }}</strong></td>
                                <td><span class="text-truncate" style="display:block;">{{ Str::limit($b->isi, 60) }}</span></td>
                                <td style="color:var(--mut);white-space:nowrap;">
                                    {{ $b->created_at ? $b->created_at->format('d M Y') : '—' }}
                                </td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-edit btn-sm">✏️ Edit</a>
                                        <form action="{{ route('admin.berita.destroy', $b->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus berita ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="empty-state">Belum ada berita.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════
             TAB 3: DANA DESA
        ══════════════════════════════════════════════════ --}}
        <div id="tab-dana" class="tab-pane">
            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-title">💰 Manajemen Dana Desa</div>
                    <button class="btn btn-gold" onclick="openModal('modal-dana-tambah')">
                        ＋ Tambah Dana
                    </button>
                </div>
                <div class="sec-body" style="padding:0;">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul / Kegiatan</th>
                                <th>Jumlah (Rp)</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dana ?? [] as $i => $d)
                            <tr>
                                <td style="color:var(--mut);width:40px;">{{ $i + 1 }}</td>
                                <td><strong>{{ $d->judul }}</strong></td>
                                <td style="font-weight:700;color:var(--gd);">
                                    Rp {{ number_format($d->jumlah, 0, ',', '.') }}
                                </td>
                                <td><span class="text-truncate" style="display:block;">{{ Str::limit($d->keterangan, 55) }}</span></td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="{{ route('admin.dana.edit', $d->id) }}" class="btn btn-edit btn-sm">✏️ Edit</a>
                                        <form action="{{ route('admin.dana.destroy', $d->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus entri dana ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="empty-state">Belum ada data dana desa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Total row --}}
                @if(isset($dana) && $dana->count())
                <div style="padding:1rem 1.75rem;border-top:2px solid #e5e7eb;
                            display:flex;justify-content:flex-end;align-items:center;gap:1rem;">
                    <span style="font-size:.82rem;color:var(--mut);font-weight:600;">TOTAL DANA:</span>
                    <span style="font-size:1.25rem;font-weight:800;color:var(--gd);">
                        Rp {{ number_format($dana->sum('jumlah'), 0, ',', '.') }}
                    </span>
                </div>
                @endif
            </div>
        </div>

    </div>{{-- /adm-wrap --}}


    {{-- ════════════════════════════════════════════════════════
         MODAL — TAMBAH ARTIKEL
    ════════════════════════════════════════════════════════ --}}
    <div id="modal-artikel-tambah" class="modal-overlay" onclick="closeOnOverlay(event,'modal-artikel-tambah')">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">📄 Tambah Artikel Baru</div>
                <button onclick="closeModal('modal-artikel-tambah')" style="background:none;border:none;cursor:pointer;font-size:1.3rem;color:#999;">✕</button>
            </div>
            <form action="{{ route('admin.artikel.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Judul Artikel <span style="color:red">*</span></label>
                        <input type="text" name="judul" class="form-input" placeholder="Masukkan judul artikel…" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Isi Artikel <span style="color:red">*</span></label>
                        <textarea name="isi" class="form-textarea" placeholder="Tulis isi artikel di sini…" required></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn" style="background:#f0f0f0;color:#555;"
                            onclick="closeModal('modal-artikel-tambah')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════
         MODAL — TAMBAH BERITA
    ════════════════════════════════════════════════════════ --}}
    <div id="modal-berita-tambah" class="modal-overlay" onclick="closeOnOverlay(event,'modal-berita-tambah')">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">📰 Tambah Berita Baru</div>
                <button onclick="closeModal('modal-berita-tambah')" style="background:none;border:none;cursor:pointer;font-size:1.3rem;color:#999;">✕</button>
            </div>
            <form action="{{ route('admin.berita.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Judul Berita <span style="color:red">*</span></label>
                        <input type="text" name="judul" class="form-input" placeholder="Masukkan judul berita…" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Isi Berita <span style="color:red">*</span></label>
                        <textarea name="isi" class="form-textarea" placeholder="Tulis isi berita di sini…" required></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn" style="background:#f0f0f0;color:#555;"
                            onclick="closeModal('modal-berita-tambah')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════
         MODAL — TAMBAH DANA DESA
    ════════════════════════════════════════════════════════ --}}
    <div id="modal-dana-tambah" class="modal-overlay" onclick="closeOnOverlay(event,'modal-dana-tambah')">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">💰 Tambah Dana Desa</div>
                <button onclick="closeModal('modal-dana-tambah')" style="background:none;border:none;cursor:pointer;font-size:1.3rem;color:#999;">✕</button>
            </div>
            <form action="{{ route('admin.dana.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Judul / Nama Kegiatan <span style="color:red">*</span></label>
                        <input type="text" name="judul" class="form-input" placeholder="Contoh: Pembangunan Jalan Desa" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Dana (Rp) <span style="color:red">*</span></label>
                        <input type="number" name="jumlah" class="form-input" placeholder="Contoh: 50000000" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-textarea" style="min-height:80px;"
                                  placeholder="Keterangan singkat penggunaan dana…"></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn" style="background:#f0f0f0;color:#555;"
                            onclick="closeModal('modal-dana-tambah')">Batal</button>
                    <button type="submit" class="btn btn-gold">Simpan Dana</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════
         JAVASCRIPT
    ════════════════════════════════════════════════════════ --}}
    <script>
        /* ── TAB SWITCHER ── */
        function showTab(name, btn) {
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            btn.classList.add('active');
        }

        /* ── MODAL HELPERS ── */
        function openModal(id)  { document.getElementById(id).classList.add('open'); }
        function closeModal(id) { document.getElementById(id).classList.remove('open'); }
        function closeOnOverlay(e, id) {
            if (e.target === document.getElementById(id)) closeModal(id);
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape')
                document.querySelectorAll('.modal-overlay.open')
                        .forEach(m => m.classList.remove('open'));
        });
    </script>

</x-app-layout>