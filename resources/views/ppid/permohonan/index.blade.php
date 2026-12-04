@extends('admin.layouts.master')

@section('title', 'Permohonan Informasi')
@section('page_title', 'Permohonan Informasi')

@php
    $current = $filters['status'] ?? null;
    $base = array_diff_key($filters, ['status' => true, 'page' => true]);
    $all = $statusCounts->sum();
    $hex = ['success' => '#16a34a', 'warning' => '#d97706', 'error' => '#dc2626', 'brand' => '#0A6AC9', 'gray' => '#9ca3af'];
    $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $adaFilter = (bool) array_filter($filters);
@endphp

@section('content')
<div class="pm">

    {{-- ================= HERO ================= --}}
    <section class="pm-hero">
        <div class="pm-hero__main">
            <span class="pm-hero__ic"><i class="fi fi-rs-document-signed"></i></span>
            <div>
                <h1 class="pm-hero__title">Permohonan Informasi</h1>
                <p class="pm-hero__lead">Kelola permohonan informasi publik yang masuk dari portal PPID.</p>
            </div>
        </div>
        <a href="{{ route("ppid.{$routeName}.export", $filters) }}" class="pm-hero__btn">
            <i class="fi fi-rs-download"></i> Ekspor CSV
        </a>
        <div class="pm-hero__chips">
            <span class="pm-chip"><b>{{ $fmt($all) }}</b> total</span>
            @foreach ($statuses as $key => $def)
                <span class="pm-chip"><i style="background: {{ $hex[$def['color']] ?? '#9ca3af' }}"></i><b>{{ $fmt($statusCounts[$key] ?? 0) }}</b> {{ strtolower($def['label']) }}</span>
            @endforeach
        </div>
    </section>

    @include('ppid.partials.flash')

    {{-- ================= DAFTAR ================= --}}
    <div class="pm-panel">
        {{-- Tab status --}}
        <nav class="pm-tabs" aria-label="Saring berdasarkan status">
            <a href="{{ route("ppid.{$routeName}.index", $base) }}" class="pm-tab {{ $current ? '' : 'is-on' }}" @if (!$current) aria-current="page" @endif>
                Semua <span class="pm-tab__n">{{ $fmt($all) }}</span>
            </a>
            @foreach ($statuses as $key => $def)
                @php $active = $current === $key; @endphp
                <a href="{{ route("ppid.{$routeName}.index", $base + ['status' => $key]) }}" class="pm-tab {{ $active ? 'is-on' : '' }}" @if ($active) aria-current="page" @endif>
                    <i class="pm-tab__dot" style="background: {{ $hex[$def['color']] ?? '#9ca3af' }}"></i>
                    {{ $def['label'] }} <span class="pm-tab__n">{{ $fmt($statusCounts[$key] ?? 0) }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Pencarian & filter --}}
        <form method="GET" action="{{ route("ppid.{$routeName}.index") }}" class="pm-filter"
              x-data="{ q: @js($filters['q'] ?? ''), loading: false }" @submit="loading = true">
            @if (!empty($filters['status']))
                <input type="hidden" name="status" value="{{ $filters['status'] }}">
            @endif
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
                <i class="fi fi-rs-calendar"></i>
                <label class="sr-only" for="tahun">Tahun</label>
                <select id="tahun" name="tahun" onchange="this.form.requestSubmit()">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected(($filters['tahun'] ?? '') == $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pm-sel">
                <i class="fi fi-rs-calendar-day"></i>
                <label class="sr-only" for="bulan">Bulan</label>
                <select id="bulan" name="bulan" onchange="this.form.requestSubmit()">
                    <option value="">Semua bulan</option>
                    @foreach ($months as $num => $name)
                        <option value="{{ $num }}" @selected(($filters['bulan'] ?? '') == $num)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            @if ($adaFilter)
                <a href="{{ route("ppid.{$routeName}.index") }}" class="pm-reset" title="Hapus semua filter"><i class="fi fi-rs-rotate-left"></i> Reset</a>
            @endif
        </form>

        @if ($items->isEmpty())
            @include('ppid.partials.empty', [
                'heading' => 'Belum ada permohonan informasi',
                'hint' => 'Permohonan yang masuk dari portal PPID akan tampil di sini.',
            ])
        @else
            <div class="pm-head" aria-hidden="true">
                <span>Pemohon</span><span>Informasi yang diminta</span><span>Masuk</span><span>Status</span><span></span>
            </div>
            <div class="pm-list">
                @foreach ($items as $item)
                    @php $warna = $hex[$item->status_color] ?? '#9ca3af'; @endphp
                    <a href="{{ route('ppid.pemohon.show', $item->id) }}" class="pm-row {{ $item->terlambat ? 'is-late' : '' }}" style="--st: {{ $warna }}">
                        <div class="pm-who">
                            <span class="pm-av">{{ strtoupper(mb_substr($item->nama, 0, 1)) }}</span>
                            <div class="pm-who__txt">
                                <b>{{ $item->nama }}</b>
                                <small>{{ $item->email }}</small>
                                <span class="pm-meta">
                                    <span class="pm-no">{{ $item->no_permohonan }}</span>
                                    @if ($item->user?->kategori?->kategori_pemohon)
                                        <span class="pm-cat">{{ $item->user->kategori->kategori_pemohon }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                        <p class="pm-info">{{ \Illuminate\Support\Str::limit($item->rincian_informasi, 120) }}</p>
                        <div class="pm-date">
                            <b>{{ $item->created_at->translatedFormat('d M Y') }}</b>
                            <small>{{ $item->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="pm-st">
                            @include('ppid.partials.status-badge', ['label' => $item->status_label, 'color' => $item->status_color])
                            @if ($item->terlambat)
                                <span class="pm-late"><i class="fi fi-rs-alarm-clock"></i> Lewat batas</span>
                            @endif
                        </div>
                        <span class="pm-go" title="Lihat detail"><i class="fi fi-rs-angle-small-right"></i><span class="sr-only">Lihat {{ $item->no_permohonan }}</span></span>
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
.pm-hero { position: relative; isolation: isolate; overflow: hidden; display: grid; grid-template-columns: 1fr auto; gap: 1rem 1.25rem; align-items: center; padding: 1.4rem 1.6rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 24px 48px -30px rgba(4,44,87,.7); }
.pm-hero::before { content: ''; position: absolute; z-index: -1; width: 22rem; aspect-ratio: 1; right: -6rem; top: 50%; translate: 0 -50%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
.pm-hero::after { content: ''; position: absolute; z-index: -1; width: 20rem; height: 20rem; left: -8rem; top: -10rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(90px); }
.pm-hero__main { display: flex; align-items: center; gap: .9rem; }
.pm-hero__ic { width: 46px; height: 46px; flex-shrink: 0; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: 19px; box-shadow: 0 12px 24px -12px rgba(232,191,74,.8); }
.pm-hero__title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
.pm-hero__lead { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
.pm-hero__btn { display: inline-flex; align-items: center; gap: .45rem; height: 40px; padding: 0 1rem; border-radius: 11px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.22); color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s, color .2s, border-color .2s; }
.pm-hero__btn:hover { background: #e8bf4a; border-color: #e8bf4a; color: #042c57; }
.pm-hero__chips { grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: .45rem; }
.pm-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .7rem; border-radius: 9999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); font-size: .74rem; color: rgba(255,255,255,.72); }
.pm-chip b { color: #fff; }
.pm-chip > i { width: 7px; height: 7px; border-radius: 9999px; }
@media (max-width: 640px) { .pm-hero { grid-template-columns: 1fr; padding: 1.2rem; } .pm-hero__btn { justify-self: start; } }

/* Panel */
.pm-panel { min-width: 0; background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); overflow: hidden; }
.pm-tabs { display: flex; gap: .25rem; padding: .7rem .8rem 0; overflow-x: auto; scrollbar-width: none; border-bottom: 1px solid #f1f3f6; }
.pm-tabs::-webkit-scrollbar { display: none; }
.pm-tab { position: relative; display: inline-flex; align-items: center; gap: .45rem; padding: .55rem .8rem .75rem; font-size: .8rem; font-weight: 600; color: #64748b; white-space: nowrap; transition: color .2s; }
.pm-tab::after { content: ''; position: absolute; left: .6rem; right: .6rem; bottom: -1px; height: 2.5px; border-radius: 3px 3px 0 0; background: #042c57; transform: scaleX(0); transition: transform .25s cubic-bezier(.25,1,.5,1); }
.pm-tab:hover { color: #0f172a; }
.pm-tab.is-on { color: #042c57; }
.pm-tab.is-on::after { transform: scaleX(1); }
.pm-tab__dot { width: 7px; height: 7px; border-radius: 9999px; }
.pm-tab__n { min-width: 22px; padding: .05rem .45rem; border-radius: 9999px; background: #f1f5f9; color: #64748b; font-size: .7rem; text-align: center; font-variant-numeric: tabular-nums; transition: background-color .2s, color .2s; }
.pm-tab.is-on .pm-tab__n { background: #042c57; color: #e8bf4a; }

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
@media (max-width: 640px) { .pm-sel { flex: 1; } .pm-sel select { width: 100%; } }

/* Daftar */
.pm-head, .pm-row { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1.6fr) 7.5rem 9rem 2rem; gap: 1rem; align-items: center; }
.pm-head { padding: .55rem 1.1rem; font-size: .68rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; border-bottom: 1px solid #f1f3f6; }
.pm-row { position: relative; padding: .8rem 1.1rem; border-bottom: 1px solid #f5f6f8; transition: background-color .2s; }
.pm-row::before { content: ''; position: absolute; left: 0; top: 14%; bottom: 14%; width: 3px; border-radius: 0 3px 3px 0; background: var(--st); opacity: .85; }
.pm-row:hover { background: #f8fafc; }
.pm-row.is-late { background: linear-gradient(90deg, #fef2f2, transparent 45%); }
.pm-row.is-late::before { background: #dc2626; }
.pm-who { display: flex; align-items: center; gap: .7rem; min-width: 0; }
.pm-av { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #1d4ed8; font-size: .82rem; font-weight: 700; }
.pm-row:hover .pm-av { background: #042c57; color: #e8bf4a; }
.pm-who__txt { min-width: 0; display: flex; flex-direction: column; }
.pm-who__txt b { font-size: .84rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pm-who__txt small { font-size: .72rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pm-meta { display: flex; flex-wrap: wrap; gap: .3rem; margin-top: .25rem; }
.pm-no { padding: .05rem .4rem; border-radius: 5px; background: #f1f5f9; color: #475569; font-size: .66rem; font-weight: 600; font-variant-numeric: tabular-nums; }
.pm-cat { padding: .05rem .4rem; border-radius: 5px; background: #fdf8ec; color: #a16207; font-size: .66rem; font-weight: 600; }
.pm-info { font-size: .8rem; line-height: 1.5; color: #475569; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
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
    .pm-info { grid-column: 1 / -1; order: 3; }
    .pm-date { order: 4; flex-direction: row; gap: .4rem; align-items: baseline; }
    .pm-st { order: 2; align-items: flex-end; }
    .pm-go { display: none; }
}
.pm-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .85rem 1.1rem; }
.pm-foot__info { font-size: .76rem; color: #94a3b8; }
.pm-foot nav { flex: 1; }
</style>
@endpush
