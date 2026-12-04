@extends('admin.layouts.master')

@section('title', 'Profil Perusahaan')
@section('page_title', 'Profil Perusahaan')

@php
    $profileTypes = [
        'sambutan'    => ['label' => 'Sambutan',    'icon' => 'fi-rs-hand-wave', 'desc' => 'Kata sambutan dari pimpinan perusahaan', 'c' => '#0A6AC9', 'cs' => '#eef4fc'],
        'sejarah'     => ['label' => 'Sejarah',     'icon' => 'fi-rs-timeline',  'desc' => 'Riwayat dan perjalanan perusahaan',      'c' => '#c99a3e', 'cs' => '#fdf6e7'],
        'visi_misi'   => ['label' => 'Visi & Misi', 'icon' => 'fi-rs-bullseye',  'desc' => 'Visi, misi, dan nilai-nilai perusahaan', 'c' => '#16a34a', 'cs' => '#ecfdf5'],
        'stakeholder' => ['label' => 'Stakeholder', 'icon' => 'fi-rs-users',     'desc' => 'Informasi pemangku kepentingan',        'c' => '#7c3aed', 'cs' => '#f5f3ff'],
    ];
    $items = collect($profileTypes)->map(function ($info, $key) use ($profiles) {
        $content = $profiles->get($key)?->first();
        return $info + [
            'key' => $key,
            'model' => $content,
            'filled' => ! is_null($content) && $content->title,
            'snippet' => $content ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $content->content)))), 140) : '',
        ];
    });
    $terisi = $items->where('filled', true)->count();
    $total = $items->count();
    $persen = $total ? round($terisi / $total * 100) : 0;
@endphp

