@extends('layouts.app')

@section('title', 'Galeri - PT PEMA')
@section('meta_description', 'Galeri foto dan dokumentasi kegiatan PT Pembangunan Aceh (PEMA) — Menampilkan momen-momen penting perusahaan.')

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    <i class="fi fi-rs-camera flex"></i> Dokumentasi
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                Galeri <span class="gradient-gold">PEMA</span>
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Dokumentasi foto kegiatan, acara, dan momen-momen penting PT Pembangunan Aceh (PEMA).
            </p>
        </div>
    </div>
</section>

<section class="gl-wrap"
         x-data="galeriLightbox()"
         @keydown.escape.window="close()"
         @keydown.left.window="open && prev()"
         @keydown.right.window="open && next()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Pencarian --}}
        <form method="GET" action="{{ url()->current() }}" class="gl-toolbar">
            <label class="gl-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" placeholder="Cari album galeri..." value="{{ request('search') }}">
            </label>
            <button type="submit" class="gl-search__btn">Cari</button>
        </form>

        <div class="gl-info">
            <p>Menampilkan <strong>{{ $galleries->total() }}</strong> album dokumentasi
                @if(request('search')) untuk “<strong>{{ request('search') }}</strong>”@endif
            </p>
            @if(request('search'))
                <a href="{{ url()->current() }}" class="gl-info__reset"><i class="fi fi-rs-cross-small"></i> Hapus pencarian</a>
            @endif
        </div>

        @if($galleries->count() > 0)
            <div class="gl-grid">
                @foreach($galleries as $item)
                    @php
                        $imageList = array_values(array_filter(array_map('trim', explode(',', (string) $item->image))));
                        $urls = array_map(fn ($img) => asset('storage/' . $img), $imageList);
                        $photoCount = count($urls);
                    @endphp
                    <article class="gl-card" style="--d: {{ ($loop->index % 6) * 70 }}ms"
                             @click="show(@js($urls), @js($item->title ?? 'Galeri PEMA'))"
                             @keydown.enter="show(@js($urls), @js($item->title ?? 'Galeri PEMA'))"
                             tabindex="0" role="button" aria-label="Buka album {{ $item->title }}">
                        <div class="gl-media">
                            @if($photoCount)
                                <img src="{{ $urls[0] }}" alt="{{ $item->title ?? 'Foto Galeri' }}" loading="lazy"
                                     onerror="this.closest('.gl-media').classList.add('is-broken'); this.remove();">
                            @endif
                            <div class="gl-media__empty"><i class="fi fi-rs-picture"></i></div>

                            <span class="gl-chip"><i class="fi fi-rs-images"></i> {{ $photoCount }} foto</span>

                            @if($photoCount > 1)
                                <div class="gl-thumbs">
                                    @foreach(array_slice($urls, 1, 3) as $i => $u)
                                        <span class="gl-thumb">
                                            <img src="{{ $u }}" alt="" loading="lazy" onerror="this.remove()">
                                            @if($i === 2 && $photoCount > 4)<em>+{{ $photoCount - 4 }}</em>@endif
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="gl-overlay">
                                <span class="gl-overlay__btn"><i class="fi fi-rs-expand"></i> Lihat Album</span>
                            </div>
                        </div>

                        <div class="gl-body">
                            @if($item->title)
                                <h3 class="gl-title font-heading">{{ $item->title }}</h3>
                            @endif
                            @if($item->caption)
                                <p class="gl-caption">{{ $item->caption }}</p>
                            @endif
                            <div class="gl-foot">
                                <span><i class="fi fi-rs-calendar"></i> {{ $item->created_at?->translatedFormat('d M Y') }}</span>
                                <span class="gl-foot__go"><i class="fi fi-rs-arrow-up-right"></i></span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($galleries->hasPages())
                @php
                    $hal = $galleries->currentPage();
                    $akhir = $galleries->lastPage();
                    $nomor = collect(range(max(1, $hal - 2), min($akhir, $hal + 2)));
                @endphp
                <nav class="gl-pager" aria-label="Navigasi halaman galeri">
                    @if($galleries->onFirstPage())
                        <span class="gl-pg gl-pg--nav is-disabled"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></span>
                    @else
                        <a href="{{ $galleries->previousPageUrl() }}" class="gl-pg gl-pg--nav"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></a>
                    @endif
                    <div class="gl-pg__nums">
                        @if($nomor->first() > 1)
                            <a href="{{ $galleries->url(1) }}" class="gl-pg">1</a>
                            @if($nomor->first() > 2)<span class="gl-pg__dots">…</span>@endif
                        @endif
                        @foreach($nomor as $n)
                            @if($n === $hal)
                                <span class="gl-pg is-active" aria-current="page">{{ $n }}</span>
                            @else
                                <a href="{{ $galleries->url($n) }}" class="gl-pg">{{ $n }}</a>
                            @endif
                        @endforeach
                        @if($nomor->last() < $akhir)
                            @if($nomor->last() < $akhir - 1)<span class="gl-pg__dots">…</span>@endif
                            <a href="{{ $galleries->url($akhir) }}" class="gl-pg">{{ $akhir }}</a>
                        @endif
                    </div>
                    @if($galleries->hasMorePages())
                        <a href="{{ $galleries->nextPageUrl() }}" class="gl-pg gl-pg--nav"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></a>
                    @else
                        <span class="gl-pg gl-pg--nav is-disabled"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></span>
                    @endif
                </nav>
            @endif
        @else
            <div class="gl-empty">
                <span class="gl-empty__icon"><i class="fi fi-rs-picture"></i></span>
                <h3 class="font-heading">{{ request('search') ? 'Album tidak ditemukan' : 'Belum Ada Galeri' }}</h3>
                <p>{{ request('search') ? 'Tidak ditemukan galeri yang sesuai dengan pencarian Anda.' : 'Belum ada foto atau dokumentasi yang tersedia.' }}</p>
                @if(request('search'))
                    <a href="{{ url()->current() }}" class="gl-search__btn">Lihat semua galeri</a>
                @endif
            </div>
        @endif
    </div>

    {{-- Lightbox --}}
    <template x-teleport="body">
        <div x-show="open" x-cloak class="gl-lb" x-transition.opacity.duration.250ms
             @touchstart.passive="tx = $event.touches[0].clientX"
             @touchend.passive="swipe($event.changedTouches[0].clientX)">
            <div class="gl-lb__top">
                <div class="min-w-0">
                    <p class="gl-lb__label">Galeri PEMA</p>
                    <p class="gl-lb__title" x-text="title"></p>
                </div>
                <div class="gl-lb__tools">
                    <span class="gl-lb__count"><span x-text="index + 1"></span> / <span x-text="images.length"></span></span>
                    <a :href="images[index]" download class="gl-lb__btn" aria-label="Unduh foto"><i class="fi fi-rs-download"></i></a>
                    <button type="button" class="gl-lb__btn" @click="close()" aria-label="Tutup"><i class="fi fi-rs-cross-small"></i></button>
                </div>
            </div>

            <div class="gl-lb__stage" @click.self="close()">
                <button type="button" class="gl-lb__nav gl-lb__nav--prev" x-show="images.length > 1" @click="prev()" aria-label="Foto sebelumnya"><i class="fi fi-rs-angle-left"></i></button>
                <template x-for="(img, i) in images" :key="img + i">
                    <img x-show="i === index" :src="img" :alt="title + ' - foto ' + (i + 1)" class="gl-lb__img"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                </template>
                <button type="button" class="gl-lb__nav gl-lb__nav--next" x-show="images.length > 1" @click="next()" aria-label="Foto selanjutnya"><i class="fi fi-rs-angle-right"></i></button>
            </div>

            <div class="gl-lb__strip" x-show="images.length > 1" x-ref="strip">
                <template x-for="(img, i) in images" :key="'t' + i">
                    <button type="button" class="gl-lb__thumb" :class="i === index && 'is-active'" @click="index = i" :aria-label="'Ke foto ' + (i + 1)">
                        <img :src="img" alt="" loading="lazy">
                    </button>
                </template>
            </div>
        </div>
    </template>
