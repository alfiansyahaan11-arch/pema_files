@extends('admin.layouts.master')

@section('title', 'Halaman Terpopuler')
@section('page_title', 'Halaman Terpopuler')

@php
    $items = $pages->map(fn ($p) => [
        'name'  => $p['pageTitle'] ?? ($p['fullPageUrl'] ?? '-'),
        'url'   => $p['fullPageUrl'] ?? '',
        'views' => (int) ($p['screenPageViews'] ?? 0),
    ])->sortByDesc('views')->values();
    $total = (int) ($grandTotal ?? 0) ?: $items->sum('views');
    $teratas = $items->first();
@endphp

@push('styles')
<style>
    .hp i.fi { display: inline-flex; line-height: 1; }
    .hp { display: flex; flex-direction: column; gap: 1.25rem; max-width: 64rem; margin: 0 auto; }

    /* Header */
    .hp-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.5rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .hp-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .hp-hero__top { display: flex; align-items: center; gap: 1rem; }
    .hp-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .hp-back:hover { background: rgba(255,255,255,.2); }
    .hp-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .hp-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .hp-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    .hp-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.3rem; }
    .hp-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); min-width: 0; }
    .hp-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .hp-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; white-space: nowrap; }
    .hp-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    @media (max-width: 640px) { .hp-sum { grid-template-columns: 1fr; } .hp-hero__icon { display: none; } }

    /* Kartu */
    .hp-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .hp-card__head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .hp-title { display: flex; align-items: center; gap: .7rem; }
    .hp-title__icon { width: 36px; height: 36px; border-radius: 11px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .hp-title h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .hp-title p { font-size: .74rem; color: #94a3b8; }

    /* Top 5 */
    .hp-top { display: flex; flex-direction: column; gap: .2rem; padding: .75rem 1rem 1rem; }
    .hp-bar { display: flex; align-items: center; gap: .85rem; padding: .55rem .4rem; border-radius: 12px; transition: background-color .2s; }
    .hp-bar:hover { background: #f8fafc; }
    .hp-rank { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
    .hp-rank.r1 { background: linear-gradient(135deg, #d4a73a, #f3d27a); color: #5b4209; box-shadow: 0 6px 14px -6px rgba(212,167,58,.8); }
    .hp-rank.r2 { background: linear-gradient(135deg, #94a3b8, #e2e8f0); color: #1e293b; }
    .hp-rank.r3 { background: linear-gradient(135deg, #c2793e, #f0b27a); color: #4a2a0c; }
    .hp-bar__main { flex: 1; min-width: 0; }
    .hp-bar__row { display: flex; align-items: baseline; justify-content: space-between; gap: .75rem; }
    .hp-bar__name { font-size: .86rem; font-weight: 500; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hp-bar__val { flex-shrink: 0; font-size: .8rem; font-weight: 600; color: #0f172a; font-variant-numeric: tabular-nums; }
    .hp-bar__val small { margin-left: .35rem; font-weight: 500; color: #94a3b8; }
    .hp-track { height: 8px; margin-top: .45rem; border-radius: 9999px; background: #eef2f7; overflow: hidden; }
    .hp-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, #0A6AC9, #5aa6ee); transform-origin: left; animation: hpGrow .9s cubic-bezier(.2,.7,.2,1) both; }
    .hp-bar:first-child .hp-fill { background: linear-gradient(90deg, #d4a73a, #f3d27a); }
    @keyframes hpGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    /* Tabel semua halaman */
    .hp-tools { display: flex; flex-wrap: wrap; gap: .5rem; }
    .hp-search { display: flex; align-items: center; gap: .45rem; height: 40px; padding: 0 .85rem; min-width: 220px; border: 1px solid #e2e8f0; border-radius: 11px; background: #f8fafc; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .hp-search:focus-within { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .hp-search i { color: #94a3b8; font-size: 13px; }
    .hp-search input { flex: 1; min-width: 0; border: 0; outline: none; background: transparent; font-size: .84rem; color: #0f172a; }
    .hp-search input:focus { box-shadow: none; }
    .hp-sortbtn { display: inline-flex; align-items: center; gap: .4rem; height: 40px; padding: 0 .9rem; border-radius: 11px; border: 1px solid #e2e8f0; background: #fff; color: #334155; font-size: .8rem; font-weight: 600; transition: border-color .2s, color .2s; }
    .hp-sortbtn:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .hp-sortbtn i { transition: transform .25s; }

    .hp-list { padding: .4rem; }
    .hp-row { display: grid; grid-template-columns: 40px minmax(0, 1fr) 110px 150px; gap: .85rem; align-items: center; padding: .6rem .85rem; border-radius: 11px; transition: background-color .2s; }
    .hp-row + .hp-row { border-top: 1px dashed #eef0f3; }
    .hp-row:hover { background: #f8fafc; }
    .hp-row--head { font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; border: 0 !important; background: none !important; }
    .hp-no { font-size: .76rem; font-weight: 700; color: #94a3b8; }
    .hp-name { min-width: 0; }
    .hp-name p { font-size: .84rem; font-weight: 500; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hp-name small { display: block; font-size: .7rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hp-views { text-align: right; font-size: .84rem; font-weight: 600; color: #0f172a; font-variant-numeric: tabular-nums; }
    .hp-pct { display: flex; align-items: center; gap: .55rem; justify-content: flex-end; }
    .hp-pct span { min-width: 44px; text-align: right; font-size: .76rem; font-weight: 600; color: #64748b; font-variant-numeric: tabular-nums; }
    .hp-pct i.hp-mini { display: block; width: 70px; height: 6px; border-radius: 9999px; background: #eef2f7; overflow: hidden; }
    .hp-pct i.hp-mini b { display: block; height: 100%; border-radius: inherit; background: #0A6AC9; }
    @media (max-width: 640px) {
        .hp-row { grid-template-columns: 30px minmax(0, 1fr) 70px; }
        .hp-row > .hp-pct { display: none; }
    }
    .hp-more { display: flex; justify-content: center; padding: .5rem 1rem 1rem; }
    .hp-more button { display: inline-flex; align-items: center; gap: .4rem; height: 40px; padding: 0 1.1rem; border-radius: 11px; background: #eef4fc; color: #0A6AC9; font-size: .8rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .hp-more button:hover { background: #0A6AC9; color: #fff; }
    .hp-empty { padding: 2.5rem 1rem; text-align: center; font-size: .86rem; color: #94a3b8; }
</style>
@endpush

@section('content')
<div class="hp" x-data="{
        data: @js($items),
        total: {{ $total }},
        q: '', desc: true, tampil: 10,
        fmt(n) { return Number(n).toLocaleString('id-ID'); },
        pct(v) { return this.total ? (v / this.total * 100).toFixed(1).replace('.', ',') : '0'; },
        get daftar() {
            const q = this.q.toLowerCase().trim();
            return this.data
                .map((d, i) => ({ ...d, rank: i + 1 }))
                .filter(d => d.name.toLowerCase().includes(q) || d.url.toLowerCase().includes(q))
                .sort((a, b) => this.desc ? b.views - a.views : a.views - b.views);
        }
     }">

    {{-- Header + ringkasan --}}
    <section class="hp-hero">
        <div class="hp-hero__top">
            <a href="{{ route('admin.dashboard') }}" class="hp-back" aria-label="Kembali ke Dashboard"><i class="fi fi-rs-arrow-small-left"></i></a>
            <span class="hp-hero__icon"><i class="fi fi-rs-flame"></i></span>
            <div>
                <h1>Halaman Terpopuler</h1>
                <p class="hp-hero__sub">Halaman website yang paling banyak dikunjungi (data Google Analytics)</p>
            </div>
        </div>
        <div class="hp-sum">
            <div class="hp-sum__item">
                <span class="hp-sum__icon"><i class="fi fi-rs-eye"></i></span>
                <div><p class="hp-sum__val">{{ number_format($total, 0, ',', '.') }}</p><p class="hp-sum__lbl">Total Kunjungan</p></div>
            </div>
            <div class="hp-sum__item">
                <span class="hp-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-document"></i></span>
                <div><p class="hp-sum__val">{{ number_format($items->count(), 0, ',', '.') }}</p><p class="hp-sum__lbl">Jumlah Halaman</p></div>
            </div>
            <div class="hp-sum__item">
                <span class="hp-sum__icon" style="color:#fcd34d"><i class="fi fi-rs-trophy"></i></span>
                <div class="min-w-0"><p class="hp-sum__val">{{ $teratas ? number_format($teratas['views'], 0, ',', '.') : '-' }}</p><p class="hp-sum__lbl" title="{{ $teratas['name'] ?? '' }}">Terpopuler{{ $teratas ? ': ' . $teratas['name'] : '' }}</p></div>
            </div>
        </div>
    </section>

    {{-- 5 teratas --}}
    <section class="hp-card">
        <div class="hp-card__head">
            <div class="hp-title"><span class="hp-title__icon"><i class="fi fi-rs-chart-histogram"></i></span><div><h3>5 Halaman Teratas</h3><p>Perbandingan jumlah kunjungan</p></div></div>
        </div>
        @if($items->count())
            @php $maks = max(1, $items->max('views')); @endphp
            <div class="hp-top">
                @foreach($items->take(5) as $i => $d)
                    <div class="hp-bar">
                        <span class="hp-rank {{ $i < 3 ? 'r' . ($i + 1) : '' }}">{{ $i + 1 }}</span>
                        <div class="hp-bar__main">
                            <div class="hp-bar__row">
                                <span class="hp-bar__name" title="{{ $d['url'] ?: $d['name'] }}">{{ $d['name'] }}</span>
                                <span class="hp-bar__val">{{ number_format($d['views'], 0, ',', '.') }}<small>{{ $total ? number_format($d['views'] / $total * 100, 1, ',', '.') : 0 }}%</small></span>
                            </div>
                            <div class="hp-track"><div class="hp-fill" style="width: {{ round($d['views'] / $maks * 100, 1) }}%; animation-delay: {{ $i * 80 }}ms"></div></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="hp-empty">Belum ada data.</p>
        @endif
    </section>

    {{-- Semua halaman --}}
    <section class="hp-card">
        <div class="hp-card__head">
            <div class="hp-title"><span class="hp-title__icon" style="background:#fdf6e7;color:#c99a3e"><i class="fi fi-rs-list"></i></span><div><h3>Semua Halaman</h3><p x-text="daftar.length + ' halaman ditemukan'"></p></div></div>
            <div class="hp-tools">
                <label class="hp-search"><i class="fi fi-rs-search"></i><input type="search" x-model="q" @input="tampil = 10" placeholder="Cari halaman..."></label>
                <button type="button" class="hp-sortbtn" @click="desc = !desc">
                    <i class="fi fi-rs-sort-amount-down-alt" :style="desc ? '' : 'transform: rotate(180deg)'"></i>
                    <span x-text="desc ? 'Tertinggi' : 'Terendah'"></span>
                </button>
            </div>
        </div>
        <div class="hp-list">
            <div class="hp-row hp-row--head"><span>#</span><span>Halaman</span><span style="text-align:right">Kunjungan</span><span style="text-align:right" class="hp-pct">Persentase</span></div>
            <template x-for="d in daftar.slice(0, tampil)" :key="d.rank + d.name">
                <div class="hp-row">
                    <span class="hp-no" x-text="d.rank"></span>
                    <div class="hp-name"><p x-text="d.name" :title="d.name"></p><small x-show="d.url" x-text="d.url"></small></div>
                    <span class="hp-views" x-text="fmt(d.views)"></span>
                    <span class="hp-pct"><i class="hp-mini"><b :style="'width:' + Math.min(100, total ? d.views / total * 100 * 2.5 : 0) + '%'"></b></i><span x-text="pct(d.views) + '%'"></span></span>
                </div>
            </template>
            <p class="hp-empty" x-show="!daftar.length" x-cloak>Tidak ada halaman yang cocok.</p>
        </div>
        <div class="hp-more" x-show="daftar.length > tampil" x-cloak>
            <button type="button" @click="tampil += 10"><i class="fi fi-rs-angle-small-down"></i> Tampilkan lebih banyak (<span x-text="daftar.length - tampil"></span> lagi)</button>
        </div>
    </section>
</div>
@endsection
