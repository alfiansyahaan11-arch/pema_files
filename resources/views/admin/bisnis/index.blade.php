@extends('admin.layouts.master')

@section('title', 'Bidang Bisnis')
@section('page_title', 'Bidang Bisnis')

@push('styles')
<style>
    .bz-summary { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem 2rem; padding: 1rem 1.25rem; background: #fff; border: 1px solid #f1f5f9; border-radius: 1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bz-summary__item { display: flex; align-items: center; gap: .65rem; }
    .bz-summary__icon { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .bz-summary__icon i { display: flex; }
    .bz-summary__num { font-size: 1.2rem; font-weight: 700; color: #0f172a; line-height: 1.1; }
    .bz-summary__label { font-size: .72rem; color: #64748b; }
    .bz-summary__sep { width: 1px; height: 34px; background: #f1f5f9; }

    .bz-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); }
    .bz-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: box-shadow .2s, transform .2s; }
    .bz-card:hover { box-shadow: 0 18px 34px -18px rgba(15,23,42,.28); transform: translateY(-2px); }
    .bz-card__top { position: relative; padding: 1.25rem 1.25rem 1rem; color: #fff; }
    .bz-card__top::after { content: ''; position: absolute; right: -30px; top: -30px; width: 130px; height: 130px; border-radius: 9999px; background: rgba(255,255,255,.12); }
    .bz-card__icon { position: relative; z-index: 1; width: 46px; height: 46px; border-radius: 14px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: .85rem; }
    .bz-card__icon i { display: flex; }
    .bz-card__title { position: relative; z-index: 1; font-size: 1.1rem; font-weight: 700; line-height: 1.25; }
    .bz-card__desc { position: relative; z-index: 1; font-size: .8rem; opacity: .85; margin-top: .15rem; }
    .bz-card__count { position: absolute; z-index: 1; right: 1.25rem; top: 1.25rem; padding: .25rem .65rem; border-radius: 9999px; background: rgba(255,255,255,.22); font-size: .72rem; font-weight: 700; }

    .bz-card__body { padding: .9rem 1.25rem; flex: 1; }
    .bz-item { display: flex; align-items: center; gap: .7rem; padding: .45rem 0; }
    .bz-item + .bz-item { border-top: 1px dashed #f1f5f9; }
    .bz-item__thumb { position: relative; width: 38px; height: 38px; border-radius: 10px; overflow: hidden; background: #f1f5f9; flex-shrink: 0; display: flex; align-items: center; justify-content: center; color: #cbd5e1; }
    .bz-item__thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .bz-item__title { font-size: .825rem; font-weight: 500; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bz-item__title:hover { color: #0A6AC9; }
    .bz-more { font-size: .75rem; color: #94a3b8; padding-top: .4rem; }
    .bz-empty { text-align: center; padding: 1.25rem .5rem; font-size: .8rem; color: #94a3b8; }

    .bz-card__foot { display: flex; gap: .5rem; padding: .85rem 1.25rem 1.1rem; border-top: 1px solid #f8fafc; }
    .bz-btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; padding: .55rem .85rem; border-radius: 10px; font-size: .8rem; font-weight: 600; transition: background-color .12s, color .12s, gap .15s; }
    .bz-btn--main { flex: 1; color: #fff; }
    .bz-btn--main:hover { gap: .65rem; filter: brightness(1.05); }
    .bz-btn--ghost { background: #f1f5f9; color: #475569; }
    .bz-btn--ghost:hover { background: #e2e8f0; color: #0f172a; }
</style>
@endpush

@section('content')
@php
    $categories = [
        'migas' => [
            'label' => 'Migas', 'desc' => 'Minyak & Gas Bumi', 'icon' => 'fi fi-rs-gas-pump',
            'grad' => 'linear-gradient(135deg, #0A6AC9, #0858a8)', 'solid' => '#0A6AC9',
        ],
        'agroindustri' => [
            'label' => 'Agroindustri', 'desc' => 'Perkebunan & Perikanan', 'icon' => 'fi fi-rs-leaf',
            'grad' => 'linear-gradient(135deg, #16a34a, #15803d)', 'solid' => '#16a34a',
        ],
        'jasa' => [
            'label' => 'Jasa & Perdagangan', 'desc' => 'Jasa & Perdagangan', 'icon' => 'fi fi-rs-handshake',
            'grad' => 'linear-gradient(135deg, #e08a1e, #c26d0c)', 'solid' => '#d97706',
        ],
    ];
    $total = collect($businesses)->flatten(1)->count();
    $thumb = function ($b) {
        $first = trim(explode(',', (string) ($b->images ?: $b->image))[0] ?? '');
        return $first !== '' ? \App\Helpers\ThumbHelper::url($first, 160) : null;
    };
@endphp

<div class="space-y-5">
    {{-- Judul & tombol tambah --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">Bidang Bisnis</h2>
            <p class="text-sm text-gray-500">Kelola bidang bisnis PT PEMA per kategori. Bidang bisnis tampil di halaman Bisnis website.</p>
        </div>
        @can('create business')
        <a href="{{ route('admin.bisnis.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
            <i class="fi fi-rs-plus text-sm"></i>
            Tambah Bisnis
        </a>
        @endcan
    </div>

    {{-- Ringkasan --}}
    <div class="bz-summary">
        <div class="bz-summary__item">
            <span class="bz-summary__icon" style="background:#f1f5f9;color:#475569"><i class="fi fi-rs-briefcase"></i></span>
            <div><div class="bz-summary__num">{{ $total }}</div><div class="bz-summary__label">Total bidang bisnis</div></div>
        </div>
        @foreach($categories as $key => $cat)
            <span class="bz-summary__sep hidden sm:block"></span>
            <div class="bz-summary__item">
                <span class="bz-summary__icon" style="background:{{ $cat['solid'] }}1a;color:{{ $cat['solid'] }}"><i class="{{ $cat['icon'] }}"></i></span>
                <div><div class="bz-summary__num">{{ isset($businesses[$key]) ? $businesses[$key]->count() : 0 }}</div><div class="bz-summary__label">{{ $cat['label'] }}</div></div>
            </div>
        @endforeach
    </div>

    {{-- Kartu kategori --}}
    <div class="bz-grid">
        @foreach($categories as $key => $cat)
            @php $items = $businesses[$key] ?? collect(); @endphp
            <div class="bz-card">
                <div class="bz-card__top" style="background:{{ $cat['grad'] }}">
                    <span class="bz-card__count">{{ $items->count() }} bisnis</span>
                    <div class="bz-card__icon"><i class="{{ $cat['icon'] }}"></i></div>
                    <h3 class="font-heading bz-card__title">{{ $cat['label'] }}</h3>
                    <p class="bz-card__desc">{{ $cat['desc'] }}</p>
                </div>

                <div class="bz-card__body">
                    @forelse($items->take(4) as $b)
                        <div class="bz-item">
                            <span class="bz-item__thumb">
                                @if($src = $thumb($b))
                                    <img src="{{ $src }}" alt="" loading="lazy" onerror="this.remove()">
                                @endif
                                <i class="fi fi-rs-picture" style="font-size:14px;display:flex"></i>
                            </span>
                            <a href="{{ route('admin.bisnis.edit', $b) }}" class="bz-item__title" title="Edit: {{ $b->title }}">{{ $b->title }}</a>
                        </div>
                    @empty
                        <div class="bz-empty">
                            <i class="fi fi-rs-box-open" style="font-size:22px;display:block;margin-bottom:.35rem"></i>
                            Belum ada bidang bisnis di kategori ini.
                        </div>
                    @endforelse
                    @if($items->count() > 4)
                        <p class="bz-more">+ {{ $items->count() - 4 }} bisnis lainnya</p>
                    @endif
                </div>

                <div class="bz-card__foot">
                    <a href="{{ route('admin.bisnis.index', ['category' => $key]) }}" class="bz-btn bz-btn--main" style="background:{{ $cat['solid'] }}">
                        Kelola {{ $cat['label'] }} <i class="fi fi-rs-arrow-right" style="display:flex;font-size:12px"></i>
                    </a>
                    @can('create business')
                    <a href="{{ route('admin.bisnis.create', ['category' => $key]) }}" class="bz-btn bz-btn--ghost" title="Tambah bisnis {{ $cat['label'] }}">
                        <i class="fi fi-rs-plus" style="display:flex;font-size:12px"></i> Tambah
                    </a>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