@push('styles')
<style>
    .pf i.fi { display: inline-flex; line-height: 1; }
    .pf { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .pf-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .pf-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .pf-hero__title { display: flex; align-items: center; gap: 1rem; }
    .pf-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .pf-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .pf-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .pf-progress { min-width: 240px; padding: .9rem 1.1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .pf-progress__top { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; font-size: .78rem; color: rgba(255,255,255,.7); }
    .pf-progress__top strong { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; color: #fff; }
    .pf-progress__bar { height: 6px; margin-top: .6rem; border-radius: 9999px; background: rgba(255,255,255,.15); overflow: hidden; }
    .pf-progress__bar span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    @media (max-width: 640px) { .pf-progress { width: 100%; } }

    /* Daftar */
    .pf-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .pf-row { display: flex; align-items: center; gap: 1rem; padding: .95rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .pf-row + .pf-row { border-top: 1px dashed #eef0f3; }
    .pf-row:hover { background: #f8fafc; }
    .pf-icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 19px; transition: background-color .25s, color .25s; }
    .pf-row:hover .pf-icon { background: var(--c); color: #fff; }
    .pf-main { flex: 1; min-width: 0; }
    .pf-label { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; font-size: .94rem; font-weight: 600; color: #0f172a; }
    .pf-desc { margin-top: .15rem; font-size: .78rem; color: #64748b; }
    .pf-snip { margin-top: .35rem; font-size: .78rem; line-height: 1.55; color: #94a3b8; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .pf-snip.is-empty { font-style: italic; color: #cbd5e1; }
    .pf-side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    .pf-time { font-size: .72rem; color: #94a3b8; white-space: nowrap; }
    .pf-status { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .pf-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .pf-status.is-on { background: #ecfdf5; color: #15803d; }
    .pf-status.is-on span { background: #22c55e; }
    .pf-status.is-off { background: #fff7ed; color: #c2410c; }
    .pf-status.is-off span { background: #fb923c; }
    .pf-edit { display: inline-flex; align-items: center; gap: .4rem; height: 38px; padding: 0 1rem; border-radius: 11px; background: #eef4fc; color: #0A6AC9; font-size: .8rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .pf-edit:hover { background: #0A6AC9; color: #fff; }
    .pf-edit.is-fill { background: #0A6AC9; color: #fff; }
    .pf-edit.is-fill:hover { background: #0857a6; }
    @media (max-width: 767px) {
        .pf-row { flex-wrap: wrap; gap: .75rem; }
        .pf-main { flex-basis: calc(100% - 64px); }
        .pf-side { width: 100%; justify-content: space-between; padding-left: 64px; }
        .pf-time { display: none; }
    }

    /* Versi ringkas agar muat satu layar */
    .pf { gap: 1rem; }
    .pf-hero { padding: 1.1rem 1.4rem; }
    .pf-hero__icon { width: 42px; height: 42px; font-size: 17px; border-radius: 12px; }
    .pf-hero h1 { font-size: 1.15rem; }
    .pf-hero__sub { font-size: .8rem; }
    .pf-progress { padding: .65rem .95rem; min-width: 220px; }
    .pf-progress__top strong { font-size: 1.1rem; }
    .pf-progress__bar { margin-top: .4rem; height: 5px; }
    .pf-row { gap: .8rem; padding: .6rem .85rem; border-radius: .85rem; }
    .pf-icon { width: 38px; height: 38px; font-size: 15px; border-radius: 11px; }
    .pf-label { font-size: .86rem; }
    .pf-desc { margin-top: .05rem; font-size: .72rem; }
    .pf-snip { margin-top: .15rem; font-size: .72rem; }
    .pf-time { font-size: .68rem; }
    .pf-status { padding: .22rem .6rem; font-size: .68rem; }
    .pf-edit { height: 32px; padding: 0 .8rem; border-radius: 9px; font-size: .75rem; }
    .pf-tip { padding: .65rem .95rem; font-size: .75rem; }
    @media (max-width: 767px) { .pf-main { flex-basis: calc(100% - 52px); } .pf-side { padding-left: 52px; } }

    .pf-tip { display: flex; align-items: flex-start; gap: .7rem; padding: .9rem 1.1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .8rem; line-height: 1.6; color: #92400e; }
    .pf-tip i { margin-top: .2rem; color: #d4a73a; }
    .pf-tip a { font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
</style>
@endpush

@section('content')
<div class="pf">
    {{-- Header --}}
    <section class="pf-hero">
        <div class="pf-hero__title">
            <span class="pf-hero__icon"><i class="fi fi-rs-building"></i></span>
            <div>
                <h1>Profil Perusahaan</h1>
                <p class="pf-hero__sub">Konten yang tampil di halaman Profil website PT PEMA</p>
            </div>
        </div>
        <div class="pf-progress">
            <div class="pf-progress__top"><span>Kelengkapan konten</span><strong>{{ $terisi }}/{{ $total }}</strong></div>
            <div class="pf-progress__bar"><span style="width: {{ $persen }}%"></span></div>
        </div>
    </section>

    {{-- Daftar konten --}}
    <div class="pf-list">
        @foreach($items as $item)
            <article class="pf-row" style="--c: {{ $item['c'] }}; --cs: {{ $item['cs'] }}">
                <span class="pf-icon"><i class="fi {{ $item['icon'] }}"></i></span>
                <div class="pf-main">
                    <p class="pf-label">{{ $item['label'] }}</p>
                    <p class="pf-desc">{{ $item['desc'] }}</p>
                    <p class="pf-snip {{ $item['snippet'] ? '' : 'is-empty' }}">{{ $item['snippet'] ?: 'Belum ada isi konten.' }}</p>
                </div>
                <div class="pf-side">
                    @if($item['model']?->updated_at)
                        <span class="pf-time"><i class="fi fi-rs-clock"></i> {{ $item['model']->updated_at->diffForHumans() }}</span>
                    @endif
                    @if($item['filled'])
                        <span class="pf-status is-on"><span></span> Terisi</span>
                    @else
                        <span class="pf-status is-off"><span></span> Kosong</span>
                    @endif
                    <a href="{{ route('admin.profil.edit', $item['key']) }}" class="pf-edit {{ $item['filled'] ? '' : 'is-fill' }}">
                        <i class="fi {{ $item['filled'] ? 'fi-rs-pencil' : 'fi-rs-plus-small' }}"></i> {{ $item['filled'] ? 'Edit' : 'Isi Sekarang' }}
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pf-tip">
        <i class="fi fi-rs-info"></i>
        <span>Data Direksi &amp; Komisaris yang tampil di halaman Profil dikelola terpisah di menu <a href="{{ route('admin.team.index') }}">Direksi &amp; Komisaris</a>.
            <a href="{{ route('profil') }}" target="_blank" rel="noopener">Lihat halaman Profil di website ↗</a></span>
    </div>
</div>
@endsection
