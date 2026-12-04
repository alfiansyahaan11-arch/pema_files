@extends('admin.layouts.master')

@section('title', 'Direksi & Komisaris')
@section('page_title', 'Direksi & Komisaris')

@php
    $filter = request('filter');
    $tabs = [
        ''          => ['label' => 'Semua',     'count' => $stats['total']],
        'direksi'   => ['label' => 'Direksi',   'count' => $stats['direksi']],
        'komisaris' => ['label' => 'Komisaris', 'count' => $stats['komisaris']],
    ];
    // Pilihan urutan (dikirim sebagai sort_by + sort_dir seperti sebelumnya)
    $urutOpsi = [
        'sort_order|asc' => 'Urutan tampil',
        'name|asc'       => 'Nama A–Z',
        'name|desc'      => 'Nama Z–A',
        'category|asc'   => 'Tipe (Direksi dulu)',
        'category|desc'  => 'Tipe (Komisaris dulu)',
    ];
    $urutAktif = $sortBy . '|' . $sortDir;
    $urutUrl = fn ($kunci) => url()->current() . '?' . http_build_query(array_merge(
        request()->except('sort_by', 'sort_dir', 'page'),
        array_combine(['sort_by', 'sort_dir'], explode('|', $kunci))
    ));
    $inisial = fn ($nama) => collect(preg_split('/\s+/', preg_replace('/^(dr\.?|drs\.?|ir\.?|prof\.?|h\.|hj\.|tgk\.?|\(c\))\s*/i', '', trim($nama))))
        ->filter(fn ($k) => preg_match('/^[a-z]/i', $k))->take(2)->map(fn ($k) => strtoupper($k[0]))->implode('');
    $adaFilter = request('search') || $filter || request('sort_by');
@endphp

