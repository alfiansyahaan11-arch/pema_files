@extends('admin.layouts.master')

@section('title', 'Mitra Kerja')
@section('page_title', 'Mitra Kerja')

@php
    $totalMitra = \App\Models\Partner::count();
    $denganLogo = \App\Models\Partner::whereNotNull('logo')->where('logo', '!=', '')->count();
    $denganWeb = \App\Models\Partner::whereNotNull('website')->where('website', '!=', '')->count();
    $domain = fn ($url) => preg_replace('#^(https?://)?(www\.)?#i', '', rtrim((string) $url, '/'));
@endphp

@push('styles')
<style>
    .mx i.fi { display: inline-flex; line-height: 1; }
    .mx { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .mx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .mx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .mx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .mx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .mx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .mx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .mx-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .mx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .mx-add:hover { filter: brightness(1.06); }
    .mx-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .mx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .mx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .mx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .mx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .mx-sum { grid-template-columns: 1fr; } .mx-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .mx-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .mx-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .mx-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .mx-search > i { color: #94a3b8; font-size: 14px; }
    .mx-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .mx-search input:focus { box-shadow: none; }
    .mx-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .mx-search button:hover { background: #0857a6; }
    .mx-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .mx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .mx-row { display: flex; align-items: center; gap: 1rem; padding: .85rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .mx-row + .mx-row { border-top: 1px dashed #eef0f3; }
    .mx-row:hover { background: #f8fafc; }
    .mx-order { width: 30px; height: 30px; flex-shrink: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .76rem; font-weight: 700; }
    .mx-logo { position: relative; width: 84px; height: 60px; flex-shrink: 0; border-radius: 14px; background: #fff; border: 1px solid #e8edf3; display: flex; align-items: center; justify-content: center; padding: .45rem; box-shadow: 0 6px 14px -10px rgba(15,23,42,.35); transition: border-color .25s, box-shadow .25s; }
    .mx-row:hover .mx-logo { border-color: #cfe0f3; box-shadow: 0 10px 20px -12px rgba(10,106,201,.45); }
    .mx-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .mx-logo__none { color: #b6c4d6; font-size: 20px; }
    .mx-main { flex: 1; min-width: 0; }
    .mx-name { font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .mx-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .9rem; margin-top: .3rem; font-size: .76rem; color: #64748b; }
    .mx-meta > span, .mx-meta > a { display: inline-flex; align-items: center; gap: .3rem; min-width: 0; }
    .mx-meta i { font-size: 11px; color: #94a3b8; }
    .mx-web { color: #0A6AC9; font-weight: 600; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .mx-web:hover { text-decoration: underline; text-underline-offset: 3px; }
    .mx-web i { color: #0A6AC9 !important; }
    .mx-noweb { color: #cbd5e1; font-style: italic; }
    .mx-actions { display: flex; gap: .35rem; flex-shrink: 0; }
    .mx-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .mx-btn--view { background: #f1f5f9; color: #475569; }
    .mx-btn--view:hover { background: #475569; color: #fff; }
    .mx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .mx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .mx-btn--del { background: #fef2f2; color: #dc2626; }
    .mx-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .mx-row { flex-wrap: wrap; gap: .75rem; }
        .mx-order { display: none; }
        .mx-main { flex-basis: calc(100% - 100px); }
        .mx-actions { width: 100%; justify-content: flex-end; }
    }
    .mx-pages { padding: .25rem; }

    /* Versi ringkas (baris lebih kecil) */
    .mx-row { gap: .8rem; padding: .55rem .8rem; border-radius: .85rem; }
    .mx-order { width: 24px; height: 24px; border-radius: 7px; font-size: .7rem; }
    .mx-logo { width: 60px; height: 40px; padding: .3rem; border-radius: 10px; box-shadow: none; }
    .mx-logo__none { font-size: 15px; }
    .mx-name { font-size: .85rem; }
    .mx-meta { margin-top: .1rem; font-size: .72rem; }
    .mx-meta i { font-size: 10px; }
    .mx-btn { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
    @media (max-width: 640px) { .mx-main { flex-basis: calc(100% - 76px); } }

    /* Kosong */
    .mx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .mx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .mx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .mx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .mx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="mx" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Mitra"
        message="Apakah Anda yakin ingin menghapus mitra ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="mx-hero">
        <div class="mx-hero__top">
            <div class="mx-hero__title">
                <span class="mx-hero__icon"><i class="fi fi-rs-handshake"></i></span>
                <div>
                    <h1>Mitra Kerja</h1>
                    <p class="mx-hero__sub">Logo mitra tampil di slider "Mitra Kami" pada beranda website sesuai urutannya.</p>
                </div>
            </div>
            <a href="{{ route('admin.mitra.create') }}" class="mx-add"><i class="fi fi-rs-plus-small"></i> Tambah Mitra</a>
        </div>
        <div class="mx-sum">
            <div class="mx-sum__item">
                <span class="mx-sum__icon"><i class="fi fi-rs-handshake"></i></span>
                <div><p class="mx-sum__val">{{ $totalMitra }}</p><p class="mx-sum__lbl">Total Mitra</p></div>
            </div>
            <div class="mx-sum__item">
                <span class="mx-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-picture"></i></span>
                <div><p class="mx-sum__val">{{ $denganLogo }}</p><p class="mx-sum__lbl">Memiliki Logo</p></div>
            </div>
            <div class="mx-sum__item">
                <span class="mx-sum__icon" style="color:#fcd34d"><i class="fi fi-rs-globe"></i></span>
                <div><p class="mx-sum__val">{{ $denganWeb }}</p><p class="mx-sum__lbl">Memiliki Website</p></div>
            </div>
        </div>
    </section>

    {{-- Pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="mx-bar">
        <div class="mx-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari nama mitra..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>
        @if(request('search'))
            <a href="{{ url()->current() }}" class="mx-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($partners->count())
        <div class="mx-list">
            @foreach($partners as $partner)
                <article class="mx-row">
                    <span class="mx-order" title="Urutan tampil">{{ $partner->sort_order ?? '-' }}</span>
                    <div class="mx-logo">
                        @if($partner->logo)
                            <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy"
                                 onerror="this.replaceWith(Object.assign(document.createElement('i'), { className: 'fi fi-rs-building mx-logo__none' }))">
                        @else
                            <i class="fi fi-rs-building mx-logo__none"></i>
                        @endif
                    </div>
                    <div class="mx-main">
                        <p class="mx-name">{{ $partner->name }}</p>
                        <div class="mx-meta">
                            @if($partner->website)
                                <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="mx-web" title="{{ $partner->website }}"><i class="fi fi-rs-globe"></i> {{ $domain($partner->website) }}</a>
                            @else
                                <span class="mx-noweb"><i class="fi fi-rs-globe"></i> Tanpa website</span>
                            @endif
                            <span><i class="fi fi-rs-sort-amount-down-alt"></i> Urutan ke-{{ $partner->sort_order ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="mx-actions">
                        @if($partner->website)
                            <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="mx-btn mx-btn--view" title="Buka website" aria-label="Buka website {{ $partner->name }}"><i class="fi fi-rs-arrow-up-right"></i></a>
                        @endif
                        <a href="{{ route('admin.mitra.edit', $partner) }}" class="mx-btn mx-btn--edit" title="Edit" aria-label="Edit {{ $partner->name }}"><i class="fi fi-rs-pencil"></i></a>
                        @can('delete partner')
                            <button type="button" class="mx-btn mx-btn--del" title="Hapus" aria-label="Hapus {{ $partner->name }}"
                                    x-on:click="deleteUrl = @js(route('admin.mitra.destroy', $partner)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                <i class="fi fi-rs-trash"></i>
                            </button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        @if($partners->hasPages())
            <div class="mx-pages">{{ $partners->links() }}</div>
        @endif
    @else
        <div class="mx-empty">
            <span class="mx-empty__icon"><i class="fi {{ request('search') ? 'fi-rs-search' : 'fi-rs-handshake' }}"></i></span>
            <h3>{{ request('search') ? 'Mitra tidak ditemukan' : 'Belum ada mitra kerja' }}</h3>
            <p>{{ request('search') ? 'Coba gunakan kata kunci lain.' : 'Tambahkan mitra kerja sama pertama PT PEMA.' }}</p>
            <a href="{{ request('search') ? url()->current() : route('admin.mitra.create') }}">
                @unless(request('search'))<i class="fi fi-rs-plus-small"></i>@endunless
                {{ request('search') ? 'Tampilkan semua mitra' : 'Tambah Mitra' }}
            </a>
        </div>
    @endif
</div>
@endsection
