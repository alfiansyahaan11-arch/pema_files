@extends('admin.layouts.master')

@section('title', 'Pemohon Informasi')
@section('page_title', 'Pemohon Informasi')

@php
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $hex = ['success' => '#16a34a', 'warning' => '#d97706', 'error' => '#dc2626', 'brand' => '#0A6AC9', 'gray' => '#9ca3af'];
    $hasFilter = (bool) array_filter($filters, fn ($v) => $v !== null && $v !== '');
    $persenSelesai = $total ? round($selesai / $total * 100) : 0;
@endphp

@section('content')
<div class="pm">

    {{-- ================= HERO ================= --}}
    <section class="pm-hero">
        <div class="pm-hero__main">
            <span class="pm-hero__ic"><i class="fi fi-rs-id-badge"></i></span>
            <div>
                <h1 class="pm-hero__title">Daftar Pemohon Informasi</h1>
                <p class="pm-hero__lead">Pemohon yang mengajukan permohonan informasi melalui portal PPID{{ $hasFilter ? ' · sesuai filter' : '' }}.</p>
            </div>
        </div>
        <div class="pm-kpis">
            <div class="pm-kpi">
                <small><i class="fi fi-rs-document"></i> Total permohonan</small>
                <b>{{ $fmt($total) }}</b>
            </div>
            <div class="pm-kpi">
                <small><i class="fi fi-rs-users"></i> Pemohon unik</small>
                <b>{{ $fmt($pemohonUnik) }}</b>
            </div>
            <div class="pm-kpi">
                <small><i class="fi fi-rs-check-circle"></i> Sudah selesai</small>
                <b>{{ $fmt($selesai) }}</b>
                <span class="pm-kpi__bar"><span style="width: {{ $persenSelesai }}%"></span></span>
            </div>
        </div>
    </section>

    {{-- ================= DAFTAR ================= --}}
    <div class="pm-panel">
        <form method="GET" action="{{ route('ppid.pengguna.index') }}" class="pm-filter"
              x-data="{ q: @js($filters['q'] ?? ''), loading: false }" @submit="loading = true">
            <div class="pm-search">
                <i class="fi fi-rs-search" x-show="!loading"></i>
                <span class="pm-spin" x-show="loading" x-cloak></span>
                <label class="sr-only" for="q">Cari</label>
                <input id="q" type="search" name="q" x-model="q" @input.debounce.700ms="$el.form.requestSubmit()"
                       placeholder="Cari nama, email, no. KTP, atau no. permohonan" autocomplete="off">
                <button type="button" x-show="q.length" x-cloak @click="q = ''; $nextTick(() => $el.form.requestSubmit())" aria-label="Hapus pencarian">
                    <i class="fi fi-rs-cross-small"></i>
                </button>
            </div>
            <div class="pm-sel">
                <i class="fi fi-rs-flag"></i>
                <label class="sr-only" for="status">Status</label>
                <select id="status" name="status" onchange="this.form.requestSubmit()">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $key => $def)
                        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $def['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pm-sel">
                <i class="fi fi-rs-tags"></i>
                <label class="sr-only" for="kategori">Kategori</label>
                <select id="kategori" name="kategori" onchange="this.form.requestSubmit()">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $id => $label)
                        <option value="{{ $id }}" @selected(($filters['kategori'] ?? '') == $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pm-sel">
                <i class="fi fi-rs-calendar"></i>
                <label class="sr-only" for="tahun">Tahun</label>
                <select id="tahun" name="tahun" onchange="this.form.requestSubmit()">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected(($filters['tahun'] ?? '') == $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            @if ($hasFilter)
                <a href="{{ route('ppid.pengguna.index') }}" class="pm-reset" title="Hapus semua filter"><i class="fi fi-rs-rotate-left"></i> Reset</a>
            @endif
        </form>

        @if ($items->isEmpty())
            <div class="pm-empty">
                <span><i class="fi fi-rs-inbox"></i></span>
                <b>{{ $hasFilter ? 'Tidak ada pemohon yang cocok' : 'Belum ada permohonan informasi' }}</b>
                @if ($hasFilter)
                    <p>Coba ubah kata kunci atau <a href="{{ route('ppid.pengguna.index') }}">hapus filter</a>.</p>
                @endif
            </div>
        @else
            <div class="pm-head" aria-hidden="true">
                <span>Pemohon</span><span>Permohonan</span><span>Tanggal</span><span>Status</span><span></span>
            </div>
            <div class="pm-list">
                @foreach ($items as $p)
                    <a href="{{ route('ppid.pemohon.show', $p->id) }}" class="pm-row {{ $p->terlambat ? 'is-late' : '' }}" style="--st: {{ $hex[$p->status_color] ?? '#9ca3af' }}">
                        <div class="pm-who">
                            <span class="pm-av">{{ strtoupper(mb_substr($p->nama, 0, 1)) }}</span>
                            <div class="pm-who__txt">
                                <b>{{ $p->nama }}</b>
                                @if ($p->email)<small><i class="fi fi-rs-envelope"></i> {{ $p->email }}</small>@endif
                                @if ($p->telepon)<small><i class="fi fi-rs-phone-call"></i> {{ $p->telepon }}</small>@endif
                                <span class="pm-meta">
                                    @if ($p->user?->kategori?->kategori_pemohon)
                                        <span class="pm-cat">{{ $p->user->kategori->kategori_pemohon }}</span>
                                    @endif
                                    @if ($p->user?->no_ktp)
                                        <span class="pm-ktp"><i class="fi fi-rs-id-badge"></i> {{ $p->user->no_ktp }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="pm-req">
                            <span class="pm-no">{{ $p->no_permohonan }}</span>
                            <p>{{ \Illuminate\Support\Str::limit($p->rincian_informasi, 110) }}</p>
                        </div>
                        <div class="pm-date">
                            <b>{{ $p->created_at->translatedFormat('d M Y') }}</b>
                            <small>{{ $p->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="pm-st">
                            @include('ppid.partials.status-badge', ['label' => $p->status_label, 'color' => $p->status_color])
                            @if ($p->terlambat)
                                <span class="pm-late"><i class="fi fi-rs-alarm-clock"></i> Lewat batas</span>
                            @endif
                        </div>
                        <span class="pm-go" title="Lihat detail"><i class="fi fi-rs-angle-small-right"></i><span class="sr-only">Lihat {{ $p->no_permohonan }}</span></span>
                    </a>
                @endforeach
            </div>
            <div class="pm-foot">
                <span class="pm-foot__info">Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $fmt($items->total()) }} permohonan</span>
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.pm { padding: 1.5rem; display: grid; gap: 1.1rem; }
@media (max-width: 640px) { .pm { padding: 1rem; } }
.pm i.fi { display: inline-flex; line-height: 1; }
.pm .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }

/* Hero */
.pm-hero { position: relative; isolation: isolate; overflow: hidden; display: grid; grid-template-columns: 1fr auto; gap: 1rem 1.5rem; align-items: center; padding: 1.4rem 1.6rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 24px 48px -30px rgba(4,44,87,.7); }
.pm-hero::before { content: ''; position: absolute; z-index: -1; width: 22rem; aspect-ratio: 1; right: -6rem; top: 50%; translate: 0 -50%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
.pm-hero::after { content: ''; position: absolute; z-index: -1; width: 20rem; height: 20rem; left: -8rem; top: -10rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(90px); }
.pm-hero__main { display: flex; align-items: center; gap: .9rem; min-width: 0; }
.pm-hero__ic { width: 46px; height: 46px; flex-shrink: 0; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: 19px; box-shadow: 0 12px 24px -12px rgba(232,191,74,.8); }
.pm-hero__title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
.pm-hero__lead { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
.pm-kpis { display: flex; gap: .6rem; }
.pm-kpi { min-width: 8.5rem; padding: .6rem .9rem; border-radius: .9rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); }
.pm-kpi small { display: flex; align-items: center; gap: .3rem; font-size: .7rem; color: rgba(255,255,255,.65); }
.pm-kpi small i { font-size: 10px; color: #f3d27a; }
.pm-kpi b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; line-height: 1.2; font-variant-numeric: tabular-nums; }
.pm-kpi__bar { display: block; height: 3px; margin-top: .3rem; border-radius: 9999px; background: rgba(255,255,255,.15); overflow: hidden; }
.pm-kpi__bar span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
@media (max-width: 1023px) { .pm-hero { grid-template-columns: 1fr; padding: 1.2rem; } .pm-kpis { flex-wrap: wrap; } .pm-kpi { flex: 1; min-width: 7rem; } }

/* Panel & filter */
.pm-panel { min-width: 0; background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); overflow: hidden; }
.pm-filter { display: flex; flex-wrap: wrap; align-items: center; gap: .55rem; padding: .85rem 1rem; background: #fbfcfd; border-bottom: 1px solid #f1f3f6; }
.pm-search { position: relative; flex: 1; min-width: 220px; display: flex; align-items: center; }
.pm-search > i, .pm-search > .pm-spin { position: absolute; left: .85rem; color: #94a3b8; font-size: 13px; pointer-events: none; }
.pm-search input { width: 100%; height: 38px; padding: 0 2.2rem 0 2.3rem; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; font-size: .82rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s; }
.pm-search input::placeholder { color: #a0aec0; }
.pm-search input:focus, .pm-sel select:focus { border-color: #0A6AC9; box-shadow: 0 0 0 3px rgba(10,106,201,.12); }
.pm-search button { position: absolute; right: .4rem; width: 26px; height: 26px; border-radius: 7px; display: flex; align-items: center; justify-content: center; color: #94a3b8; }
.pm-search button:hover { background: #f1f5f9; color: #334155; }
.pm-spin { width: 13px; height: 13px; border-radius: 9999px; border: 2px solid #cbd5e1; border-top-color: #0A6AC9; animation: pmSpin .7s linear infinite; }
@keyframes pmSpin { to { transform: rotate(360deg); } }
.pm-sel { position: relative; display: flex; align-items: center; }
.pm-sel > i { position: absolute; left: .75rem; color: #94a3b8; font-size: 12px; pointer-events: none; }
.pm-sel select { height: 38px; padding: 0 2rem 0 2.1rem; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right .7rem center; appearance: none; font-size: .8rem; color: #334155; cursor: pointer; outline: none; transition: border-color .2s, box-shadow .2s; }
.pm-reset { display: inline-flex; align-items: center; gap: .35rem; height: 38px; padding: 0 .8rem; border-radius: 10px; border: 1px solid #fecaca; background: #fff; color: #dc2626; font-size: .78rem; font-weight: 600; transition: background-color .2s; }
.pm-reset:hover { background: #fef2f2; }
@media (max-width: 640px) { .pm-sel { flex: 1 1 45%; } .pm-sel select { width: 100%; } }

/* Daftar */
.pm-head, .pm-row { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.5fr) 7.5rem 9rem 2rem; gap: 1rem; align-items: center; }
.pm-head { padding: .55rem 1.1rem; font-size: .68rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; border-bottom: 1px solid #f1f3f6; }
.pm-row { position: relative; padding: .8rem 1.1rem; border-bottom: 1px solid #f5f6f8; transition: background-color .2s; }
.pm-row::before { content: ''; position: absolute; left: 0; top: 14%; bottom: 14%; width: 3px; border-radius: 0 3px 3px 0; background: var(--st); opacity: .85; }
.pm-row:hover { background: #f8fafc; }
.pm-row.is-late { background: linear-gradient(90deg, #fef2f2, transparent 45%); }
.pm-row.is-late::before { background: #dc2626; }
.pm-who { display: flex; align-items: center; gap: .7rem; min-width: 0; }
.pm-av { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #1d4ed8; font-size: .82rem; font-weight: 700; transition: background-color .2s, color .2s; }
.pm-row:hover .pm-av { background: #042c57; color: #e8bf4a; }
.pm-who__txt { min-width: 0; display: flex; flex-direction: column; gap: .05rem; }
.pm-who__txt b { font-size: .84rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pm-who__txt small { display: flex; align-items: center; gap: .3rem; font-size: .72rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pm-who__txt small i { font-size: 10px; }
.pm-meta { display: flex; flex-wrap: wrap; gap: .3rem; margin-top: .25rem; }
.pm-cat { padding: .05rem .4rem; border-radius: 5px; background: #fdf8ec; color: #a16207; font-size: .66rem; font-weight: 600; }
.pm-ktp { display: inline-flex; align-items: center; gap: .25rem; padding: .05rem .4rem; border-radius: 5px; background: #f8fafc; color: #64748b; font-size: .66rem; font-weight: 500; font-variant-numeric: tabular-nums; }
.pm-ktp i { font-size: 9px; }
.pm-req { min-width: 0; }
.pm-no { display: inline-block; padding: .05rem .45rem; border-radius: 5px; background: #eff6ff; color: #1d4ed8; font-size: .68rem; font-weight: 700; font-variant-numeric: tabular-nums; }
.pm-req p { margin-top: .3rem; font-size: .8rem; line-height: 1.5; color: #475569; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.pm-date { display: flex; flex-direction: column; }
.pm-date b { font-size: .78rem; font-weight: 600; color: #334155; }
.pm-date small { font-size: .7rem; color: #94a3b8; }
.pm-st { display: flex; flex-direction: column; align-items: flex-start; gap: .3rem; }
.pm-late { display: inline-flex; align-items: center; gap: .25rem; padding: .1rem .5rem; border-radius: 9999px; background: #dc2626; color: #fff; font-size: .66rem; font-weight: 600; }
.pm-late i { font-size: 9px; }
.pm-go { width: 30px; height: 30px; border-radius: 9px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #64748b; font-size: 14px; transition: background-color .2s, color .2s, transform .2s; }
.pm-row:hover .pm-go { background: #042c57; color: #fff; transform: translateX(2px); }
@media (max-width: 1023px) {
    .pm-head { display: none; }
    .pm-row { grid-template-columns: minmax(0, 1fr) auto; gap: .5rem .75rem; }
    .pm-req { grid-column: 1 / -1; order: 3; }
    .pm-date { order: 4; flex-direction: row; gap: .4rem; align-items: baseline; }
    .pm-st { order: 2; align-items: flex-end; }
    .pm-go { display: none; }
}
.pm-empty { padding: 3rem 1rem; text-align: center; color: #64748b; font-size: .82rem; }
.pm-empty span { width: 52px; height: 52px; margin: 0 auto .7rem; border-radius: 15px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #0A6AC9; font-size: 20px; }
.pm-empty b { display: block; color: #0f172a; font-size: .9rem; }
.pm-empty p { margin-top: .25rem; }
.pm-empty a { color: #0A6AC9; font-weight: 600; }
.pm-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .85rem 1.1rem; }
.pm-foot__info { font-size: .76rem; color: #94a3b8; }
.pm-foot nav { flex: 1; }
</style>
@endpush
