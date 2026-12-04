@extends('admin.layouts.master')

@section('title', 'Berita')
@section('page_title', 'Berita')

@php
    $filterAktif = request('filter');
    $tabs = [
        ''          => ['label' => 'Semua',  'count' => $stats['total']],
        'published' => ['label' => 'Publik', 'count' => $stats['publik']],
        'draft'     => ['label' => 'Draf',   'count' => $stats['draft']],
    ];
    $adaFilter = request('search') || $filterAktif;
@endphp

@push('styles')
<style>
    .nx i.fi { display: inline-flex; line-height: 1; }
    .nx { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .nx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .nx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .nx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .nx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .nx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .nx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .nx-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .nx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .nx-add:hover { filter: brightness(1.06); }
    .nx-sum { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    @media (min-width: 768px) { .nx-sum { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .nx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .nx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .nx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .nx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .nx-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .nx-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .nx-tabs { display: inline-flex; padding: .25rem; gap: .2rem; border-radius: 12px; background: #fff; border: 1px solid #e8edf3; }
    .nx-tab { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .9rem; border-radius: 9px; font-size: .82rem; font-weight: 600; color: #64748b; white-space: nowrap; transition: background-color .2s, color .2s; }
    .nx-tab:hover { color: #0f172a; }
    .nx-tab.is-active { background: #042c57; color: #fff; }
    .nx-tab__count { min-width: 20px; padding: 0 .4rem; border-radius: 9999px; background: #f1f5f9; color: #475569; font-size: .7rem; text-align: center; }
    .nx-tab.is-active .nx-tab__count { background: rgba(255,255,255,.18); color: #fff; }
    .nx-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .nx-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .nx-search > i { color: #94a3b8; font-size: 14px; }
    .nx-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .nx-search input:focus { box-shadow: none; }
    .nx-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .nx-search button:hover { background: #0857a6; }
    .nx-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar (ringkas) */
    .nx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .nx-row { display: flex; align-items: center; gap: .85rem; padding: .65rem .85rem; border-radius: .9rem; transition: background-color .2s; }
    .nx-row + .nx-row { border-top: 1px dashed #eef0f3; }
    .nx-row:hover { background: #f8fafc; }
    .nx-date { width: 52px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: .4rem .2rem; border-radius: 12px; line-height: 1; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; border-bottom: 3px solid #d4a73a; }
    .nx-date strong { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 800; }
    .nx-date span { margin-top: .2rem; font-size: .58rem; font-weight: 600; text-transform: uppercase; color: rgba(255,255,255,.8); }
    .nx-row.is-off .nx-date { background: #eef2f7; color: #475569; border-bottom-color: #cbd5e1; }
    .nx-row.is-off .nx-date span { color: #94a3b8; }
    .nx-thumb { position: relative; width: 64px; height: 48px; flex-shrink: 0; border-radius: 10px; overflow: hidden; background: #eef4fc; color: #9db8d8; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .nx-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .35s; }
    .nx-row:hover .nx-thumb img { transform: scale(1.08); }
    .nx-row.is-off .nx-thumb img { filter: grayscale(.8); opacity: .65; }
    .nx-main { flex: 1; min-width: 0; }
    .nx-title { font-size: .88rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .nx-row.is-off .nx-title { color: #64748b; }
    .nx-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .25rem .85rem; margin-top: .2rem; font-size: .74rem; color: #64748b; }
    .nx-meta > span { display: inline-flex; align-items: center; gap: .3rem; }
    .nx-meta i { font-size: 11px; color: #94a3b8; }
    .nx-attach { padding: .08rem .5rem; border-radius: 6px; background: #eef4fc; color: #0A6AC9 !important; font-weight: 600; }
    .nx-attach i { color: #0A6AC9 !important; }
    .nx-side { display: flex; align-items: center; gap: .75rem; flex-shrink: 0; }
    .nx-status { display: inline-flex; align-items: center; gap: .4rem; padding: .28rem .65rem; border-radius: 9999px; font-size: .7rem; font-weight: 600; }
    .nx-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .nx-status.is-on { background: #ecfdf5; color: #15803d; }
    .nx-status.is-on span { background: #22c55e; }
    .nx-status.is-off { background: #f1f5f9; color: #64748b; }
    .nx-status.is-off span { background: #94a3b8; }
    .nx-actions { display: flex; gap: .3rem; }
    .nx-btn { width: 32px; height: 32px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; transition: background-color .2s, color .2s; }
    .nx-btn--view { background: #f1f5f9; color: #475569; }
    .nx-btn--view:hover { background: #475569; color: #fff; }
    .nx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .nx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .nx-btn--del { background: #fef2f2; color: #dc2626; }
    .nx-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .nx-row { flex-wrap: wrap; gap: .7rem; }
        .nx-main { flex-basis: calc(100% - 76px); }
        .nx-side { width: 100%; justify-content: space-between; padding-left: 76px; }
    }
    .nx-pages { padding: .25rem; }

    /* Versi lebih ringkas */
    .nx-row { gap: .7rem; padding: .45rem .7rem; border-radius: .75rem; }
    .nx-thumb { width: 50px; height: 36px; border-radius: 8px; font-size: 13px; }
    .nx-title { font-size: .82rem; }
    .nx-meta { margin-top: .1rem; gap: .2rem .7rem; font-size: .7rem; }
    .nx-meta i { font-size: 10px; }
    .nx-status { padding: .2rem .55rem; font-size: .66rem; }
    .nx-side { gap: .6rem; }
    .nx-btn { width: 28px; height: 28px; border-radius: 8px; font-size: 11px; }
    @media (max-width: 640px) { .nx-main { flex-basis: calc(100% - 62px); } .nx-side { padding-left: 62px; } }

    /* Kosong */
    .nx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .nx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .nx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .nx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .nx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="nx" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Berita"
        message="Apakah Anda yakin ingin menghapus berita ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="nx-hero">
        <div class="nx-hero__top">
            <div class="nx-hero__title">
                <span class="nx-hero__icon"><i class="fi fi-rs-newspaper"></i></span>
                <div>
                    <h1>Berita</h1>
                    <p class="nx-hero__sub">Kelola berita perusahaan yang tampil di halaman Berita website</p>
                </div>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="nx-add"><i class="fi fi-rs-plus-small"></i> Tambah Berita</a>
        </div>
        <div class="nx-sum">
            <div class="nx-sum__item">
                <span class="nx-sum__icon"><i class="fi fi-rs-list"></i></span>
                <div><p class="nx-sum__val">{{ $stats['total'] }}</p><p class="nx-sum__lbl">Total Berita</p></div>
            </div>
            <div class="nx-sum__item">
                <span class="nx-sum__icon" style="color:#4ade80"><i class="fi fi-rs-check-circle"></i></span>
                <div><p class="nx-sum__val">{{ $stats['publik'] }}</p><p class="nx-sum__lbl">Publik</p></div>
            </div>
            <div class="nx-sum__item">
                <span class="nx-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-ban"></i></span>
                <div><p class="nx-sum__val">{{ $stats['draft'] }}</p><p class="nx-sum__lbl">Draf</p></div>
            </div>
            <div class="nx-sum__item">
                <span class="nx-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-calendar"></i></span>
                <div><p class="nx-sum__val">{{ $stats['bulan'] }}</p><p class="nx-sum__lbl">Ditulis Bulan Ini</p></div>
            </div>
        </div>
    </section>

    {{-- Filter & pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="nx-bar">
        <div class="nx-tabs">
            @foreach($tabs as $kode => $tab)
                <a href="{{ url()->current() . '?' . http_build_query(array_filter(['filter' => $kode, 'search' => request('search')])) }}"
                   class="nx-tab {{ (string) $filterAktif === (string) $kode ? 'is-active' : '' }}">
                    {{ $tab['label'] }} <span class="nx-tab__count">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
        @if($filterAktif)<input type="hidden" name="filter" value="{{ $filterAktif }}">@endif
        <div class="nx-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari judul berita..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>
        @if($adaFilter)
            <a href="{{ url()->current() }}" class="nx-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($newsList->count())
        <div class="nx-list">
            @foreach($newsList as $news)
                @php $tgl = $news->date ?? $news->created_at; @endphp
                <article class="nx-row {{ $news->is_published ? '' : 'is-off' }}">
                    <div class="nx-thumb">
                        <i class="fi fi-rs-newspaper"></i>
                        @if($news->image)<img src="{{ \App\Helpers\ThumbHelper::url($news->image, 200) }}" alt="" loading="lazy" onerror="this.remove()">@endif
                    </div>
                    <div class="nx-main">
                        <p class="nx-title" title="{{ $news->title }}">{{ $news->title }}</p>
                        <div class="nx-meta">
                            <span><i class="fi fi-rs-calendar"></i> {{ $tgl?->translatedFormat('d F Y') }}</span>
                            @if($news->author)<span><i class="fi fi-rs-user"></i> {{ $news->author }}</span>@endif
                        </div>
                    </div>
                    <div class="nx-side">
                        @if($news->is_published)
                            <span class="nx-status is-on"><span></span> Publik</span>
                        @else
                            <span class="nx-status is-off"><span></span> Draf</span>
                        @endif
                        <div class="nx-actions">
                            @if($news->is_published)
                                <a href="{{ route('berita.detail', $news) }}" target="_blank" rel="noopener" class="nx-btn nx-btn--view" title="Lihat di website" aria-label="Lihat {{ $news->title }}"><i class="fi fi-rs-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.berita.edit', $news) }}" class="nx-btn nx-btn--edit" title="Edit" aria-label="Edit {{ $news->title }}"><i class="fi fi-rs-pencil"></i></a>
                            @can('delete news')
                                <button type="button" class="nx-btn nx-btn--del" title="Hapus" aria-label="Hapus {{ $news->title }}"
                                        x-on:click="deleteUrl = @js(route('admin.berita.destroy', $news)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                    <i class="fi fi-rs-trash"></i>
                                </button>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($newsList->hasPages())
            <div class="nx-pages">{{ $newsList->links() }}</div>
        @endif
    @else
        <div class="nx-empty">
            <span class="nx-empty__icon"><i class="fi {{ $adaFilter ? 'fi-rs-search' : 'fi-rs-newspaper' }}"></i></span>
            <h3>{{ $adaFilter ? 'Berita tidak ditemukan' : 'Belum ada berita' }}</h3>
            <p>{{ $adaFilter ? 'Coba ubah kata kunci atau filter status.' : 'Tambahkan berita pertama.' }}</p>
            <a href="{{ $adaFilter ? url()->current() : route('admin.berita.create') }}">
                @unless($adaFilter)<i class="fi fi-rs-plus-small"></i>@endunless
                {{ $adaFilter ? 'Tampilkan semua berita' : 'Tambah Berita' }}
            </a>
        </div>
    @endif
</div>
@endsection