@push('styles')
<style>
    .tm i.fi { display: inline-flex; line-height: 1; }
    .tm { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .tm-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .tm-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .tm-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .tm-hero__title { display: flex; align-items: center; gap: 1rem; }
    .tm-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .tm-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .tm-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .tm-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .tm-add:hover { filter: brightness(1.06); }
    .tm-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .tm-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .tm-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .tm-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .tm-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .tm-sum { grid-template-columns: 1fr; } .tm-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .tm-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .tm-tabs { display: inline-flex; padding: .25rem; gap: .2rem; border-radius: 12px; background: #fff; border: 1px solid #e8edf3; }
    .tm-tab { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .9rem; border-radius: 9px; font-size: .82rem; font-weight: 600; color: #64748b; white-space: nowrap; transition: background-color .2s, color .2s; }
    .tm-tab:hover { color: #0f172a; }
    .tm-tab.is-active { background: #042c57; color: #fff; }
    .tm-tab__count { min-width: 20px; padding: 0 .4rem; border-radius: 9999px; background: #f1f5f9; color: #475569; font-size: .7rem; text-align: center; }
    .tm-tab.is-active .tm-tab__count { background: rgba(255,255,255,.18); color: #fff; }
    .tm-sort { position: relative; display: flex; align-items: center; }
    .tm-sort > i { position: absolute; left: .9rem; color: #94a3b8; font-size: 13px; pointer-events: none; }
    .tm-sort select { height: 46px; padding: 0 2.2rem 0 2.3rem; border: 1px solid #e8edf3; border-radius: 12px; background-color: #fff; font-size: .84rem; font-weight: 500; color: #334155; outline: none; cursor: pointer; }
    .tm-sort select:focus { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .tm-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .tm-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .tm-search > i { color: #94a3b8; font-size: 14px; }
    .tm-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .tm-search input:focus { box-shadow: none; }
    .tm-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .tm-search button:hover { background: #0857a6; }
    .tm-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .tm-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .tm-row { display: flex; align-items: center; gap: 1rem; padding: .85rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .tm-row + .tm-row { border-top: 1px dashed #eef0f3; }
    .tm-row:hover { background: #f8fafc; }
    .tm-order { width: 30px; height: 30px; flex-shrink: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .76rem; font-weight: 700; }
    .tm-avatar { position: relative; width: 60px; height: 60px; flex-shrink: 0; border-radius: 16px; overflow: hidden; background: linear-gradient(160deg, #eef4fc, #dbe7f6); border: 2px solid #fff; box-shadow: 0 0 0 1px #e2e8f0, 0 8px 16px -10px rgba(4,44,87,.5); }
    .tm-avatar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform .4s; }
    .tm-row:hover .tm-avatar img { transform: scale(1.06); }
    .tm-avatar__init { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.05rem; font-weight: 700; color: #0A6AC9; }
    .tm-avatar.is-komisaris { background: linear-gradient(160deg, #fdf6e7, #f6e7c4); box-shadow: 0 0 0 1px #f5e6c4, 0 8px 16px -10px rgba(183,134,46,.5); }
    .tm-avatar.is-komisaris .tm-avatar__init { color: #b7862e; }
    .tm-main { flex: 1; min-width: 0; }
    .tm-name { font-size: .94rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tm-pos { margin-top: .2rem; font-size: .8rem; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tm-side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    .tm-badge { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .tm-badge i { font-size: 11px; }
    .tm-badge--direksi { background: #eef4fc; color: #0A6AC9; }
    .tm-badge--komisaris { background: #fdf6e7; color: #b7862e; }
    .tm-actions { display: flex; gap: .35rem; }
    .tm-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .tm-btn--view { background: #f1f5f9; color: #475569; }
    .tm-btn--view:hover { background: #475569; color: #fff; }
    .tm-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .tm-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .tm-btn--del { background: #fef2f2; color: #dc2626; }
    .tm-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .tm-row { flex-wrap: wrap; gap: .75rem; }
        .tm-order { display: none; }
        .tm-main { flex-basis: calc(100% - 76px); }
        .tm-side { width: 100%; justify-content: space-between; padding-left: 76px; }
    }
    .tm-pages { padding: .25rem; }

    /* Kosong */
    .tm-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .tm-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .tm-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .tm-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .tm-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="tm" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Anggota"
        message="Apakah Anda yakin ingin menghapus anggota ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="tm-hero">
        <div class="tm-hero__top">
            <div class="tm-hero__title">
                <span class="tm-hero__icon"><i class="fi fi-rs-users"></i></span>
                <div>
                    <h1>Direksi &amp; Komisaris</h1>
                    <p class="tm-hero__sub">Anggota tampil di halaman Profil website sesuai tipe dan urutannya.</p>
                </div>
            </div>
            <a href="{{ route('admin.team.create') }}" class="tm-add"><i class="fi fi-rs-plus-small"></i> Tambah Anggota</a>
        </div>
        <div class="tm-sum">
            <div class="tm-sum__item">
                <span class="tm-sum__icon"><i class="fi fi-rs-users"></i></span>
                <div><p class="tm-sum__val">{{ $stats['total'] }}</p><p class="tm-sum__lbl">Total Anggota</p></div>
            </div>
            <div class="tm-sum__item">
                <span class="tm-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-briefcase"></i></span>
                <div><p class="tm-sum__val">{{ $stats['direksi'] }}</p><p class="tm-sum__lbl">Dewan Direksi</p></div>
            </div>
            <div class="tm-sum__item">
                <span class="tm-sum__icon" style="color:#fcd34d"><i class="fi fi-rs-shield-check"></i></span>
                <div><p class="tm-sum__val">{{ $stats['komisaris'] }}</p><p class="tm-sum__lbl">Dewan Komisaris</p></div>
            </div>
        </div>
    </section>

    {{-- Filter, urutan & pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="tm-bar">
        <div class="tm-tabs">
            @foreach($tabs as $kode => $tab)
                <a href="{{ url()->current() . '?' . http_build_query(array_filter(['filter' => $kode, 'search' => request('search'), 'sort_by' => request('sort_by'), 'sort_dir' => request('sort_dir')])) }}"
                   class="tm-tab {{ (string) $filter === (string) $kode ? 'is-active' : '' }}">
                    {{ $tab['label'] }} <span class="tm-tab__count">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
        @if($filter)<input type="hidden" name="filter" value="{{ $filter }}">@endif
        @if(request('sort_by'))
            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
        @endif
        <label class="tm-sort" title="Urutkan">
            <i class="fi fi-rs-sort-amount-down-alt"></i>
            <select onchange="window.location = this.value">
                @foreach($urutOpsi as $kunci => $label)
                    <option value="{{ $urutUrl($kunci) }}" {{ $urutAktif === $kunci ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="tm-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau jabatan...">
            <button type="submit">Cari</button>
        </div>
        @if($adaFilter)
            <a href="{{ url()->current() }}" class="tm-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($teams->count())
        <div class="tm-list">
            @foreach($teams as $member)
                @php
                    $type = $member->category ?: (str_contains(strtolower((string) $member->position), 'komisaris') ? 'komisaris' : 'direksi');
                @endphp
                <article class="tm-row">
                    <span class="tm-order" title="Urutan tampil">{{ $member->sort_order ?? '-' }}</span>
                    <div class="tm-avatar {{ $type === 'komisaris' ? 'is-komisaris' : '' }}">
                        <span class="tm-avatar__init">{{ $inisial($member->name) ?: '?' }}</span>
                        @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" loading="lazy" onerror="this.remove()">
                        @endif
                    </div>
                    <div class="tm-main">
                        <p class="tm-name">{{ $member->name }}</p>
                        <p class="tm-pos">{{ $member->position ?: '-' }}</p>
                    </div>
                    <div class="tm-side">
                        @if($type === 'komisaris')
                            <span class="tm-badge tm-badge--komisaris"><i class="fi fi-rs-shield-check"></i> Komisaris</span>
                        @else
                            <span class="tm-badge tm-badge--direksi"><i class="fi fi-rs-briefcase"></i> Direksi</span>
                        @endif
                        <div class="tm-actions">
                            <a href="{{ route('direksi.show', $member) }}" target="_blank" rel="noopener" class="tm-btn tm-btn--view" title="Lihat biografi di website" aria-label="Lihat {{ $member->name }}"><i class="fi fi-rs-eye"></i></a>
                            <a href="{{ route('admin.team.edit', $member) }}" class="tm-btn tm-btn--edit" title="Edit" aria-label="Edit {{ $member->name }}"><i class="fi fi-rs-pencil"></i></a>
                            <button type="button" class="tm-btn tm-btn--del" title="Hapus" aria-label="Hapus {{ $member->name }}"
                                    x-on:click="deleteUrl = @js(route('admin.team.destroy', $member)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                <i class="fi fi-rs-trash"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($teams->hasPages())
            <div class="tm-pages">{{ $teams->links() }}</div>
        @endif
    @else
        <div class="tm-empty">
            <span class="tm-empty__icon"><i class="fi {{ request('search') || $filter ? 'fi-rs-search' : 'fi-rs-users' }}"></i></span>
            <h3>{{ request('search') || $filter ? 'Tidak ada anggota yang sesuai' : 'Belum ada anggota' }}</h3>
            <p>{{ request('search') || $filter ? 'Coba ubah kata kunci atau filter tipe.' : 'Tambahkan anggota direksi atau komisaris pertama.' }}</p>
            @if(request('search') || $filter)
                <a href="{{ url()->current() }}">Tampilkan semua anggota</a>
            @else
                <a href="{{ route('admin.team.create') }}"><i class="fi fi-rs-plus-small"></i> Tambah Anggota</a>
            @endif
        </div>
    @endif
</div>
@endsection