</section>

@push('styles')
<style>
    .gl-wrap { background: #f6f8fb; padding: 2.5rem 0 5rem; }
    @media (min-width: 1024px) { .gl-wrap { padding: 3rem 0 6rem; } }

    /* Pencarian */
    .gl-toolbar { display: flex; gap: .6rem; padding: .55rem; background: #fff; border: 1px solid #e8edf3; border-radius: 1.1rem; box-shadow: 0 12px 30px -22px rgba(4,44,87,.35); }
    .gl-search { flex: 1; display: flex; align-items: center; gap: .65rem; padding: 0 .9rem; min-width: 0; }
    .gl-search i { display: flex; color: #94a3b8; font-size: 15px; }
    .gl-search input { flex: 1; min-width: 0; height: 44px; border: 0; outline: none; background: transparent; font-size: .92rem; color: #0f172a; }
    .gl-search input:focus { box-shadow: none; }
    .gl-search__btn { display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 1.4rem; border-radius: .8rem; background: #0A6AC9; color: #fff; font-size: .875rem; font-weight: 600; transition: background-color .2s, box-shadow .2s; }
    .gl-search__btn:hover { background: #0857a6; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }

    .gl-info { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; margin: 1.5rem 0 1.25rem; font-size: .88rem; color: #64748b; }
    .gl-info strong { color: #0f172a; }
    .gl-info__reset { display: inline-flex; align-items: center; gap: .3rem; color: #0A6AC9; font-weight: 600; }
    .gl-info__reset i { display: flex; }

    /* Grid kartu */
    .gl-grid { display: grid; gap: 1.5rem; }
    @media (min-width: 640px) { .gl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .gl-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.75rem; } }

    .gl-card { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.4rem; padding: .6rem; cursor: pointer; outline: none;
               box-shadow: 0 1px 2px rgba(16,24,40,.04);
               animation: glMuncul .6s cubic-bezier(.2,.7,.2,1) both; animation-delay: var(--d, 0ms);
               transition: transform .35s cubic-bezier(.2,.7,.2,1), box-shadow .35s, border-color .35s; }
    .gl-card:hover, .gl-card:focus-visible { transform: translateY(-6px); border-color: #dbe7f5; box-shadow: 0 26px 44px -26px rgba(4,44,87,.45); }
    @keyframes glMuncul { from { opacity: 0; translate: 0 18px; } to { opacity: 1; translate: 0 0; } }

    .gl-media { position: relative; aspect-ratio: 4 / 3; border-radius: 1rem; overflow: hidden; background: #e8eef6; isolation: isolate; }
    .gl-media > img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .7s cubic-bezier(.2,.7,.2,1); }
    .gl-card:hover .gl-media > img { transform: scale(1.06); }
    .gl-media__empty { position: absolute; inset: 0; z-index: -1; display: flex; align-items: center; justify-content: center; color: #b6c4d6; font-size: 2.5rem; }
    .gl-media__empty i { display: flex; }

    .gl-chip { position: absolute; top: .7rem; left: .7rem; z-index: 2; display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .7rem; border-radius: 9999px; background: rgba(4,28,56,.55); border: 1px solid rgba(255,255,255,.2); color: #fff; font-size: .72rem; font-weight: 600; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .gl-chip i { display: flex; font-size: 11px; color: #e8bf4a; }

    .gl-thumbs { position: absolute; right: .7rem; bottom: .7rem; z-index: 2; display: flex; gap: .35rem; }
    .gl-thumb { position: relative; width: 44px; height: 44px; border-radius: 10px; overflow: hidden; border: 2px solid rgba(255,255,255,.9); background: #cbd5e1; box-shadow: 0 6px 14px -6px rgba(0,0,0,.5); }
    .gl-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .gl-thumb em { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(4,28,56,.65); color: #fff; font-size: .75rem; font-style: normal; font-weight: 700; }

    .gl-overlay { position: absolute; inset: 0; z-index: 1; display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, rgba(4,28,56,.05), rgba(4,28,56,.55)); opacity: 0; transition: opacity .35s; }
    .gl-card:hover .gl-overlay { opacity: 1; }
    .gl-overlay__btn { display: inline-flex; align-items: center; gap: .45rem; padding: .6rem 1.1rem; border-radius: 9999px; background: #fff; color: #042c57; font-size: .82rem; font-weight: 700; translate: 0 10px; transition: translate .35s cubic-bezier(.2,.7,.2,1); box-shadow: 0 12px 24px -12px rgba(0,0,0,.6); }
    .gl-overlay__btn i { display: flex; font-size: 12px; color: #0A6AC9; }
    .gl-card:hover .gl-overlay__btn { translate: 0 0; }

    .gl-body { display: flex; flex-direction: column; flex: 1; padding: 1rem .65rem .45rem; }
    .gl-title { font-size: 1.02rem; font-weight: 700; line-height: 1.4; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
    .gl-card:hover .gl-title { color: #0A6AC9; }
    .gl-caption { margin-top: .4rem; font-size: .85rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .gl-foot { display: flex; align-items: center; justify-content: space-between; margin-top: auto; padding-top: .9rem; font-size: .76rem; color: #94a3b8; }
    .gl-foot > span:first-child { display: inline-flex; align-items: center; gap: .35rem; }
    .gl-foot i { display: flex; font-size: 11px; }
    .gl-foot__go { width: 34px; height: 34px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: #eef4fc; color: #0A6AC9; transition: background-color .25s, color .25s, transform .35s; }
    .gl-card:hover .gl-foot__go { background: #0A6AC9; color: #fff; transform: rotate(45deg); }

    /* Halaman */
    .gl-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .75rem; margin-top: 3rem; }
    .gl-pg__nums { display: flex; align-items: center; gap: .35rem; }
    .gl-pg { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-width: 42px; height: 42px; padding: 0 .75rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .875rem; font-weight: 600; transition: background-color .15s, color .15s, border-color .15s, box-shadow .15s; }
    .gl-pg i { display: flex; font-size: 12px; }
    a.gl-pg:hover { border-color: #0A6AC9; color: #0A6AC9; box-shadow: 0 8px 18px -12px rgba(10,106,201,.6); }
    .gl-pg.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 10px 20px -10px rgba(10,106,201,.7); }
    .gl-pg.is-disabled { opacity: .45; cursor: not-allowed; }
    .gl-pg--nav { padding: 0 1rem; }
    .gl-pg__dots { color: #94a3b8; padding: 0 .25rem; }
    @media (max-width: 640px) { .gl-pg--nav span { display: none; } }

    /* Kosong */
    .gl-empty { text-align: center; padding: 4rem 1rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.5rem; }
    .gl-empty__icon { width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 1.25rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .gl-empty__icon i { display: flex; }
    .gl-empty h3 { font-size: 1.2rem; font-weight: 700; color: #0f172a; }
    .gl-empty p { margin: .4rem auto 1.25rem; max-width: 28rem; font-size: .9rem; color: #64748b; }

    /* Lightbox */
    .gl-lb { position: fixed; inset: 0; z-index: 90; display: flex; flex-direction: column; background: rgba(3,14,28,.94); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
    .gl-lb__top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.25rem; }
    .gl-lb__label { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #e8bf4a; }
    .gl-lb__title { font-size: .95rem; font-weight: 600; color: #fff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .gl-lb__tools { display: flex; align-items: center; gap: .5rem; flex-shrink: 0; }
    .gl-lb__count { padding: .35rem .75rem; border-radius: 9999px; background: rgba(255,255,255,.08); color: rgba(255,255,255,.75); font-size: .78rem; font-weight: 600; }
    .gl-lb__btn { width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,.1); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .gl-lb__btn:hover { background: rgba(255,255,255,.22); }
    .gl-lb__btn i { display: flex; }
    .gl-lb__stage { position: relative; flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 4.5rem; }
    @media (max-width: 640px) { .gl-lb__stage { padding: 0 .75rem; } }
    .gl-lb__img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: .9rem; box-shadow: 0 30px 60px -20px rgba(0,0,0,.8); }
    .gl-lb__nav { position: absolute; top: 50%; transform: translateY(-50%); z-index: 2; width: 50px; height: 50px; border-radius: 9999px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.15); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: background-color .2s, color .2s; }
    .gl-lb__nav:hover { background: #fff; color: #042c57; }
    .gl-lb__nav i { display: flex; }
    .gl-lb__nav--prev { left: 1rem; }
    .gl-lb__nav--next { right: 1rem; }
    @media (max-width: 640px) { .gl-lb__nav { width: 40px; height: 40px; } .gl-lb__nav--prev { left: .5rem; } .gl-lb__nav--next { right: .5rem; } }
    .gl-lb__strip { display: flex; gap: .5rem; padding: 1rem 1.25rem 1.25rem; overflow-x: auto; justify-content: safe center; }
    .gl-lb__thumb { flex-shrink: 0; width: 72px; height: 52px; border-radius: 10px; overflow: hidden; border: 2px solid transparent; opacity: .45; transition: opacity .2s, border-color .2s; }
    .gl-lb__thumb img { width: 100%; height: 100%; object-fit: cover; }
    .gl-lb__thumb:hover { opacity: .85; }
    .gl-lb__thumb.is-active { opacity: 1; border-color: #e8bf4a; }
</style>
@endpush

@push('scripts')
<script>
    function galeriLightbox() {
        return {
            open: false, images: [], title: '', index: 0, tx: null,
            show(images, title) {
                if (!images.length) return;
                this.images = images; this.title = title; this.index = 0; this.open = true;
                document.documentElement.style.overflow = 'hidden';
            },
            close() { this.open = false; document.documentElement.style.overflow = ''; },
            next() { this.index = (this.index + 1) % this.images.length; this.scrollThumb(); },
            prev() { this.index = (this.index - 1 + this.images.length) % this.images.length; this.scrollThumb(); },
            swipe(x) {
                if (this.tx === null) return;
                const d = x - this.tx; this.tx = null;
                if (Math.abs(d) > 50) d < 0 ? this.next() : this.prev();
            },
            scrollThumb() {
                this.$nextTick(() => {
                    const el = this.$refs.strip?.querySelector('.is-active');
                    el?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                });
            },
        }
    }
</script>
@endpush
@endsection
