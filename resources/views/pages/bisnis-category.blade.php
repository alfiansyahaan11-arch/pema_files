@extends('layouts.app')

@section('title', $cat['label'] . ' - PT PEMA')
@section('meta_description', $cat['desc'] . ' — PT Pembangunan Aceh (PEMA).')

@section('content')
@include('partials.bisnis-style')
@php
    $bsWarna = ['pema' => ['#0A6AC9', '#eef4fc'], 'green' => ['#16a34a', '#ecfdf5'], 'amber' => ['#c99a3e', '#fdf6e7']];
    [$warna, $lembut] = $bsWarna[$cat['color']];
    $bidang = [
        'migas'        => ['Migas', 'fi fi-rs-gas-pump', 'pema'],
        'agroindustri' => ['Agroindustri', 'fi fi-rs-leaf', 'green'],
        'jasa'         => ['Jasa & Perdagangan', 'fi fi-rs-handshake', 'amber'],
    ];
    $sortAktif = request('sort_by', 'sort_order') . '-' . request('sort_dir', 'asc');
    $adaFilter = request('search') || request('sort_by');
    $ringkas = fn ($t, $m = 150) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $t)))), $m);
@endphp

<div style="--c: {{ $warna }}; --cs: {{ $lembut }}">
<!-- Page Header -->
<section class="bs-hero">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="bs-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <a href="{{ route('bisnis') }}">Bisnis</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <span class="bs-crumb__now">{{ $cat['label'] }}</span>
        </nav>
        <span class="bs-chip animate-fade-in-up"><i class="{{ $cat['icon'] }}"></i> Bidang Usaha</span>
        <h1 class="font-heading bs-title animate-fade-in-up delay-100"><span>{{ $cat['label'] }}</span></h1>
        <p class="bs-lead animate-fade-in-up delay-200">{{ $cat['desc'] }} — unit usaha dan program PT Pembangunan Aceh (PEMA).</p>
    </div>
</section>

<section class="bs-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Pindah bidang --}}
        <div class="bs-tabs">
            @foreach($bidang as $kode => [$label, $icon, $warnaKode])
                <a href="{{ route('bisnis.category', $kode) }}" class="bs-tab {{ $kode === $category ? 'is-active' : '' }}" style="--c: {{ $bsWarna[$warnaKode][0] }}">
                    <i class="{{ $icon }}"></i> {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Cari & urutkan --}}
        <form method="GET" action="{{ url()->current() }}" class="bs-toolbar">
            <div class="bs-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" placeholder="Cari unit usaha atau program..." value="{{ request('search') }}">
            </div>
            <div class="bs-select">
                <i class="fi fi-rs-sort-amount-down"></i>
                <select onchange="var p=this.value.split('-');this.form.sort_by.value=p[0];this.form.sort_dir.value=p[1];this.form.submit()">
                    <option value="sort_order-asc" {{ $sortAktif === 'sort_order-asc' ? 'selected' : '' }}>Urutan</option>
                    <option value="title-asc" {{ $sortAktif === 'title-asc' ? 'selected' : '' }}>Judul A–Z</option>
                    <option value="title-desc" {{ $sortAktif === 'title-desc' ? 'selected' : '' }}>Judul Z–A</option>
                    <option value="created_at-desc" {{ $sortAktif === 'created_at-desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="created_at-asc" {{ $sortAktif === 'created_at-asc' ? 'selected' : '' }}>Terlama</option>
                </select>
                <input type="hidden" name="sort_by" value="{{ request('sort_by', 'sort_order') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
            </div>
            <button type="submit" class="bs-btn"><i class="fi fi-rs-search"></i> <span>Cari</span></button>
            @if($adaFilter)
                <a href="{{ url()->current() }}" class="bs-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
            @endif
        </form>

        @if($items->count() > 0)
            <p class="bs-info">
                <b>{{ $items->total() }}</b> unit usaha &amp; program
                @if(request('search')) untuk "<b>{{ request('search') }}</b>"@endif
            </p>

            <div class="bs-grid">
                @foreach($items as $item)
                    @php
                        $gambar = $item->images ? (trim(explode(',', $item->images)[0]) ?: null) : null;
                        $gambar = $gambar ?: $item->image;
                        $jumlahFoto = $item->images ? count(array_filter(array_map('trim', explode(',', $item->images)))) : ($item->image ? 1 : 0);
                    @endphp
                    <a href="{{ route('bisnis.detail', ['category' => $category, 'business' => $item]) }}" class="bs-card" style="--i: {{ $loop->index }}">
                        <div class="bs-card__media">
                            @if($gambar)
                                <img src="{{ asset('storage/' . $gambar) }}" alt="{{ $item->title }}" loading="lazy">
                            @else
                                <div class="bs-card__noimg"><i class="{{ $cat['icon'] }}"></i></div>
                            @endif
                            <span class="bs-glass"><i class="{{ $cat['icon'] }}"></i> {{ $cat['label'] }}</span>
                            @if($jumlahFoto > 1)
                                <span class="bs-glass" style="left:auto;right:.7rem"><i class="fi fi-rs-picture"></i> {{ $jumlahFoto }}</span>
                            @endif
                        </div>
                        <div class="bs-card__body">
                            <h3 class="font-heading bs-card__title">{{ $item->title }}</h3>
                            <p class="bs-card__text">{{ $ringkas($item->subtitle ?: $item->description) }}</p>
                            @if(!empty($item->tags))
                                <div class="bs-card__tags">
                                    @foreach(array_slice((array) $item->tags, 0, 3) as $tag)
                                        <span class="bs-card__tag">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="bs-card__foot">
                                <span class="bs-card__read">Lihat Selengkapnya</span>
                                <span class="bs-card__arrow"><i class="fi fi-rs-arrow-up-right"></i></span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($items->hasPages())
                <div class="bs-pager">{{ $items->links() }}</div>
            @endif
        @else
            <div class="bs-empty">
                <div class="bs-empty__icon"><i class="{{ request('search') ? 'fi fi-rs-search' : $cat['icon'] }}"></i></div>
                @if(request('search'))
                    <h3 class="font-heading">Tidak ditemukan</h3>
                    <p>Tidak ada unit usaha yang cocok dengan "{{ request('search') }}".</p>
                    <a href="{{ url()->current() }}" class="bs-btn mt-5"><i class="fi fi-rs-refresh"></i> <span>Tampilkan Semua</span></a>
                @else
                    <h3 class="font-heading">Belum Ada Data</h3>
                    <p>Data bisnis {{ strtolower($cat['label']) }} akan segera tersedia.</p>
                    <a href="{{ route('bisnis') }}" class="bs-btn mt-5"><i class="fi fi-rs-arrow-left"></i> <span>Semua Bidang Bisnis</span></a>
                @endif
            </div>
        @endif
    </div>
</section>
</div>
@endsection
