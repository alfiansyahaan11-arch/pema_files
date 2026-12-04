@extends('admin.layouts.master')

@section('title', 'Pengguna')
@section('page_title', 'Pengguna')

@php
    $totalPengguna = \App\Models\User::count();
    $urutOpsi = [
        'created_at|desc' => 'Terbaru dibuat',
        'created_at|asc'  => 'Terlama dibuat',
        'name|asc'        => 'Nama A–Z',
        'name|desc'       => 'Nama Z–A',
        'email|asc'       => 'Email A–Z',
    ];
    $urutAktif = $sortBy . '|' . $sortDir;
    $urutUrl = fn ($kunci) => url()->current() . '?' . http_build_query(array_merge(
        request()->except('sort_by', 'sort_dir', 'page'),
        array_combine(['sort_by', 'sort_dir'], explode('|', $kunci))
    ));
    $warnaPeran = fn ($r) => match (true) {
        str_contains($r, 'super') => ['#a16207', '#fdf6e7'],
        str_contains($r, 'admin') => ['#0A6AC9', '#eef4fc'],
        str_contains($r, 'editor') => ['#7c3aed', '#f5f3ff'],
        default => ['#475569', '#f1f5f9'],
    };
@endphp

@push('styles')
<style>
    .us i.fi { display: inline-flex; line-height: 1; }
    .us { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .us-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .us-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .us-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .us-hero__title { display: flex; align-items: center; gap: 1rem; }
    .us-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .us-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .us-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .us-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .us-add:hover { filter: brightness(1.06); }
    .us-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .us-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .us-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .us-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .us-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    .us-live { width: 9px; height: 9px; border-radius: 9999px; background: #22c55e; animation: usPulse 2s infinite; }
    @keyframes usPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.6); } 70% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); } }
    @media (max-width: 640px) { .us-sum { grid-template-columns: 1fr; } .us-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .us-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .us-sort { position: relative; display: flex; align-items: center; }
    .us-sort > i { position: absolute; left: .9rem; color: #94a3b8; font-size: 13px; pointer-events: none; }
    .us-sort select { height: 46px; padding: 0 2.2rem 0 2.3rem; border: 1px solid #e8edf3; border-radius: 12px; background-color: #fff; font-size: .84rem; font-weight: 500; color: #334155; outline: none; cursor: pointer; }
    .us-sort select:focus { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .us-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .us-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .us-search > i { color: #94a3b8; font-size: 14px; }
    .us-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .us-search input:focus { box-shadow: none; }
    .us-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .us-search button:hover { background: #0857a6; }
    .us-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .us-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .us-row { display: flex; align-items: center; gap: .9rem; padding: .7rem .9rem; border-radius: .95rem; transition: background-color .2s; }
    .us-row + .us-row { border-top: 1px dashed #eef0f3; }
    .us-row:hover { background: #f8fafc; }
    .us-row.is-me { background: linear-gradient(90deg, #f5f9fe, transparent); }
    .us-ava { flex-shrink: 0; }
    .us-main { flex: 1; min-width: 0; }
    .us-name { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; font-size: .9rem; font-weight: 600; color: #0f172a; }
    .us-me { padding: .08rem .45rem; border-radius: 6px; background: #042c57; color: #fff; font-size: .62rem; font-weight: 700; letter-spacing: .03em; }
    .us-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .25rem .85rem; margin-top: .2rem; font-size: .75rem; color: #64748b; }
    .us-meta > span { display: inline-flex; align-items: center; gap: .3rem; min-width: 0; }
    .us-meta i { font-size: 11px; color: #94a3b8; }
    .us-mail { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 280px; }
    .us-side { display: flex; align-items: center; gap: .75rem; flex-shrink: 0; }
    .us-state { display: inline-flex; align-items: center; gap: .4rem; padding: .28rem .65rem; border-radius: 9999px; font-size: .7rem; font-weight: 600; white-space: nowrap; }
    .us-state span { width: 7px; height: 7px; border-radius: 9999px; }
    .us-state.is-on { background: #ecfdf5; color: #15803d; }
    .us-state.is-on span { background: #22c55e; animation: usPulse 2s infinite; }
    .us-state.is-off { background: #f1f5f9; color: #64748b; }
    .us-state.is-off span { background: #cbd5e1; }
    .us-role { display: inline-flex; align-items: center; gap: .3rem; padding: .28rem .65rem; border-radius: 9999px; background: var(--rs); color: var(--rc); font-size: .7rem; font-weight: 700; white-space: nowrap; }
    .us-role i { font-size: 10px; }
    .us-actions { display: flex; gap: .3rem; }
    .us-btn { width: 32px; height: 32px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; transition: background-color .2s, color .2s; }
    .us-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .us-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .us-btn--del { background: #fef2f2; color: #dc2626; }
    .us-btn--del:hover { background: #dc2626; color: #fff; }
    .us-btn--ghost { visibility: hidden; }
    @media (max-width: 767px) {
        .us-row { flex-wrap: wrap; gap: .7rem; }
        .us-main { flex-basis: calc(100% - 56px); }
        .us-side { width: 100%; justify-content: space-between; padding-left: 50px; flex-wrap: wrap; }
    }
    .us-pages { padding: .25rem; }

    .us-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .us-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .us-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .us-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .us-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="us" x-data="{ deleteUrl: '' }"
     @confirm-action.window="if($event.detail.id === 'delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Pengguna"
        message="Apakah Anda yakin ingin menghapus pengguna ini? Semua data terkait juga akan dihapus."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="us-hero">
        <div class="us-hero__top">
            <div class="us-hero__title">
                <span class="us-hero__icon"><i class="fi fi-rs-users"></i></span>
                <div>
                    <h1>Pengguna</h1>
                    <p class="us-hero__sub">Kelola akun yang dapat masuk ke panel admin PT PEMA</p>
                </div>
            </div>
            <a href="{{ route('admin.users.create') }}" class="us-add"><i class="fi fi-rs-plus-small"></i> Tambah Pengguna</a>
        </div>
        <div class="us-sum">
            <div class="us-sum__item">
                <span class="us-sum__icon"><i class="fi fi-rs-users"></i></span>
                <div><p class="us-sum__val">{{ $totalPengguna }}</p><p class="us-sum__lbl">Total Pengguna</p></div>
            </div>
            <div class="us-sum__item">
                <span class="us-sum__icon"><span class="us-live"></span></span>
                <div><p class="us-sum__val">{{ $onlineCount }}</p><p class="us-sum__lbl">Sedang Online</p></div>
            </div>
            <div class="us-sum__item">
                <span class="us-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-clock"></i></span>
                <div><p class="us-sum__val">{{ max(0, $totalPengguna - $onlineCount) }}</p><p class="us-sum__lbl">Offline</p></div>
            </div>
        </div>
    </section>

    {{-- Urutan & pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="us-bar">
        @if(request('sort_by'))
            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
        @endif
        <label class="us-sort" title="Urutkan">
            <i class="fi fi-rs-sort-amount-down-alt"></i>
            <select onchange="window.location = this.value">
                @foreach($urutOpsi as $kunci => $label)
                    <option value="{{ $urutUrl($kunci) }}" {{ $urutAktif === $kunci ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="us-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>
        @if(request('search') || request('sort_by'))
            <a href="{{ url()->current() }}" class="us-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($users->count())
        <div class="us-list">
            @foreach($users as $user)
                @php
                    $last = $lastActivity[$user->id] ?? null;
                    $online = \App\Models\User::isOnlineAt($last);
                    $saya = $user->id === auth()->id();
                    $peran = $user->roles->pluck('name');
                @endphp
                <article class="us-row {{ $saya ? 'is-me' : '' }}">
                    <span class="us-ava">
                        <x-admin.avatar :user="$user" size="42" :online="$online"
                                        title="{{ $online ? 'Online' : ($last ? 'Terakhir aktif ' . $last->diffForHumans() : 'Offline') }}" />
                    </span>
                    <div class="us-main">
                        <p class="us-name">{{ $user->name }} @if($saya)<span class="us-me">ANDA</span>@endif</p>
                        <div class="us-meta">
                            <span class="us-mail" title="{{ $user->email }}"><i class="fi fi-rs-envelope"></i> {{ $user->email }}</span>
                            <span><i class="fi fi-rs-calendar"></i> Dibuat {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="us-side">
                        @foreach($peran->take(2) as $r)
                            @php [$rc, $rs] = $warnaPeran(strtolower($r)); @endphp
                            <span class="us-role" style="--rc: {{ $rc }}; --rs: {{ $rs }}"><i class="fi fi-rs-shield-check"></i> {{ ucwords(str_replace('_', ' ', $r)) }}</span>
                        @endforeach
                        @if($online)
                            <span class="us-state is-on"><span></span> Online</span>
                        @else
                            <span class="us-state is-off" title="{{ $last ? $last->translatedFormat('d M Y H:i') : '' }}"><span></span> {{ $last ? 'Aktif ' . $last->diffForHumans() : 'Offline' }}</span>
                        @endif
                        <div class="us-actions">
                            <a href="{{ $saya ? route('admin.profile.edit') : route('admin.users.edit', $user) }}" class="us-btn us-btn--edit" title="Edit" aria-label="Edit {{ $user->name }}"><i class="fi fi-rs-pencil"></i></a>
                            @if(! $saya)
                                <button type="button" class="us-btn us-btn--del" title="Hapus" aria-label="Hapus {{ $user->name }}"
                                        x-on:click="deleteUrl = @js(route('admin.users.destroy', $user)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                    <i class="fi fi-rs-trash"></i>
                                </button>
                            @else
                                <span class="us-btn us-btn--ghost" aria-hidden="true"></span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($users->hasPages())
            <div class="us-pages">{{ $users->links() }}</div>
        @endif
    @else
        <div class="us-empty">
            <span class="us-empty__icon"><i class="fi {{ request('search') ? 'fi-rs-search' : 'fi-rs-users' }}"></i></span>
            <h3>{{ request('search') ? 'Pengguna tidak ditemukan' : 'Belum ada pengguna' }}</h3>
            <p>{{ request('search') ? 'Coba gunakan kata kunci lain.' : 'Tambahkan akun pengguna admin pertama.' }}</p>
            <a href="{{ request('search') ? url()->current() : route('admin.users.create') }}">
                @unless(request('search'))<i class="fi fi-rs-plus-small"></i>@endunless
                {{ request('search') ? 'Tampilkan semua pengguna' : 'Tambah Pengguna' }}
            </a>
        </div>
    @endif
</div>
@endsection
