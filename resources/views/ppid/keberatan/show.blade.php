@extends('admin.layouts.master')

@section('title', 'Detail Keberatan')
@section('page_title', 'Detail Keberatan')

@php
    $hex = ['success' => '#16a34a', 'warning' => '#d97706', 'error' => '#dc2626', 'brand' => '#0A6AC9', 'gray' => '#9ca3af'];
    $current = old('status', $item->status);
    $note = old($noteField, '');
    $noteMax = $noteMax ?? 255;
    $initials = collect(preg_split('/\s+/', trim($item->nama)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $isFinal = in_array($item->status, ['selesai', 'ditolak'], true);

    // Sisa waktu menuju batas tanggapan
    $sisaHari = (int) now()->startOfDay()->diffInDays($item->batas_waktu->copy()->startOfDay(), false);
    $totalHari = max(1, (int) $item->created_at->copy()->startOfDay()->diffInDays($item->batas_waktu->copy()->startOfDay()));
    $progres = $isFinal ? 100 : min(100, max(0, round(($totalHari - $sisaHari) / $totalHari * 100)));
    if ($isFinal) {
        $tenggat = ['tone' => 'ok', 'text' => 'Sudah ditanggapi'];
    } elseif ($sisaHari < 0) {
        $tenggat = ['tone' => 'bad', 'text' => 'Terlambat ' . abs($sisaHari) . ' hari'];
    } elseif ($sisaHari === 0) {
        $tenggat = ['tone' => 'warn', 'text' => 'Batas hari ini'];
    } else {
        $tenggat = ['tone' => $sisaHari <= 5 ? 'warn' : 'info', 'text' => 'Sisa ' . $sisaHari . ' hari'];
    }

    $info = [
        ['fi-rs-comment-alt', 'Alasan keberatan', $item->alasan_pengajuan_keberatan],
        ['fi-rs-bullseye-arrow', 'Tujuan penggunaan informasi', $item->tujuan_penggunaan_informasi],
    ];
    $kontak = [
        ['fi-rs-envelope', 'Email', $item->email],
        ['fi-rs-phone-call', 'Telepon', $item->telepon],
    ];
    $kuasa = [
        ['fi-rs-user', 'Nama', $item->nama_kuasa_hukum],
        ['fi-rs-phone-call', 'Telepon', $item->telepon_kuasa_hukum],
        ['fi-rs-marker', 'Alamat', $item->alamat_kuasa_hukum],
    ];
    $adaKuasa = filled($item->nama_kuasa_hukum) || filled($item->alamat_kuasa_hukum) || filled($item->telepon_kuasa_hukum);
@endphp

@section('content')
<div class="pd">

    <a href="{{ route('ppid.keberatan.index') }}" class="pd-back"><i class="fi fi-rs-arrow-small-left"></i> Kembali ke daftar keberatan</a>

    @if (session('success'))
        <div class="pd-flash is-ok" role="status"><i class="fi fi-rs-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="pd-flash is-bad" role="alert"><i class="fi fi-rs-exclamation"></i>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- ================= HERO ================= --}}
    <section class="pd-hero">
        <div class="pd-hero__top">
            <div class="pd-hero__who">
                <span class="pd-avatar">{{ $initials ?: '?' }}</span>
                <div class="pd-hero__txt">
                    <span class="pd-hero__no"><i class="fi fi-rs-scale"></i> Keberatan atas {{ $item->no_permohonan }}</span>
                    <h1>{{ $item->nama }}</h1>
                    <p class="pd-hero__meta"><i class="fi fi-rs-calendar"></i> Masuk {{ $item->created_at->translatedFormat('d F Y, H:i') }} · {{ $item->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <div class="pd-hero__badges">
                <span class="pd-st" style="--st: {{ $hex[$item->status_color] ?? '#9ca3af' }}"><i></i>{{ $item->status_label }}</span>
            </div>
        </div>

        <div class="pd-deadline is-{{ $tenggat['tone'] }}">
            <div class="pd-deadline__info">
                <span><i class="fi fi-rs-hourglass-end"></i> Batas tanggapan <b>{{ $item->batas_waktu->translatedFormat('d F Y') }}</b> (30 hari kerja)</span>
                <b class="pd-deadline__tag">{{ $tenggat['text'] }}</b>
            </div>
            <span class="pd-deadline__bar"><span style="width: {{ $progres }}%"></span></span>
        </div>
    </section>

    <div class="pd-grid">
        {{-- ================= KOLOM KIRI ================= --}}
        <div class="pd-col">
            {{-- Permohonan terkait --}}
            @if ($item->permohonan)
                <a href="{{ route('ppid.pemohon.show', $item->permohonan->id) }}" class="pd-rel" style="--st: {{ $hex[$item->permohonan->status_color] ?? '#9ca3af' }}">
                    <span class="pd-rel__ic"><i class="fi fi-rs-document-signed"></i></span>
                    <span class="pd-rel__txt">
                        <small>Permohonan terkait</small>
                        <b>{{ $item->no_permohonan }}</b>
                    </span>
                    <span class="pd-rel__st"><i></i>{{ $item->permohonan->status_label }}</span>
                    <i class="fi fi-rs-arrow-small-right pd-rel__go"></i>
                </a>
            @else
                <div class="pd-rel is-static">
                    <span class="pd-rel__ic"><i class="fi fi-rs-document-signed"></i></span>
                    <span class="pd-rel__txt"><small>Permohonan terkait</small><b>{{ $item->no_permohonan }}</b></span>
                </div>
            @endif

            <section class="pd-panel">
                <div class="pd-panel__head">
                    <span class="pd-ic pd-ic--purple"><i class="fi fi-rs-scale"></i></span>
                    <h2>Isi Keberatan</h2>
                </div>
                <div class="pd-panel__body">
                    @foreach ($info as [$ic, $label, $val])
                        <div class="pd-block">
                            <small><i class="fi {{ $ic }}"></i> {{ $label }}</small>
                            <p class="{{ filled($val) ? '' : 'is-empty' }}">{{ filled($val) ? $val : 'Tidak diisi' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="pd-panel">
                <div class="pd-panel__head">
                    <span class="pd-ic pd-ic--gold"><i class="fi fi-rs-user"></i></span>
                    <h2>Kontak Pengaju</h2>
                    @if ($item->user)
                        <a href="{{ route('ppid.pengguna.show', $item->user->id) }}" class="pd-link">Lihat profil <i class="fi fi-rs-arrow-small-right"></i></a>
                    @endif
                </div>
                <ul class="pd-info pd-info--even">
                    @foreach ($kontak as [$ic, $label, $val])
                        <li>
                            <span class="pd-info__ic"><i class="fi {{ $ic }}"></i></span>
                            <div><small>{{ $label }}</small><b class="{{ filled($val) ? '' : 'is-empty' }}">{{ filled($val) ? $val : 'Belum diisi' }}</b></div>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="pd-panel">
                <div class="pd-panel__head">
                    <span class="pd-ic pd-ic--blue"><i class="fi fi-rs-briefcase"></i></span>
                    <h2>Kuasa Hukum</h2>
                    @unless ($adaKuasa)<span class="pd-count">Tidak ada</span>@endunless
                </div>
                @if ($adaKuasa)
                    <ul class="pd-info">
                        @foreach ($kuasa as [$ic, $label, $val])
                            <li>
                                <span class="pd-info__ic"><i class="fi {{ $ic }}"></i></span>
                                <div><small>{{ $label }}</small><b class="{{ filled($val) ? '' : 'is-empty' }}">{{ filled($val) ? $val : 'Belum diisi' }}</b></div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="pd-empty"><i class="fi fi-rs-briefcase"></i><p>Pengaju tidak menggunakan kuasa hukum.</p></div>
                @endif
            </section>
        </div>

        {{-- ================= KOLOM KANAN ================= --}}
        <aside class="pd-col">
            <section class="pd-panel">
                <div class="pd-panel__head">
                    <span class="pd-ic pd-ic--navy"><i class="fi fi-rs-edit"></i></span>
                    <h2>Tanggapan Atasan PPID</h2>
                </div>
                <form method="POST" action="{{ route("ppid.{$routeName}.update", $item->id) }}" class="pd-panel__body pd-form"
                      x-data="{ status: @js($current), original: @js($item->status), note: @js((string) $note), saving: false }"
                      @submit="saving = true">
                    @csrf
                    @method('PUT')

                    <fieldset>
                        <legend class="pd-label">Ubah status</legend>
                        <div class="pd-opts">
                            @foreach ($statuses as $key => $def)
                                <label class="pd-opt" style="--st: {{ $hex[$def['color']] ?? '#9ca3af' }}">
                                    <input type="radio" name="status" value="{{ $key }}" x-model="status" @checked($current === $key)>
                                    <span><i></i>{{ $def['label'] }}<em x-show="original === '{{ $key }}'">saat ini</em></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <div class="pd-label pd-label--row">
                            <label for="{{ $noteField }}">Keterangan untuk pengaju</label>
                            <span :class="note.length > {{ $noteMax - 20 }} && 'is-warn'" x-text="note.length + ' / {{ $noteMax }}'"></span>
                        </div>
                        <textarea id="{{ $noteField }}" name="{{ $noteField }}" rows="3" maxlength="{{ $noteMax }}" x-model="note"
                                  class="pd-textarea" placeholder="Keputusan atasan PPID atas keberatan ini.">{{ $note }}</textarea>
                    </div>

                    <p x-show="status !== original" x-cloak class="pd-warn"><i class="fi fi-rs-info"></i> Status akan diubah. Klik Simpan untuk menerapkan.</p>

                    <button type="submit" :disabled="saving" class="pd-save">
                        <i class="fi fi-rs-disk" x-show="!saving"></i>
                        <span class="pd-spin" x-show="saving" x-cloak></span>
                        <span x-text="saving ? 'Menyimpan…' : 'Simpan tanggapan'">Simpan tanggapan</span>
                    </button>
                    <p class="pd-hint"><i class="fi fi-rs-eye"></i> Setiap simpan menambah riwayat status dan langsung terlihat oleh pengaju di portal PPID.</p>
                </form>
            </section>

            <section class="pd-panel">
                <div class="pd-panel__head">
                    <span class="pd-ic pd-ic--green"><i class="fi fi-rs-time-past"></i></span>
                    <h2>Riwayat Status</h2>
                    @if ($item->statuses->isNotEmpty())<span class="pd-count">{{ $item->statuses->count() }}</span>@endif
                </div>
                <div class="pd-panel__body">
                    @if ($item->statuses->isEmpty())
                        <div class="pd-empty"><i class="fi fi-rs-time-past"></i><p>Belum ada riwayat status.</p></div>
                    @else
                        <ol class="pd-tl">
                            @foreach ($item->statuses as $s)
                                <li style="--st: {{ $hex[$s->color] ?? '#9ca3af' }}">
                                    <span class="pd-tl__dot" aria-hidden="true"></span>
                                    <div class="pd-tl__top">
                                        @include('ppid.partials.status-badge', ['label' => $s->label, 'color' => $s->color])
                                        <small>{{ $s->created_at?->translatedFormat('d M Y, H:i') }}</small>
                                    </div>
                                    @if ($s->info)<p>{{ $s->info }}</p>@endif
                                    <small class="pd-tl__by"><i class="fi fi-rs-user"></i> {{ $s->status_by }}</small>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('styles')
<style>
.pd { padding: 1.5rem; display: grid; gap: 1.1rem; }
@media (max-width: 640px) { .pd { padding: 1rem; } }
.pd i.fi { display: inline-flex; line-height: 1; }
.pd-back { justify-self: start; display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .7rem .35rem .45rem; border-radius: 9999px; font-size: .8rem; font-weight: 600; color: #64748b; transition: background-color .2s, color .2s; }
.pd-back:hover { background: #fff; color: #042c57; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
.pd-back i { font-size: 15px; }
.pd-flash { display: flex; gap: .55rem; align-items: flex-start; padding: .75rem 1rem; border-radius: .9rem; font-size: .82rem; }
.pd-flash.is-ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
.pd-flash.is-bad { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
.pd-flash i { margin-top: .15rem; }

/* Hero */
.pd-hero { position: relative; isolation: isolate; overflow: hidden; padding: 1.4rem 1.6rem 1.25rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 24px 48px -30px rgba(4,44,87,.7); }
.pd-hero::before { content: ''; position: absolute; z-index: -1; width: 24rem; aspect-ratio: 1; right: -6rem; top: -6rem; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
.pd-hero::after { content: ''; position: absolute; z-index: -1; width: 20rem; height: 20rem; left: -8rem; top: -10rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(90px); }
.pd-hero__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
.pd-hero__who { display: flex; align-items: center; gap: 1rem; min-width: 0; }
.pd-avatar { width: 58px; height: 58px; flex-shrink: 0; border-radius: 17px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.2rem; font-weight: 800; box-shadow: 0 14px 28px -14px rgba(232,191,74,.9); }
.pd-hero__txt { min-width: 0; }
.pd-hero__no { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .6rem; border-radius: 9999px; background: rgba(232,191,74,.15); border: 1px solid rgba(232,191,74,.35); color: #f3d27a; font-size: .7rem; font-weight: 700; letter-spacing: .02em; }
.pd-hero__no i { font-size: 10px; }
.pd-hero__txt h1 { margin-top: .35rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
.pd-hero__meta { display: flex; align-items: center; gap: .35rem; margin-top: .2rem; font-size: .76rem; color: rgba(255,255,255,.62); }
.pd-hero__meta i { font-size: 11px; }
.pd-hero__badges { display: flex; flex-wrap: wrap; gap: .4rem; }
.pd-st { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .8rem; border-radius: 9999px; background: #fff; color: #0f172a; font-size: .76rem; font-weight: 700; }
.pd-st > i:not(.fi) { width: 8px; height: 8px; border-radius: 9999px; background: var(--st); box-shadow: 0 0 0 3px color-mix(in srgb, var(--st) 25%, transparent); }
.pd-st.is-late { background: #dc2626; color: #fff; }
.pd-st.is-late i { font-size: 11px; }
.pd-deadline { margin-top: 1.1rem; padding: .75rem .9rem; border-radius: .95rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); }
.pd-deadline__info { display: flex; align-items: center; justify-content: space-between; gap: .5rem; flex-wrap: wrap; font-size: .78rem; color: rgba(255,255,255,.75); }
.pd-deadline__info > span { display: inline-flex; align-items: center; gap: .4rem; }
.pd-deadline__info b { color: #fff; }
.pd-deadline__tag { padding: .15rem .6rem; border-radius: 9999px; font-size: .72rem; background: rgba(255,255,255,.14); }
.pd-deadline__bar { display: block; height: 5px; margin-top: .55rem; border-radius: 9999px; background: rgba(255,255,255,.12); overflow: hidden; }
.pd-deadline__bar span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #60a5fa, #e8bf4a); }
.pd-deadline.is-ok .pd-deadline__tag { background: rgba(34,197,94,.25); color: #bbf7d0; }
.pd-deadline.is-ok .pd-deadline__bar span { background: #22c55e; }
.pd-deadline.is-warn .pd-deadline__tag { background: rgba(245,158,11,.25); color: #fde68a; }
.pd-deadline.is-warn .pd-deadline__bar span { background: linear-gradient(90deg, #e8bf4a, #f59e0b); }
.pd-deadline.is-bad .pd-deadline__tag { background: #dc2626; color: #fff; }
.pd-deadline.is-bad .pd-deadline__bar span { background: linear-gradient(90deg, #f87171, #dc2626); }
@media (max-width: 640px) { .pd-hero { padding: 1.2rem; } .pd-avatar { width: 48px; height: 48px; font-size: 1rem; } .pd-hero__txt h1 { font-size: 1.15rem; } }

/* Layout */
.pd-grid { display: grid; gap: 1.1rem; grid-template-columns: minmax(0, 1fr) minmax(0, 23rem); align-items: start; }
@media (max-width: 1199px) { .pd-grid { grid-template-columns: minmax(0, 1fr); } }
.pd-col { display: grid; gap: 1.1rem; min-width: 0; }
.pd-panel { min-width: 0; background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); overflow: hidden; }
.pd-panel__head { display: flex; align-items: center; gap: .65rem; padding: .85rem 1.1rem; border-bottom: 1px solid #f1f3f6; }
.pd-panel__head h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .9rem; font-weight: 600; color: #0f172a; }
.pd-panel__body { padding: 1rem 1.1rem; }
.pd-ic { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 13px; }
.pd-ic--blue { background: #eff6ff; color: #2563eb; } .pd-ic--gold { background: #fdf8ec; color: #b7861e; } .pd-ic--green { background: #f0fdf4; color: #16a34a; }
.pd-ic--purple { background: #f5f3ff; color: #7c3aed; } .pd-ic--navy { background: #042c57; color: #e8bf4a; }
.pd-link { margin-left: auto; display: inline-flex; align-items: center; gap: .2rem; font-size: .76rem; font-weight: 600; color: #0A6AC9; }
.pd-link:hover { color: #042c57; }
.pd-count { margin-left: auto; padding: .1rem .5rem; border-radius: 9999px; background: #f1f5f9; color: #64748b; font-size: .72rem; font-weight: 700; }

/* Informasi */
.pd-block + .pd-block { margin-top: .85rem; }
.pd-block small, .pd-chips__i small { display: flex; align-items: center; gap: .35rem; font-size: .7rem; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: #94a3b8; }
.pd-block small i, .pd-chips__i small i { font-size: 11px; color: #0A6AC9; }
.pd-block p { margin-top: .35rem; padding: .7rem .85rem; border-radius: .8rem; background: #f8fafc; border: 1px solid #f1f3f6; font-size: .86rem; line-height: 1.6; color: #0f172a; white-space: pre-line; word-break: break-word; }
.pd-block p.is-empty { color: #cbd5e1; font-style: italic; }
.pd-chips { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed #e5e7eb; }
@media (max-width: 767px) { .pd-chips { grid-template-columns: minmax(0, 1fr); } }
.pd-chips__i > div { display: flex; flex-wrap: wrap; gap: .3rem; margin-top: .4rem; }
.pd-chip { padding: .2rem .6rem; border-radius: 7px; background: #eff6ff; color: #1d4ed8; font-size: .76rem; font-weight: 600; }
.pd-chip.is-empty { background: #f8fafc; color: #cbd5e1; }

/* Data pemohon */
.pd-info { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
@media (max-width: 640px) { .pd-info { grid-template-columns: minmax(0, 1fr); } }
.pd-info li { display: flex; align-items: center; gap: .7rem; padding: .7rem 1.1rem; border-bottom: 1px solid #f5f6f8; }
.pd-info li:last-child { grid-column: 1 / -1; border-bottom: 0; }
.pd-info__ic { width: 32px; height: 32px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #64748b; font-size: 12px; }
.pd-info li > div { min-width: 0; }
.pd-info small { display: block; font-size: .7rem; color: #94a3b8; }
.pd-info b { display: block; font-size: .83rem; font-weight: 600; color: #0f172a; word-break: break-word; }
.pd-info b.is-empty { color: #cbd5e1; font-weight: 500; font-style: italic; }

/* Keberatan */
.pd-kbr { display: grid; gap: .4rem; }
.pd-kbr__i { display: flex; align-items: center; gap: .7rem; padding: .55rem .65rem; border-radius: .8rem; border: 1px solid #f1f3f6; transition: background-color .2s, border-color .2s; }
.pd-kbr__i:hover { background: #faf5ff; border-color: #e9d5ff; }
.pd-kbr__t { flex: 1; font-size: .82rem; font-weight: 600; color: #0f172a; }
.pd-kbr__go { color: #94a3b8; }

/* Form proses */
.pd-form { display: grid; gap: 1rem; }
.pd-label { display: block; margin-bottom: .5rem; font-size: .76rem; font-weight: 600; color: #334155; }
.pd-label--row { display: flex; justify-content: space-between; align-items: center; }
.pd-label--row span { font-size: .7rem; font-weight: 500; color: #94a3b8; font-variant-numeric: tabular-nums; }
.pd-label--row span.is-warn { color: #d97706; }
.pd-opts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .45rem; }
.pd-opt { position: relative; cursor: pointer; }
.pd-opt input { position: absolute; opacity: 0; pointer-events: none; }
.pd-opt > span { display: flex; align-items: center; gap: .5rem; height: 42px; padding: 0 .75rem; border-radius: 11px; border: 1.5px solid #e2e8f0; background: #fff; font-size: .8rem; font-weight: 600; color: #475569; transition: border-color .2s, background-color .2s, color .2s, box-shadow .2s; }
.pd-opt > span i { width: 9px; height: 9px; flex-shrink: 0; border-radius: 9999px; background: var(--st); }
.pd-opt > span em { margin-left: auto; padding: .05rem .35rem; border-radius: 5px; background: #f1f5f9; color: #94a3b8; font-size: .6rem; font-style: normal; font-weight: 600; }
.pd-opt:hover > span { border-color: #cbd5e1; }
.pd-opt input:checked + span { border-color: var(--st); background: color-mix(in srgb, var(--st) 8%, #fff); color: #0f172a; box-shadow: 0 6px 14px -10px var(--st); }
.pd-opt input:focus-visible + span { outline: 3px solid #93c5fd; outline-offset: 2px; }
.pd-textarea { width: 100%; min-height: 90px; padding: .7rem .85rem; border-radius: 11px; border: 1.5px solid #e2e8f0; background: #fff; font-size: .82rem; line-height: 1.55; color: #0f172a; resize: vertical; outline: none; transition: border-color .2s, box-shadow .2s; }
.pd-textarea::placeholder { color: #a0aec0; }
.pd-textarea:focus { border-color: #0A6AC9; box-shadow: 0 0 0 3px rgba(10,106,201,.12); }
.pd-warn { display: flex; align-items: center; gap: .45rem; padding: .55rem .75rem; border-radius: 10px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: .74rem; }
.pd-save { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #053468, #042c57); color: #fff; font-size: .85rem; font-weight: 700; box-shadow: 0 14px 26px -16px rgba(4,44,87,.9); transition: filter .2s, transform .2s; }
.pd-save:hover:not(:disabled) { filter: brightness(1.15); transform: translateY(-1px); }
.pd-save:disabled { cursor: wait; opacity: .75; }
.pd-spin { width: 15px; height: 15px; border-radius: 9999px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; animation: pdSpin .7s linear infinite; }
@keyframes pdSpin { to { transform: rotate(360deg); } }
.pd-hint { display: flex; gap: .4rem; font-size: .7rem; line-height: 1.5; color: #94a3b8; }
.pd-hint i { margin-top: .15rem; }

/* Riwayat */
.pd-tl { position: relative; display: grid; gap: 1rem; padding-left: 1.3rem; }
.pd-tl::before { content: ''; position: absolute; left: .35rem; top: .4rem; bottom: .4rem; width: 2px; border-radius: 2px; background: #eef0f3; }
.pd-tl li { position: relative; }
.pd-tl__dot { position: absolute; left: -1.3rem; top: .3rem; width: 12px; height: 12px; border-radius: 9999px; background: var(--st); box-shadow: 0 0 0 4px #fff, 0 0 0 5px color-mix(in srgb, var(--st) 30%, transparent); }
.pd-tl__top { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; }
.pd-tl__top small { font-size: .7rem; color: #94a3b8; }
.pd-tl li p { margin-top: .35rem; padding: .55rem .7rem; border-radius: .7rem; background: #f8fafc; font-size: .8rem; line-height: 1.5; color: #334155; white-space: pre-line; }
.pd-tl__by { display: flex; align-items: center; gap: .3rem; margin-top: .3rem; font-size: .7rem; color: #94a3b8; }
.pd-tl__by i { font-size: 10px; }
.pd-empty { padding: 1.5rem 1rem; text-align: center; color: #94a3b8; font-size: .8rem; }
.pd-empty i { font-size: 1.5rem; color: #cbd5e1; margin-bottom: .4rem; }

/* Permohonan terkait */
.pd-rel { --st: #9ca3af; display: flex; align-items: center; gap: .8rem; padding: .85rem 1rem; border-radius: 1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: border-color .2s, box-shadow .2s, transform .2s; }
a.pd-rel:hover { border-color: #bfdbfe; box-shadow: 0 12px 24px -18px rgba(10,106,201,.6); transform: translateY(-1px); }
.pd-rel__ic { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #2563eb; font-size: 16px; }
.pd-rel__txt { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.pd-rel__txt small { font-size: .7rem; color: #94a3b8; }
.pd-rel__txt b { font-size: .92rem; font-weight: 700; color: #0f172a; font-variant-numeric: tabular-nums; }
.pd-rel__st { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .6rem; border-radius: 9999px; background: color-mix(in srgb, var(--st) 10%, #fff); color: #0f172a; font-size: .72rem; font-weight: 600; }
.pd-rel__st i { width: 7px; height: 7px; border-radius: 9999px; background: var(--st); }
.pd-rel__go { width: 30px; height: 30px; border-radius: 9px; display: flex !important; align-items: center; justify-content: center; background: #f1f5f9; color: #64748b; font-size: 14px; transition: background-color .2s, color .2s; }
a.pd-rel:hover .pd-rel__go { background: #042c57; color: #fff; }
.pd-info--even li:last-child { grid-column: auto; }
@media (min-width: 641px) { .pd-info--even li { border-bottom: 0; } }
</style>
@endpush
